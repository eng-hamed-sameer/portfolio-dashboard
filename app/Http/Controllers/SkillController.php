<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Skill;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * متحكم إدارة المهارات (SkillController) مع دعم النشر والإخفاء.
 */
class SkillController extends Controller
{
    public function index(): View
    {
        $skills = Skill::query()
            ->orderBy('category')
            ->orderBy('sort_order')
            ->orderByDesc('proficiency')
            ->get();

        $groupedSkills = $skills->groupBy('category');
        $categories = ['backend', 'frontend', 'database', 'tools', 'other'];

        return view('skills.index', compact('skills', 'groupedSkills', 'categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name_ar' => ['required', 'string', 'max:100'],
            'name_en' => ['required', 'string', 'max:100'],
            'category' => ['required', 'in:backend,frontend,database,tools,other'],
            'proficiency' => ['required', 'integer', 'min:1', 'max:100'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $validated['user_id'] = auth()->id();
        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['is_published'] = $request->has('is_published') ? $request->boolean('is_published') : true;

        $skill = Skill::query()->create($validated);

        ActivityLog::record(
            'created',
            'skill',
            "تمت إضافة مهارة: {$skill->name_ar}",
            "Added skill: {$skill->name_en}"
        );

        return redirect()->route('skills.index')->with('success', __('ui.created_success'));
    }

    public function edit(Skill $skill): View
    {
        $categories = ['backend', 'frontend', 'database', 'tools', 'other'];

        return view('skills.edit', compact('skill', 'categories'));
    }

    public function update(Request $request, Skill $skill): RedirectResponse
    {
        $validated = $request->validate([
            'name_ar' => ['required', 'string', 'max:100'],
            'name_en' => ['required', 'string', 'max:100'],
            'category' => ['required', 'in:backend,frontend,database,tools,other'],
            'proficiency' => ['required', 'integer', 'min:1', 'max:100'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['is_published'] = $request->has('is_published') ? $request->boolean('is_published') : $skill->is_published;
        $skill->update($validated);

        ActivityLog::record(
            'updated',
            'skill',
            "تم تعديل مهارة: {$skill->name_ar}",
            "Updated skill: {$skill->name_en}"
        );

        return redirect()->route('skills.index')->with('success', __('ui.updated_success'));
    }

    public function togglePublish(Skill $skill): RedirectResponse
    {
        $skill->update(['is_published' => ! $skill->is_published]);

        ActivityLog::record(
            'updated',
            'skill',
            ($skill->is_published ? 'تم نشر' : 'تم إلغاء نشر') . " مهارة: {$skill->name_ar}",
            ($skill->is_published ? 'Published' : 'Unpublished') . " skill: {$skill->name_en}"
        );

        return back()->with('success', __('ui.updated_success'));
    }

    public function destroy(Skill $skill): RedirectResponse
    {
        $nameAr = $skill->name_ar;
        $nameEn = $skill->name_en;
        $skill->delete();

        ActivityLog::record(
            'deleted',
            'skill',
            "تم حذف مهارة: {$nameAr}",
            "Deleted skill: {$nameEn}"
        );

        return redirect()->route('skills.index')->with('success', __('ui.deleted_success'));
    }
}
