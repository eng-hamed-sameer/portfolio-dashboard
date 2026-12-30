<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\AdminNotification;
use App\Models\ContactMessage;
use App\Models\Profile;
use App\Models\SiteSetting;
use App\Models\SocialLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Throwable;

/**
 * متحكم التواصل ورسائل الزوار (ContactController)
 * - نموذج الإرسال العام محمي بـ CSRF و Rate Limiting وحقل Honeypot وبصمة منع التكرار.
 * - لوحة إدارة الرسائل تدعم: الكل / غير المقروءة / المقروءة / المؤرشفة / البحث /
 *   عرض التفاصيل (مع التحديد التلقائي كمقروءة عند الفتح) / الأرشفة وإلغاء الأرشفة / الحذف.
 */
class ContactController extends Controller
{
    public function index(Request $request): View
    {
        $profile = Profile::query()->firstOrFail();

        $socialLinks = SocialLink::query()
            ->orderBy('sort_order')
            ->get();

        $filter = $request->query('filter', 'all');
        $search = trim((string) $request->query('q'));

        $messagesQuery = ContactMessage::query()->latest();

        match ($filter) {
            'unread' => $messagesQuery->unread(),
            'read' => $messagesQuery->read(),
            'archived' => $messagesQuery->archived(),
            default => null,
        };

        if ($search !== '') {
            $messagesQuery->where(function ($q) use ($search): void {
                $q->where('sender_name', 'like', "%{$search}%")
                    ->orWhere('sender_email', 'like', "%{$search}%")
                    ->orWhere('subject', 'like', "%{$search}%")
                    ->orWhere('message', 'like', "%{$search}%");
            });
        }

        $messages = $messagesQuery->paginate(15)->withQueryString();

        $counts = [
            'all' => ContactMessage::query()->count(),
            'unread' => ContactMessage::query()->unread()->count(),
            'read' => ContactMessage::query()->read()->count(),
            'archived' => ContactMessage::query()->archived()->count(),
        ];

        return view('contact.index', compact('profile', 'socialLinks', 'messages', 'filter', 'search', 'counts'));
    }

    public function showMessage(ContactMessage $message): View
    {
        // عند فتح الرسالة تُحدّد تلقائياً كمقروءة
        if (! $message->is_read) {
            $message->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

            AdminNotification::query()
                ->where('contact_message_id', $message->id)
                ->where('is_read', false)
                ->update([
                    'is_read' => true,
                    'read_at' => now(),
                ]);
        }

        return view('contact.show', compact('message'));
    }

    public function sendMessage(Request $request): RedirectResponse
    {
        // حقل Honeypot: إذا تم تعبئته فغالباً المرسل بوت، نُعيد رسالة نجاح صورية دون الحفظ
        if ($request->filled('website_url')) {
            return $this->redirectAfterPublicMessage($request);
        }

        $validated = $request->validate([
            'sender_name' => ['required', 'string', 'max:120'],
            'sender_email' => ['required', 'email', 'max:160'],
            'subject' => ['required', 'string', 'max:180'],
            'message' => ['required', 'string', 'min:5', 'max:3000'],
        ]);

        // منع إرسال نفس الرسالة مرتين خلال 10 دقائق
        $hash = hash('sha256', strtolower(trim($validated['sender_email'])) . '|' . trim($validated['subject']) . '|' . trim($validated['message']));
        $duplicateExists = ContactMessage::query()
            ->where('submission_hash', $hash)
            ->where('created_at', '>=', now()->subMinutes(10))
            ->exists();

        if ($duplicateExists) {
            return $this->redirectAfterPublicMessage($request, __('ui.duplicate_message_notice'), true);
        }

        $contactMessage = ContactMessage::query()->create([
            'sender_name' => $validated['sender_name'],
            'sender_email' => $validated['sender_email'],
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'submission_hash' => $hash,
            'ip_address' => $request->ip(),
        ]);

        ActivityLog::record(
            'message',
            'contact',
            "رسالة جديدة من: {$validated['sender_name']}",
            "New message from: {$validated['sender_name']}"
        );

        AdminNotification::notifyAdmin(
            'message',
            "رسالة جديدة من {$validated['sender_name']}",
            "New message from {$validated['sender_name']}",
            $validated['subject'],
            $validated['subject'],
            '/admin/contact/messages/' . $contactMessage->id,
            $contactMessage->id
        );

        // محاولة إرسال إشعار بريد إلكتروني إذا كان مفعّلاً ومُهيأً في الإعدادات
        $this->trySendEmailNotification($contactMessage);

        return $this->redirectAfterPublicMessage($request);
    }

    public function updateInfo(Request $request): RedirectResponse
    {
        $profile = Profile::query()->firstOrFail();

        $validated = $request->validate([
            'email' => ['nullable', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:40'],
            'location_ar' => ['nullable', 'string', 'max:150'],
            'location_en' => ['nullable', 'string', 'max:150'],
            'availability_ar' => ['nullable', 'string', 'max:150'],
            'availability_en' => ['nullable', 'string', 'max:150'],
        ]);

        $profile->update($validated);
        ActivityLog::record('updated', 'contact', 'تم تحديث معلومات التواصل المباشرة.', 'Updated direct contact details.');

        return back()->with('success', __('ui.updated_success'));
    }

    public function storeSocial(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'platform' => ['required', 'in:whatsapp,facebook,instagram,github,linkedin,x,email,website,youtube,telegram'],
            'label_ar' => ['required', 'string', 'max:80'],
            'label_en' => ['required', 'string', 'max:80'],
            'url' => ['nullable', 'string', 'max:500', function (string $attribute, mixed $value, \Closure $fail): void {
                $url = trim((string) $value);
                if ($url !== '' && ! preg_match('#^(https?://|mailto:|tel:)#i', $url)) {
                    $fail(__('ui.invalid_url_scheme'));
                }
            }],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ]);

        $validated['user_id'] = auth()->id();
        $validated['url'] = trim((string) ($validated['url'] ?? ''));
        $validated['is_active'] = $request->boolean('is_active') && $validated['url'] !== '';
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $link = SocialLink::query()->create($validated);

        ActivityLog::record(
            'created',
            'contact',
            "تمت إضافة رابط حساب: {$link->label_ar}",
            "Added social link: {$link->label_en}"
        );

        return back()->with('success', __('ui.created_success'));
    }

    public function updateSocial(Request $request, SocialLink $socialLink): RedirectResponse
    {
        $validated = $request->validate([
            'platform' => ['required', 'in:whatsapp,facebook,instagram,github,linkedin,x,email,website,youtube,telegram'],
            'label_ar' => ['required', 'string', 'max:80'],
            'label_en' => ['required', 'string', 'max:80'],
            'url' => ['nullable', 'string', 'max:500', function (string $attribute, mixed $value, \Closure $fail): void {
                $url = trim((string) $value);
                if ($url !== '' && ! preg_match('#^(https?://|mailto:|tel:)#i', $url)) {
                    $fail(__('ui.invalid_url_scheme'));
                }
            }],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ]);

        $validated['url'] = trim((string) ($validated['url'] ?? ''));
        $validated['is_active'] = $request->boolean('is_active') && $validated['url'] !== '';
        $validated['sort_order'] = $validated['sort_order'] ?? $socialLink->sort_order;

        $socialLink->update($validated);

        ActivityLog::record(
            'updated',
            'contact',
            "تم تحديث رابط حساب: {$socialLink->label_ar}",
            "Updated social link: {$socialLink->label_en}"
        );

        return back()->with('success', __('ui.updated_success'));
    }

    public function toggleSocial(SocialLink $socialLink): RedirectResponse
    {
        // لا نفعّل رابطاً فارغاً
        if (! $socialLink->is_active && trim((string) $socialLink->url) === '') {
            return back()->withErrors(['url' => __('ui.social_url_required_to_enable')]);
        }

        $socialLink->update(['is_active' => ! $socialLink->is_active]);

        ActivityLog::record(
            'updated',
            'contact',
            ($socialLink->is_active ? 'تم تفعيل' : 'تم تعطيل') . " رابط حساب: {$socialLink->label_ar}",
            ($socialLink->is_active ? 'Enabled' : 'Disabled') . " social link: {$socialLink->label_en}"
        );

        return back()->with('success', __('ui.updated_success'));
    }

    public function destroySocial(SocialLink $socialLink): RedirectResponse
    {
        $socialLink->delete();
        ActivityLog::record('deleted', 'contact', 'تم حذف رابط حساب اجتماعي.', 'Deleted a social account link.');

        return back()->with('success', __('ui.deleted_success'));
    }

    public function markRead(ContactMessage $message): RedirectResponse
    {
        $message->update([
            'is_read' => true,
            'read_at' => now(),
        ]);

        return back()->with('success', __('ui.updated_success'));
    }

    public function toggleArchive(ContactMessage $message): RedirectResponse
    {
        $archived = ! $message->is_archived;
        $message->update([
            'is_archived' => $archived,
            'archived_at' => $archived ? now() : null,
        ]);

        ActivityLog::record(
            'updated',
            'contact',
            $archived ? 'تمت أرشفة رسالة تواصل.' : 'تم إلغاء أرشفة رسالة تواصل.',
            $archived ? 'Archived a contact message.' : 'Unarchived a contact message.'
        );

        return back()->with('success', __('ui.updated_success'));
    }

    public function destroyMessage(ContactMessage $message): RedirectResponse
    {
        $message->delete();

        ActivityLog::record('deleted', 'contact', 'تم حذف رسالة تواصل.', 'Deleted a contact message.');

        return redirect()->route('contact.index')->with('success', __('ui.deleted_success'));
    }

    private function redirectAfterPublicMessage(Request $request, ?string $message = null, bool $isWarning = false): RedirectResponse
    {
        $text = $message ?? __('ui.message_sent_success');
        $key = $isWarning ? 'warning' : 'success';

        if ($request->input('_source') === 'portfolio') {
            return redirect()->route('portfolio.contact')->with($key, $text);
        }

        return redirect()->route('contact.index')->with($key, $text);
    }

    private function trySendEmailNotification(ContactMessage $message): void
    {
        try {
            $profile = Profile::query()->first();
            if (! $profile || ! $profile->notify_on_message) {
                return;
            }

            $recipient = $profile->notify_email ?: $profile->email;
            $smtpHost = SiteSetting::getValue('smtp_host');
            if (! $recipient || ! $smtpHost) {
                return;
            }

            Config::set('mail.default', 'smtp');
            Config::set('mail.mailers.smtp.host', $smtpHost);
            Config::set('mail.mailers.smtp.port', (int) SiteSetting::getValue('smtp_port', '587'));
            Config::set('mail.mailers.smtp.username', SiteSetting::getValue('smtp_username'));
            Config::set('mail.mailers.smtp.password', SiteSetting::getValue('smtp_password'));
            Config::set('mail.mailers.smtp.encryption', SiteSetting::getValue('smtp_encryption', 'tls') ?: null);
            Config::set('mail.from.address', SiteSetting::getValue('mail_from_address', $recipient));
            Config::set('mail.from.name', SiteSetting::getValue('mail_from_name', $profile->site_name_en ?: 'Portfolio'));

            Mail::raw(
                "New message from {$message->sender_name} ({$message->sender_email})\nSubject: {$message->subject}\n\n{$message->message}",
                function ($mail) use ($recipient, $message): void {
                    $mail->to($recipient)->subject('Portfolio Contact: ' . $message->subject);
                }
            );
        } catch (Throwable) {
            // لا نوقف حفظ الرسالة إذا فشل SMTP، فالإشعار الداخلي وحفظ الرسالة يعملان دائماً
        }
    }
}
