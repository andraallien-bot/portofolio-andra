@extends('layouts.app')
@section('title', 'My Skills')
@section('content')
<section class="page-header">
    <div class="container">
        <h1>My Skills</h1>
        <p>Technologies and tools I work with</p>
    </div>
</section>

<section class="skills-section">
    <div class="container">
        @foreach($skillsByCategory as $category => $skills)
        <div class="skill-category">
            <h2>{{ $category }}</h2>
            @foreach($skills as $skill)
            <div class="skill-item">
                <div class="skill-header">
                    <span class="skill-name">{{ $skill->skill_name }}</span>
                    <span class="skill-percent">{{ $skill->proficiency_level }}</span>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: {{ $skill->proficiency_level }};"></div>
                </div>
            </div>
            @endforeach
        </div>
        @endforeach
    </div>
</section>
@endsection