@extends('layouts.app')
@section('title', $p['title'])
@section('content')
<div class="ban"><div class="wrap"><h1>{{ $p['title'] }}</h1></div></div>
<div class="wrap sec narrow">@foreach($p['body'] as $para)<p>{{ $para }}</p>@endforeach</div>
@endsection
