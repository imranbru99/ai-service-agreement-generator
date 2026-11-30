@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">FrostAiField centers on AI Service Agreement Generator: workspace, batch queue, presets, exports, analytics, and guided support.</p>
        <div class="grid-3">
            @foreach([
                ['ai-service-agreement-generator-workspace','AI Service Agreement Generator Workspace','https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&w=1200&q=80'],
                ['ai-service-agreement-generator-batch','Batch Queue','https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1200&q=80'],
                ['ai-service-agreement-generator-presets','Presets Library','https://images.unsplash.com/photo-1555949963-aa79dcee981c?auto=format&fit=crop&w=1200&q=80'],
                ['ai-service-agreement-generator-export','Export Center','https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&w=1600&q=80'],
                ['ai-service-agreement-generator-analytics','Usage Analytics','https://images.unsplash.com/photo-1559136555-9303baea8ebd?auto=format&fit=crop&w=1400&q=80'],
                ['ai-service-agreement-generator-support','Guided Support','https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1400&q=80'],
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
