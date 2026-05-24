@extends('layouts.public')

@section('content')

<style>
    /* ══════════════════════════════════════════
       BASE
    ══════════════════════════════════════════ */
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    body {
        font-family: "Inter", "Segoe UI", system-ui, sans-serif;
        background: #f8fafc;
        color: #1c1d1f;
    }

    /* ══════════════════════════════════════════
       HERO
    ══════════════════════════════════════════ */
    .edx-hero {
        background: #1c1d1f;
        padding: 72px 32px 80px;
        position: relative;
        overflow: hidden;
    }

    /* Subtle diagonal stripe texture */
    .edx-hero::before {
        content: "";
        position: absolute;
        inset: 0;
        background: repeating-linear-gradient(
            -55deg,
            transparent,
            transparent 60px,
            rgba(255,255,255,.02) 60px,
            rgba(255,255,255,.02) 61px
        );
        pointer-events: none;
    }

    /* Teal accent glow top-left */
    .edx-hero::after {
        content: "";
        position: absolute;
        top: -120px;
        left: -80px;
        width: 500px;
        height: 500px;
        background: radial-gradient(circle, rgba(0,210,175,.14) 0%, transparent 65%);
        pointer-events: none;
    }

    .edx-hero__inner {
        max-width: 900px;
        margin: 0 auto;
        position: relative;
        z-index: 1;
        text-align: center;
    }

    .edx-hero__eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(0,210,175,.15);
        border: 1px solid rgba(0,210,175,.3);
        color: #00d4af;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: .08em;
        text-transform: uppercase;
        padding: 5px 14px;
        border-radius: 999px;
        margin-bottom: 24px;
    }

    .edx-hero__title {
        font-size: clamp(36px, 5vw, 56px);
        font-weight: 900;
        color: #fff;
        line-height: 1.1;
        letter-spacing: -1.5px;
        margin-bottom: 18px;
    }

    .edx-hero__title span {
        color: #00d4af;
    }

    .edx-hero__sub {
        font-size: 17px;
        color: rgba(255,255,255,.65);
        max-width: 520px;
        margin: 0 auto 36px;
        line-height: 1.65;
    }

    /* Stats row */
    .edx-hero__stats {
        display: flex;
        justify-content: center;
        gap: 40px;
        flex-wrap: wrap;
    }

    .edx-hero__stat {
        text-align: center;
    }

    .edx-hero__stat-value {
        font-size: 26px;
        font-weight: 800;
        color: #fff;
        letter-spacing: -1px;
        line-height: 1;
        margin-bottom: 4px;
    }

    .edx-hero__stat-label {
        font-size: 12px;
        color: rgba(255,255,255,.45);
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: .05em;
    }

    .edx-hero__divider {
        width: 1px;
        height: 36px;
        background: rgba(255,255,255,.1);
        align-self: center;
    }

    /* ══════════════════════════════════════════
       FILTER BAR
    ══════════════════════════════════════════ */
    .edx-filter-bar {
        background: #fff;
        border-bottom: 1px solid #e5e7eb;
        padding: 14px 32px;
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        position: sticky;
        top: 0;
        z-index: 50;
    }

    .edx-filter-bar__label {
        font-size: 13px;
        font-weight: 600;
        color: #6b7280;
        flex-shrink: 0;
    }

    .edx-filter-tag {
        padding: 6px 14px;
        border-radius: 999px;
        font-size: 12.5px;
        font-weight: 600;
        border: 1.5px solid #e5e7eb;
        background: #fff;
        color: #374151;
        cursor: pointer;
        transition: all .15s;
        white-space: nowrap;
    }

    .edx-filter-tag:hover,
    .edx-filter-tag.active {
        background: #1c1d1f;
        color: #fff;
        border-color: #1c1d1f;
    }

    /* ══════════════════════════════════════════
       GRID SECTION
    ══════════════════════════════════════════ */
    .edx-section {
        max-width: 1240px;
        margin: 0 auto;
        padding: 52px 32px 80px;
    }

    .edx-section__header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 32px;
        flex-wrap: wrap;
        gap: 12px;
    }

    .edx-section__title {
        font-size: 20px;
        font-weight: 800;
        color: #1c1d1f;
        letter-spacing: -0.3px;
    }

    .edx-section__count {
        font-size: 13px;
        color: #6b7280;
        font-weight: 500;
    }

    /* ══════════════════════════════════════════
       COURSE GRID
    ══════════════════════════════════════════ */
    .edx-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 24px;
    }

    /* ── Course Card ── */
    .edx-card {
        background: #fff;
        border: 1.5px solid #e5e7eb;
        border-radius: 4px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        transition: box-shadow .2s ease, transform .2s ease, border-color .2s;
        cursor: pointer;
        text-decoration: none;
        color: inherit;
    }

    .edx-card:hover {
        box-shadow: 0 8px 30px rgba(0,0,0,.12);
        transform: translateY(-4px);
        border-color: #d1d5db;
    }

    /* Image */
    .edx-card__img-wrap {
        position: relative;
        height: 180px;
        overflow: hidden;
        background: #f3f4f6;
    }

    .edx-card__img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .4s ease;
    }

    .edx-card:hover .edx-card__img-wrap img {
        transform: scale(1.05);
    }

    /* Level badge on image */
    .edx-card__level {
        position: absolute;
        top: 12px;
        left: 12px;
        background: rgba(28,29,31,.85);
        backdrop-filter: blur(6px);
        color: #fff;
        font-size: 11px;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 4px;
        letter-spacing: .04em;
        text-transform: uppercase;
    }

    /* Body */
    .edx-card__body {
        padding: 18px 18px 14px;
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .edx-card__org {
        font-size: 11.5px;
        font-weight: 700;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: .05em;
    }

    .edx-card__title {
        font-size: 15.5px;
        font-weight: 700;
        color: #1c1d1f;
        line-height: 1.35;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .edx-card__desc {
        font-size: 13px;
        color: #6b7280;
        line-height: 1.55;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    /* Meta row */
    .edx-card__meta {
        display: flex;
        align-items: center;
        gap: 14px;
        flex-wrap: wrap;
        margin-top: 4px;
    }

    .edx-card__meta-item {
        display: flex;
        align-items: center;
        gap: 5px;
        font-size: 12.5px;
        color: #6b7280;
        font-weight: 500;
    }

    .edx-card__meta-item svg {
        color: #9ca3af;
        flex-shrink: 0;
    }

    /* Footer */
    .edx-card__footer {
        padding: 12px 18px 16px;
        border-top: 1px solid #f3f4f6;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .edx-card__price {
        font-size: 17px;
        font-weight: 800;
        color: #1c1d1f;
        letter-spacing: -0.3px;
    }

    .edx-card__price-sub {
        font-size: 11px;
        color: #9ca3af;
        font-weight: 500;
        margin-top: 1px;
    }

    .edx-card__enroll {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 9px 18px;
        background: #00d4af;
        color: #1c1d1f;
        font-size: 13px;
        font-weight: 700;
        border-radius: 4px;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: background .15s, transform .15s;
        white-space: nowrap;
        letter-spacing: .01em;
    }

    .edx-card__enroll:hover {
        background: #00bfa0;
        transform: scale(1.03);
    }

    /* ══════════════════════════════════════════
       EMPTY STATE
    ══════════════════════════════════════════ */
    .edx-empty {
        text-align: center;
        padding: 80px 24px;
        grid-column: 1/-1;
    }

    .edx-empty__icon {
        font-size: 52px;
        margin-bottom: 16px;
    }

    .edx-empty__title {
        font-size: 18px;
        font-weight: 700;
        color: #1c1d1f;
        margin-bottom: 8px;
    }

    .edx-empty__sub {
        font-size: 14px;
        color: #6b7280;
    }

    /* ══════════════════════════════════════════
       ANIMATIONS
    ══════════════════════════════════════════ */
    @keyframes fadeUp {
        from { opacity:0; transform: translateY(18px); }
        to   { opacity:1; transform: translateY(0); }
    }

    .edx-card {
        animation: fadeUp .4s ease both;
    }

    .edx-card:nth-child(1) { animation-delay: .04s; }
    .edx-card:nth-child(2) { animation-delay: .08s; }
    .edx-card:nth-child(3) { animation-delay: .12s; }
    .edx-card:nth-child(4) { animation-delay: .16s; }
    .edx-card:nth-child(5) { animation-delay: .20s; }
    .edx-card:nth-child(6) { animation-delay: .24s; }

    /* ══════════════════════════════════════════
       RESPONSIVE
    ══════════════════════════════════════════ */
    @media (max-width: 768px) {
        .edx-hero        { padding: 48px 20px 56px; }
        .edx-section     { padding: 32px 16px 56px; }
        .edx-filter-bar  { padding: 12px 16px; }
        .edx-hero__stats { gap: 20px; }
        .edx-hero__divider { display: none; }
    }
</style>

{{-- ══ HERO ══ --}}
<div class="edx-hero">
    <div class="edx-hero__inner">

        <div class="edx-hero__eyebrow">
            <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
            </svg>
            Plateforme de formation certifiée
        </div>

        <h1 class="edx-hero__title">
            Apprenez à conduire<br>
            <span>avec confiance</span>
        </h1>

        <p class="edx-hero__sub">
            Choisissez votre pack de formation et commencez dès aujourd'hui.
            Des cours structurés, des instructeurs certifiés, des résultats garantis.
        </p>

        <div class="edx-hero__stats">
            <div class="edx-hero__stat">
                <div class="edx-hero__stat-value">+2 400</div>
                <div class="edx-hero__stat-label">Candidats formés</div>
            </div>
            <div class="edx-hero__divider"></div>
            <div class="edx-hero__stat">
                <div class="edx-hero__stat-value">{{ $formations->count() }}</div>
                <div class="edx-hero__stat-label">Formations disponibles</div>
            </div>
            <div class="edx-hero__divider"></div>
            <div class="edx-hero__stat">
                <div class="edx-hero__stat-value">98%</div>
                <div class="edx-hero__stat-label">Taux de réussite</div>
            </div>
        </div>

    </div>
</div>

{{-- ══ FILTER BAR ══ --}}
<div class="edx-filter-bar">
    <span class="edx-filter-bar__label">Filtrer :</span>
    <button class="edx-filter-tag active" onclick="filterCards(this, 'all')">Tous</button>
    <button class="edx-filter-tag" onclick="filterCards(this, 'débutant')">Débutant</button>
    <button class="edx-filter-tag" onclick="filterCards(this, 'intermédiaire')">Intermédiaire</button>
    <button class="edx-filter-tag" onclick="filterCards(this, 'avancé')">Avancé</button>
</div>

{{-- ══ GRID ══ --}}
<div class="edx-section">

    <div class="edx-section__header">
        <h2 class="edx-section__title">Toutes les formations</h2>
        <span class="edx-section__count">{{ $formations->count() }} résultat{{ $formations->count() > 1 ? 's' : '' }}</span>
    </div>

    <div class="edx-grid" id="edxGrid">

        @forelse($formations as $i => $formation)
        <div class="edx-card" data-level="débutant">

            {{-- Image --}}
            <div class="edx-card__img-wrap">
                @if($formation->image_path)
                    <img src="{{ Storage::url($formation->image_path) }}" alt="{{ $formation->nom }}" loading="lazy">
                @else
                    <img src="https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=600&q=80"
                         alt="{{ $formation->nom }}" loading="lazy">
                @endif
                <span class="edx-card__level">Pack formation</span>
            </div>

            {{-- Body --}}
            <div class="edx-card__body">
                <div class="edx-card__org">Driver School</div>
                <div class="edx-card__title">{{ $formation->nom }}</div>
                <div class="edx-card__desc">{{ $formation->description }}</div>

                <div class="edx-card__meta">
                    <div class="edx-card__meta-item">
                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>
                        </svg>
                        {{ $formation->duree_heures ?? 20 }} heures
                    </div>
                    <div class="edx-card__meta-item">
                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Certificat inclus
                    </div>
                </div>
            </div>

            {{-- Footer --}}
            <div class="edx-card__footer">
                <div>
                    <div class="edx-card__price">{{ number_format($formation->prix, 0) }} DH</div>
                    <div class="edx-card__price-sub">Paiement unique</div>
                </div>
                <a href="{{ route('register') }}" class="edx-card__enroll">
                    S'inscrire
                    <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>

        </div>
        @empty
        <div class="edx-empty">
            <div class="edx-empty__icon">🎓</div>
            <p class="edx-empty__title">Aucune formation disponible</p>
            <p class="edx-empty__sub">Revenez bientôt — de nouvelles formations arrivent.</p>
        </div>
        @endforelse

    </div>
</div>

<script>
function filterCards(btn, level) {
    /* Active button */
    document.querySelectorAll('.edx-filter-tag').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');

    /* Filter cards */
    document.querySelectorAll('#edxGrid .edx-card').forEach(card => {
        const show = level === 'all' || (card.dataset.level || '').toLowerCase() === level;
        card.style.display = show ? '' : 'none';
    });
}
</script>

@endsection