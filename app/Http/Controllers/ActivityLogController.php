<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * متحكم سجل النشاط (ActivityLogController)
 * يعرض عمليات الإنشاء والتعديل والحذف والنشر وتغييرات الإعدادات مع تصفية حسب النوع والبحث.
 */
class ActivityLogController extends Controller
{
    public function index(Request $request): View
    {
        $action = $request->query('action');
        $entity = $request->query('entity');
        $search = trim((string) $request->query('q'));

        $query = ActivityLog::query()->with('user')->latest();

        if ($action) {
            $query->where('action', $action);
        }
        if ($entity) {
            $query->where('entity_type', $entity);
        }
        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('description_ar', 'like', "%{$search}%")
                    ->orWhere('description_en', 'like', "%{$search}%");
            });
        }

        $logs = $query->paginate(25)->withQueryString();
        $actions = ActivityLog::query()->distinct()->pluck('action')->filter()->values();
        $entities = ActivityLog::query()->distinct()->pluck('entity_type')->filter()->values();

        return view('activity.index', compact('logs', 'action', 'entity', 'search', 'actions', 'entities'));
    }
}
