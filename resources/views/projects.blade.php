@extends('layouts.app')
@section('title', 'Projects')
@section('content')
<section class="page-header">
    <div class="container">
        <h1>My Projects</h1>
        <p>Check out my latest work</p>
    </div>
</section>

<section class="projects-section">
    <div class="container">
        @if($ongoingProjects->count() > 0)
        <div class="project-group">
            <h2>Ongoing Projects</h2>
            <div class="projects-grid">
                @foreach($ongoingProjects as $project)
                <div class="project-card">
                    <img src="{{ asset('uploads/' . $project->thumbnail) }}" alt="{{ $project->project_title }}">
                    <div class="project-info">
                        <h3>{{ $project->project_title }}</h3>
                        <p class="project-type">{{ $project->project_type }}</p>
                        <p>{{ Str::limit($project->description, 100) }}</p>
                        <div class="project-tech">
                            @foreach(explode(',', $project->technologies) as $tech)
                                <span>{{ trim($tech) }}</span>
                            @endforeach
                        </div>
                        <a href="{{ route('project.detail', $project->id) }}">Detail →</a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        @if($completedProjects->count() > 0)
        <div class="project-group">
            <h2>Completed Projects</h2>
            <div class="projects-grid">
                @foreach($completedProjects as $project)
                <div class="project-card">
                    <img src="{{ asset('uploads/' . $project->thumbnail) }}" alt="{{ $project->project_title }}">
                    <div class="project-info">
                        <h3>{{ $project->project_title }}</h3>
                        <p class="project-type">{{ $project->project_type }}</p>
                        <p>{{ Str::limit($project->description, 100) }}</p>
                        <div class="project-tech">
                            @foreach(explode(',', $project->technologies) as $tech)
                                <span>{{ trim($tech) }}</span>
                            @endforeach
                        </div>
                        <a href="{{ route('project.detail', $project->id) }}">Detail →</a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</section>
@endsection