<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;

class TaskController extends Controller
{
    public function store(StoreTaskRequest $request): RedirectResponse
    {
        Task::query()->create($request->validated());

        return redirect()
            ->route('dashboard', array_filter([
                'category' => $request->integer('category_id') ?: null,
                'status' => $request->string('return_status')->toString() ?: null,
            ]))
            ->with('status', 'Taak toegevoegd.');
    }

    public function update(UpdateTaskRequest $request, Task $task): RedirectResponse
    {
        $task->update($request->validated());

        return redirect()
            ->route('dashboard', array_filter([
                'category' => $request->integer('return_category') ?: null,
                'status' => $request->string('return_status')->toString() ?: null,
            ]))
            ->with('status', $task->is_completed ? 'Taak afgerond.' : 'Taak heropend.');
    }

    public function destroy(Task $task): RedirectResponse
    {
        $task->delete();

        return redirect()
            ->route('dashboard')
            ->with('status', 'Taak verwijderd.');
    }
}
