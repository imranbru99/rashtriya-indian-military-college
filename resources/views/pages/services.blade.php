@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Rimclane offers Prep School Skills Diagnostic, Officer-Track Coaching, Military History Review Block, Garhi Cantt Lab Studio, Pre-NDA Cadet Cohort, and Commandant Progress Review across Dehradun, Garhi Cantt, Mussoorie Road, Rishikesh & Garhwal Belt.</p>
        <div class="grid-3">
            @foreach([
                ['prep-school-skills-diagnostic','Prep School Skills Diagnostic','https://images.unsplash.com/photo-1523050854053-8deb96d68b7a?auto=format&fit=crop&w=1600&q=80'],
                ['officer-track-coaching','Officer-Track Coaching','https://images.unsplash.com/photo-1561070791-25200d41794b?auto=format&fit=crop&w=1600&q=80'],
                ['military-history-review-block','Military History Review Block','https://images.unsplash.com/photo-1505142468614-3597a6c3163b?auto=format&fit=crop&w=1600&q=80'],
                ['garhi-cantt-lab-studio','Garhi Cantt Lab Studio','https://images.unsplash.com/photo-1559827260-4313c8078892?auto=format&fit=crop&w=1600&q=80'],
                ['pre-nda-cadet-cohort','Pre-NDA Cadet Cohort','https://images.unsplash.com/photo-1540206390-9481c89a1f8f?auto=format&fit=crop&w=1600&q=80'],
                ['commandant-progress-review','Commandant Progress Review','https://images.unsplash.com/photo-1504384308090-c434fd89e95f?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
