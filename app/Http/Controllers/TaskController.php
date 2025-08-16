<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;

class TaskController extends Controller
{
    public function store(Request $request){
        $request->validate([
            'name' => 'required|string|max:255',
            'project_id' => 'required|exists:projects,id',
        ]);

        $maxPriority = Task::where('project_id', $request->project_id)->max('priority');
        $priority = $maxPriority ? $maxPriority + 1 : 1;

        $task = Task::Create([
            'project_id' => $request->project_id,
            'name'       => $request->name,
            'priority'   => $priority
        ]);

        if($task){
            return response()->json([
                'status' => 'success',
                'message' => 'Task Created Successfully',
                'task' => $task
            ]);
        }
        else {
            return response()->json([
                'status' => 'error',
                'message' => 'Task creation failed'
            ], 500);
        }

    }


    public function delete(Task $task)
    {
        if ($task->delete()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Task deleted successfully'
            ]);
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to delete task'
            ], 500);
        }
    }

    public function update(Request $request, Task $task){
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $task->name = $request->name;

        if($task->save()){
            return response()->json([
                'status'  => 'success',
                'message' => 'Task updated successfully'
            ]);
        }
        else{
            return response()->json([
                'status'  => 'error',
                'message' => 'Task update failed'
            ], 500);
        }
    }

    public function getByProject($project_id){
        $tasks = Task::where('project_id', $project_id)
                    ->orderBy('priority')
                    ->get();
        foreach ($tasks as $task) { 
           $task->formatted_date = $task->created_at->format('M d, h:i A');
        }                

        return response()->json($tasks);
    }
}




