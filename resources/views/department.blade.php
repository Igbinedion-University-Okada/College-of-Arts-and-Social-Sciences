@extends('layouts.app')
@section('title', $d['name'])
@section('desc', 'Department of ' . $d['name'] . ', College of Arts and Social Sciences, Igbinedion University, Okada.')
@section('content')
@include('partials.banner', ['photo' => $d['photo'], 'crumb' => config('university.name') . ' · ' . $f['name'], 'title' => 'Department of ' . $d['name'], 'lead' => $d['blurb']])
<div class="wrap two sec">
    <div class="prose">
        <h2>About the Department</h2>
        @foreach($d['about'] ?? [] as $para)<p class="{{ $loop->first ? 'lead' : '' }}">{{ $para }}</p>@endforeach
        @if(isset($d['vision']) || isset($d['mission']))
        <div class="cards">
            @isset($d['vision'])<div class="card"><h3>Vision</h3><p>{{ $d['vision'] }}</p></div>@endisset
            @isset($d['mission'])<div class="card"><h3>Mission</h3><p>{{ $d['mission'] }}</p></div>@endisset
        </div>
        @endif
        @isset($d['areas'])<h2>What You Will Study</h2><ul class="tags">@foreach($d['areas'] as $a)<li>{{ $a }}</li>@endforeach</ul>@endisset
        @isset($d['objectives'])<h2>Aims and Objectives</h2><ul class="bul">@foreach($d['objectives'] as $o)<li>{{ $o }}</li>@endforeach</ul>@endisset
        @isset($d['admission'])<h2>Admission Requirements</h2><ul class="bul">@foreach($d['admission'] as $a)<li>{{ $a }}</li>@endforeach</ul>@endisset
        @isset($d['careers'])<h2>Where Graduates Work</h2><ul class="cols">@foreach($d['careers'] as $c)<li>{{ $c }}</li>@endforeach</ul>@endisset
    </div>
    <aside class="side">
        <div class="card"><h3>Programmes</h3><ul class="rows">@foreach($d['programmes'] ?? [$d['degree'] . ' ' . $d['name']] as $pr)<li>{{ $pr }}</li>@endforeach</ul><a class="btn" href="{{ route('page', 'admission') }}">Apply now</a></div>
        <div class="card"><h3>Contact</h3>
            @isset($d['hod'])<p><strong>{{ $d['hod'] }}</strong><br>Head of Department</p>@endisset
            <p><a href="mailto:{{ config('university.email') }}">{{ config('university.email') }}</a><br><a href="tel:{{ str_replace(' ', '', config('university.phone')) }}">{{ config('university.phone') }}</a></p></div>
        <div class="card"><h3>More in {{ $f['name'] }}</h3><ul class="links">@foreach($f['departments'] as $ds => $dd)<li><a href="{{ route('department', [$fs, $ds]) }}" class="{{ $ds == $cur ? 'on' : '' }}">{{ $dd['name'] }}</a></li>@endforeach</ul></div>
    </aside>
</div>
@isset($d['staff'])
<section class="sec alt"><div class="wrap">
    <div class="head"><h2>Academic Staff</h2></div>
    <div class="people">
    @foreach($d['staff'] as $s)
        <article class="person">
            @isset($s[2])<img src="{{ asset('images/staff/' . $s[2] . '.webp') }}" width="360" height="360" alt="{{ $s[0] }}" loading="lazy">
            @else<div class="noimg" aria-hidden="true">{{ collect(explode(' ', preg_replace('/^(Prof|Dr)\.\s+/', '', $s[0])))->map(fn ($w) => $w[0])->only([0])->implode('') }}{{ substr(strrchr($s[0], ' '), 1, 1) }}</div>@endisset
            <h3>{{ $s[0] }}</h3><p>{{ $s[1] }}</p>
        </article>
    @endforeach
    </div>
</div></section>
@endisset
@include('partials.cta')
@endsection
