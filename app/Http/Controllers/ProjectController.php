<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Support\UploadHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * متحكم إدارة المشاريع (ProjectController)
 * يدعم العمليات الكاملة CRUD، النشر/الإخفاء، التصنيف، الاستبدال الآمن للصور، ومعرض صور متعدد لكل مشروع.
 */
class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $published = $request->query('published');
        $search = trim((string) $request->query('q'));

        $query = Project::query()
            ->withCount('images')
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->latest('completed_at');

        if (in_array($status, ['completed', 'in_progress', 'planned'], true)) {
            $query->where('status', $status);
        }

        if ($published === '1') {
            $query->where('is_published', true);
        } elseif ($published === '0') {
            $query->where('is_published', false);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('title_ar', 'like', "%{$search}%")
                    ->orWhere('title_en', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%")
                    ->orWhere('technologies', 'like', "%{$search}%")
                    ->orWhere('short_desc_ar', 'like', "%{$search}%")
                    ->orWhere('short_desc_en', 'like', "%{$search}%");
            });
        }

        $projects = $query->get();

        return view('projects.index', compact('projects', 'status', 'published', 'search'));
    }

    public function show(Project $project): View
    {
        $project->load('images');

        $relatedProjects = Project::query()
            ->where('id', '!=', $project->id)
            ->orderByDesc('is_featured')
            ->take(3)
            ->get();

        return view('projects.show', compact('project', 'relatedProjects'));
    }

    public function create(): View
    {
        $project = new Project([
            'status' => 'completed',
            'is_published' => true,
            'sort_order' => 0,
        ]);

        return view('projects.form', compact('project'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProject($request);

        $baseSlug = Str::slug($validated['title_en']) ?: 'project-' . time();
        $slug = $baseSlug;
        $counter = 1;
        while (Project::query()->where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }

        $validated['slug'] = $slug;
        $validated['user_id'] = auth()->id();
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_published'] = $request->has('is_published') ? $request->boolean('is_published') : true;
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        if ($request->hasFile('image')) {
            $validated['image_path'] = UploadHelper::storeImage($request->file('image'), 'projects');
        }
        unset($validated['image'], $validated['gallery'], $validated['gallery.*']);

        $project = Project::query()->create($validated);

        // رفع صور معرض المشروع إن وُجدت
        if ($request->hasFile('gallery')) {
            $this->storeGalleryFiles($project, $request->file('gallery'));
        }

        ActivityLog::record(
            'created',
            'project',
            "تمت إضافة مشروع: {$project->title_ar}",
            "Added project: {$project->title_en}"
        );

        return redirect()->route('projects.index')->with('success', __('ui.created_success'));
    }

    public function edit(Project $project): View
    {
        $project->load('images');

        return view('projects.form', compact('project'));
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $validated = $this->validateProject($request);
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_published'] = $request->has('is_published') ? $request->boolean('is_published') : $project->is_published;
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        if ($request->hasFile('image')) {
            $validated['image_path'] = UploadHelper::replaceImage($request->file('image'), 'projects', $project->image_path);
        } elseif ($request->boolean('remove_image') && $project->image_path) {
            UploadHelper::deleteIfExists($project->image_path);
            $validated['image_path'] = null;
        }
        unset($validated['image'], $validated['remove_image'], $validated['gallery'], $validated['gallery.*']);

        $project->update($validated);

        if ($request->hasFile('gallery')) {
            $this->storeGalleryFiles($project, $request->file('gallery'));
        }

        ActivityLog::record(
            'updated',
            'project',
            "تم تعديل مشروع: {$project->title_ar}",
            "Updated project: {$project->title_en}"
        );

        return redirect()->route('projects.index')->with('success', __('ui.updated_success'));
    }

    public function togglePublish(Project $project): RedirectResponse
    {
        $project->update(['is_published' => ! $project->is_published]);

        $stateAr = $project->is_published ? 'نشر' : 'إلغاء نشر';
        $stateEn = $project->is_published ? 'Published' : 'Unpublished';

        ActivityLog::record(
            'updated',
            'project',
            "تم {$stateAr} مشروع: {$project->title_ar}",
            "{$stateEn} project: {$project->title_en}"
        );

        return back()->with('success', __('ui.updated_success'));
    }

    public function storeGalleryImage(Request $request, Project $project): RedirectResponse
    {
        $validated = $request->validate([
            'gallery_image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'caption_ar' => ['nullable', 'string', 'max:200'],
            'caption_en' => ['nullable', 'string', 'max:200'],
        ]);

        $path = UploadHelper::storeImage($request->file('gallery_image'), 'projects/gallery');
        $nextOrder = (int) $project->images()->max('sort_order') + 1;

        $project->images()->create([
            'image_path' => $path,
            'caption_ar' => $validated['caption_ar'] ?? null,
            'caption_en' => $validated['caption_en'] ?? null,
            'sort_order' => $nextOrder,
        ]);

        ActivityLog::record(
            'updated',
            'project',
            "تمت إضافة صورة لمعرض مشروع: {$project->title_ar}",
            "Added gallery image to project: {$project->title_en}"
        );

        return back()->with('success', __('ui.created_success'));
    }

    public function destroyGalleryImage(Project $project, ProjectImage $image): RedirectResponse
    {
        if ($image->project_id !== $project->id) {
            abort(404);
        }

        UploadHelper::deleteIfExists($image->image_path);
        $image->delete();

        ActivityLog::record(
            'deleted',
            'project',
            "تم حذف صورة من معرض مشروع: {$project->title_ar}",
            "Deleted gallery image from project: {$project->title_en}"
        );

        return back()->with('success', __('ui.deleted_success'));
    }

    public function destroy(Project $project): RedirectResponse
    {
        $titleAr = $project->title_ar;
        $titleEn = $project->title_en;

        foreach ($project->images as $img) {
            UploadHelper::deleteIfExists($img->image_path);
        }
        UploadHelper::deleteIfExists($project->image_path);
        $project->delete();

        ActivityLog::record(
            'deleted',
            'project',
            "تم حذف مشروع: {$titleAr}",
            "Deleted project: {$titleEn}"
        );

        return redirect()->route('projects.index')->with('success', __('ui.deleted_success'));
    }

    /**
     * @param  array<int, \Illuminate\Http\UploadedFile>  $files
     */
    private function storeGalleryFiles(Project $project, array $files): void
    {
        $order = (int) $project->images()->max('sort_order') + 1;
        foreach ($files as $file) {
            if (! $file || ! $file->isValid()) {
                continue;
            }
            $path = UploadHelper::storeImage($file, 'projects/gallery');
            $project->images()->create([
                'image_path' => $path,
                'sort_order' => $order++,
            ]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function validateProject(Request $request): array
    {
        return $request->validate([
            'title_ar' => ['required', 'string', 'max:180'],
            'title_en' => ['required', 'string', 'max:180'],
            'category' => ['nullable', 'string', 'max:60'],
            'short_desc_ar' => ['nullable', 'string', 'max:350'],
            'short_desc_en' => ['nullable', 'string', 'max:350'],
            'description_ar' => ['nullable', 'string', 'max:10000'],
            'description_en' => ['nullable', 'string', 'max:10000'],
            'technologies' => ['nullable', 'string', 'max:500'],
            'project_url' => ['nullable', 'url:http,https', 'max:500'],
            'github_url' => ['nullable', 'url:http,https', 'max:500'],
            'status' => ['required', 'in:completed,in_progress,planned'],
            'completed_at' => ['nullable', 'date'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_published' => ['nullable', 'boolean'],
            'remove_image' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'gallery' => ['nullable', 'array', 'max:10'],
            'gallery.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
    }
}
