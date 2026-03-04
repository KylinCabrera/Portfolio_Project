<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index()
{
    // Retrieve all data from the database using Eloquent
    $projects = \App\Models\Project::all();
    $skills = \App\Models\Skill::all();
    $profile = \App\Models\Profile::first();
    $education = \App\Models\Education::all();

    // Pass all variables to the view
    return view('welcome', compact('projects', 'skills', 'profile', 'education'));
}
}