@extends('layouts.app')
@section('title', 'Contact')
@section('content')
<section class="page-header">
    <div class="container">
        <h1>Contact Me</h1>
        <p>Let's get in touch</p>
    </div>
</section>

<section class="contact-section">
    <div class="container">
        <div class="contact-grid">
            @foreach($contacts as $contact)
            <div class="contact-card">
                <div class="contact-icon">
                    @if($contact->contact_type == 'WhatsApp') 📱
                    @elseif($contact->contact_type == 'Email') ✉️
                    @elseif($contact->contact_type == 'LinkedIn') 🔗
                    @elseif($contact->contact_type == 'GitHub') 🐙
                    @else 📞
                    @endif
                </div>
                <h3>{{ $contact->contact_type }}</h3>
                <p>{{ $contact->contact_value }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection