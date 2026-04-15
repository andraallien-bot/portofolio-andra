@extends('layouts.app')

@section('title', 'Home')

@section('content')
<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="hero-grid">
            <div class="hero-text">
                <h1>HELLO, I'M <span class="highlight">{{ strtoupper($user->name) }}</span></h1>
                <p class="hero-bio">{{ $user->short_bio }}</p>
                <div class="hero-buttons">
                    <a href="{{ route('projects') }}" class="btn btn-primary">View Projects</a>
                    <a href="{{ route('contact') }}" class="btn btn-outline">Contact Me</a>
                </div>
            </div>
            <div class="hero-image">
                <img src="{{ asset('uploads/' . $user->photo_profile) }}" alt="{{ $user->name }}">
            </div>
        </div>
    </div>
</section>

<!-- Statistics -->
<section class="stats">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number">{{ $user->projects->count() }}</div>
                <div class="stat-label">Projects</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">{{ $user->skills->count() }}</div>
                <div class="stat-label">Skills</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">{{ $user->experiences->count() }}</div>
                <div class="stat-label">Experience</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">15+</div>
                <div class="stat-label">Clients</div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Projects -->
<section class="featured">
    <div class="container">
        <div class="section-header">
            <h2>Featured Projects</h2>
            <p>Some of my best work</p>
        </div>
        <div class="projects-grid">
            @foreach($user->projects as $project)
            <div class="project-card">
                <img src="{{ asset('uploads/' . $project->thumbnail) }}" alt="{{ $project->project_title }}">
                <div class="project-info">
                    <h3>{{ $project->project_title }}</h3>
                    <p>{{ Str::limit($project->description, 100) }}</p>
                    <a href="{{ route('project.detail', $project->id) }}">Read More →</a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection