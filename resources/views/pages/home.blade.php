@extends('layouts.app')

@section('title', 'Deskspan Commons')
@section('meta_description', 'Austin coworking with day passes, dedicated desks, and bookable rooms — memberships, room calendar, and invoices on one ERP board.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Deskspan<br>Commons</h1>
        <p>Austin coworking with day passes, dedicated desks, and bookable rooms — memberships, room calendar, and invoices on one ERP board.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Tour a membership</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse coworking services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Deskspan offers day passes, hot desks, dedicated desks, meeting rooms, private offices, and member events across South Lamar and downtown Austin.</p>
        <div class="grid-3">
            @foreach([
                ['day-pass','Day Pass','Same-day access with lounge and Wi-Fi.','https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1600&q=80'],
                ['dedicated-desk','Dedicated Desk','Assigned seat with locker and fob.','https://images.unsplash.com/photo-1524758631624-e2822e304c36?auto=format&fit=crop&w=1600&q=80'],
                ['meeting-room-booking','Meeting Room Booking','Hourly rooms with AV ready.','https://images.unsplash.com/photo-1497366811353-6870744d04b2?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Austin works from Deskspan</h2>
        <p class="lede">A commons that treats desk inventory, room bookings, and member billing as one system — not sticky notes at the front desk.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Desks that stay assigned</h3>
                <p>Dedicated seats and hot desks share a live floor map.</p>
            </div>
            <div class="panel">
                <h3>Rooms without double-book</h3>
                <p>Calendar holds attach to the member invoice.</p>
            </div>
            <div class="panel">
                <h3>ERP-run memberships</h3>
                <p>Day passes, renewals, and lockers live on one board.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Deskspan ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>86</strong> Members active</div>
                    <div class="metric"><strong>$48k</strong> MRR</div>
                    <div class="metric"><strong>14</strong> Tours week</div>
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
