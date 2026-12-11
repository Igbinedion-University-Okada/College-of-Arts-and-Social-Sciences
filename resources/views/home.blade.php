@extends('layouts.app')
@section('title', 'Home')
@section('content')
@php $dean = config('university.dean'); $facs = config('university.faculties'); @endphp
<section class="hero" aria-label="Featured">
    @foreach($slides as $k => $s)
    <div class="sl {{ $k ? '' : 'on' }}" data-img="{{ asset($s['img']) }}">
        <div class="cap"><p class="h">{{ $s['title'] }}</p><p>{{ $s['text'] }}</p><a class="btn" href="{{ route('page', 'admission') }}">{{ $s['cta'] }}</a></div>
    </div>
    @endforeach
    <button class="ar prev" aria-label="Previous slide">&#8249;</button><button class="ar next" aria-label="Next slide">&#8250;</button>
    <div class="dots">@foreach($slides as $k => $s)<button class="dot {{ $k ? '' : 'on' }}" aria-label="Slide {{ $k + 1 }}"></button>@endforeach</div>
</section>

<div class="wrap stats">
    <div><b>{{ collect($facs)->sum(fn($f) => count($f['departments'])) }}</b><span>Departments</span></div>
    <div><b>52+</b><span>Lecturers</span></div>
    <div><b>NUC</b><span>Accredited Programmes</span></div>
    <div><b>1999</b><span>Pioneer College</span></div>
</div>

<section class="sec"><div class="wrap two">
    <div>
        <h2>Welcome from the Dean</h2>
        @foreach($dean['body'] as $para)<p>{{ $para }}</p>@endforeach
        <p><strong>{{ $dean['name'] }}</strong><br>{{ $dean['title'] }}</p>
    </div>
    <aside class="card"><h3>Quick Facts</h3>
        <ul class="links"><li>Founded with the University in 1999</li><li>Arts and Social Sciences</li><li>All programmes NUC accredited</li><li>Postgraduate study from PGD to PhD</li></ul>
        <a class="btn" href="{{ route('page', 'about-us') }}">About the College</a>
    </aside>
</div></section>

<section class="sec alt"><div class="wrap">
    <h2>Our Departments</h2><p class="sub">Find your department and learn more.</p>
    <div class="grid">
    @foreach($facs as $fs => $f)
        <article class="card" id="{{ $fs }}"><h3>{{ $f['name'] }}</h3>
            <ul class="links">@foreach($f['departments'] as $ds => $d)<li><a href="{{ route('department', [$fs, $ds]) }}">{{ $d['name'] }} ({{ $d['degree'] }})</a></li>@endforeach</ul>
        </article>
    @endforeach
    </div>
</div></section>

<section class="sec"><div class="wrap">
    <h2>About the College</h2><p class="sub">A pioneer college of Igbinedion University, Okada.</p>
    <div class="grid">
    @foreach($news as $n)
        <article class="card"><span class="date">{{ $n['date'] }}</span><h3>{{ $n['title'] }}</h3><p>{{ $n['text'] }}</p></article>
    @endforeach
    </div>
</div></section>

<section class="cta"><div class="wrap"><h2>Ready to begin your journey?</h2><a class="btn" href="{{ route('page', 'admission') }}">Apply Now</a></div></section>
@endsection
