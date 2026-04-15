@extends('layouts.app')
@section('title', 'About Me')
@section('content')
<section class="page-header">
    <div class="container">
        <h1>About Me</h1>
        <p>Get to know me better</p>
    </div>
</section>

<section class="about-section">
    <div class="container">
        <div class="about-grid">
            <div class="about-card">
                <h3>📝 Description</h3>
                <p>{{ $user->about->description ?? 'No description available.' }}</p>
            </div>
            <div class="about-card">
                <h3>🎯 Professional Vision</h3>
                <p>{{ $user->about->professional_vision ?? 'No vision statement.' }}</p>
            </div>
            <div class="about-card">
                <h3>🚀 Mission</h3>
                <p>{{ nl2br($user->about->mission ?? 'No mission statement.') }}</p>
            </div>
            <div class="about-card">
                <h3>📍 Location</h3>
                <p>{{ $user->about->location ?? 'Not set' }}</p>
            </div>
            <div class="about-card">
                <h3>🎂 Date of Birth</h3>
                <p>{{ $user->about ? date('d F Y', strtotime($user->about->date_of_birth)) : 'Not set' }}</p>
            </div>
        </div>
    </div>
</section>
@endsection