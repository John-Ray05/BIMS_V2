<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use Carbon\CarbonInterval;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;

class ProjectsController extends Controller
{
    public function list()
    {
        $projects = Project::simplePaginate(config('database.pagination_size'));

        return view('projects.list', compact('projects'));
    }

    public function create()
    {
        return view('projects.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'time_start' => 'required',
            'project_start_date' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'time_end' => 'required',
            'project_end_date' => 'required',
        ]);
    
        $project = new Project();
       
        $project->title = $request->input('title');
        $project->description = $request->input('description');
        $project->time_start = $request->input('time_start');
        $project->project_start_date = $request->input('project_start_date');
        $project->image = $request->input('image');
        $project->time_end = $request->input('time_end');
        $project->project_end_date = $request->input('project_end_date');
       

        if ($request->hasFile('image') && $request->file('image') instanceof UploadedFile) {
            $image = time() . '.' . $request->image->getClientOriginalExtension();
            request()->image->move(public_path('projects'), $image);
            $project->image = $image;
        }

        $project->save();
        return redirect()->route('projects.list')->with('success', 'Project created successfully.');
    }

    public function edit($id){
        $project = Project::find($id);
        return view('projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'time_start' => 'required',
            'project_start_date' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'time_end' => 'required',
            'project_end_date' => 'required',
        ]);
       
        $project->title = $request->input('title');
        $project->description = $request->input('description');
        $project->time_start = $request->input('time_start');
        $project->project_start_date = $request->input('project_start_date');
        $project->time_end = $request->input('time_end');
        $project->project_end_date = $request->input('project_end_date');


        if ($request->hasFile('image')) {
            $previousPhoto = $project->image;
            $image = time() . '.' . $request->image->getClientOriginalExtension();
            $request->file('image')->move(public_path('projects'), $image);
            $project->image = $image;

            // delete previous photo
            if ($previousPhoto) {
                $filePath = public_path('projects/' . $previousPhoto);
                if (file_exists($filePath)) {
                    chmod($filePath, 0777); // add write permissions
                    unlink($filePath); // delete the file
                }
            }
        }

        $project->save();
        return redirect()->route('projects.list');
    }
    
    public function view($id){
        $project = Project::find($id);
        return view('projects.view', compact('project'));
    }
}
