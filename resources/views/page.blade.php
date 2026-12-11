@extends('layouts.app')
@section('title', $p['title'])
@section('content')
<div class="ban"><div class="wrap"><h1>{{ $p['title'] }}</h1></div></div>
<div class="wrap sec narrow">
@foreach($p['body'] as $b)
    @if(is_string($b))<p>{{ $b }}</p>
    @elseif(isset($b['h']))<h2>{{ $b['h'] }}</h2>
    @elseif(isset($b['list']))<ul class="bul">@foreach($b['list'] as $li)<li>{{ $li }}</li>@endforeach</ul>
    @endif
@endforeach
</div>
@endsection
