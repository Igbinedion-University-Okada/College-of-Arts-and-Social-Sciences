@extends('layouts.app')
@section('title', $d['name'])
@section('desc', 'Department of ' . $d['name'] . ', College of Arts and Social Sciences, Igbinedion University, Okada.')
@section('content')
<div class="ban"><div class="wrap"><small>{{ config('university.name') }} &middot; {{ $f['name'] }}</small><h1>Department of {{ $d['name'] }}</h1></div></div>
<div class="wrap two sec">
    <div>
        <h2>About the Department</h2>
        @foreach($d['about'] ?? [] as $para)<p>{{ $para }}</p>@endforeach
        @isset($d['hod'])<p><strong>Head of Department:</strong> {{ $d['hod'] }}</p>@endisset
        @isset($d['vision'])<h2>Vision</h2><p>{{ $d['vision'] }}</p>@endisset
        @isset($d['mission'])<h2>Mission</h2><p>{{ $d['mission'] }}</p>@endisset
        @isset($d['objectives'])<h2>Aims and Objectives</h2><ul class="bul">@foreach($d['objectives'] as $o)<li>{{ $o }}</li>@endforeach</ul>@endisset
        <h2>Programmes Offered</h2>
        <ul class="bul">@foreach($d['programmes'] ?? [$d['degree'] . ' ' . $d['name']] as $pr)<li>{{ $pr }}</li>@endforeach</ul>
        @isset($d['admission'])<h2>Admission Requirements</h2><ul class="bul">@foreach($d['admission'] as $a)<li>{{ $a }}</li>@endforeach</ul>@endisset
        @isset($d['staff'])<h2>Academic Staff</h2><ul class="staff">@foreach($d['staff'] as [$sn, $sd])<li><strong>{{ $sn }}</strong><span>{{ $sd }}</span></li>@endforeach</ul>@endisset
        <h2>Contact the Department</h2>
        <p>Email: {{ config('university.email') }}<br>Phone: {{ config('university.phone') }}</p>
        <a class="btn" href="{{ route('page', 'admission') }}">Apply Now</a>
    </div>
    <aside class="card"><h3>{{ $f['name'] }}</h3>
        <ul class="links">@foreach($f['departments'] as $ds => $dd)<li><a href="{{ route('department', [$fs, $ds]) }}" class="{{ $ds == $cur ? 'on' : '' }}">{{ $dd['name'] }}</a></li>@endforeach</ul>
    </aside>
</div>
@endsection
