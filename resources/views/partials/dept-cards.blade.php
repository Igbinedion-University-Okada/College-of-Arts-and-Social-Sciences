{{-- Department cards. Pass $group (faculty slug) to show one faculty, or nothing to show all. --}}
<div class="depts">
@foreach(config('university.faculties') as $fs => $f)
    @continue(isset($group) && $group !== $fs)
    @foreach($f['departments'] as $ds => $d)
    @php $faces = collect($d['staff'] ?? [])->filter(fn ($s) => isset($s[2])); @endphp
    <article class="dept">
        <img class="dept-ph" src="{{ asset('images/photos/' . $d['photo'] . '.webp') }}" alt="" loading="lazy">
        <div class="dept-b">
            <div class="faces">@foreach($faces->take(4) as $s)<img src="{{ asset('images/staff/' . $s[2] . '.webp') }}" width="52" height="52" alt="{{ $s[0] }}" title="{{ $s[0] }}" loading="lazy">@endforeach</div>
            <h3><a href="{{ route('department', [$fs, $ds]) }}">{{ $d['name'] }}</a></h3>
            <p>{{ $d['blurb'] }}</p>
            <p class="deg">{{ $d['degree'] }} programme</p>
        </div>
    </article>
    @endforeach
@endforeach
</div>
