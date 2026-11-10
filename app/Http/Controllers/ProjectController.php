<?php

namespace App\Http\Controllers;

use App\Models\Project;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::whereBetween('id', [1, 10])
            ->paginate(5);

        return view('page.project', compact('projects'));
    }

    public function show($id)
    {
        $project = Project::findOrFail($id);

        return view('page.project-detail', compact('project'));
    }
}

