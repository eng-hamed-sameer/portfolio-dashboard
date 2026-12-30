<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Education;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * متحكم إدارة التعليم والمؤهلات الدراسية (EducationController) مع دعم النشر والإخفاء.
 */
class EducationController extends Controller
{
    public function index(): View
    {
        $educations = Education::query()
            ->orderBy('sort_order')
            ->orderByDesc('start_year')
            ->get();

        return view('education.index', compact('educations'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateEducation($request);
        $validated['user_id'] = auth()->id();
        $validated['is_current'] = $request->boolean('is_current');
        $validated['is_published'] = $request->has('is_published') ? $request->boolean('is_published') : true;
        if ($validated['is_current']) {
            $validated['end_year'] = null;
        }
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $education = Education::query()->create($validated);

        ActivityLog::record(
            'created',
            'education',
            "تمت إضافة مؤهل دراسي: {$education->degree_ar}",
            "Added education: {$education->degree_en}"
        );

        return redirect()->route('education.index')->with('success', __('ui.created_success'));
    }

    public function edit(Education $education): View
    {
        return view('education.edit', compact('education'));
    }

    public function update(Request $request, Education $education): RedirectResponse
    {
        $validated = $this->validateEducation($request);
        $validated['is_current'] = $request->boolean('is_current');
        $validated['is_published'] = $request->has('is_published') ? $request->boolean('is_published') : $education->is_published;
        if ($validated['is_current']) {
            $validated['end_year'] = null;
        }
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $education->update($validated);

        ActivityLog::record(
            'updated',
            'education',
            "تم تعديل مؤهل دراسي: {$education->degree_ar}",
            "Updated education: {$education->degree_en}"
        );

        return redirect()->route('education.index')->with('success', __('ui.updated_success'));
    }

    public function togglePublish(Education $education): RedirectResponse
    {
        $education->update(['is_published' => ! $education->is_published]);

        ActivityLog::record(
            'updated',
            'education',
            ($education->is_published ? 'تم نشر' : 'تم إلغاء نشر') . " مؤهل دراسي: {$education->degree_ar}",
            ($education->is_published ? 'Published' : 'Unpublished') . " education: {$education->degree_en}"
        );

        return back()->with('success', __('ui.updated_success'));
    }

    public function destroy(Education $education): RedirectResponse
    {
        $degreeAr = $education->degree_ar;
        $degreeEn = $education->degree_en;
        $education->delete();

        ActivityLog::record(
            'deleted',
            'education',
            "تم حذف مؤهل دراسي: {$degreeAr}",
            "Deleted education: {$degreeEn}"
        );

        return redirect()->route('education.index')->with('success', __('ui.deleted_success'));
    }

    /**
     * @return array<string, mixed>
     */
    private function validateEducation(Request $request): array
    {
        return $request->validate([
            'degree_ar' => ['required', 'string', 'max:180'],
            'degree_en' => ['required', 'string', 'max:180'],
            'institution_ar' => ['required', 'string', 'max:180'],
            'institution_en' => ['required', 'string', 'max:180'],
            'field_ar' => ['nullable', 'string', 'max:180'],
            'field_en' => ['nullable', 'string', 'max:180'],
            'description_ar' => ['nullable', 'string', 'max:2000'],
            'description_en' => ['nullable', 'string', 'max:2000'],
            'start_year' => ['required', 'integer', 'min:1980', 'max:2050'],
            'end_year' => ['nullable', 'integer', 'min:1980', 'max:2050'],
            'grade' => ['nullable', 'string', 'max:60'],
            'is_published' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ]);
    }
}
