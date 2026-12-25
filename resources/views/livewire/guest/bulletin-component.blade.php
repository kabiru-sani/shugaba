<div>
    {{-- Page Hero --}}
    <section class="sg-page-hero">
        <div class="sg-container">
            <div class="sg-breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span>/</span>
                <span class="current">Bulletin &amp; Media</span>
            </div>
            <h1 class="sg-hero-title" style="max-width:820px;margin-bottom:18px;">
                Shugaba <span class="gold-accent">Bulletin</span> &amp; Dispatches
            </h1>
            <p class="sg-lead sg-lead-light" style="max-width:680px;">
                Public service reflections, community project updates, and dispatches documenting progress in security leadership and humanitarian outreach.
            </p>
        </div>
    </section>

    {{-- Articles & Filters --}}
    <section class="sg-section">
        <div class="sg-container">
            <div class="sg-filters" role="tablist" aria-label="Filter bulletin dispatches">
                <button type="button" wire:click="setCategory('all')" class="sg-filter-btn {{ $activeCategory === 'all' ? 'active' : '' }}">All Dispatches</button>
                <button type="button" wire:click="setCategory('Public Service')" class="sg-filter-btn {{ $activeCategory === 'Public Service' ? 'active' : '' }}">Public Service</button>
                <button type="button" wire:click="setCategory('Philanthropy')" class="sg-filter-btn {{ $activeCategory === 'Philanthropy' ? 'active' : '' }}">Philanthropy</button>
                <button type="button" wire:click="setCategory('Infrastructure')" class="sg-filter-btn {{ $activeCategory === 'Infrastructure' ? 'active' : '' }}">Infrastructure</button>
                <button type="button" wire:click="setCategory('Leadership')" class="sg-filter-btn {{ $activeCategory === 'Leadership' ? 'active' : '' }}">Leadership</button>
            </div>

            <div class="sg-cards-grid-2">
                @foreach ($filteredArticles as $article)
                    <article class="sg-initiative-card" wire:key="article-{{ $article['id'] }}">
                        <div class="sg-card-media {{ ($article['fit'] ?? 'center') === 'contain' ? 'sg-card-media-contain' : '' }}" style="height:280px;">
                            <img src="{{ asset($article['image']) }}" alt="{{ $article['title'] }}" class="sg-photo-hq sg-fit-{{ $article['fit'] ?? 'center' }}" loading="lazy" decoding="async">
                            <span class="sg-card-tag">{{ $article['category'] }}</span>
                        </div>
                        <div class="sg-card-body">
                            <div class="sg-card-meta">
                                <span>{{ $article['date'] }}</span>
                                <span>&bull;</span>
                                <span>{{ $article['read_time'] }}</span>
                            </div>
                            <h3 class="sg-card-title">{{ $article['title'] }}</h3>
                            <p class="sg-card-excerpt">{{ $article['excerpt'] }}</p>
                            <div class="sg-card-footer-row">
                                <button type="button" wire:click="openArticle({{ $article['id'] }})" class="sg-card-link">
                                    Read Full Dispatch &rarr;
                                </button>
                                <button
                                    type="button"
                                    class="sg-share-trigger"
                                    data-share-title="{{ $article['title'] }}"
                                    data-share-text="{{ $article['excerpt'] }}"
                                    data-share-url="{{ route('bulletin', ['dispatch' => $article['id']]) }}"
                                    aria-label="Share {{ $article['title'] }}"
                                >
                                    <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/></svg>
                                    <span>Share</span>
                                </button>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            {{-- Verified Press & Public Reference Archive --}}
            <div style="margin-top:72px;">
                <div class="sg-section-head" style="margin-bottom:28px;">
                    <span class="sg-eyebrow">Public Records &amp; Press</span>
                    <h2 class="sg-heading" style="font-size:2.1rem;margin-bottom:8px;">Verified External Archives &amp; Coverage</h2>
                    <p class="sg-lead">Independent biographical records and Nigerian national press coverage documenting CP Usman Musa Shugaba's career.</p>
                </div>

                <div class="sg-cards-grid-2">
                    @foreach ($pressResources as $resource)
                        <a href="{{ $resource['url'] }}" target="_blank" rel="noopener noreferrer" class="sg-pillar-card" style="padding:24px 26px;">
                            <div class="sg-pillar-num">{{ $resource['source'] }}</div>
                            <h3 class="sg-pillar-title" style="font-size:1.28rem;margin-bottom:8px;">{{ $resource['title'] }}</h3>
                            <span class="sg-card-link" style="margin-top:auto;">Open Source &nearr;</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Article Reader Modal --}}
    @if ($selectedArticle)
        <div class="sg-modal-overlay" wire:click.self="closeArticle" role="dialog" aria-modal="true" aria-labelledby="article-modal-title">
            <div class="sg-modal-card">
                <div class="sg-modal-media {{ ($selectedArticle['fit'] ?? 'center') === 'contain' ? 'sg-card-media-contain' : '' }}">
                    <img src="{{ asset($selectedArticle['image']) }}" alt="{{ $selectedArticle['title'] }}" class="sg-photo-hq sg-fit-{{ $selectedArticle['fit'] ?? 'center' }}">
                    <span class="sg-card-tag">{{ $selectedArticle['category'] }}</span>
                    <button type="button" wire:click="closeArticle" class="sg-modal-close" aria-label="Close article">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                    </button>
                </div>
                <div class="sg-modal-body">
                    <div class="sg-card-meta" style="margin-bottom:8px;">
                        <span>{{ $selectedArticle['date'] }}</span>
                        <span>&bull;</span>
                        <span>{{ $selectedArticle['read_time'] }}</span>
                    </div>
                    <h2 id="article-modal-title" class="sg-heading" style="font-size:2.05rem;margin-bottom:20px;">{{ $selectedArticle['title'] }}</h2>
                    @foreach ($selectedArticle['body'] as $paragraph)
                        <p style="color:var(--ink-secondary);line-height:1.85;margin-bottom:16px;">{{ $paragraph }}</p>
                    @endforeach
                    <div style="margin-top:26px;display:flex;gap:12px;flex-wrap:wrap;align-items:center;">
                        <button
                            type="button"
                            class="sg-btn sg-btn-gold sg-share-trigger"
                            style="padding:13px 22px;font-size:0.9rem;"
                            data-share-title="{{ $selectedArticle['title'] }}"
                            data-share-text="{{ $selectedArticle['excerpt'] }}"
                            data-share-url="{{ route('bulletin', ['dispatch' => $selectedArticle['id']]) }}"
                        >
                            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/></svg>
                            <span>Share Dispatch</span>
                        </button>
                        <button type="button" wire:click="closeArticle" class="sg-btn sg-btn-primary">Close Dispatch</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
