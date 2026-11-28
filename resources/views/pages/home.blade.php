@extends('layouts.app')

@section('title', 'Tempergrove Chocolate')
@section('meta_description', 'Division Street bean-to-bar chocolate with tasting flights, custom molds, and wholesale bars — temper curves, origin lots, and retailer packs tracked from roast to wrap.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Tempergrove<br>Chocolate</h1>
        <p>Division Street bean-to-bar chocolate with tasting flights, custom molds, and wholesale bars — temper curves, origin lots, and retailer packs tracked from roast to wrap.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a tasting</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Explore chocolate lines</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Tempergrove offers tasting flights, origin bars, custom molds, bonbon boxes, wholesale cartons, and cafe partnerships across Portland.</p>
        <div class="grid-3">
            @foreach([
                ['tasting-flight','Tasting Flights','Origin cards with preference notes.','https://images.unsplash.com/photo-1511381939415-e44015466834?auto=format&fit=crop&w=1600&q=80'],
                ['origin-bar-run','Origin Bars','Lot-coded single-origin runs.','https://images.unsplash.com/photo-1606312619070-d48b4cbc43fd?auto=format&fit=crop&w=1600&q=80'],
                ['wholesale-carton','Wholesale Cartons','Retail packs with reorder cadence.','https://images.unsplash.com/photo-1548907040-4baa42d10919?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why Portland chooses Tempergrove</h2>
        <p class="lede">A chocolate maker that treats origin lots and temper logs as product quality — not marketing copy.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Origin lots labeled</h3>
                <p>Every bar batch traces to a bean lot on the production job.</p>
            </div>
            <div class="panel">
                <h3>Tastings with notes</h3>
                <p>Flight cards capture preference so wholesale picks are informed.</p>
            </div>
            <div class="panel">
                <h3>Wholesale that restocks</h3>
                <p>Retail packs include lot codes and reorder cadence.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Tempergrove ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>14</strong> Open runs</div>
                    <div class="metric"><strong>$78k</strong> Pipeline</div>
                    <div class="metric"><strong>22</strong> Mold sets</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
