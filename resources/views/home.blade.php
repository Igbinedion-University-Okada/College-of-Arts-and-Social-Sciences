@extends('layouts.app')
@section('title', 'Home')
@section('content')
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
    <div><b>{{ count(config('university.faculties')) }}</b><span>Colleges and Faculties</span></div>
    <div><b>{{ collect(config('university.faculties'))->sum(fn($f) => count($f['departments'])) }}</b><span>Departments</span></div>
    <div><b>Accredited</b><span>Programmes</span></div>
    <div><b>Okada</b><span>Edo State, Nigeria</span></div>
</div>

<section class="sec"><div class="wrap">
    <h2>Colleges, Faculties and Departments</h2><p class="sub">Find your department and learn more.</p>
    <div class="grid">
    @foreach(config('university.faculties') as $fs => $f)
        <article class="card" id="{{ $fs }}"><h3>{{ $f['name'] }}</h3>
            <ul class="links">@foreach($f['departments'] as $ds => $dn)<li><a href="{{ route('department', [$fs, $ds]) }}">{{ $dn }}</a></li>@endforeach</ul>
        </article>
    @endforeach
    </div>
</div></section>

<section class="sec alt"><div class="wrap">
    <h2>News and Announcements</h2><p class="sub">Latest from around the university.</p>
    <div class="grid">
    @foreach($news as $n)
        <article class="card"><span class="date">{{ $n['date'] }}</span><h3>{{ $n['title'] }}</h3><p>{{ $n['text'] }}</p></article>
    @endforeach
    </div>
</div></section>

<section class="cta"><div class="wrap"><h2>Ready to begin your journey?</h2><a class="btn" href="{{ route('page', 'admission') }}">Apply Now</a></div></section>
@endsection
