@extends('layouts.app')
@section('title', $project->project_title)
@section('content')
<section class="project-detail">
    <div class="container">
        <a href="{{ route('projects') }}" class="back-btn">← Back to Projects</a>
        
        <div class="detail-header">
            <h1>{{ $project->project_title }}</h1>
            <div class="project-meta">
                <span class="meta">{{ $project->project_type }}</span>
                <span class="meta">{{ $project->role }}</span>
                @if($project->is_ongoing)<span class="meta ongoing">Ongoing</span>@endif
            </div>
        </div>

        <div class="detail-grid">
            <div class="detail-image">
                <img src="{{ asset('uploads/' . $project->thumbnail) }}" alt="{{ $project->project_title }}">
            </div>
            <div class="detail-info">
                <div class="info-block">
                    <h3>Client</h3>
                    <p>{{ $project->client_name }}</p>
                </div>
                <div class="info-block">
                    <h3>Timeline</h3>
                    <p>{{ date('M Y', strtotime($project->start_date)) }} - 
                       {{ $project->is_ongoing ? 'Present' : date('M Y', strtotime($project->end_date)) }}</p>
                </div>
                <div class="info-block">
                    <h3>Technologies</h3>
                    <div class="tech-list">
                        @foreach(explode(',', $project->technologies) as $tech)
                            <span>{{ trim($tech) }}</span>
                        @endforeach
                    </div>
                </div>
                @if($project->project_url || $project->github_url)
                <div class="info-block">
                    <h3>Links</h3>
                    <div class="project-links">
                        @if($project->project_url)
                            <a href="{{ $project->project_url }}" target="_blank" class="btn-demo">Live Demo</a>
                        @endif
                        @if($project->github_url)
                            <a href="{{ $project->github_url }}" target="_blank" class="btn-github">GitHub</a>
                        @endif
                    </div>
                </div>
                @endif
            </div>
        </div>

        <div class="detail-description">
            <h2>Project Description</h2>
            <p>{{ $project->description }}</p>
        </div>

        @if($otherProjects->count() > 0)
        <div class="related-projects">
            <h2>Other Projects</h2>
            <div class="related-grid">
                @foreach($otherProjects as $related)
                <div class="related-card">
                    <img src="{{ asset('uploads/' . $related->thumbnail) }}" alt="{{ $related->project_title }}">
                    <h4>{{ $related->project_title }}</h4>
                    <a href="{{ route('project.detail', $related->id) }}">View Project →</a>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</section>
@endsection