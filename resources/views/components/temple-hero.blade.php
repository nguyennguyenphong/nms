@props([
    'heroes' => [],
    'menuId' => null,
])

@php
    $resolvedHeroes = !empty($heroes)
        ? $heroes
        : app(\App\Modules\User\Application\Services\Hero\TempleHeroDisplayService::class)->getActiveHeroes($menuId);
@endphp

@if (!empty($resolvedHeroes))
<style>
    .th-hero-section { position: relative; width: 100%; overflow: hidden; }
    .th-hero-banner { position: relative; min-height: 360px; display: flex; align-items: center; justify-content: center; padding: 3rem 1.5rem; text-align: center; background-size: cover; background-position: center; }
    .th-hero-overlay { position: absolute; inset: 0; background: #000; pointer-events: none; }
    .th-hero-content { position: relative; z-index: 2; max-width: 820px; margin: 0 auto; }
    .th-hero-title { font-size: clamp(1.75rem, 3.5vw, 3rem); font-weight: 700; margin: 0 0 0.75rem; line-height: 1.2; }
    .th-hero-desc { font-size: 1.0625rem; opacity: 0.92; margin: 0 0 1.25rem; line-height: 1.6; }
    .th-hero-cta { display: inline-block; padding: 0.65rem 1.5rem; border-radius: 9999px; font-weight: 600; text-decoration: none; border: 1px solid currentColor; transition: opacity 0.2s; }
    .th-hero-cta:hover { opacity: 0.85; }
    .th-marquee-wrap { overflow: hidden; white-space: nowrap; padding: 1rem 0; }
    .th-marquee-track { display: inline-flex; align-items: center; gap: 2rem; animation: th-marquee linear infinite; }
    .th-marquee-wrap:hover .th-marquee-track { animation-play-state: paused; }
    .th-marquee-card { display: inline-flex; align-items: center; gap: 0.85rem; padding: 0.5rem 1rem; border-radius: 0.75rem; background: rgba(255,255,255,0.08); text-decoration: none; color: inherit; }
    .th-marquee-img { height: 56px; width: 84px; object-fit: cover; border-radius: 0.5rem; flex-shrink: 0; }
    .th-carousel { position: relative; min-height: 380px; }
    .th-carousel-slide { display: none; min-height: 380px; align-items: center; justify-content: center; padding: 3rem 1.5rem; text-align: center; background-size: cover; background-position: center; position: relative; }
    .th-carousel-slide.is-active { display: flex; }
    .th-carousel-dots { position: absolute; bottom: 1rem; left: 50%; transform: translateX(-50%); display: flex; gap: 0.5rem; z-index: 3; }
    .th-carousel-dot { width: 10px; height: 10px; border-radius: 9999px; border: 0; cursor: pointer; opacity: 0.45; background: #fff; }
    .th-carousel-dot.is-active { opacity: 1; transform: scale(1.15); }
    @keyframes th-marquee { 0% { transform: translateX(0); } 100% { transform: translateX(-50%); } }
</style>

@foreach ($resolvedHeroes as $hero)
    @php
        $mode = $hero['hero_mode'] ?? 'image_text';
        $bgColor = $hero['background_color'] ?? '#7c2d12';
        $textColor = $hero['text_color'] ?? '#ffffff';
        $bgImage = $hero['background_image'] ?? null;
        $overlayOpacity = max(0, min(95, (int) ($hero['overlay_opacity'] ?? 40))) / 100;
        $items = $hero['items'] ?? [];
        $speed = max(5, (int) ($hero['marquee_speed'] ?? 30));
    @endphp

    <section class="th-hero-section" data-hero-mode="{{ $mode }}" style="background-color: {{ $bgColor }}; color: {{ $textColor }};">
        @if (in_array($mode, ['marquee_text', 'marquee_image', 'marquee_mixed'], true))
            @php
                $loopItems = !empty($items) ? $items : [['title' => $hero['title'], 'subtitle' => $hero['description'], 'image' => $bgImage, 'link' => $hero['cta_link']]];
            @endphp
            <div class="th-marquee-wrap">
                <div class="th-marquee-track" style="animation-duration: {{ $speed }}s;">
                    @for ($dup = 0; $dup < 2; $dup++)
                        @foreach ($loopItems as $mItem)
                            @php
                                $mTitle = $mItem['title'] ?? $hero['title'];
                                $mImg = $mItem['image'] ?? null;
                                $mLink = $mItem['link'] ?? null;
                            @endphp
                            <{{ $mLink ? 'a' : 'div' }} @if($mLink) href="{{ $mLink }}" @endif class="th-marquee-card">
                                @if ($mode !== 'marquee_text' && !empty($mImg))
                                    <img src="{{ $mImg }}" alt="{{ $mTitle }}" class="th-marquee-img" loading="lazy" />
                                @endif
                                @if ($mode !== 'marquee_image' && !empty($mTitle))
                                    <span style="font-weight: 600;">{{ $mTitle }}</span>
                                @endif
                            </{{ $mLink ? 'a' : 'div' }}>
                        @endforeach
                    @endfor
                </div>
            </div>
        @elseif ($mode === 'carousel')
            @php
                $slides = !empty($items) ? $items : [['title' => $hero['title'], 'subtitle' => $hero['description'], 'image' => $bgImage, 'link' => $hero['cta_link']]];
                $carouselId = 'th-carousel-' . $hero['id'];
            @endphp
            <div class="th-carousel" id="{{ $carouselId }}" data-interval="{{ $hero['autoplay_interval'] ?? 5000 }}">
                @foreach ($slides as $idx => $slide)
                    @php
                        $sImg = $slide['image'] ?? $bgImage;
                    @endphp
                    <div class="th-carousel-slide {{ $idx === 0 ? 'is-active' : '' }}" style="@if(!empty($sImg)) background-image: url('{{ $sImg }}'); @endif background-color: {{ $bgColor }};">
                        @if (!empty($sImg))
                            <div class="th-hero-overlay" style="opacity: {{ $overlayOpacity }};"></div>
                        @endif
                        <div class="th-hero-content">
                            <h2 class="th-hero-title">{{ $slide['title'] ?? $hero['title'] }}</h2>
                            @if (!empty($slide['subtitle'] ?? $hero['description']))
                                <p class="th-hero-desc">{{ $slide['subtitle'] ?? $hero['description'] }}</p>
                            @endif
                            @if (!empty($slide['link'] ?? $hero['cta_link']))
                                <a href="{{ $slide['link'] ?? $hero['cta_link'] }}" class="th-hero-cta">
                                    {{ $hero['cta_text'] ?: 'Xem chi tiết' }}
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
                @if (count($slides) > 1)
                    <div class="th-carousel-dots">
                        @foreach ($slides as $idx => $slide)
                            <button type="button" class="th-carousel-dot {{ $idx === 0 ? 'is-active' : '' }}" data-slide="{{ $idx }}" aria-label="Slide {{ $idx + 1 }}"></button>
                        @endforeach
                    </div>
                @endif
            </div>
        @else
            <div class="th-hero-banner" style="@if($mode === 'image_text' && !empty($bgImage)) background-image: url('{{ $bgImage }}'); @endif">
                @if ($mode === 'image_text' && !empty($bgImage))
                    <div class="th-hero-overlay" style="opacity: {{ $overlayOpacity }};"></div>
                @endif
                <div class="th-hero-content">
                    <h1 class="th-hero-title">{{ $hero['title'] }}</h1>
                    @if (!empty($hero['description']))
                        <p class="th-hero-desc">{{ $hero['description'] }}</p>
                    @endif
                    @if (!empty($hero['cta_text']) && !empty($hero['cta_link']))
                        <a href="{{ $hero['cta_link'] }}" class="th-hero-cta">{{ $hero['cta_text'] }}</a>
                    @endif
                </div>
            </div>
        @endif
    </section>
@endforeach

<script>
    document.querySelectorAll('.th-carousel').forEach(function (carousel) {
        var slides = carousel.querySelectorAll('.th-carousel-slide');
        var dots = carousel.querySelectorAll('.th-carousel-dot');
        if (slides.length <= 1) return;
        var current = 0;
        var show = function (idx) {
            slides[current].classList.remove('is-active');
            if (dots[current]) dots[current].classList.remove('is-active');
            current = idx % slides.length;
            slides[current].classList.add('is-active');
            if (dots[current]) dots[current].classList.add('is-active');
        };
        dots.forEach(function (dot, idx) {
            dot.addEventListener('click', function () { show(idx); });
        });
        var interval = parseInt(carousel.getAttribute('data-interval') || '5000', 10);
        setInterval(function () { show(current + 1); }, Math.max(1500, interval));
    });
</script>
@endif
