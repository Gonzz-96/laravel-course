<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class JobController extends Controller
{
    // list all the resources
    public function index()
    {
        $title = 'Available Jobs';
        $jobs = [
            'Web Developer',
            'Database Admin',
            'Software Engineer',
            'Systems Analyst',
        ];
        return view('jobs.index', compact('title', 'jobs'));
    }

    public function create()
    {

        return view('jobs.create');
    }

    // show single resource
    public function show(string $id)
    {
        return "Showing Jobs $id";
    }

    public function store(Request $request)
    {
        $title = $request->input('title');
        $description = $request->input('description');
        return "Title: $title, description: $description";
    }
}
