<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;


/**
 * TaskController
 * Handles all Task-related AJAX actions including:
 * creating a new task, deleting a task, editing task name,
 * loading tasks by project, and reordering
 * tasks based on drag-and-drop to update priority.
 */
class TaskController extends Controller
{

    // creasts tasks and sets the priority for each tasks based on the result returns the response to front end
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

    //deletes the tasks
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

    // updated the tasks, based on the result returns the response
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

    // returns specfic tasks by project is to the AJAX front end
    public function getByProject($project_id){
        $tasks = Task::where('project_id', $project_id)
                    ->orderBy('priority')
                    ->get();
        foreach ($tasks as $task) { 
           $task->formatted_date = $task->created_at->format('M d, h:i A');
        }                

        return response()->json($tasks);
    }

    // This method mainly responsible for reordering tasks for the priority
    public function reorder(Request $request){
        $taskIds = $request->input('task_ids');
        $updated = false;

        foreach($taskIds as $index => $id){
            $task = Task::where('id',$id)->update(['priority' => $index + 1]);
            if($task) {
                $updated = true;
            }
        }

        if($updated){
            return response()->json([
                'status'  => 'success',
                'message' => 'Task priorities updated'
            ]);
        } else {
            return response()->json([
                'status'  => 'error',
                'message' => 'Could not update priorities'
            ], 500);
        }

        return response()->json(['status' => 'success']);
    }

}




