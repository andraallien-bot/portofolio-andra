<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Project;

class PageController extends Controller
{
    protected function getUserData()
    {
        return User::with([
            'about',
            'skills',
            'experiences' => function($q) {
                $q->orderByRaw('is_current DESC')->orderBy('start_date', 'DESC');
            },
            'contacts' => function($q) {
                $q->where('is_public', true);
            },
            'projects' => function($q) {
                $q->orderByRaw('is_ongoing DESC')->orderBy('start_date', 'DESC');
            }
        ])->first();
    }

    public function home()
    {
        $user = $this->getUserData();
        return view('home', compact('user'));
    }

    public function about()
    {
        $user = $this->getUserData();
        return view('about', compact('user'));
    }

    public function skills()
    {
        $user = $this->getUserData();
        $skillsByCategory = $user->skills->groupBy('category');
        return view('skills', compact('user', 'skillsByCategory'));
    }

    public function experience()
    {
        $user = $this->getUserData();
        $currentExperiences = $user->experiences->where('is_current', true);
        $pastExperiences = $user->experiences->where('is_current', false);
        return view('experience', compact('user', 'currentExperiences', 'pastExperiences'));
    }

    public function contact()
    {
        $user = $this->getUserData();
        $contacts = $user->contacts->where('is_public', true);
        return view('contact', compact('user', 'contacts'));
    }

    public function projects()
    {
        $user = $this->getUserData();
        $ongoingProjects = $user->projects->where('is_ongoing', true);
        $completedProjects = $user->projects->where('is_ongoing', false);
        return view('projects', compact('user', 'ongoingProjects', 'completedProjects'));
    }

    public function projectDetail($id)
    {
        $user = $this->getUserData();
        $project = Project::with('user')->findOrFail($id);
        $otherProjects = Project::where('user_id', $user->id)
            ->where('id', '!=', $id)
            ->limit(2)
            ->get();
        return view('project-detail', compact('user', 'project', 'otherProjects'));
    }
}