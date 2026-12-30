<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use App\Models\SocialLink;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * متحكم الموقع العام متعدد الصفحات (PortfolioController)
 * يوفّر صفحة مستقلة لكل قسم من أقسام الموقع العام:
 * - / : الصفحة الرئيسية (Hero + مقدمة + معاينات مختصرة بروابط لبقية الصفحات)
 * - /about : السيرة الكاملة والمعلومات الشخصية والأهداف المهنية
 * - /projects : قائمة المشاريع المنشورة والتصنيفات
 * - /projects/{slug} : صفحة تفاصيل المشروع ومعرض الصور
 * - /skills : المهارات والتصنيفات
 * - /education : المؤهلات الدراسية
 * - /experience : الخبرات المهنية
 * - /certificates : الشهادات والدورات
 * - /contact : معلومات التواصل ونموذج الإرسال
 */
class PortfolioController extends Controller
{
    public function home(): View
    {
        $profile = Profile::query()->first();

        $featuredProjects = Project::query()
            ->published()
            ->with('images')
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->latest('completed_at')
            ->take(3)
            ->get();

        $topSkills = Skill::query()
            ->published()
            ->orderByDesc('proficiency')
            ->orderBy('sort_order')
            ->take(6)
            ->get();

        $latestCertificates = Certificate::query()
            ->published()
            ->orderBy('sort_order')
            ->orderByDesc('issued_at')
            ->take(3)
            ->get();

        $counts = [
            'projects' => Project::query()->published()->count(),
            'skills' => Skill::query()->published()->count(),
            'education' => Education::query()->published()->count(),
            'experience' => Experience::query()->published()->count(),
            'certificates' => Certificate::query()->published()->count(),
        ];

        $socialLinks = $this->publicSocialLinks();

        return view('portfolio.home', compact(
            'profile',
            'featuredProjects',
            'topSkills',
            'latestCertificates',
            'counts',
            'socialLinks'
        ));
    }

    public function about(): View
    {
        $profile = Profile::query()->first();
        $socialLinks = $this->publicSocialLinks();

        return view('portfolio.about', compact('profile', 'socialLinks'));
    }

    public function projects(Request $request): View
    {
        $profile = Profile::query()->first();
        $selectedCategory = trim((string) $request->query('category', ''));

        $allPublished = Project::query()
            ->published()
            ->with('images')
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->latest('completed_at')
            ->get();

        $projectCategories = $allPublished->pluck('category')->filter()->unique()->values();

        $projects = $selectedCategory !== ''
            ? $allPublished->where('category', $selectedCategory)->values()
            : $allPublished;

        return view('portfolio.projects', compact('profile', 'projects', 'projectCategories', 'selectedCategory'));
    }

    public function project(string $slug): View
    {
        $profile = Profile::query()->first();
        $project = Project::query()
            ->where('slug', $slug)
            ->with('images')
            ->firstOrFail();

        if (! $project->is_published && ! auth()->check()) {
            abort(404);
        }

        $relatedProjects = Project::query()
            ->published()
            ->where('id', '!=', $project->id)
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->take(3)
            ->get();

        return view('portfolio.project', compact('profile', 'project', 'relatedProjects'));
    }

    public function skills(): View
    {
        $profile = Profile::query()->first();
        $skills = Skill::query()
            ->published()
            ->orderBy('category')
            ->orderBy('sort_order')
            ->orderByDesc('proficiency')
            ->get();

        $groupedSkills = $skills->groupBy('category');
        $skillCategories = ['backend', 'frontend', 'database', 'tools', 'other'];

        return view('portfolio.skills', compact('profile', 'skills', 'groupedSkills', 'skillCategories'));
    }

    public function education(): View
    {
        $profile = Profile::query()->first();
        $educations = Education::query()
            ->published()
            ->orderBy('sort_order')
            ->orderByDesc('start_year')
            ->get();

        return view('portfolio.education', compact('profile', 'educations'));
    }

    public function experience(): View
    {
        $profile = Profile::query()->first();
        $experiences = Experience::query()
            ->published()
            ->orderBy('sort_order')
            ->orderByDesc('start_date')
            ->get();

        return view('portfolio.experience', compact('profile', 'experiences'));
    }

    public function certificates(): View
    {
        $profile = Profile::query()->first();
        $certificates = Certificate::query()
            ->published()
            ->orderBy('sort_order')
            ->orderByDesc('issued_at')
            ->get();

        return view('portfolio.certificates', compact('profile', 'certificates'));
    }

    public function contact(): View
    {
        $profile = Profile::query()->first();
        $socialLinks = $this->publicSocialLinks();

        return view('portfolio.contact', compact('profile', 'socialLinks'));
    }

    private function publicSocialLinks()
    {
        return SocialLink::query()
            ->publiclyVisible()
            ->orderBy('sort_order')
            ->get()
            ->filter(fn (SocialLink $link) => $link->isSafePublicUrl())
            ->values();
    }
}
