@props(['kicker' => null, 'title', 'lead' => null])
{{-- The top of an inner page: a small line saying where you are, a big title, a short lead, and room for one more thing. --}}
<header {{ $attributes->merge(['class' => 'x-wrap x-ph']) }}>
    @if($kicker)<p class="x-hero__kicker">{{ $kicker }}</p>@endif
    <h1>{{ $title }}</h1>
    @if($lead)<p class="x-ph__lead">{{ $lead }}</p>@endif
    {{ $slot }}
</header>
