@extends('layouts.app')
@section('title', 'Experience')
@section('content')
<section class="page-header">
    <div class="container">
        <h1>Work Experience</h1>
        <p>My professional journey</p>
    </div>
</section>

<section class="experience-section">
    <div class="container">
        @if($currentExperiences->count() > 0)
        <div class="exp-group">
            <h2>Current Position</h2>
            @foreach($currentExperiences as $exp)
            <div class="exp-card current">
                <h3>{{ $exp->position_title }}</h3>
                <h4>{{ $exp->organization_name }}</h4>
                <p class="exp-date">{{ date('M Y', strtotime($exp->start_date)) }} - Present</p>
                <p>{{ $exp->description }}</p>
                <span class="badge">Current</span>
            </div>
            @endforeach
        </div>
        @endif

        @if($pastExperiences->count() > 0)
        <div class="exp-group">
            <h2>Previous Experience</h2>
            @foreach($pastExperiences as $exp)
            <div class="exp-card">
                <h3>{{ $exp->position_title }}</h3>
                <h4>{{ $exp->organization_name }}</h4>
                <p class="exp-date">{{ date('M Y', strtotime($exp->start_date)) }} - {{ date('M Y', strtotime($exp->end_date)) }}</p>
                <p>{{ $exp->description }}</p>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</section>
@endsection