<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Experience;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * متحكم إدارة الخبرات العملية والتدريبية (ExperienceController) مع دعم النشر والإخفاء.
 */
class ExperienceController extends Controller
{
    public function index(): View
    {
        $experiences = Experience::query()
            ->orderBy('sort_order')
            ->orderByDesc('start_date')
            ->get();

        return view('experience.index', compact('experiences'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateExperience($request);
        $validated['user_id'] = auth()->id();
        $validated['is_current'] = $request->boolean('is_current');
        $validated['is_published'] = $request->has('is_published') ? $request->boolean('is_published') : true;
        if ($validated['is_current']) {
            $validated['end_date'] = null;
        }
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $experience = Experience::query()->create($validated);

        ActivityLog::record(
            'created',
            'experience',
            "تمت إضافة خبرة: {$experience->role_ar}",
            "Added experience: {$experience->role_en}"
        );

        return redirect()->route('experience.index')->with('success', __('ui.created_success'));
    }

    public function edit(Experience $experience): View
    {
        return view('experience.edit', compact('experience'));
    }

    public function update(Request $request, Experience $experience): RedirectResponse
    {
        $validated = $this->validateExperience($request);
        $validated['is_current'] = $request->boolean('is_current');
        $validated['is_published'] = $request->has('is_published') ? $request->boolean('is_published') : $experience->is_published;
        if ($validated['is_current']) {
            $validated['end_date'] = null;
        }
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $experience->update($validated);

        ActivityLog::record(
            'updated',
            'experience',
            "تم تعديل خبرة: {$experience->role_ar}",
            "Updated experience: {$experience->role_en}"
        );

        return redirect()->route('experience.index')->with('success', __('ui.updated_success'));
    }

    public function togglePublish(Experience $experience): RedirectResponse
    {
        $experience->update(['is_published' => ! $experience->is_published]);

        ActivityLog::record(
            'updated',
            'experience',
            ($experience->is_published ? 'تم نشر' : 'تم إلغاء نشر') . " خبرة: {$experience->role_ar}",
            ($experience->is_published ? 'Published' : 'Unpublished') . " experience: {$experience->role_en}"
        );

        return back()->with('success', __('ui.updated_success'));
    }

    public function destroy(Experience $experience): RedirectResponse
    {
        $roleAr = $experience->role_ar;
        $roleEn = $experience->role_en;
        $experience->delete();

        ActivityLog::record(
            'deleted',
            'experience',
            "تم حذف خبرة: {$roleAr}",
            "Deleted experience: {$roleEn}"
        );

        return redirect()->route('experience.index')->with('success', __('ui.deleted_success'));
    }

    /**
     * @return array<string, mixed>
     */
    private function validateExperience(Request $request): array
    {
        return $request->validate([
            'role_ar' => ['required', 'string', 'max:180'],
            'role_en' => ['required', 'string', 'max:180'],
            'company_ar' => ['required', 'string', 'max:180'],
            'company_en' => ['required', 'string', 'max:180'],
            'type' => ['required', 'in:work,internship,freelance,training'],
            'location_ar' => ['nullable', 'string', 'max:150'],
            'location_en' => ['nullable', 'string', 'max:150'],
            'description_ar' => ['nullable', 'string', 'max:3000'],
            'description_en' => ['nullable', 'string', 'max:3000'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'is_published' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ]);
    }
}
