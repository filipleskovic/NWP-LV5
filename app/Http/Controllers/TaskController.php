<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    // STUDENT: vidi sve taskove
    public function index()
    {
        $tasks = Task::with('professor')->get();
        $user = Auth::user();

        // dodaj info koliko je prijavljenih taskova
        $appliedTaskIds = $user->tasksAsStudent()->pluck('task_id')->toArray();

        return view('tasks.index', compact('tasks', 'appliedTaskIds'));
    }

    public function apply(Task $task)
{
    $student = Auth::user();

    // Provjeri ima li već odobren task
    $approvedTask = $student->tasksAsStudent()->wherePivot('approved', 1)->first();
    if ($approvedTask) {
        return back()->with('error', 'You already have an approved task and cannot apply for others.');
    }

    if ($student->tasksAsStudent()->count() >= 5) {
        return back()->with('error', 'You can apply to a maximum of 5 tasks.');
    }

    if ($student->tasksAsStudent()->where('task_id', $task->id)->exists()) {
        return back()->with('error', 'Already applied to this task.');
    }

    $maxPriority = $student->tasksAsStudent()->max('priority') ?? 0;
    $priority = min($maxPriority + 1, 5);

    $task->students()->attach($student->id, [
        'priority' => $priority,
        'approved' => 0
    ]);

    return back()->with('success', 'Applied successfully.');
}



    public function professorIndex()
    {
        $user = Auth::user();
        if($user->role !== 'Professor') abort(403);

        $tasks = $user->tasksAsProfessor()->with(['students' => function($query) {
            $query->wherePivot('priority', 1);
        }])->get();

        return view('professor.tasks', compact('tasks'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'title_en' => 'nullable|string',
            'description' => 'required|string',
            'study_type' => 'required|in:stručni,preddiplomski,diplomski',
        ]);

        $task = Task::create([
            'title' => $request->title,
            'title_en' => $request->title_en,
            'description' => $request->description,
            'study_type' => $request->study_type,
            'professor_id' => Auth::id(),
        ]);

        return back()->with('success', 'Task kreiran.');
    }

  public function approve(Request $request, Task $task)
{
    $request->validate([
        'student_id' => 'required|exists:users,id',
    ]);

    $studentId = $request->student_id;

    \DB::transaction(function () use ($task, $studentId) {

        // 1️⃣ Odobri odabranog studenta
        $task->students()->updateExistingPivot($studentId, ['approved' => 1]);

        // 2️⃣ Pomakni prioritete ostalim taskovima tog studenta
        $student = $task->students()->where('users.id', $studentId)->first();

        $otherTasks = $student->tasksAsStudent()
            ->wherePivot('approved', 0)
            ->wherePivot('priority', '>', 1)
            ->orderByPivot('priority')
            ->get();

        foreach ($otherTasks as $t) {
            $newPriority = $t->pivot->priority - 1;
            $student->tasksAsStudent()->updateExistingPivot($t->id, ['priority' => $newPriority]);
        }
    });

    return back()->with('success', 'Student approved successfully.');
}


}
