@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Counselwell offers Counseling Readiness Diagnostic, Assessment Scoring Coaching, Therapeutic Literacy Block, Wacker Dr Skills Lab, Counseling Trainee Cohort, and Clinical Director Progress Review across Chicago, Loop, River North, Hyde Park & Greater Chicagoland.</p>
        <div class="grid-3">
            @foreach([
                ['counseling-readiness-diagnostic','Counseling Readiness Diagnostic','https://images.unsplash.com/photo-1573497013231-00c7dfda49ee?auto=format&fit=crop&w=1600&q=80'],
                ['assessment-scoring-coaching','Assessment Scoring Coaching','https://images.unsplash.com/photo-1559027615-cd071f6e638c?auto=format&fit=crop&w=1600&q=80'],
                ['therapeutic-literacy-block','Therapeutic Literacy Block','https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=1600&q=80'],
                ['wacker-dr-skills-lab','Wacker Dr Skills Lab','https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=1600&q=80'],
                ['counseling-trainee-cohort','Counseling Trainee Cohort','https://images.unsplash.com/photo-1503676151724-2577492512d9?auto=format&fit=crop&w=1600&q=80'],
                ['clinical-director-progress-review','Clinical Director Progress Review','https://images.unsplash.com/photo-1542744173-05336fcc7ed4?auto=format&fit=crop&w=1600&q=80'],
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
