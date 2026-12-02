@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Fitspan offers Movement Assessment Diagnostic, Biomechanics & Load Coaching, Exercise Science Literacy Block, Bryant St Training Lab, Fitness Practitioner Cohort, and Head Coach Progress Review across Denver, LoDo, Highlands, Aurora & Front Range.</p>
        <div class="grid-3">
            @foreach([
                ['movement-assessment-diagnostic','Movement Assessment Diagnostic','https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?auto=format&fit=crop&w=1600&q=80'],
                ['biomechanics-load-coaching','Biomechanics & Load Coaching','https://images.unsplash.com/photo-1517836353173-7f0637d9cc45?auto=format&fit=crop&w=1600&q=80'],
                ['exercise-science-literacy-block','Exercise Science Literacy Block','https://images.unsplash.com/photo-1534438327276-14e5300c3a48?auto=format&fit=crop&w=1600&q=80'],
                ['bryant-st-training-lab','Bryant St Training Lab','https://images.unsplash.com/photo-1544367567102-4d4e2b1e2f4c?auto=format&fit=crop&w=1600&q=80'],
                ['fitness-practitioner-cohort','Fitness Practitioner Cohort','https://images.unsplash.com/photo-1518611927375-a57a8a314f42?auto=format&fit=crop&w=1600&q=80'],
                ['head-coach-progress-review','Head Coach Progress Review','https://images.unsplash.com/photo-1549060279-8e3365d07d61?auto=format&fit=crop&w=1600&q=80'],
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
