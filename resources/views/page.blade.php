@extends('layouts.app')
@section('title', $p['title'])
@section('content')
@include('partials.banner', ['photo' => $p['photo'], 'title' => $p['title'], 'lead' => $p['lead']])
<div class="wrap sec prose page">
@foreach($p['body'] as $b)
    @if(is_string($b))<p>{{ $b }}</p>
    @elseif(isset($b['h']))<h2>{{ $b['h'] }}</h2>
    @elseif(isset($b['list']))<ul class="bul">@foreach($b['list'] as $li)<li>{{ $li }}</li>@endforeach</ul>
    @elseif(isset($b['tags']))<ul class="tags">@foreach($b['tags'] as $t)<li>{{ $t }}</li>@endforeach</ul>
    @elseif(isset($b['cards']))<div class="cards">@foreach($b['cards'] as $c)<div class="card"><h3>{{ $c['t'] }}</h3><p>@isset($c['url'])<a href="{{ $c['url'] }}">{{ $c['d'] }}</a>@else{{ $c['d'] }}@endisset</p></div>@endforeach</div>
    @elseif(isset($b['steps']))<ol class="steps">@foreach($b['steps'] as $c)<li><h3>{{ $c['t'] }}</h3><p>{{ $c['d'] }}</p></li>@endforeach</ol>
    @elseif(isset($b['table']))<div class="tbl" tabindex="0" role="region" aria-label="Programmes table"><table><thead><tr>@foreach($b['table']['head'] as $h)<th scope="col">{{ $h }}</th>@endforeach</tr></thead><tbody>@foreach($b['table']['rows'] as $r)<tr>@foreach($r as $c)@if($loop->first)<th scope="row">{{ $c }}</th>@else<td>{{ $c }}</td>@endif @endforeach</tr>@endforeach</tbody></table></div>
    @elseif(isset($b['links']))<p>@foreach($b['links'] as $l => $h)<a class="btn" href="{{ $h }}">{{ $l }}</a>@endforeach</p>
    @elseif(isset($b['credits']))<ul class="rows credits">@foreach($b['credits'] as $c)<li><strong>{{ $c['dept'] }}</strong><br><a href="{{ $c['url'] }}">{{ $c['title'] }}</a> by {{ $c['by'] }}, <a href="{{ $c['licence_url'] }}">{{ $c['licence'] }}</a></li>@endforeach</ul>
    @elseif(isset($b['departments']))@include('partials.dept-cards')
    @endif
@endforeach
</div>
@include('partials.cta')
@endsection
