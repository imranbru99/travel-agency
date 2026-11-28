@extends('layouts.app')

@section('title', 'Lumenpath Travel')
@section('meta_description', 'Austin travel planning for leisure, corporate, and group trips — itineraries, fare holds, and invoices tracked in one ERP so nothing lives only in a chat thread.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Lumenpath<br>Travel</h1>
        <p>Austin travel planning for leisure, corporate, and group trips — itineraries, fare holds, and invoices tracked in one ERP so nothing lives only in a chat thread.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Plan your next trip</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse travel services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Lumenpath offers leisure itineraries, corporate travel desks, honeymoon planning, group bookings, visa guidance coordination, and trip-change support across Central Texas.</p>
        <div class="grid-3">
            @foreach([
                ['leisure-itinerary','Leisure Itinerary','Day plans with confirmation IDs.','https://images.unsplash.com/photo-1488085061387-422e29b40080?auto=format&fit=crop&w=1600&q=80'],
                ['corporate-travel-desk','Corporate Travel Desk','Policy-aware team bookings.','https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=1600&q=80'],
                ['group-booking','Group Booking','Rosters and payment milestones.','https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Austin books Lumenpath</h2>
        <p class="lede">An agency that treats flights, hotels, and day plans as one trip file — with change notes you can actually find.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Itineraries that stick</h3>
                <p>Day plans, confirmations, and vendor IDs live on one trip record.</p>
            </div>
            <div class="panel">
                <h3>Fare desks with holds</h3>
                <p>We document fare rules and hold windows before you approve.</p>
            </div>
            <div class="panel">
                <h3>ERP-run bookings</h3>
                <p>Deposits, invoices, and appointment consults share one ops board.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Lumenpath ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>38</strong> Open trips</div>
                    <div class="metric"><strong>$186k</strong> Pipeline</div>
                    <div class="metric"><strong>12</strong> Groups live</div>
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
