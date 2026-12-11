@extends('layouts.app')
@section('title', 'Home')
@section('content')
@php $dean = config('university.dean'); $facs = config('university.faculties'); $ph = fn ($n) => asset("images/photos/$n.webp"); @endphp
<section class="hero" aria-label="Featured">
    @foreach($slides as $k => $s)
    <div class="sl {{ $k ? '' : 'on' }}" data-img="{{ asset($s['img']) }}">
        <div class="cap wrap"><p class="h">{{ $s['title'] }}</p><p>{{ $s['text'] }}</p><a class="btn" href="{{ route('page', $k === 0 ? 'academics' : 'admission') }}">{{ $s['cta'] }}</a></div>
    </div>
    @endforeach
    <button class="ar prev" aria-label="Previous slide">&#8249;</button><button class="ar next" aria-label="Next slide">&#8250;</button>
    <div class="dots">@foreach($slides as $k => $s)<button class="dot {{ $k ? '' : 'on' }}" aria-label="Slide {{ $k + 1 }}"></button>@endforeach</div>
</section>

<div class="wrap"><div class="stats">
    <div><b>{{ collect($facs)->sum(fn($f) => count($f['departments'])) }}</b><span>Departments</span></div>
    <div><b>52+</b><span>Lecturers</span></div>
    <div><b>NUC</b><span>Accredited programmes</span></div>
    <div><b>1999</b><span>Year founded</span></div>
</div></div>

<section class="sec"><div class="wrap dean">
    <figure><img src="{{ $ph('dean') }}" width="587" height="869" alt="{{ $dean['name'] }} in academic dress"><figcaption><strong>{{ $dean['name'] }}</strong>{{ $dean['title'] }}</figcaption></figure>
    <div>
        <h1>Welcome from the Dean</h1>
        @foreach($dean['body'] as $para)<p class="{{ $loop->first ? 'lead' : '' }}">{{ $para }}</p>@endforeach
        <a class="more" href="{{ route('page', 'about-us') }}">Read about the College</a>
    </div>
</div></section>

<section class="sec alt"><div class="wrap">
    <div class="head"><h2>Find your department</h2><p>Meet the people who teach each course, and see what you will study.</p></div>
    @foreach($facs as $fs => $f)
    <h3 class="fac" id="{{ $fs }}">{{ $f['name'] }}</h3>
    @include('partials.dept-cards', ['group' => $fs])
    @endforeach
</div></section>

<section class="sec"><div class="wrap split">
    <div class="pics"><img src="{{ $ph('students') }}" alt="Students seated in the University auditorium" loading="lazy"><img src="{{ $ph('oath') }}" alt="Graduating students in caps and gowns" loading="lazy"></div>
    <div>
        <h2>Study that goes beyond the lecture room</h2>
        <dl class="feat">@foreach(config('university.features') as $x)<div><dt>{{ $x['t'] }}</dt><dd>{{ $x['d'] }}</dd></div>@endforeach</dl>
    </div>
</div></section>

<section class="sec alt"><div class="wrap">
    <div class="head"><h2>University news</h2><p>Full stories open on the University website.</p></div>
    <div class="news">
    @foreach($news as $n)
        <article class="story"><img src="{{ $ph($n['photo']) }}" alt="" loading="lazy"><div><time>{{ $n['date'] }}</time><h3><a href="{{ $n['url'] }}">{{ $n['title'] }}</a></h3><p>{{ $n['text'] }}</p></div></article>
    @endforeach
    </div>
</div></section>

<section class="sec"><div class="wrap">
    <div class="head"><h2>Life at Okada</h2></div>
    <div class="gal">@foreach(config('university.gallery') as $g)<img src="{{ $ph($g['photo']) }}" alt="{{ $g['alt'] }}" loading="lazy">@endforeach</div>
</div></section>

@include('partials.cta')
@endsection
