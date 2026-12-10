@extends('layouts.app')
@section('title', $name)
@section('desc', 'Department of ' . $name . ', ' . $f['name'] . ', Igbinedion University, Okada.')
@section('content')
<div class="ban"><div class="wrap"><small>{{ $f['name'] }}</small><h1>Department of {{ $name }}</h1></div></div>
<div class="wrap two sec">
    <div>
        <h2>About the Department</h2>
        <p>The Department of {{ $name }} offers modern, industry-relevant programmes taught by experienced lecturers, with strong emphasis on practical skills, research and ethical leadership.</p>
        <h2>Programmes Offered</h2>
        <ul class="links"><li>Undergraduate degree in {{ $name }}</li><li>Postgraduate programmes (where available)</li></ul>
        <h2>Contact the Department</h2>
        <p>Email: {{ config('university.email') }}<br>Phone: {{ config('university.phone') }}</p>
        <a class="btn" href="{{ route('page', 'admission') }}">Apply Now</a>
    </div>
    <aside class="card"><h3>{{ $f['name'] }}</h3>
        <ul class="links">@foreach($f['departments'] as $ds => $dn)<li><a href="{{ route('department', [$fs, $ds]) }}" class="{{ $ds == $cur ? 'on' : '' }}">{{ $dn }}</a></li>@endforeach</ul>
    </aside>
</div>
@endsection
