<div>
    {{-- =====================================================================
         HERO SECTION — Sovereign #030163 Editorial Presence
    ====================================================================== --}}
    <section class="sg-hero">
        <div class="sg-container">
            <div class="sg-hero-grid">
                <div>
                    <div class="sg-hero-badge">
                        <span class="sg-hero-badge-dot"></span>
                        {{ $settings['hero_badge'] }}
                    </div>

                    <h1 class="sg-hero-title">
                        {{ $settings['hero_title_main'] }} <span class="gold-accent">{{ $settings['hero_title_accent'] }}</span>
                    </h1>

                    <p class="sg-hero-motto">
                        {{ $settings['hero_motto'] }}
                    </p>

                    <p class="sg-hero-desc">
                        {{ $settings['hero_desc'] }}
                    </p>

                    <div class="sg-hero-actions">
                        <a href="{{ route('about') }}" class="sg-btn sg-btn-gold">
                            Explore Biography
                            <svg class="arrow-shift" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5l7 7-7 7"/></svg>
                        </a>
                        <a href="{{ route('initiatives') }}" class="sg-btn sg-btn-outline-light">
                            Community Initiatives
                        </a>
                    </div>

                    <div class="sg-hero-roles">
                        <div class="sg-hero-role-item">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                            <span>Police Officer &amp; CPSO</span>
                        </div>
                        <div class="sg-hero-role-item">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M2 12h20"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                            <span>UN Peacekeeping Veteran</span>
                        </div>
                        <div class="sg-hero-role-item">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                            <span>Humanitarian &amp; Patriot</span>
                        </div>
                    </div>
                </div>

                <div class="sg-hero-visual">
                    <div id="sg-hero-stage" class="sg-hero-stage">
                        {{-- Ambient Concentric Orbital Rings --}}
                        <svg class="sg-hero-orbits" viewBox="0 0 560 560" fill="none" aria-hidden="true">
                            <circle cx="280" cy="280" r="268" stroke="url(#sg-orb-gold)" stroke-opacity="0.22" stroke-width="1"/>
                            <circle cx="280" cy="280" r="236" stroke="#FFFFFF" stroke-opacity="0.09" stroke-width="1" stroke-dasharray="4 10"/>
                            <circle cx="280" cy="280" r="204" stroke="url(#sg-orb-gold)" stroke-opacity="0.28" stroke-width="1"/>
                            <circle cx="280" cy="280" r="172" stroke="#FFFFFF" stroke-opacity="0.07" stroke-width="1"/>
                            <path d="M280 12 A268 268 0 0 1 548 280" stroke="url(#sg-orb-gold)" stroke-width="2" stroke-linecap="round" stroke-opacity="0.65"/>
                            <path d="M280 548 A268 268 0 0 1 12 280" stroke="url(#sg-orb-gold)" stroke-width="1.5" stroke-linecap="round" stroke-opacity="0.35"/>
                            <defs>
                                <linearGradient id="sg-orb-gold" x1="0" y1="0" x2="560" y2="560" gradientUnits="userSpaceOnUse">
                                    <stop offset="0%" stop-color="#F7E5AE"/>
                                    <stop offset="50%" stop-color="#C8A24A"/>
                                    <stop offset="100%" stop-color="#F7E5AE" stop-opacity="0.2"/>
                                </linearGradient>
                            </defs>
                        </svg>

                        {{-- Offset Duotone Atmospheric Backdrop Plate --}}
                        <div class="sg-hero-backdrop-plate" data-parallax="-10" aria-hidden="true">
                            <img
                                src="{{ asset('assets/images/shugaba/photos/cpso-president-tinubu.jpg') }}"
                                alt=""
                                class="sg-photo-hq sg-fit-top"
                                loading="eager"
                            >
                        </div>

                        {{-- Primary Sculptural Sovereign Arch Portrait --}}
                        <div class="sg-hero-arch" data-parallax="8">
                            <img
                                id="sg-hero-main-img"
                                src="{{ asset($settings['hero_image']) }}"
                                alt="CP Usman Musa Shugaba — Commissioner of Police in Official Uniform"
                                class="sg-hero-arch-img sg-photo-hq sg-fit-top"
                                loading="eager"
                                decoding="async"
                            >
                            <div class="sg-hero-arch-scrim" aria-hidden="true"></div>
                            <div class="sg-hero-arch-inner-rim" aria-hidden="true"></div>
                        </div>

                        {{-- Top-Right Floating Circular Vignette Medallion --}}
                        <a href="#gallery" class="sg-hero-medallion" data-parallax="18" title="Explore Visual Journey of Leadership">
                            <img
                                src="{{ asset('assets/images/shugaba/photos/cpso-state-visit-uk.jpg') }}"
                                alt="Presidential State Visit Security Duty"
                                class="sg-photo-hq sg-fit-top"
                                loading="eager"
                            >
                            <span class="sg-hero-medallion-label">State Visit</span>
                        </a>

                        {{-- Rotating Gold Sovereign Crest Seal --}}
                        <div class="sg-hero-crest-seal" data-parallax="-14" aria-hidden="true">
                            <svg viewBox="0 0 120 120" width="96" height="96">
                                <defs>
                                    <path id="sg-seal-circle" d="M 60, 60 m -44, 0 a 44,44 0 1,1 88,0 a 44,44 0 1,1 -88,0"/>
                                </defs>
                                <text fill="#E4C67B" font-size="8.2" font-weight="700" letter-spacing="3.2" font-family="Plus Jakarta Sans, sans-serif">
                                    <textPath href="#sg-seal-circle">INTEGRITY • DISCIPLINE • SERVICE • NIGERIA •</textPath>
                                </text>
                            </svg>
                            <span class="sg-hero-crest-star">
                                <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                            </span>
                        </div>

                        {{-- Bottom-Left Floating Glass Credential Plaque --}}
                        <div class="sg-hero-glass-card" data-parallax="14">
                            <div class="sg-hero-glass-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                            </div>
                            <div>
                                <div id="sg-hero-card-title" class="sg-hero-glass-title">CP Usman Musa Shugaba</div>
                                <div id="sg-hero-card-sub" class="sg-hero-glass-sub">CPSO &bull; The Presidency, Nigeria</div>
                            </div>
                        </div>
                    </div>

                    {{-- Interactive 3-Facet Portrait Switcher --}}
                    <div id="sg-hero-switcher" class="sg-hero-switcher" role="tablist" aria-label="Switch portrait view">
                        <button
                            type="button"
                            class="sg-switcher-pill active"
                            data-hero-portrait="{{ asset($settings['hero_image']) }}"
                            data-hero-title="CP Usman Musa Shugaba"
                            data-hero-sub="CPSO • The Presidency, Nigeria"
                        >
                            Uniform (CP)
                        </button>
                        <button
                            type="button"
                            class="sg-switcher-pill"
                            data-hero-portrait="{{ asset('assets/images/shugaba/photos/traditional-portrait-white.jpg') }}"
                            data-hero-title="Rooted in Kaduna South"
                            data-hero-sub="Philanthropist • Community Patron"
                        >
                            Traditional
                        </button>
                        <button
                            type="button"
                            class="sg-switcher-pill"
                            data-hero-portrait="{{ asset('assets/images/shugaba/photos/cpso-president-tinubu.jpg') }}"
                            data-hero-title="Executive Security Command"
                            data-hero-sub="On Duty With President Bola Tinubu"
                        >
                            On Duty
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- =====================================================================
         OVERLAPPING IMPACT METRICS BAR
    ====================================================================== --}}
    <div class="sg-stats-wrap">
        <div class="sg-container">
            <div class="sg-stats-grid sg-reveal">
                @foreach ([1, 2, 3, 4] as $n)
                    <div class="sg-stat-item">
                        <div class="sg-stat-num">{{ $settings["stat_{$n}_num"] }}<span>{{ $settings["stat_{$n}_suffix"] }}</span></div>
                        <div class="sg-stat-label">{{ $settings["stat_{$n}_label"] }}</div>
                        <p class="sg-stat-desc">{{ $settings["stat_{$n}_desc"] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- =====================================================================
         EXECUTIVE BIOGRAPHY PREVIEW
    ====================================================================== --}}
    <section class="sg-section">
        <div class="sg-container">
            <div class="sg-bio-grid sg-reveal">
                <div class="sg-bio-media sg-bio-collage">
                    <span class="sg-collage-corner sg-collage-corner-tl" aria-hidden="true"></span>
                    <span class="sg-collage-corner sg-collage-corner-br" aria-hidden="true"></span>

                    <div class="sg-bio-photo-card sg-collage-main">
                        <img
                            src="{{ asset('assets/images/shugaba/photos/cpso-president-tinubu.jpg') }}"
                            alt="CP Usman Musa Shugaba on Presidential Security Duty with President Bola Ahmed Tinubu"
                            class="sg-photo-hq sg-fit-top"
                            loading="lazy"
                            decoding="async"
                        >
                    </div>

                    <div class="sg-collage-inset">
                        <img
                            src="{{ asset('assets/images/shugaba/photos/rank-decoration-ceremony.jpg') }}"
                            alt="Rank Decoration Ceremony at the State House"
                            class="sg-photo-hq sg-fit-top"
                            loading="lazy"
                            decoding="async"
                        >
                        <span class="sg-collage-inset-cap">State House Rank Decoration</span>
                    </div>

                    <div class="sg-bio-float-card">
                        <div class="sg-bio-float-year">Since 2002</div>
                        <p class="sg-bio-float-text">Over two decades of unbroken duty across state commands, international peacekeeping, and presidential security.</p>
                    </div>
                </div>

                <div>
                    <span class="sg-eyebrow">Biography &amp; Leadership</span>
                    <h2 class="sg-heading">{{ $settings['bio_heading'] }}</h2>
                    <p class="sg-lead" style="margin-bottom:18px;">
                        {{ $settings['bio_lead'] }}
                    </p>
                    <p style="color:var(--ink-secondary);line-height:1.82;">
                        {{ $settings['bio_body'] }}
                    </p>

                    <div class="sg-bio-highlights">
                        <div class="sg-bio-pill">
                            <div class="sg-bio-pill-k">Current Rank</div>
                            <p class="sg-bio-pill-v">Commissioner of Police (CP)</p>
                        </div>
                        <div class="sg-bio-pill">
                            <div class="sg-bio-pill-k">Origin</div>
                            <p class="sg-bio-pill-v">Kaduna South, Kaduna State</p>
                        </div>
                        <div class="sg-bio-pill">
                            <div class="sg-bio-pill-k">Academic Background</div>
                            <p class="sg-bio-pill-v">B.Sc. Criminology &bull; ND Crime Mgmt</p>
                        </div>
                        <div class="sg-bio-pill">
                            <div class="sg-bio-pill-k">Presidential Role</div>
                            <p class="sg-bio-pill-v">Chief Personal Security Officer</p>
                        </div>
                    </div>

                    <a href="{{ route('about') }}" class="sg-btn sg-btn-primary">
                        Read Full Biography
                        <svg class="arrow-shift" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- =====================================================================
         FOUR PILLARS OF SERVICE & LEADERSHIP
    ====================================================================== --}}
    <section class="sg-section sg-bg-tint">
        <div class="sg-container">
            <div class="sg-section-head-center sg-reveal">
                <span class="sg-eyebrow sg-eyebrow-center">Mandates &amp; Focus Areas</span>
                <h2 class="sg-heading">Four Pillars of Service to Nation &amp; Community</h2>
                <p class="sg-lead">
                    Balancing strategic executive security responsibilities with deeply rooted humanitarian investments that uplift families and strengthen civic trust.
                </p>
            </div>

            <div class="sg-pillars-grid">
                <article class="sg-pillar-card sg-reveal">
                    <div class="sg-pillar-icon">
                        <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    </div>
                    <div class="sg-pillar-num">Pillar 01</div>
                    <h3 class="sg-pillar-title">Presidential &amp; Executive Security</h3>
                    <p class="sg-pillar-text">
                        Directing presidential close protection as CPSO to President Bola Ahmed Tinubu, building on ADC service to former IGP Muhammad Dahiru Abubakar, First Lady Aisha Buhari, and the Governors of Nasarawa and Kogi States.
                    </p>
                </article>

                <article class="sg-pillar-card sg-reveal">
                    <div class="sg-pillar-icon">
                        <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M2 12h20"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                    </div>
                    <div class="sg-pillar-num">Pillar 02</div>
                    <h3 class="sg-pillar-title">National Security &amp; Peacekeeping</h3>
                    <p class="sg-pillar-text">
                        Field-tested operational command across UN peacekeeping in Liberia, MOPOL Lagos (2012), Joint Task Force operations in Maiduguri and Kano, and Special Task Force Sector Command in Jos (2013).
                    </p>
                </article>

                <article class="sg-pillar-card sg-reveal">
                    <div class="sg-pillar-icon">
                        <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                    </div>
                    <div class="sg-pillar-num">Pillar 03</div>
                    <h3 class="sg-pillar-title">Free Education &amp; Orphan Welfare</h3>
                    <p class="sg-pillar-text">
                        Founder of an orphan school educating over 3,000 orphans and disadvantaged children tuition-free, complemented by academic scholarships and Ramadan &amp; Christmas food relief.
                    </p>
                </article>

                <article class="sg-pillar-card sg-reveal">
                    <div class="sg-pillar-icon">
                        <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    </div>
                    <div class="sg-pillar-num">Pillar 04</div>
                    <h3 class="sg-pillar-title">Community Infrastructure &amp; Youth</h3>
                    <p class="sg-pillar-text">
                        Over 45 community boreholes, mosque construction &amp; renovation, solar cemetery lighting, SME capital grants for women and youth, uniformed service placements, and international football sponsorships.
                    </p>
                </article>
            </div>
        </div>
    </section>

    {{-- =====================================================================
         SIGNATURE STATESMAN QUOTE BAND (#030163)
    ====================================================================== --}}
    <section class="sg-quote-band">
        <div class="sg-container sg-reveal">
            <div class="sg-quote-mark" aria-hidden="true">&ldquo;</div>
            <blockquote class="sg-quote-text">
                {{ $settings['quote_text'] }}
            </blockquote>
            <div class="sg-quote-author">&mdash; {{ $settings['quote_author'] }}</div>
        </div>
    </section>

    {{-- =====================================================================
         FEATURED PHILANTHROPY & INITIATIVES
    ====================================================================== --}}
    <section class="sg-section">
        <div class="sg-container">
            <div class="sg-section-head-split sg-reveal">
                <div>
                    <span class="sg-eyebrow">Humanitarian Footprint</span>
                    <h2 class="sg-heading" style="margin-bottom:8px;">Initiatives Transforming Communities</h2>
                    <p class="sg-lead">Targeted grassroots programmes delivering education, clean water, safety, and opportunity across Kaduna and Abuja.</p>
                </div>
                <a href="{{ route('initiatives') }}" class="sg-btn sg-btn-outline-brand">
                    View All Initiatives
                    <svg class="arrow-shift" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5l7 7-7 7"/></svg>
                </a>
            </div>

            <div class="sg-cards-grid-3">
                @foreach ($featuredInitiatives as $init)
                    <article class="sg-initiative-card sg-reveal">
                        <div class="sg-card-media {{ ($init['fit'] ?? 'center') === 'contain' ? 'sg-card-media-contain' : '' }}">
                            <img src="{{ asset($init['image']) }}" alt="{{ $init['title'] }}" class="sg-photo-hq sg-fit-{{ $init['fit'] ?? 'center' }}" loading="lazy" decoding="async">
                            <span class="sg-card-tag">{{ $init['category_label'] }}</span>
                        </div>
                        <div class="sg-card-body">
                            <div class="sg-card-meta"><span>{{ $init['location'] }}</span><span>&bull;</span><span>{{ $init['impact'] }}</span></div>
                            <h3 class="sg-card-title">{{ $init['title'] }}</h3>
                            <p class="sg-card-excerpt">{{ $init['summary'] }}</p>
                            <div class="sg-card-footer-row">
                                <a href="{{ route('initiatives', ['item' => $init['id']]) }}" class="sg-card-link">Explore Initiative &rarr;</a>
                                <button type="button" class="sg-share-trigger" data-share-title="{{ $init['title'] }} — CP Usman Musa Shugaba" data-share-text="{{ $init['summary'] }}" data-share-url="{{ route('initiatives', ['item' => $init['id']]) }}" aria-label="Share {{ $init['title'] }}">
                                    <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/></svg>
                                    <span>Share</span>
                                </button>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- =====================================================================
         AWARDS & RECOGNITIONS SHOWCASE CAROUSEL (#030163)
    ====================================================================== --}}
    <section id="awards" class="sg-section sg-bg-tint">
        <div class="sg-container">
            <div class="sg-section-head-center sg-reveal">
                <span class="sg-eyebrow sg-eyebrow-center">Honours &amp; Accolades</span>
                <h2 class="sg-heading">Awards &amp; Recognitions</h2>
                <p class="sg-lead">
                    A window into the commendations, service honours, and community recognitions bestowed upon CP Usman Musa Shugaba.
                </p>
            </div>

            <div class="sg-awards-shell sg-reveal">
                <button id="sg-awards-prev" type="button" class="sg-carousel-btn" aria-label="Previous awards">
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
                </button>

                <div class="sg-awards-viewport">
                    <div id="sg-awards-track" class="sg-awards-track">
                        @foreach ($awards as $award)
                            <article
                                class="sg-award-card"
                                tabindex="0"
                                role="button"
                                aria-label="View citation for {{ $award['title'] }}"
                                data-category="{{ $award['category'] }}"
                                data-year="{{ $award['year'] }}"
                                data-title="{{ $award['title'] }}"
                                data-issuer="{{ $award['issuer'] }}"
                                data-citation="{{ $award['citation'] }}"
                                data-image="{{ asset($award['image']) }}"
                            >
                                <div class="sg-award-top">
                                    <span class="sg-award-cat">{{ $award['category'] }}</span>
                                    <span class="sg-award-year">{{ $award['year'] }}</span>
                                </div>

                                <div class="sg-award-stage">
                                    <img src="{{ asset($award['image']) }}" alt="{{ $award['title'] }}" class="sg-award-plaque">
                                </div>

                                <h3 class="sg-award-title">{{ $award['title'] }}</h3>
                                <p class="sg-award-issuer">{{ $award['issuer'] }}</p>
                                <span class="sg-award-inspect">View Citation &rarr;</span>
                            </article>
                        @endforeach
                    </div>
                </div>

                <button id="sg-awards-next" type="button" class="sg-carousel-btn" aria-label="Next awards">
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
                </button>
            </div>

            <div id="sg-awards-dots" class="sg-awards-dots" aria-label="Award slides">
                @foreach ($awards as $idx => $award)
                    <button type="button" class="sg-award-dot {{ $idx === 0 ? 'active' : '' }}" aria-label="Go to award {{ $idx + 1 }}"></button>
                @endforeach
            </div>
        </div>

        {{-- Award Citation Lightbox Modal --}}
        <div id="sg-award-lightbox" class="sg-award-lightbox" role="dialog" aria-modal="true" aria-labelledby="sg-lb-title">
            <div class="sg-award-lightbox-card">
                <button id="sg-lb-close" type="button" class="sg-modal-close" aria-label="Close citation" style="background:rgba(3,1,99,0.92);">
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
                <div class="sg-award-lightbox-stage">
                    <img id="sg-lb-img" src="" alt="">
                </div>
                <div class="sg-award-lightbox-body">
                    <div id="sg-lb-cat" class="sg-eyebrow" style="margin-bottom:10px;"></div>
                    <h3 id="sg-lb-title" class="sg-heading" style="font-size:1.85rem;margin-bottom:8px;"></h3>
                    <p id="sg-lb-issuer" style="font-size:0.86rem;font-weight:700;color:var(--gold);margin-bottom:18px;"></p>
                    <p id="sg-lb-desc" style="color:var(--ink-secondary);line-height:1.82;margin:0;"></p>
                </div>
            </div>
        </div>
    </section>

    {{-- =====================================================================
         CAREER MILESTONES PREVIEW
    ====================================================================== --}}
    <section class="sg-section">
        <div class="sg-container">
            <div class="sg-section-head-split sg-reveal">
                <div>
                    <span class="sg-eyebrow">Distinguished Record</span>
                    <h2 class="sg-heading" style="margin-bottom:8px;">Key Career Milestones</h2>
                    <p class="sg-lead">A steady progression through operational command, international peacekeeping, and executive protection leadership.</p>
                </div>
                <a href="{{ route('about') }}#timeline" class="sg-btn sg-btn-outline-brand">
                    Full Chronology &rarr;
                </a>
            </div>

            <div class="sg-timeline sg-reveal">
                <div class="sg-timeline-item">
                    <span class="sg-timeline-dot"></span>
                    <span class="sg-timeline-period">Present Leadership</span>
                    <h3 class="sg-timeline-role">Commissioner of Police &amp; Chief Personal Security Officer (CPSO)</h3>
                    <div class="sg-timeline-org">The Presidency, Federal Republic of Nigeria</div>
                    <p class="sg-timeline-desc">Directing presidential close-protection architecture for President Bola Ahmed Tinubu with publicly commended discipline, professionalism, and loyalty.</p>
                </div>

                <div class="sg-timeline-item">
                    <span class="sg-timeline-dot"></span>
                    <span class="sg-timeline-period">Executive Protection</span>
                    <h3 class="sg-timeline-role">ADC to the First Lady, Former IGP &amp; State Governors</h3>
                    <div class="sg-timeline-org">First Lady Aisha Buhari &bull; Kogi State &bull; Former IGP M. D. Abubakar &bull; Nasarawa State (2008–2011)</div>
                    <p class="sg-timeline-desc">Trusted across multiple administrations to coordinate executive protection for First Lady Aisha Muhammadu Buhari (decorated ACP in June 2022), Governor Yahaya Bello, former IGP Muhammad Dahiru Abubakar, and late Governor Aliyu Akwe Doma.</p>
                </div>

                <div class="sg-timeline-item">
                    <span class="sg-timeline-dot"></span>
                    <span class="sg-timeline-period">2002 &ndash; 2013 • Field &amp; International Command</span>
                    <h3 class="sg-timeline-role">Police Academy Wudil, UN Peacekeeping, MOPOL Lagos, JTF &amp; STF Jos</h3>
                    <div class="sg-timeline-org">Liberia &bull; Lagos (2012) &bull; Maiduguri &bull; Kano &bull; Jos (2013) &bull; Bauchi &amp; Nasarawa Commands</div>
                    <p class="sg-timeline-desc">Enlisted at Nigeria Police Academy Wudil (Aug 15, 2002; Inspector 2003); served in Lafia Crime 'A', Bauchi CID, UN peacekeeping in Liberia, MOPOL Lagos Unit Commander (2012), JTF Maiduguri &amp; Kano, and STF Sector Commander in Jos (2013).</p>
                </div>
            </div>
        </div>
    </section>

    {{-- =====================================================================
         BULLETIN & DISPATCHES PREVIEW
    ====================================================================== --}}
    <section class="sg-section sg-bg-tint">
        <div class="sg-container">
            <div class="sg-section-head-split sg-reveal">
                <div>
                    <span class="sg-eyebrow">Shugaba Bulletin</span>
                    <h2 class="sg-heading" style="margin-bottom:8px;">Dispatches, Reflections &amp; News</h2>
                    <p class="sg-lead">Stories of community progress, public service principles, and humanitarian outreach.</p>
                </div>
                <a href="{{ route('bulletin') }}" class="sg-btn sg-btn-outline-brand">
                    Read Bulletin &rarr;
                </a>
            </div>

            <div class="sg-cards-grid-3">
                @foreach ($featuredDispatches as $disp)
                    <article class="sg-initiative-card sg-reveal">
                        <div class="sg-card-media {{ ($disp['fit'] ?? 'center') === 'contain' ? 'sg-card-media-contain' : '' }}">
                            <img src="{{ asset($disp['image']) }}" alt="{{ $disp['title'] }}" class="sg-photo-hq sg-fit-{{ $disp['fit'] ?? 'center' }}" loading="lazy" decoding="async">
                            <span class="sg-card-tag">{{ $disp['category'] }}</span>
                        </div>
                        <div class="sg-card-body">
                            <div class="sg-card-meta"><span>{{ $disp['date_label'] }}</span><span>&bull;</span><span>{{ $disp['read_time'] }}</span></div>
                            <h3 class="sg-card-title">{{ $disp['title'] }}</h3>
                            <p class="sg-card-excerpt">{{ $disp['excerpt'] }}</p>
                            <div class="sg-card-footer-row">
                                <a href="{{ route('bulletin', ['dispatch' => $disp['id']]) }}" class="sg-card-link">Read Dispatch &rarr;</a>
                                <button type="button" class="sg-share-trigger" data-share-title="{{ $disp['title'] }}" data-share-text="{{ $disp['excerpt'] }}" data-share-url="{{ route('bulletin', ['dispatch' => $disp['id']]) }}" aria-label="Share {{ $disp['title'] }}">
                                    <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/></svg>
                                    <span>Share</span>
                                </button>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- =====================================================================
         VISUAL JOURNEY OF LEADERSHIP — INTERACTIVE GALLERY (#030163)
    ====================================================================== --}}
    <section id="gallery" class="sg-section sg-gallery-section">
        <div class="sg-container">
            <div class="sg-section-head-center sg-reveal" style="margin-bottom:36px;">
                <span class="sg-eyebrow sg-eyebrow-center">Visual Archive</span>
                <h2 class="sg-heading">Visual Journey of Leadership</h2>
                <div class="sg-gallery-rule" aria-hidden="true"></div>
                <p class="sg-lead">
                    Moments across executive security service, community outreach, education, and national leadership.
                </p>
            </div>

            <div id="sg-gallery-filters" class="sg-gallery-filters sg-reveal" role="tablist" aria-label="Filter gallery moments">
                <button type="button" class="sg-filter-btn active" data-gallery-filter="all">All Moments</button>
                <button type="button" class="sg-filter-btn" data-gallery-filter="executive">Executive Service</button>
                <button type="button" class="sg-filter-btn" data-gallery-filter="community">Community Outreach</button>
                <button type="button" class="sg-filter-btn" data-gallery-filter="education">Education &amp; Youth</button>
            </div>

            <div class="sg-gallery-shell sg-reveal">
                <button id="sg-gallery-prev" type="button" class="sg-gallery-arrow sg-gallery-arrow-prev" aria-label="Previous gallery photos">
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
                </button>

                <div class="sg-gallery-viewport">
                    <div id="sg-gallery-track" class="sg-gallery-track">
                        @foreach ($gallery as $index => $photo)
                            <figure
                                class="sg-gallery-item {{ ($photo['fit'] ?? 'center') === 'contain' ? 'is-contain' : '' }}"
                                tabindex="0"
                                role="button"
                                aria-label="Inspect {{ $photo['title'] }}"
                                data-category="{{ $photo['category'] }}"
                                data-category-label="{{ $photo['category_label'] }}"
                                data-location="{{ $photo['location'] }}"
                                data-title="{{ $photo['title'] }}"
                                data-caption="{{ $photo['caption'] }}"
                                data-image="{{ asset($photo['image']) }}"
                            >
                                <img
                                    src="{{ asset($photo['image']) }}"
                                    alt="{{ $photo['title'] }}"
                                    class="sg-gallery-img sg-photo-hq sg-fit-{{ $photo['fit'] ?? 'center' }}"
                                    loading="lazy"
                                    decoding="async"
                                >
                                <span class="sg-gallery-badge">{{ $photo['category_label'] }}</span>
                                <span class="sg-gallery-zoom" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 3 21 3 21 9"/><polyline points="9 21 3 21 3 15"/><line x1="21" y1="3" x2="14" y2="10"/><line x1="3" y1="21" x2="10" y2="14"/></svg>
                                </span>
                                <figcaption class="sg-gallery-overlay">
                                    <span class="sg-gallery-loc">{{ $photo['location'] }}</span>
                                    <h3 class="sg-gallery-caption-title">{{ $photo['title'] }}</h3>
                                </figcaption>
                            </figure>
                        @endforeach
                    </div>
                </div>

                <button id="sg-gallery-next" type="button" class="sg-gallery-arrow sg-gallery-arrow-next" aria-label="Next gallery photos">
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
                </button>
            </div>

            <div id="sg-gallery-dots" class="sg-awards-dots" aria-label="Gallery slides"></div>

            <div style="text-align:center;margin-top:34px;">
                <a href="{{ route('bulletin') }}" class="sg-btn sg-btn-outline-brand">
                    View More Highlights
                    <svg class="arrow-shift" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5l7 7-7 7"/></svg>
                </a>
            </div>
        </div>

        {{-- Full-Screen Gallery Lightbox --}}
        <div id="sg-gallery-lightbox" class="sg-gallery-lightbox" role="dialog" aria-modal="true" aria-labelledby="sg-glb-title">
            <button id="sg-glb-close" type="button" class="sg-glb-close" aria-label="Close gallery viewer">
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
            <button id="sg-glb-prev" type="button" class="sg-glb-nav sg-glb-prev" aria-label="Previous image">
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
            </button>
            <div class="sg-glb-frame">
                <div class="sg-glb-media">
                    <img id="sg-glb-img" src="" alt="">
                </div>
                <div class="sg-glb-info">
                    <div class="sg-glb-meta">
                        <span id="sg-glb-cat" class="sg-glb-tag"></span>
                        <span id="sg-glb-loc" style="color:rgba(255,255,255,0.72);font-size:0.84rem;"></span>
                        <span id="sg-glb-count" class="sg-glb-counter"></span>
                    </div>
                    <h3 id="sg-glb-title" class="sg-heading sg-heading-light" style="font-size:1.75rem;margin-bottom:8px;"></h3>
                    <p id="sg-glb-caption" style="color:rgba(255,255,255,0.8);font-size:0.94rem;margin:0;"></p>
                </div>
            </div>
            <button id="sg-glb-next" type="button" class="sg-glb-nav sg-glb-next" aria-label="Next image">
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
            </button>
        </div>
    </section>
</div>
