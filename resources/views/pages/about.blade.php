@php
    $colors = ['var(--accent)', 'var(--accent-2)', 'var(--accent-3)', 'var(--emerald)', 'var(--aqua)'];

    // Pillar icons: line drawings in the accent colour.
    $pillarIcon = [
        'vision' => '<path d="M3 24s7.5-12 21-12 21 12 21 12-7.5 12-21 12S3 24 3 24Z"/><circle cx="24" cy="24" r="6.5"/>',
        'mission' => '<circle cx="24" cy="24" r="19"/><circle cx="24" cy="24" r="11"/><circle cx="24" cy="24" r="3.5" fill="currentColor"/>',
        'privacy' => '<path d="M24 4 8 10v12c0 10 7 18 16 22 9-4 16-12 16-22V10L24 4Z"/><rect x="17" y="21" width="14" height="11" rx="2"/><path d="M20 21v-3a4 4 0 0 1 8 0v3"/>',
        'process' => '<circle cx="9" cy="38" r="4"/><circle cx="39" cy="10" r="4"/><path d="M13 38h14a7 7 0 0 0 0-14H21a7 7 0 0 1 0-14h14"/>',
    ];

    // Each person gets a small moving picture of what they do, instead of a photo.
    $glyph = [
        // project manager: a plan whose tasks tick off one by one, up to the finish flag
        'pm' => '<rect x="14" y="10" width="44" height="58" rx="7" class="g-soft"/><rect x="28" y="6" width="16" height="9" rx="3" class="g-fill"/>'
            .collect([0, 1, 2])->map(fn ($i) => '<rect x="22" y="'.(25 + $i * 14).'" width="8" height="8" rx="2" class="g-line"/><path d="M23.5 '.(29 + $i * 14).'l2 2 3.5-4" class="g-tick g-tick'.$i.'"/><rect x="34" y="'.(27 + $i * 14).'" width="'.[18, 14, 16][$i].'" height="4" rx="2" class="g-fill" opacity=".55"/>')->join('')
            .'<path d="M62 44v24" class="g-line"/><path d="M62 45h12l-4 5 4 5H62" class="g-flag"/>',
        // operations + analysis: a week planner with a magnifier reading the numbers
        'ops' => '<rect x="8" y="12" width="52" height="46" rx="7" class="g-soft"/><rect x="8" y="12" width="52" height="11" rx="5" class="g-fill"/>'
            .collect(range(0, 11))->map(fn ($i) => '<rect x="'.(14 + ($i % 4) * 11.5).'" y="'.(28 + intdiv($i, 4) * 9).'" width="8" height="6" rx="1.5" class="g-cell'.(in_array($i, [2, 5, 11]) ? ' g-hot' : '').'"/>')->join('')
            .'<g class="g-scan"><circle cx="58" cy="54" r="11" class="g-glass"/><path d="M66 62l8 8" class="g-line"/><rect x="53" y="55" width="3" height="5" class="g-fill"/><rect x="57.5" y="51" width="3" height="9" class="g-fill"/><rect x="62" y="53" width="3" height="7" class="g-fill"/></g>',
        // dashboard design: the pieces of a dashboard dropping into their places
        'design' => '<rect x="8" y="10" width="64" height="54" rx="7" class="g-soft"/>'
            .'<rect x="14" y="16" width="52" height="7" rx="3" class="g-fill g-drop g-d0"/>'
            .'<rect x="14" y="27" width="16" height="12" rx="3" class="g-fill g-drop g-d1" opacity=".8"/><rect x="32" y="27" width="16" height="12" rx="3" class="g-fill g-drop g-d2" opacity=".6"/><rect x="50" y="27" width="16" height="12" rx="3" class="g-fill g-drop g-d3" opacity=".4"/>'
            .'<path d="M14 57l9-8 7 4 9-10 8 6 9-9 10 5" class="g-line g-draw"/>',
        // analysis: a trend line drawing itself, with the insight marked
        'analysis' => '<path d="M10 66h60M10 66V12" class="g-line" opacity=".45"/>'
            .collect([[16, 18], [27, 28], [38, 22], [49, 36], [60, 30]])->map(fn ($b) => '<rect x="'.$b[0].'" y="'.(66 - $b[1]).'" width="7" height="'.$b[1].'" rx="2" class="g-fill g-grow" opacity=".35"/>')->join('')
            .'<path d="M14 52l12-10 11 6 12-16 12 4 9-14" class="g-line g-draw"/><circle cx="70" cy="22" r="4.5" class="g-dot"/>',
        // data cleaning: messy rows sliding into line, then a sparkle
        'clean' => collect(range(0, 4))->map(fn ($i) => '<g class="g-row g-row'.$i.'"><rect x="10" y="'.(12 + $i * 12).'" width="14" height="7" rx="2" class="g-fill"/><rect x="27" y="'.(12 + $i * 12).'" width="'.[30, 22, 34, 26, 30][$i].'" height="7" rx="2" class="g-fill" opacity=".45"/></g>')->join('')
            .'<path d="M66 8l2.2 5.4L73.6 15.6 68.2 17.8 66 23.2 63.8 17.8 58.4 15.6 63.8 13.4z" class="g-spark"/>',
        // presentation design: a slide on its stand, the title bar and the bars building up
        'slides' => '<rect x="8" y="8" width="64" height="44" rx="5" class="g-soft"/><path d="M40 52v12M30 70l10-6 10 6" class="g-line"/>'
            .'<rect x="14" y="14" width="26" height="5" rx="2" class="g-fill g-drop g-d0"/><rect x="14" y="22" width="18" height="3" rx="1.5" class="g-fill g-drop g-d1" opacity=".5"/>'
            .collect([[44, 10], [52, 18], [60, 26]])->map(fn ($b) => '<rect x="'.$b[0].'" y="'.(46 - $b[1]).'" width="6" height="'.$b[1].'" rx="1.5" class="g-fill g-grow"/>')->join('')
            .'<circle cx="24" cy="38" r="7" class="g-line"/><path d="M24 31v7h7" class="g-line g-draw"/>',
        // web design: a browser window whose layout blocks drop into place
        'web' => '<rect x="6" y="10" width="68" height="56" rx="7" class="g-soft"/><path d="M6 21h68" class="g-line"/>'
            .'<circle cx="13" cy="15.5" r="1.8" class="g-fill"/><circle cx="19" cy="15.5" r="1.8" class="g-fill" opacity=".6"/><circle cx="25" cy="15.5" r="1.8" class="g-fill" opacity=".35"/>'
            .'<rect x="12" y="27" width="56" height="12" rx="3" class="g-fill g-drop g-d0" opacity=".85"/>'
            .'<rect x="12" y="43" width="26" height="17" rx="3" class="g-fill g-drop g-d1" opacity=".55"/><rect x="42" y="43" width="26" height="7" rx="2" class="g-fill g-drop g-d2" opacity=".4"/><rect x="42" y="53" width="18" height="7" rx="2" class="g-fill g-drop g-d3" opacity=".3"/>',
    ];

    // Who sits where in the org chart
    $team = collect(__('site.team'));
    $lead = $team->firstWhere('level', 'lead');
    $ops = $team->firstWhere('level', 'ops');
    $groupColor = ['data' => 'var(--accent-3)', 'slides' => 'var(--aqua)', 'web' => 'var(--emerald)'];
    $groups = collect(__('site.team_groups'))->map(fn ($label, $key) => ['key' => $key, 'label' => $label, 'people' => $team->where('group', $key)->values()])->filter(fn ($g) => $g['people']->count())->values();

    // Real dashboards from our own sample work, for the pictures on this page
    $shots = collect(\App\Support\ProjectCards::all())->filter(fn ($p) => collect($p['types'])->pluck('slug')->contains('dashbord-power-bi'))->take(5)->values();
@endphp
<x-layouts.e360 :seo="$seo" page="about" :company-settings="$companySettings">

    <section class="x-wrap x-ab-hero">
        <div class="x-ab-hero__copy">
            <p class="x-hero__kicker">{{ __('site.nav.about') }}</p>
            <h1>{{ __('site.about.title') }}</h1>
            <p>{{ __('site.about.lead') }}</p>
            <dl class="x-ab-facts">
                @foreach(__('site.about.facts') as [$n, $l])
                    <div><dd>{{ $n }}</dd><dt>{{ $l }}</dt></div>
                @endforeach
            </dl>
        </div>
        {{-- a small stack of our own dashboards, fanned out --}}
        <div class="x-ab-hero__stack" aria-hidden="true">
            @foreach($shots->take(4) as $i => $s)
                <figure class="x-ab-shot x-ab-shot--{{ $i }}"><img src="{{ $s['img'] }}" alt="" loading="{{ $i < 2 ? 'eager' : 'lazy' }}"></figure>
            @endforeach
        </div>
    </section>

    {{-- The story in three short parts, read across like a line of time (no picture here, by request) --}}
    <section class="x-section x-ab-story-wrap" aria-labelledby="story-title">
        <div class="x-wrap">
            <header class="x-head"><h2 id="story-title">{{ __('site.about.story_title') }}</h2></header>
            <ol class="x-tale">
                @foreach(__('site.about.story') as $i => $b)
                    <li class="x-tale__part">
                        <span class="x-tale__mark" aria-hidden="true"></span>
                        <h3>{{ $b['t'] }}</h3>
                        <p>{{ $b['d'] }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    <section class="x-section" aria-labelledby="values-title">
        <div class="x-wrap">
            <header class="x-head"><h2 id="values-title">{{ __('site.about.values_title') }}</h2></header>
            <div class="x-pillars">
                @foreach(__('site.about.pillars') as $i => $p)
                    <article class="x-pillar" style="--c: {{ $colors[$i % count($colors)] }}">
                        <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--c)" aria-hidden="true">{!! $pillarIcon[$p['key']] ?? '' !!}</svg>
                        <h3>{{ $p['title'] }}</h3>
                        <p>{{ $p['text'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- The team as an org chart standing on a tilted plane: it rises flat as it scrolls in, the lines draw, then each person appears --}}
    @php
        $node = fn ($m, $c, $i, $size = '') => '<article class="x-org__node'.($size ? ' x-org__node--'.$size : '').'" style="--c: '.$c.'; --i: '.$i.'">'
            .'<div class="x-crew__pic"><svg viewBox="0 0 80 80" aria-hidden="true">'.($glyph[$m['glyph']] ?? '').'</svg></div>'
            .'<div class="x-org__who"><h3 lang="en" dir="ltr">'.e($m['name']).'</h3><p>'.e($m['role']).'</p></div></article>';
        $n = 0;
    @endphp
    <section class="x-section" aria-labelledby="team-title">
        <div class="x-wrap">
            <header class="x-head">
                <h2 id="team-title">{{ __('site.about.team_title') }}</h2>
                <p>{{ __('site.about.team_lead') }}</p>
            </header>
            <div class="x-org" data-org>
                <div class="x-org__plane">
                    <div class="x-org__top">
                        @if($lead){!! $node($lead, 'var(--accent)', $n++, 'lead') !!}@endif
                        @if($ops)<span class="x-org__v" aria-hidden="true"></span>{!! $node($ops, 'var(--accent-2)', $n++, 'ops') !!}@endif
                    </div>
                    <span class="x-org__v x-org__v--down" aria-hidden="true"></span>
                    <ul class="x-org__teams">
                        @foreach($groups as $g)
                            <li class="x-org__team" style="--c: {{ $groupColor[$g['key']] ?? 'var(--accent)' }}; --w: {{ $g['people']->count() }}">
                                <p class="x-org__label">{{ $g['label'] }}</p>
                                <div class="x-org__members">
                                    @foreach($g['people'] as $m){!! $node($m, $groupColor[$g['key']] ?? 'var(--accent)', $n++) !!}@endforeach
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="x-section" aria-labelledby="steps-title">
        <div class="x-wrap">
            <header class="x-head"><h2 id="steps-title">{{ __('site.about.steps_title') }}</h2></header>
            <ol class="x-steps">
                @foreach(__('site.about.steps') as $s)
                    <li class="x-step"><i aria-hidden="true"></i><h3>{{ $s['t'] }}</h3><p>{{ $s['d'] }}</p></li>
                @endforeach
            </ol>
        </div>
    </section>

    <section class="x-section x-cta">
        <div class="x-wrap x-cta__box">
            <svg class="x-cta__ring" viewBox="0 0 200 200" aria-hidden="true">
                <circle cx="100" cy="100" r="80" pathLength="100" class="a"/>
                <circle cx="100" cy="100" r="80" pathLength="100" class="b"/>
                <circle cx="100" cy="100" r="80" pathLength="100" class="c"/>
            </svg>
            <div>
                <h2>{{ __('site.cta.title') }}</h2>
                <p>{{ __('site.cta.lead') }}</p>
            </div>
            <div class="x-cta__actions">
                <a class="x-btn x-btn--solid x-btn--lg" href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $companySettings->whatsapp_number ?? '966553970641') }}?text={{ urlencode(__('site.cta.wa_text')) }}" target="_blank" rel="noopener"><x-e360.icon name="whatsapp" /> {{ __('site.cta.whatsapp') }}</a>
                <a class="x-btn x-btn--ghost x-btn--lg" href="{{ route('request-design.create') }}">{{ __('site.cta.form') }}</a>
            </div>
        </div>
    </section>
</x-layouts.e360>
