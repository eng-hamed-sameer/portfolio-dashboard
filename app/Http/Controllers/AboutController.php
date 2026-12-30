<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Profile;
use App\Support\UploadHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * متحكم صفحة «من أنا» (AboutController)
 * يحافظ على جميع الحقول الشخصية والنبذة المختصرة والتفصيلية والأهداف المهنية،
 * ويدعم رفع/استبدال/حذف الصورة الشخصية بأمان (نسبة 4×6 بحد أقصى 2 ميجابايت).
 */
class AboutController extends Controller
{
    public function index(): View
    {
        $profile = Profile::query()->firstOrFail();

        return view('about.index', compact('profile'));
    }

    public function update(Request $request): RedirectResponse
    {
        $profile = Profile::query()->firstOrFail();

        $validated = $request->validate([
            'full_name_ar' => ['required', 'string', 'max:120'],
            'full_name_en' => ['required', 'string', 'max:120'],
            'title_ar' => ['nullable', 'string', 'max:180'],
            'title_en' => ['nullable', 'string', 'max:180'],
            'email' => ['nullable', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:40'],
            'short_bio_ar' => ['nullable', 'string', 'max:1000'],
            'short_bio_en' => ['nullable', 'string', 'max:1000'],
            'about_ar' => ['nullable', 'string', 'max:8000'],
            'about_en' => ['nullable', 'string', 'max:8000'],
            'goals_ar' => ['nullable', 'string', 'max:5000'],
            'goals_en' => ['nullable', 'string', 'max:5000'],
            'location_ar' => ['nullable', 'string', 'max:150'],
            'location_en' => ['nullable', 'string', 'max:150'],
            'availability_ar' => ['nullable', 'string', 'max:150'],
            'availability_en' => ['nullable', 'string', 'max:150'],
            'years_experience' => ['nullable', 'integer', 'min:0', 'max:60'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_avatar' => ['nullable', 'boolean'],
        ]);

        // استبدال الصورة بشكل آمن: رفع الجديدة أولاً ثم حذف القديمة فقط بعد النجاح
        if ($request->hasFile('avatar')) {
            $validated['avatar_path'] = UploadHelper::replaceImage($request->file('avatar'), 'avatars', $profile->avatar_path);
        } elseif ($request->boolean('remove_avatar') && $profile->avatar_path) {
            UploadHelper::deleteIfExists($profile->avatar_path);
            $validated['avatar_path'] = null;
        }

        unset($validated['avatar'], $validated['remove_avatar']);
        $validated['years_experience'] = $validated['years_experience'] ?? 0;

        $profile->update($validated);
        ActivityLog::record('updated', 'profile', 'تم تحديث صفحة «من أنا» والنبذة الشخصية.', 'Updated About Me profile and bio.');

        return redirect()->route('about.index')->with('success', __('ui.updated_success'));
    }

    public function destroyAvatar(): RedirectResponse
    {
        $profile = Profile::query()->firstOrFail();

        if ($profile->avatar_path) {
            UploadHelper::deleteIfExists($profile->avatar_path);
            $profile->update(['avatar_path' => null]);

            ActivityLog::record('updated', 'profile', 'تم حذف الصورة الشخصية من الملف الشخصي.', 'Removed profile photo.');
        }

        return redirect()->route('about.index')->with('success', __('ui.deleted_success'));
    }
}
