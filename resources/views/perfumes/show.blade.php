@extends('layouts.app')

@section('title', $perfume->name . ' - ScentPedia')

@php
    $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');

    // Bintang: ★ kuning untuk terisi, ★ abu untuk kosong.
    $stars = function ($value) {
        $filled = max(0, min(5, (int) round($value)));
        return '<span class="sp-stars" aria-hidden="true">' . str_repeat('★', $filled)
             . '<i>' . str_repeat('★', 5 - $filled) . '</i></span>';
    };

    $avg    = $perfume->reviews_avg_rating;     // null jika belum ada ulasan
    $count  = $perfume->reviews_count;
    $avgFmt = $avg ? number_format($avg, 1, ',', '.') : null;

    // Piramida aroma
    $tiers = [
        'top'    => ['label' => 'Puncak', 'hint' => 'Kesan pertama, 15–30 menit', 'points' => '150,10 196.7,90 103.3,90',            'ty' => 68],
        'middle' => ['label' => 'Tengah', 'hint' => 'Inti aroma, 2–4 jam',        'points' => '103.3,90 196.7,90 243.3,170 56.7,170', 'ty' => 134],
        'base'   => ['label' => 'Dasar',  'hint' => 'Jejak yang bertahan',        'points' => '56.7,170 243.3,170 290,250 10,250',   'ty' => 215],
    ];

    $parseNotes = fn ($val) => is_array($val)
        ? $val
        : array_values(array_filter(array_map('trim', explode(',', (string) $val))));

    $pyramid = is_array($perfume->pyramid) ? $perfume->pyramid : [
        'top'    => $parseNotes($perfume->top_notes ?? ''),
        'middle' => $parseNotes($perfume->middle_notes ?? ''),
        'base'   => $parseNotes($perfume->base_notes ?? ''),
    ];

    // Varian harga
    $variants   = $perfume->variants;
    $maxPrice   = max($variants->max('price_max'), 1);
    $lowest     = $variants->min('price_min');
    $priceDate  = $variants->max('price_updated_at');

    // Resolusi path gambar produk parfum
    $rawImg = $perfume->image ?? $perfume->image_url ?? $perfume->gambar ?? null;
    $img = (is_string($rawImg) && trim($rawImg) !== '' && trim($rawImg) !== '-') ? trim($rawImg) : null;
    $perfumeImgSrc = null;

    if ($img) {
        $cleanPath = ltrim(str_replace('\\', '/', $img), '/');
        $basename = basename($cleanPath);
        $storageRelative = preg_replace('#^storage/#', '', $cleanPath);

        if (str_starts_with($cleanPath, 'http://') || str_starts_with($cleanPath, 'https://') || str_starts_with($cleanPath, 'data:')) {
            $perfumeImgSrc = $cleanPath;
        } elseif (file_exists(public_path($cleanPath))) {
            $perfumeImgSrc = asset($cleanPath);
        } elseif (file_exists(public_path('storage/uploads/perfumes/' . $basename))) {
            $perfumeImgSrc = asset('storage/uploads/perfumes/' . $basename);
        } elseif (file_exists(public_path('uploads/perfumes/' . $basename))) {
            $perfumeImgSrc = asset('uploads/perfumes/' . $basename);
        } elseif (file_exists(storage_path('app/public/' . $storageRelative))) {
            $perfumeImgSrc = asset('storage/' . $storageRelative);
        }
    }
@endphp

@section('content')
<style>
    .sp-detail {
        --sp-yellow: #FFC107;
        --sp-surface: #1b1b1b;
        --sp-line: #2d2d2d;
        --sp-text: #ececec;
        --sp-muted: #8f8f8f;
        --sp-top: #FFE59A;
        --sp-middle: #FFC107;
        --sp-base: #8A5A00;
        max-width: 960px; margin: 0 auto; padding: 32px 16px 64px; color: var(--sp-text);
    }
    .sp-detail * { box-sizing: border-box; }
    .sp-detail a:focus-visible, .sp-detail button:focus-visible { outline: 2px solid var(--sp-yellow); outline-offset: 3px; }
    .sp-back { display: inline-block; margin-bottom: 20px; color: var(--sp-muted); text-decoration: none; font-size: 14px; }
    .sp-back:hover { color: var(--sp-yellow); }
    .sp-flash { margin: 0 0 20px; padding: 10px 14px; border-radius: 4px; background: #2a2410; border: 1px solid #5c4a0a; color: var(--sp-yellow); font-size: 14px; }

    /* Hero */
    .sp-hero { display: grid; grid-template-columns: 260px 1fr; gap: 32px; align-items: center; margin-bottom: 28px; }
    .sp-bottle {
        width: 100%;
        min-height: 260px;
        max-height: 340px;
        padding: 14px;
        background: #ffffff;
        border: 1px solid var(--sp-line);
        border-radius: 8px;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .sp-bottle.is-fallback {
        aspect-ratio: 4 / 5;
        max-height: 320px;
        background: var(--sp-surface);
    }
    .sp-bottle img {
        display: block;
        max-width: 100%;
        max-height: 290px;
        width: auto;
        height: auto;
        object-fit: contain;
    }
    .sp-bottle span { font-size: 88px; font-weight: 700; color: var(--sp-line); line-height: 1; }
    .sp-brand { margin: 0 0 4px; color: var(--sp-yellow); font-weight: 600; }
    .sp-detail h1 { margin: 0 0 10px; font-size: clamp(30px, 5vw, 44px); line-height: 1.1; font-weight: 700; color: #fff; }
    .sp-hero-rating { display: flex; align-items: center; gap: 8px; margin-bottom: 12px; font-size: 14px; color: var(--sp-muted); }
    .sp-lead { margin: 0 0 20px; max-width: 56ch; color: var(--sp-muted); }

    /* Tombol wishlist */
    .sp-wish { display: inline-flex; align-items: center; gap: 8px; padding: 8px 16px; border-radius: 4px; border: 1px solid var(--sp-yellow);
               background: transparent; color: var(--sp-yellow); font: inherit; font-size: 14px; font-weight: 600; text-decoration: none; cursor: pointer; }
    .sp-wish:hover { background: rgba(255,193,7,.1); }
    .sp-wish.is-on { background: var(--sp-yellow); color: #111; }
    .sp-wish svg { width: 18px; height: 18px; }

    /* Kartu: sama seperti kartu Login (header kuning, badan gelap) */
    .sp-card { margin-top: 24px; background: var(--sp-surface); border: 1px solid var(--sp-line); border-radius: 4px; overflow: hidden; }
    .sp-card-head { margin: 0; padding: 10px 16px; background: var(--sp-yellow); color: #111; font-size: 16px; font-weight: 700; }
    .sp-card-body { padding: 20px 16px; }

    .sp-facts { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 0 32px; margin: 0; }
    .sp-facts div { padding: 10px 0; border-bottom: 1px solid var(--sp-line); }
    .sp-facts dt { font-size: 13px; color: var(--sp-muted); }
    .sp-facts dd { margin: 2px 0 0; font-weight: 600; }

    /* Piramida */
    .sp-pyr { display: grid; grid-template-columns: minmax(200px, 300px) 1fr; gap: 36px; align-items: center; }
    .sp-pyr svg { width: 100%; height: auto; display: block; }
    .sp-pyr polygon { stroke: var(--sp-surface); stroke-width: 5; stroke-linejoin: round; transition: opacity .2s; }
    .sp-pyr text { font-size: 13px; font-weight: 600; font-family: inherit; text-anchor: middle; pointer-events: none; }
    .sp-tier { padding: 10px 0 10px 16px; border-left: 4px solid var(--c); transition: opacity .2s; }
    .sp-tier + .sp-tier { margin-top: 12px; }
    .sp-tier h3 { margin: 0; font-size: 15px; font-weight: 700; color: #fff; }
    .sp-tier small { margin-left: 8px; font-weight: 400; color: var(--sp-muted); }
    .sp-tier p { margin: 4px 0 0; }
    .sp-tier .sp-empty { color: var(--sp-muted); font-style: italic; }
    .sp-dim { opacity: .3; }

    /* Harga per varian */
    .sp-from { margin: 0 0 16px; color: var(--sp-muted); }
    .sp-from strong { color: var(--sp-yellow); font-size: 24px; }
    .sp-variant { display: grid; grid-template-columns: 110px 1fr 190px; gap: 16px; align-items: center; padding: 12px 0; border-bottom: 1px solid var(--sp-line); }
    .sp-variant:last-of-type { border-bottom: 0; }
    .sp-variant-name { font-weight: 600; }
    .sp-variant-name small { display: block; font-weight: 400; color: var(--sp-muted); font-size: 12px; }
    .sp-bar { position: relative; height: 8px; border-radius: 99px; background: var(--sp-line); }
    .sp-bar i { position: absolute; top: 0; bottom: 0; border-radius: 99px; background: var(--sp-yellow); }
    .sp-variant-price { text-align: right; font-weight: 600; }
    .sp-variant-price small { display: block; font-weight: 400; color: var(--sp-muted); font-size: 12px; }
    .sp-note { margin: 16px 0 0; color: var(--sp-muted); font-size: 13px; }

    /* Rating & ulasan */
    .sp-stars { color: var(--sp-yellow); letter-spacing: 1px; white-space: nowrap; }
    .sp-stars i { font-style: normal; color: var(--sp-line); }
    .sp-rating { display: grid; grid-template-columns: 160px 1fr; gap: 32px; align-items: center; padding-bottom: 20px; margin-bottom: 4px; border-bottom: 1px solid var(--sp-line); }
    .sp-rating-num { font-size: 52px; font-weight: 700; line-height: 1; color: #fff; }
    .sp-rating-sub { margin-top: 6px; font-size: 13px; color: var(--sp-muted); }
    .sp-dist { display: grid; gap: 6px; }
    .sp-dist-row { display: grid; grid-template-columns: 24px 1fr 32px; gap: 10px; align-items: center; font-size: 13px; color: var(--sp-muted); }
    .sp-dist-row .sp-bar { height: 6px; }
    .sp-dist-row span:last-child { text-align: right; }
    .sp-review { padding: 16px 0; border-bottom: 1px solid var(--sp-line); }
    .sp-review:last-of-type { border-bottom: 0; }
    .sp-review-head { display: flex; flex-wrap: wrap; align-items: center; gap: 4px 12px; margin-bottom: 6px; }
    .sp-review-head strong { color: #fff; }
    .sp-review-head time { margin-left: auto; font-size: 12px; color: var(--sp-muted); }
    .sp-review p { margin: 0; color: var(--sp-text); }
    .sp-pager { display: flex; justify-content: space-between; margin-top: 12px; font-size: 14px; }
    .sp-pager a { color: var(--sp-yellow); text-decoration: none; }
    .sp-pager a:hover { text-decoration: underline; }
    .sp-muted { color: var(--sp-muted); margin: 0; }

    /* Form & Moderasi Ulasan User */
    .sp-review-form { padding: 18px; margin-bottom: 20px; background: #141414; border: 1px solid var(--sp-line); border-radius: 6px; }
    .sp-review-form h3 { margin: 0 0 12px; font-size: 16px; font-weight: 700; color: var(--sp-yellow); }
    .sp-star-input { display: inline-flex; flex-direction: row-reverse; gap: 4px; margin-bottom: 12px; }
    .sp-star-input input { display: none; }
    .sp-star-input label { font-size: 28px; color: #3f3f46; cursor: pointer; line-height: 1; transition: color .15s; }
    .sp-star-input input:checked ~ label,
    .sp-star-input label:hover,
    .sp-star-input label:hover ~ label { color: var(--sp-yellow); }
    .sp-textarea { width: 100%; padding: 10px 12px; border-radius: 4px; border: 1px solid var(--sp-line); background: var(--sp-surface); color: var(--sp-text); font: inherit; resize: vertical; }
    .sp-textarea:focus { outline: none; border-color: var(--sp-yellow); }
    .sp-btn-yellow { padding: 8px 18px; border: 0; border-radius: 4px; background: var(--sp-yellow); color: #111; font: inherit; font-size: 14px; font-weight: 700; cursor: pointer; }
    .sp-btn-yellow:hover { filter: brightness(1.05); }
    .sp-btn-danger { padding: 8px 14px; border: 1px solid #dc3545; border-radius: 4px; background: transparent; color: #f87171; font: inherit; font-size: 13px; font-weight: 600; cursor: pointer; }
    .sp-btn-danger:hover { background: rgba(220, 53, 69, .15); }
    .sp-mod-alert { padding: 10px 12px; margin-bottom: 12px; border-radius: 4px; background: rgba(220, 53, 69, .12); border: 1px solid rgba(220, 53, 69, .4); color: #fca5a5; font-size: 13px; }
    .sp-guest-box { padding: 14px 16px; margin-bottom: 20px; border-radius: 4px; background: #141414; border: 1px dashed var(--sp-line); color: var(--sp-muted); font-size: 14px; }
    .sp-guest-box a { color: var(--sp-yellow); font-weight: 600; text-decoration: none; }
    .sp-guest-box a:hover { text-decoration: underline; }

    @media (max-width: 720px) {
        .sp-hero, .sp-pyr, .sp-rating { grid-template-columns: 1fr; gap: 24px; }
        .sp-bottle { max-width: 240px; }
        .sp-bottle.is-fallback { max-width: 200px; }
        .sp-pyr svg { max-width: 300px; }
        .sp-variant { grid-template-columns: 1fr auto; }
        .sp-variant .sp-bar { grid-column: 1 / -1; order: 3; }
    }
</style>

<div class="sp-detail">
    <a class="sp-back" href="{{ url()->previous() }}">← Kembali</a>

    @if (session('status'))
        <p class="sp-flash" role="status">{{ session('status') }}</p>
    @endif

    {{-- Hero: profil singkat, rating, tombol wishlist --}}
    <header class="sp-hero">
        <div class="sp-bottle {{ $perfumeImgSrc ? '' : 'is-fallback' }}" id="sp-bottle-box">
            @if ($perfumeImgSrc)
                <img src="{{ $perfumeImgSrc }}"
                     alt="Botol {{ $perfume->name }}"
                     onerror="this.remove(); var box = document.getElementById('sp-bottle-box'); box.classList.add('is-fallback'); var fb = document.getElementById('sp-bottle-fallback'); if (fb) fb.style.display = 'inline';">
                <span id="sp-bottle-fallback" style="display: none;">{{ mb_substr($perfume->name, 0, 1) }}</span>
            @else
                <span>{{ mb_substr($perfume->name, 0, 1) }}</span>
            @endif
        </div>
        <div>
            <p class="sp-brand">{{ $perfume->brand_name ?? $perfume->brand->name ?? '' }}</p>
            <h1>{{ $perfume->name }}</h1>

            <div class="sp-hero-rating">
                @if ($avgFmt)
                    {!! $stars($avg) !!} <strong style="color:#fff">{{ $avgFmt }}</strong> <span>({{ $count }} ulasan)</span>
                @else
                    <span>Belum ada ulasan</span>
                @endif
            </div>

            @if ($perfume->description)
                <p class="sp-lead">{{ $perfume->description }}</p>
            @endif

            @auth
                @if ($isWishlisted)
                    <form method="POST" action="{{ route('wishlist.destroy', $perfume) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="sp-wish is-on" aria-pressed="true">
                            <svg viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                            Ada di Wishlist
                        </button>
                    </form>
                @else
                    <form method="POST" action="{{ route('wishlist.store', $perfume) }}">
                        @csrf
                        <button type="submit" class="sp-wish" aria-pressed="false">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                            Tambah ke Wishlist
                        </button>
                    </form>
                @endif
            @endauth
        </div>
    </header>

    {{-- Informasi --}}
    <section class="sp-card" aria-labelledby="sp-info">
        <h2 class="sp-card-head" id="sp-info">Informasi Parfum</h2>
        <div class="sp-card-body">
            <dl class="sp-facts">
                @foreach ([
                    'Cocok untuk' => $perfume->occasion,
                    'Konsentrasi' => $perfume->concentration,
                    'Untuk'       => $perfume->gender ? ucfirst($perfume->gender) : null,
                    'Tahun rilis' => $perfume->launch_year,
                    'Perfumer'    => $perfume->perfumer,
                    'Daya tahan'  => $perfume->longevity,
                    'Jejak aroma' => $perfume->sillage,
                ] as $label => $value)
                    @if ($value)
                        <div><dt>{{ $label }}</dt><dd>{{ $value }}</dd></div>
                    @endif
                @endforeach
            </dl>
        </div>
    </section>

    {{-- Piramida aroma --}}
    <section class="sp-card" aria-labelledby="sp-piramida">
        <h2 class="sp-card-head" id="sp-piramida">Piramida Aroma</h2>
        <div class="sp-card-body">
            <div class="sp-pyr">
                <svg viewBox="0 0 300 260" role="img" aria-label="Piramida aroma: top notes, middle notes, base notes">
                    @foreach ($tiers as $key => $t)
                        <polygon data-tier="{{ $key }}" points="{{ $t['points'] }}" fill="var(--sp-{{ $key }})"></polygon>
                        <text x="150" y="{{ $t['ty'] }}" fill="{{ $key === 'base' ? '#fff' : '#111' }}">{{ $t['label'] }}</text>
                    @endforeach
                </svg>

                <div>
                    @foreach ($tiers as $key => $t)
                        <div class="sp-tier" data-tier="{{ $key }}" style="--c: var(--sp-{{ $key }})">
                            <h3>{{ ['top' => 'Top Notes', 'middle' => 'Middle Notes', 'base' => 'Base Notes'][$key] }}<small>{{ $t['hint'] }}</small></h3>
                            @if (count($pyramid[$key]))
                                <p>{{ implode(', ', $pyramid[$key]) }}</p>
                            @else
                                <p class="sp-empty">Belum ada catatan aroma.</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Estimasi harga per varian ukuran --}}
    <section class="sp-card" aria-labelledby="sp-harga">
        <h2 class="sp-card-head" id="sp-harga">Estimasi Harga Pasar</h2>
        <div class="sp-card-body">
            @if ($variants->isNotEmpty())
                <p class="sp-from">Mulai dari <strong>{{ $rp($lowest) }}</strong></p>

                @foreach ($variants as $v)
                    <div class="sp-variant">
                        <div class="sp-variant-name">
                            {{ $v->label }}
                            @if ($v->is_decant)<small>Decant</small>@endif
                        </div>
                        <div class="sp-bar" role="img" aria-label="Rentang {{ $rp($v->price_min) }} sampai {{ $rp($v->price_max) }}">
                            <i style="left: {{ round($v->price_min / $maxPrice * 100, 1) }}%; width: {{ max(round(($v->price_max - $v->price_min) / $maxPrice * 100, 1), 2) }}%"></i>
                        </div>
                        <div class="sp-variant-price">
                            {{ $rp($v->price_min) }} – {{ $rp($v->price_max) }}
                            @if ($v->price_per_ml)<small>≈ {{ $rp($v->price_per_ml) }} / ml</small>@endif
                        </div>
                    </div>
                @endforeach

                <p class="sp-note">
                    Harga adalah perkiraan dan bisa berbeda di tiap toko.
                    @if ($priceDate)
                        Diperbarui {{ \Illuminate\Support\Carbon::parse($priceDate)->translatedFormat('j F Y') }}.
                    @endif
                </p>
            @else
                @if ($perfume->price_range)
                    <p class="sp-from">Kisaran harga: <strong>{{ $perfume->price_range }}</strong></p>
                    <p class="sp-note">Rincian per ukuran botol belum tersedia.</p>
                @else
                    <p class="sp-muted">Estimasi harga untuk parfum ini belum tersedia.</p>
                @endif
            @endif
        </div>
    </section>

    {{-- Ulasan komunitas --}}
    <section class="sp-card" id="ulasan" aria-labelledby="sp-ulasan">
        <h2 class="sp-card-head" id="sp-ulasan">Ulasan Komunitas</h2>
        <div class="sp-card-body">
            {{-- Form Tulis / Edit Ulasan --}}
            @auth
                <div class="sp-review-form">
                    <h3>{{ $userReview ? 'Edit Ulasan Anda' : 'Tulis Ulasan Anda' }}</h3>

                    @if ($userReview && $userReview->status === 'hidden')
                        <div class="sp-mod-alert">
                            <strong>Ulasan Anda disembunyikan oleh moderator.</strong>
                            @if ($userReview->moderation_note)
                                <br>Alasan: {{ $userReview->moderation_note }}
                            @endif
                        </div>
                    @elseif ($userReview && $userReview->status === 'pending')
                        <div class="sp-flash" style="margin-bottom: 12px;">
                            Ulasan Anda sedang menunggu peninjauan ulang oleh moderator.
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="sp-mod-alert">
                            @foreach ($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    <form method="POST" action="{{ route('reviews.store', $perfume->id) }}">
                        @csrf
                        @php $selectedRating = old('rating', $userReview->rating ?? 5); @endphp
                        <div class="sp-star-input" aria-label="Pilih rating bintang">
                            @for ($i = 5; $i >= 1; $i--)
                                <input type="radio" name="rating" id="star-{{ $i }}" value="{{ $i }}" {{ (int) $selectedRating === $i ? 'checked' : '' }}>
                                <label for="star-{{ $i }}" title="{{ $i }} bintang">★</label>
                            @endfor
                        </div>

                        <div style="margin-bottom: 12px;">
                            <textarea name="comment" rows="3" class="sp-textarea" placeholder="Bagikan kesan aroma, ketahanan (longevity), dan pengalaman memakai parfum ini...">{{ old('comment', $userReview->comment ?? '') }}</textarea>
                        </div>

                        <div style="display: flex; flex-wrap: wrap; gap: 10px; align-items: center;">
                            <button type="submit" class="sp-btn-yellow">
                                {{ $userReview ? 'Perbarui Ulasan' : 'Kirim Ulasan' }}
                            </button>
                        </div>
                    </form>

                    @if ($userReview)
                        <form method="POST" action="{{ route('reviews.destroy', $userReview->id) }}" onsubmit="return confirm('Hapus ulasan Anda untuk parfum ini?')" style="margin-top: 10px;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="sp-btn-danger">Hapus Ulasan Saya</button>
                        </form>
                    @endif
                </div>
            @else
                <div class="sp-guest-box">
                    Ingin membagikan pengalaman aroma parfum ini? <a href="{{ route('login') }}">Login</a> terlebih dahulu untuk menulis ulasan.
                </div>
            @endauth

            @if ($count > 0)
                <div class="sp-rating">
                    <div>
                        <div class="sp-rating-num">{{ $avgFmt }}</div>
                        {!! $stars($avg) !!}
                        <div class="sp-rating-sub">dari {{ $count }} ulasan</div>
                    </div>
                    <div class="sp-dist">
                        @foreach ([5, 4, 3, 2, 1] as $r)
                            @php $n = $distribution[$r] ?? 0; @endphp
                            <div class="sp-dist-row">
                                <span>{{ $r }}★</span>
                                <div class="sp-bar"><i style="left:0; width: {{ round($n / $count * 100, 1) }}%"></i></div>
                                <span>{{ $n }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                @foreach ($reviews as $review)
                    <article class="sp-review">
                        <div class="sp-review-head">
                            <strong>{{ $review->user->name ?? 'Pengguna' }}</strong>
                            {!! $stars($review->rating) !!}
                            <time datetime="{{ $review->created_at->toDateString() }}">{{ $review->created_at->translatedFormat('j M Y') }}</time>
                        </div>
                        @if ($review->comment)
                            <p>{{ $review->comment }}</p>
                        @endif
                    </article>
                @endforeach

                @if ($reviews->hasPages())
                    <nav class="sp-pager" aria-label="Halaman ulasan">
                        @if ($reviews->previousPageUrl())
                            <a href="{{ $reviews->previousPageUrl() }}">← Lebih baru</a>
                        @else <span></span> @endif
                        @if ($reviews->nextPageUrl())
                            <a href="{{ $reviews->nextPageUrl() }}">Lebih lama →</a>
                        @endif
                    </nav>
                @endif
            @else
                <p class="sp-muted">Belum ada ulasan untuk parfum ini.</p>
            @endif
        </div>
    </section>
</div>

<script>
    // Sorot lapisan piramida yang di-hover; lapisan lain diredupkan.
    (function () {
        var items = document.querySelectorAll('.sp-detail [data-tier]');
        function focusTier(key) {
            items.forEach(function (el) {
                el.classList.toggle('sp-dim', key !== null && el.dataset.tier !== key);
            });
        }
        items.forEach(function (el) {
            el.addEventListener('mouseenter', function () { focusTier(el.dataset.tier); });
            el.addEventListener('mouseleave', function () { focusTier(null); });
        });
    })();
</script>
@endsection