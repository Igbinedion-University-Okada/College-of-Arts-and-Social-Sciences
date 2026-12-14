@php $u = config('university'); @endphp
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>@yield('title', 'Home') | {{ $u['name'] }}, {{ $u['university'] }}</title>
<meta name="description" content="@yield('desc', 'College of Arts and Social Sciences, Igbinedion University, Okada, Edo State, Nigeria. Eight NUC-accredited programmes in the Arts and Social Sciences.')">
<meta name="theme-color" content="#0b2f5e">
<meta name="robots" content="index,follow">
<link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32x32.png') }}">
<link rel="apple-touch-icon" href="{{ asset('images/apple-touch-icon.png') }}">
<link rel="preload" href="{{ asset('fonts/source-serif.woff2') }}" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="{{ asset('fonts/source-sans.woff2') }}" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="{{ asset('css/site.css') }}?v={{ filemtime(public_path('css/site.css')) }}">
<script src="{{ asset('js/site.js') }}?v={{ filemtime(public_path('js/site.js')) }}" defer></script>
</head>
<body>
<div class="top"><div class="wrap">
    <span>&#9742; {{ $u['phone'] }}</span><span>&#9993; {{ $u['email'] }}</span>
    <nav class="quick" aria-label="Quick links">@foreach($u['quick'] as $l => $h)<a href="{{ $h }}">{{ $l }}</a>@endforeach</nav>
    <a class="fees" href="{{ route('page', 'admission') }}">Admission</a>
</div></div>

<header class="hd"><div class="wrap bar">
    <a class="brand" href="{{ route('home') }}"><img src="{{ asset('images/logo-header.png') }}" width="195" height="50" alt="Igbinedion University, Okada - Nigeria's premier and leading private university"></a>
    <button class="burger" aria-label="Menu" aria-expanded="false">&#9776;</button>
    <nav class="nav" id="nav" aria-label="Main"><ul>
        <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'on' : '' }}">Home</a></li>
        <li><a href="{{ route('page', 'about-us') }}" class="{{ request()->is('about-us') ? 'on' : '' }}">About Us</a></li>
        <li><a href="{{ route('page', 'admission') }}" class="{{ request()->is('admission') ? 'on' : '' }}">Admission</a></li>
        <li class="has"><a href="{{ route('page', 'academics') }}" class="{{ request()->routeIs('department') || request()->is('academics') ? 'on' : '' }}">Academics</a><button class="sub-t" aria-label="Toggle submenu">&#9662;</button>
            <ul class="dd">
            @foreach($u['faculties'] as $fs => $f)
                <li class="has"><a href="{{ route('home') }}#{{ $fs }}">{{ $f['name'] }}</a><button class="sub-t" aria-label="Toggle submenu">&#9662;</button>
                    <ul class="dd2">@foreach($f['departments'] as $ds => $d)<li><a href="{{ route('department', [$fs, $ds]) }}">{{ $d['name'] }}</a></li>@endforeach</ul>
                </li>
            @endforeach
            </ul>
        </li>
        <li><a href="{{ route('page', 'research') }}" class="{{ request()->is('research') ? 'on' : '' }}">Research and Innovation</a></li>
        <li><a href="{{ route('page', 'library') }}" class="{{ request()->is('library') ? 'on' : '' }}">Library</a></li>
        <li><a href="{{ route('page', 'contact') }}" class="{{ request()->is('contact') ? 'on' : '' }}">Contact</a></li>
    </ul></nav>
</div></header>

<main>@yield('content')</main>

<footer class="ft"><div class="wrap fg">
    <div><img class="crest" src="{{ asset('images/crest.png') }}" width="64" height="64" alt="Igbinedion University crest" loading="lazy"><h2>{{ $u['name'] }}</h2><p>{{ $u['university'] }}<br>{{ $u['address'] }}</p><p><a href="tel:{{ str_replace(' ', '', $u['phone']) }}">{{ $u['phone'] }}</a><a href="mailto:{{ $u['email'] }}">{{ $u['email'] }}</a></p></div>
    <div><h3>Departments</h3>@foreach($u['faculties'] as $fs => $f)@foreach($f['departments'] as $ds => $d)<a href="{{ route('department', [$fs, $ds]) }}">{{ $d['name'] }}</a>@endforeach @endforeach</div>
    <div><h3>College</h3>@foreach($u['pages'] as $k => $pg)<a href="{{ route('page', $k) }}">{{ $pg['title'] }}</a>@endforeach</div>
    <div><h3>University</h3>@foreach($u['quick'] as $l => $h)<a href="{{ $h }}">{{ $l }}</a>@endforeach</div>
</div><p class="copy">&copy; {{ date('Y') }} {{ $u['name'] }}, {{ $u['university'] }}. All rights reserved.</p></footer>
</body>
</html>
