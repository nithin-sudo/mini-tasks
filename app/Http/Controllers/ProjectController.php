<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Task;

/**
 * Project Controller contains the main index function which return all projects to the main blade file
 *and also a store method to create projects in the database based on the result it returns the 
 *response to front end.
 *
*/

class ProjectController extends Controller
{

    //returns all the projects
    public function index()
    {
        $projects = Project::all();
        return view('addproject_task', compact('projects'));
    }

    // created the peoject in database by taking the name from the request
    public function store(Request $request){

        // validates the incoming request
        $request -> validate([
            'name' => 'required|string|max:255'
        ]);
        
        // creates a prpject record in the database
        $project = Project::Create([
            'name' => $request->name
        ]);


        if($project){
            return response()->json([
                'status' => 'success',
                'message' => 'Project Created Successfully',
                'project' => $project
            ]);
        }
        else {
            return response()->json([
                'status' => 'error',
                'message' => 'Project creation failed'
            ], 500);
        }
    }


}
