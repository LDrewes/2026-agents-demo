<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Task;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $selectedCategoryId = $request->integer('category') ?: null;
        $status = $request->string('status')->toString();

        $categories = Category::query()
            ->withCount('tasks')
            ->withCount(['tasks as completed_tasks_count' => function ($query): void {
                $query->where('is_completed', true);
            }])
            ->orderBy('name')
            ->get();

        $tasksQuery = Task::query()
            ->with('category')
            ->when($selectedCategoryId, function ($query) use ($selectedCategoryId): void {
                $query->where('category_id', $selectedCategoryId);
            })
            ->when($status === 'open', function ($query): void {
                $query->where('is_completed', false);
            })
            ->when($status === 'done', function ($query): void {
                $query->where('is_completed', true);
            })
            ->orderBy('is_completed')
            ->orderByRaw('case when due_date is null then 1 else 0 end')
            ->orderBy('due_date')
            ->latest();

        $tasks = $tasksQuery->get();

        $taskStats = Task::query()
            ->selectRaw('count(*) as total')
            ->selectRaw('sum(case when is_completed = 1 then 1 else 0 end) as completed')
            ->selectRaw('sum(case when is_completed = 0 then 1 else 0 end) as open')
            ->first();

        return view('dashboard', [
            'categories' => $categories,
            'tasks' => $tasks,
            'selectedCategoryId' => $selectedCategoryId,
            'status' => in_array($status, ['open', 'done'], true) ? $status : 'all',
            'stats' => [
                'total' => (int) ($taskStats->total ?? 0),
                'completed' => (int) ($taskStats->completed ?? 0),
                'open' => (int) ($taskStats->open ?? 0),
            ],
        ]);
    }
}
