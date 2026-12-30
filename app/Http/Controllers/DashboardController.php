<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\AdminNotification;
use App\Models\Certificate;
use App\Models\ContactMessage;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\View\View;

/**
 * متحكم لوحة التحكم الرئيسية للإدارة (DashboardController)
 * يعرض إحصائيات حقيقية من قاعدة البيانات وآخر المشاريع والمهارات والنشاطات.
 */
class DashboardController extends Controller
{
    public function index(): View
    {
        $profile = Profile::query()->first();

        $stats = [
            'projects' => Project::query()->count(),
            'published_projects' => Project::query()->where('is_published', true)->count(),
            'completed_projects' => Project::query()->where('status', 'completed')->count(),
            'skills' => Skill::query()->count(),
            'education' => Education::query()->count(),
            'experiences' => Experience::query()->count(),
            'certificates' => Certificate::query()->count(),
            'unread_messages' => ContactMessage::query()->unread()->count(),
            'total_messages' => ContactMessage::query()->count(),
            'unread_notifications' => AdminNotification::query()->where('is_read', false)->count(),
            'years_experience' => $profile?->years_experience ?? 0,
        ];

        $latestProjects = Project::query()
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->latest('completed_at')
            ->take(4)
            ->get();

        $topSkills = Skill::query()
            ->orderByDesc('proficiency')
            ->orderBy('sort_order')
            ->take(6)
            ->get();

        $activities = ActivityLog::query()
            ->latest()
            ->take(8)
            ->get();

        $latestMessages = ContactMessage::query()
            ->where('is_archived', false)
            ->latest()
            ->take(4)
            ->get();

        return view('dashboard.index', compact(
            'profile',
            'stats',
            'latestProjects',
            'topSkills',
            'activities',
            'latestMessages'
        ));
    }
}
