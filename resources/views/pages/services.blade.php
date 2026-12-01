@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Calcuttaspans offers College Street Skills Diagnostic, Heritage Methods Coaching, Archive Review Block, Hooghly Lab Studio, Graduate Bengal Cohort, and Dean Progress Review across Kolkata, Howrah, Salt Lake, Dum Dum & Greater Kolkata.</p>
        <div class="grid-3">
            @foreach([
                ['college-street-skills-diagnostic','College Street Skills Diagnostic','https://images.unsplash.com/photo-1517245350407-2c927d2f1304?auto=format&fit=crop&w=1600&q=80'],
                ['heritage-methods-coaching','Heritage Methods Coaching','https://images.unsplash.com/photo-1523050854053-8deb96d68b7a?auto=format&fit=crop&w=1600&q=80'],
                ['archive-review-block','Archive Review Block','https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80'],
                ['hooghly-lab-studio','Hooghly Lab Studio','https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=1600&q=80'],
                ['graduate-bengal-cohort','Graduate Bengal Cohort','https://images.unsplash.com/photo-1576086213048-3a9e9bd8d881?auto=format&fit=crop&w=1600&q=80'],
                ['dean-progress-review','Dean Progress Review','https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=80'],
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
