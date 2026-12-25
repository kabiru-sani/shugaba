<div>
    {{-- Page Hero --}}
    <section class="sg-page-hero">
        <div class="sg-container">
            <div class="sg-breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span>/</span>
                <span class="current">Initiatives &amp; Philanthropy</span>
            </div>
            <h1 class="sg-hero-title" style="max-width:820px;margin-bottom:18px;">
                Community <span class="gold-accent">Initiatives</span> &amp; Impact
            </h1>
            <p class="sg-lead sg-lead-light" style="max-width:680px;">
                Practical, sustained humanitarian investments in free orphan education, clean water infrastructure, public safety lighting, and youth empowerment across Kaduna and Abuja.
            </p>
        </div>
    </section>

    {{-- Interactive Initiatives Grid --}}
    <section class="sg-section">
        <div class="sg-container">
            <div class="sg-filters" role="tablist" aria-label="Filter initiatives by category">
                <button type="button" wire:click="setCategory('all')" class="sg-filter-btn {{ $activeCategory === 'all' ? 'active' : '' }}">All Initiatives ({{ $counts['all'] }})</button>
                <button type="button" wire:click="setCategory('education')" class="sg-filter-btn {{ $activeCategory === 'education' ? 'active' : '' }}">Education ({{ $counts['education'] }})</button>
                <button type="button" wire:click="setCategory('infrastructure')" class="sg-filter-btn {{ $activeCategory === 'infrastructure' ? 'active' : '' }}">Infrastructure ({{ $counts['infrastructure'] }})</button>
                <button type="button" wire:click="setCategory('youth')" class="sg-filter-btn {{ $activeCategory === 'youth' ? 'active' : '' }}">Youth &amp; Careers ({{ $counts['youth'] }})</button>
                <button type="button" wire:click="setCategory('security')" class="sg-filter-btn {{ $activeCategory === 'security' ? 'active' : '' }}">Security &amp; Peace ({{ $counts['security'] }})</button>
            </div>

            <div class="sg-cards-grid-3" wire:loading.class="sg-loading" wire:target="setCategory">
                @foreach ($filteredInitiatives as $item)
                    <article class="sg-initiative-card" wire:key="initiative-{{ $item['id'] }}">
                        <div class="sg-card-media {{ ($item['fit'] ?? 'center') === 'contain' ? 'sg-card-media-contain' : '' }}">
                            <img src="{{ asset($item['image']) }}" alt="{{ $item['title'] }}" class="sg-photo-hq sg-fit-{{ $item['fit'] ?? 'center' }}" loading="lazy" decoding="async">
                            <span class="sg-card-tag">{{ $item['category_label'] }}</span>
                        </div>
                        <div class="sg-card-body">
                            <div class="sg-card-meta">
                                <span>{{ $item['location'] }}</span>
                            </div>
                            <h3 class="sg-card-title">{{ $item['title'] }}</h3>
                            <p style="font-size:0.8rem;font-weight:700;color:var(--gold);text-transform:uppercase;letter-spacing:0.08em;margin-bottom:10px;">
                                {{ $item['impact'] }}
                            </p>
                            <p class="sg-card-excerpt">{{ $item['summary'] }}</p>
                            <div class="sg-card-footer-row">
                                <button type="button" wire:click="openInitiative({{ $item['id'] }})" class="sg-card-link">
                                    Read Full Overview &rarr;
                                </button>
                                <button
                                    type="button"
                                    class="sg-share-trigger"
                                    data-share-title="{{ $item['title'] }} — CP Usman Musa Shugaba"
                                    data-share-text="{{ $item['summary'] }}"
                                    data-share-url="{{ route('initiatives', ['item' => $item['id']]) }}"
                                    aria-label="Share {{ $item['title'] }}"
                                >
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

    {{-- Detail Modal --}}
    @if ($selectedInitiative)
        <div class="sg-modal-overlay" wire:click.self="closeInitiative" role="dialog" aria-modal="true" aria-labelledby="initiative-modal-title">
            <div class="sg-modal-card">
                <div class="sg-modal-media {{ ($selectedInitiative['fit'] ?? 'center') === 'contain' ? 'sg-card-media-contain' : '' }}">
                    <img src="{{ asset($selectedInitiative['image']) }}" alt="{{ $selectedInitiative['title'] }}" class="sg-photo-hq sg-fit-{{ $selectedInitiative['fit'] ?? 'center' }}">
                    <span class="sg-card-tag">{{ $selectedInitiative['category_label'] }}</span>
                    <button type="button" wire:click="closeInitiative" class="sg-modal-close" aria-label="Close modal">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                    </button>
                </div>
                <div class="sg-modal-body">
                    <div class="sg-card-meta" style="margin-bottom:8px;">
                        <span>{{ $selectedInitiative['location'] }}</span>
                        <span>&bull;</span>
                        <span style="color:var(--gold);">{{ $selectedInitiative['impact'] }}</span>
                    </div>
                    <h2 id="initiative-modal-title" class="sg-heading" style="font-size:2rem;margin-bottom:16px;">{{ $selectedInitiative['title'] }}</h2>
                    <p style="color:var(--ink-secondary);line-height:1.85;margin-bottom:28px;">
                        {{ $selectedInitiative['details'] }}
                    </p>
                    <div style="display:flex;gap:12px;flex-wrap:wrap;align-items:center;">
                        <a href="{{ route('contact') }}" class="sg-btn sg-btn-primary">Partner or Inquire</a>
                        <button
                            type="button"
                            class="sg-btn sg-btn-outline-brand sg-share-trigger"
                            style="padding:13px 22px;font-size:0.9rem;"
                            data-share-title="{{ $selectedInitiative['title'] }} — CP Usman Musa Shugaba"
                            data-share-text="{{ $selectedInitiative['summary'] }}"
                            data-share-url="{{ route('initiatives', ['item' => $selectedInitiative['id']]) }}"
                        >
                            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/></svg>
                            <span>Share Initiative</span>
                        </button>
                        <button type="button" wire:click="closeInitiative" class="sg-btn sg-btn-outline-brand">Close</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
