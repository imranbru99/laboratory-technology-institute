@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Labtechforge offers Lab Technique Diagnostic, Specimen Math & QC Coaching, Clinical Lab Standards Block, Euclid Avenue Specimen Lab, Medical Lab Tech Cohort, and Lab Director Progress Review across Cleveland, University Circle, Midtown, Lakewood & Greater Cleveland.</p>
        <div class="grid-3">
            @foreach([
                ['lab-technique-diagnostic','Lab Technique Diagnostic','https://images.unsplash.com/photo-1532187863523-d79a4271a08b?auto=format&fit=crop&w=1600&q=80'],
                ['specimen-math-qc-coaching','Specimen Math & QC Coaching','https://images.unsplash.com/photo-1582719508461-9050b1311a3a?auto=format&fit=crop&w=1600&q=80'],
                ['clinical-lab-standards-block','Clinical Lab Standards Block','https://images.unsplash.com/photo-1576091160399-112ba8d25d1f?auto=format&fit=crop&w=1600&q=80'],
                ['euclid-avenue-specimen-lab','Euclid Avenue Specimen Lab','https://images.unsplash.com/photo-1555949963-aa79daea5317?auto=format&fit=crop&w=1600&q=80'],
                ['medical-lab-tech-cohort','Medical Lab Tech Cohort','https://images.unsplash.com/photo-1526374965328-7f61d4dc18e9?auto=format&fit=crop&w=1600&q=80'],
                ['lab-director-progress-review','Lab Director Progress Review','https://images.unsplash.com/photo-1504639723305-98a08f7e3a9f?auto=format&fit=crop&w=1600&q=80'],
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
