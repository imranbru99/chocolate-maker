@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Tempergrove offers tasting flights, origin bars, custom molds, bonbon boxes, wholesale cartons, and cafe partnerships across Portland.</p>
        <div class="grid-3">
            @foreach([
                ['tasting-flight','Chocolate Tasting Flight','https://images.unsplash.com/photo-1511381939415-e44015466834?auto=format&fit=crop&w=1600&q=80'],
                ['origin-bar-run','Origin Bar Production','https://images.unsplash.com/photo-1606312619070-d48b4cbc43fd?auto=format&fit=crop&w=1600&q=80'],
                ['custom-mold','Custom Mold Order','https://images.unsplash.com/photo-1548907040-4baa42d10919?auto=format&fit=crop&w=1600&q=80'],
                ['bonbon-box','Bonbon Assortment Box','https://images.unsplash.com/photo-1481391319762-47dff72954d9?auto=format&fit=crop&w=1600&q=80'],
                ['wholesale-carton','Wholesale Bar Carton','https://images.unsplash.com/photo-1606313564200-e75d5e30476c?auto=format&fit=crop&w=1600&q=80'],
                ['cafe-partnership','Cafe Partnership Pack','https://images.unsplash.com/photo-1549007994-cb92caebd54b?auto=format&fit=crop&w=1600&q=80'],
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
