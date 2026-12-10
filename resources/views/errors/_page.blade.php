@php
    $c = $exception->getStatusCode();
    $m = [403 => 'Access denied.', 404 => 'The page you are looking for was not found.', 405 => 'This request is not allowed.',
          419 => 'Your session expired. Please try again.', 429 => 'Too many requests. Please wait a moment.'][$c]
        ?? ($c >= 500 ? 'Something went wrong on our side. Please try again later.' : 'This request could not be completed.');
@endphp
<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex"><title>Error {{ $c }} | Igbinedion University</title>
<link rel="icon" href="{{ asset('favicon.ico') }}"><link rel="stylesheet" href="{{ asset('css/site.css') }}"></head>
<body><div class="err"><div>
<img src="{{ asset('images/crest.png') }}" alt="Igbinedion University crest"><h1>{{ $c }}</h1><p>{{ $m }}</p>
<a class="btn" href="{{ url('/') }}">Back to Home</a></div></div></body></html>
