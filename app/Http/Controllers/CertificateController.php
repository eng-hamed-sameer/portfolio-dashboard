<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Certificate;
use App\Support\UploadHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * متحكم إدارة الشهادات والدورات (CertificateController)
 * يدعم رفع/استبدال/حذف صورة الشهادة بأمان، الوصف، وحالة النشر.
 */
class CertificateController extends Controller
{
    public function index(): View
    {
        $certificates = Certificate::query()
            ->orderBy('sort_order')
            ->orderByDesc('issued_at')
            ->get();

        return view('certificates.index', compact('certificates'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateCertificate($request);
        $validated['user_id'] = auth()->id();
        $validated['is_published'] = $request->has('is_published') ? $request->boolean('is_published') : true;
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        if ($request->hasFile('image')) {
            $validated['image_path'] = UploadHelper::storeImage($request->file('image'), 'certificates');
        }
        unset($validated['image'], $validated['remove_image']);

        $certificate = Certificate::query()->create($validated);

        ActivityLog::record(
            'created',
            'certificate',
            "تمت إضافة شهادة: {$certificate->title_ar}",
            "Added certificate: {$certificate->title_en}"
        );

        return redirect()->route('certificates.index')->with('success', __('ui.created_success'));
    }

    public function edit(Certificate $certificate): View
    {
        return view('certificates.edit', compact('certificate'));
    }

    public function update(Request $request, Certificate $certificate): RedirectResponse
    {
        $validated = $this->validateCertificate($request);
        $validated['is_published'] = $request->has('is_published') ? $request->boolean('is_published') : $certificate->is_published;
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        if ($request->hasFile('image')) {
            $validated['image_path'] = UploadHelper::replaceImage($request->file('image'), 'certificates', $certificate->image_path);
        } elseif ($request->boolean('remove_image') && $certificate->image_path) {
            UploadHelper::deleteIfExists($certificate->image_path);
            $validated['image_path'] = null;
        }
        unset($validated['image'], $validated['remove_image']);

        $certificate->update($validated);

        ActivityLog::record(
            'updated',
            'certificate',
            "تم تعديل شهادة: {$certificate->title_ar}",
            "Updated certificate: {$certificate->title_en}"
        );

        return redirect()->route('certificates.index')->with('success', __('ui.updated_success'));
    }

    public function togglePublish(Certificate $certificate): RedirectResponse
    {
        $certificate->update(['is_published' => ! $certificate->is_published]);

        ActivityLog::record(
            'updated',
            'certificate',
            ($certificate->is_published ? 'تم نشر' : 'تم إلغاء نشر') . " شهادة: {$certificate->title_ar}",
            ($certificate->is_published ? 'Published' : 'Unpublished') . " certificate: {$certificate->title_en}"
        );

        return back()->with('success', __('ui.updated_success'));
    }

    public function destroy(Certificate $certificate): RedirectResponse
    {
        $titleAr = $certificate->title_ar;
        $titleEn = $certificate->title_en;

        UploadHelper::deleteIfExists($certificate->image_path);
        $certificate->delete();

        ActivityLog::record(
            'deleted',
            'certificate',
            "تم حذف شهادة: {$titleAr}",
            "Deleted certificate: {$titleEn}"
        );

        return redirect()->route('certificates.index')->with('success', __('ui.deleted_success'));
    }

    /**
     * @return array<string, mixed>
     */
    private function validateCertificate(Request $request): array
    {
        return $request->validate([
            'title_ar' => ['required', 'string', 'max:180'],
            'title_en' => ['required', 'string', 'max:180'],
            'issuer_ar' => ['required', 'string', 'max:180'],
            'issuer_en' => ['required', 'string', 'max:180'],
            'description_ar' => ['nullable', 'string', 'max:2000'],
            'description_en' => ['nullable', 'string', 'max:2000'],
            'issued_at' => ['nullable', 'date'],
            'credential_id' => ['nullable', 'string', 'max:120'],
            'credential_url' => ['nullable', 'url:http,https', 'max:500'],
            'is_published' => ['nullable', 'boolean'],
            'remove_image' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
    }
}
