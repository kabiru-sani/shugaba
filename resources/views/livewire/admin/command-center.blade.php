<div class="adm-shell">
    {{-- Mobile Backdrop --}}
    <div class="adm-backdrop-mobile {{ $mobileSidebarOpen ? 'open' : '' }}" wire:click="$set('mobileSidebarOpen', false)"></div>

    {{-- =====================================================================
         SOVEREIGN MIDNIGHT SIDEBAR (#020144 -> #030163)
    ====================================================================== --}}
    <aside class="adm-sidebar {{ $mobileSidebarOpen ? 'open' : '' }}" aria-label="Admin navigation">
        <div class="adm-sidebar-head">
            <span class="adm-crest" aria-hidden="true">UMS</span>
            <div>
                <div class="adm-sidebar-brand-name">Shugaba CMS</div>
                <div class="adm-sidebar-brand-sub">Executive Studio</div>
            </div>
        </div>

        <nav class="adm-sidebar-nav">
            <div class="adm-nav-group">Command</div>
            <button type="button" wire:click="setTab('overview')" class="adm-nav-btn {{ $tab === 'overview' ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/></svg>
                <span>Overview</span>
            </button>

            <div class="adm-nav-group">Content Studios</div>
            <button type="button" wire:click="setTab('settings')" class="adm-nav-btn {{ $tab === 'settings' ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                <span>Hero &amp; Site Identity</span>
            </button>

            <button type="button" wire:click="setTab('initiatives')" class="adm-nav-btn {{ $tab === 'initiatives' ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                <span>Initiatives</span>
                <span class="adm-nav-badge">{{ $stats['initiatives_total'] }}</span>
            </button>

            <button type="button" wire:click="setTab('dispatches')" class="adm-nav-btn {{ $tab === 'dispatches' ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2Zm0 0a2 2 0 0 1-2-2v-9c0-1.1.9-2 2-2h2"/><path d="M18 14h-8"/><path d="M15 18h-5"/><path d="M10 6h8v4h-8V6Z"/></svg>
                <span>Bulletin &amp; Press</span>
                <span class="adm-nav-badge">{{ $stats['dispatches_total'] }}</span>
            </button>

            <button type="button" wire:click="setTab('awards')" class="adm-nav-btn {{ $tab === 'awards' ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="7"/><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"/></svg>
                <span>Awards Vault</span>
                <span class="adm-nav-badge">{{ $stats['awards_total'] }}</span>
            </button>

            <button type="button" wire:click="setTab('gallery')" class="adm-nav-btn {{ $tab === 'gallery' ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                <span>Visual Gallery</span>
                <span class="adm-nav-badge">{{ $stats['gallery_total'] }}</span>
            </button>

            <div class="adm-nav-group">Communications</div>
            <button type="button" wire:click="setTab('inbox')" class="adm-nav-btn {{ $tab === 'inbox' ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                <span>Correspondence</span>
                @if ($stats['messages_unread'] > 0)
                    <span class="adm-nav-badge adm-nav-badge-gold">{{ $stats['messages_unread'] }}</span>
                @else
                    <span class="adm-nav-badge">{{ $stats['messages_total'] }}</span>
                @endif
            </button>

            <div class="adm-nav-group">System</div>
            <button type="button" wire:click="setTab('account')" class="adm-nav-btn {{ $tab === 'account' ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                <span>Account &amp; Security</span>
            </button>
        </nav>

        <div class="adm-sidebar-foot">
            <div class="adm-user-chip">
                <div class="adm-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'AD', 0, 2)) }}</div>
                <div style="min-width:0;">
                    <div style="font-size:0.84rem;font-weight:700;color:#fff;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ auth()->user()->name }}</div>
                    <div style="font-size:0.72rem;color:rgba(255,255,255,0.62);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ auth()->user()->email }}</div>
                </div>
            </div>

            <div class="adm-sidebar-actions">
                <a href="{{ route('home') }}" target="_blank" class="adm-side-link">Live Site &nearr;</a>
                <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                    @csrf
                    <button type="submit" class="adm-side-link">Sign Out</button>
                </form>
            </div>
        </div>
    </aside>

    {{-- =====================================================================
         MAIN WORKSPACE
    ====================================================================== --}}
    <div class="adm-main">
        <header class="adm-topbar">
            <div class="adm-topbar-left">
                <button type="button" class="adm-mobile-menu" wire:click="$toggle('mobileSidebarOpen')" aria-label="Toggle sidebar">
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
                </button>
                <div>
                    <h1 class="adm-page-title">
                        @switch($tab)
                            @case('settings') Hero &amp; Site Identity @break
                            @case('initiatives') Initiatives Studio @break
                            @case('dispatches') Bulletin &amp; Press Studio @break
                            @case('awards') Awards &amp; Honours Vault @break
                            @case('gallery') Visual Gallery Manager @break
                            @case('inbox') Correspondence Inbox @break
                            @case('account') Account &amp; Security @break
                            @default Executive Overview
                        @endswitch
                    </h1>
                    <div class="adm-page-sub">Office of CP Usman Musa Shugaba &bull; Live Content Management</div>
                </div>
            </div>

            <div class="adm-topbar-right">
                @if ($tab === 'initiatives')
                    <button type="button" wire:click="openCreate('initiative')" class="adm-btn adm-btn-gold">+ New Initiative</button>
                @elseif ($tab === 'dispatches')
                    <button type="button" wire:click="openCreate('dispatch')" class="adm-btn adm-btn-gold">+ New Dispatch</button>
                @elseif ($tab === 'awards')
                    <button type="button" wire:click="openCreate('award')" class="adm-btn adm-btn-gold">+ Add Award</button>
                @elseif ($tab === 'gallery')
                    <button type="button" wire:click="openCreate('gallery')" class="adm-btn adm-btn-gold">+ Upload Photo</button>
                @elseif ($tab === 'overview')
                    <button type="button" wire:click="openCreate('dispatch')" class="adm-btn adm-btn-gold">+ Publish Dispatch</button>
                @endif
                <a href="{{ route('home') }}" target="_blank" class="adm-btn adm-btn-ghost">Preview Site &nearr;</a>
            </div>
        </header>

        <main class="adm-content">
            {{-- =============================================================
                 TAB 1: OVERVIEW BENTO DASHBOARD
            ============================================================== --}}
            @if ($tab === 'overview')
                <div class="adm-kpi-grid">
                    <div class="adm-kpi-card adm-kpi-card-featured">
                        <div class="adm-kpi-top">
                            <span class="adm-kpi-label">Live Initiatives</span>
                            <span class="adm-kpi-icon">
                                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                            </span>
                        </div>
                        <div class="adm-kpi-num">{{ $stats['initiatives_live'] }}</div>
                        <div class="adm-kpi-meta">{{ $stats['initiatives_total'] }} total programmes tracked</div>
                    </div>

                    <div class="adm-kpi-card">
                        <div class="adm-kpi-top">
                            <span class="adm-kpi-label">Bulletin Dispatches</span>
                            <span class="adm-kpi-icon">
                                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                            </span>
                        </div>
                        <div class="adm-kpi-num">{{ $stats['dispatches_live'] }}</div>
                        <div class="adm-kpi-meta">{{ $stats['dispatches_total'] }} published press stories</div>
                    </div>

                    <div class="adm-kpi-card">
                        <div class="adm-kpi-top">
                            <span class="adm-kpi-label">Visual &amp; Awards</span>
                            <span class="adm-kpi-icon">
                                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="7"/><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"/></svg>
                            </span>
                        </div>
                        <div class="adm-kpi-num">{{ $stats['gallery_total'] + $stats['awards_total'] }}</div>
                        <div class="adm-kpi-meta">{{ $stats['awards_total'] }} awards &bull; {{ $stats['gallery_total'] }} gallery photos</div>
                    </div>

                    <div class="adm-kpi-card">
                        <div class="adm-kpi-top">
                            <span class="adm-kpi-label">Inbox Messages</span>
                            <span class="adm-kpi-icon">
                                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                            </span>
                        </div>
                        <div class="adm-kpi-num">{{ $stats['messages_unread'] }}</div>
                        <div class="adm-kpi-meta">unread of {{ $stats['messages_total'] }} inquiries</div>
                    </div>
                </div>

                <div class="adm-two-col">
                    {{-- Recent Correspondence --}}
                    <div class="adm-panel">
                        <div class="adm-panel-head">
                            <h2 class="adm-panel-title">Recent Correspondence</h2>
                            <button type="button" wire:click="setTab('inbox')" class="adm-btn adm-btn-ghost adm-btn-sm">Open Inbox &rarr;</button>
                        </div>
                        <div class="adm-panel-body">
                            @forelse ($messages->take(4) as $msg)
                                <button type="button" wire:click="setTab('inbox'); selectMessage({{ $msg->id }})" class="adm-msg-row {{ ! $msg->is_read ? 'unread' : '' }}">
                                    <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:4px;">
                                        <strong style="font-size:0.9rem;color:var(--brand-ink);">{{ $msg->name }}</strong>
                                        <span class="adm-pill {{ ! $msg->is_read ? 'adm-pill-gold' : 'adm-pill-brand' }}">{{ ! $msg->is_read ? 'New' : $msg->category }}</span>
                                    </div>
                                    <div style="font-size:0.8rem;color:var(--ink-muted);margin-bottom:6px;">{{ $msg->organization ?: $msg->email }} &bull; {{ $msg->created_at->diffForHumans() }}</div>
                                    <p style="margin:0;font-size:0.84rem;color:var(--ink-2);display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">{{ $msg->message }}</p>
                                </button>
                            @empty
                                <p style="color:var(--ink-muted);font-size:0.9rem;margin:0;">No inquiries yet. Messages submitted on the Contact page will appear here immediately.</p>
                            @endforelse
                        </div>
                    </div>

                    {{-- Quick Publishing Studio --}}
                    <div class="adm-panel">
                        <div class="adm-panel-head">
                            <h2 class="adm-panel-title">Quick Publishing Actions</h2>
                        </div>
                        <div class="adm-panel-body">
                            <div class="adm-quick-grid">
                                <button type="button" wire:click="openCreate('initiative')" class="adm-quick-tile">
                                    <div class="adm-quick-title">+ Add Initiative</div>
                                    <div class="adm-quick-sub">Publish education, water, or youth project</div>
                                </button>
                                <button type="button" wire:click="openCreate('dispatch')" class="adm-quick-tile">
                                    <div class="adm-quick-title">+ Write Dispatch</div>
                                    <div class="adm-quick-sub">Post official update to Bulletin</div>
                                </button>
                                <button type="button" wire:click="openCreate('award')" class="adm-quick-tile">
                                    <div class="adm-quick-title">+ Add Award Plaque</div>
                                    <div class="adm-quick-sub">Showcase new honour on homepage</div>
                                </button>
                                <button type="button" wire:click="openCreate('gallery')" class="adm-quick-tile">
                                    <div class="adm-quick-title">+ Upload Gallery Photo</div>
                                    <div class="adm-quick-sub">Add high-res moment to Visual Journey</div>
                                </button>
                            </div>

                            <div style="margin-top:20px;padding:18px;border-radius:14px;background:linear-gradient(135deg,#020144,#030163);color:#fff;">
                                <div style="font-size:0.7rem;font-weight:700;letter-spacing:0.16em;text-transform:uppercase;color:var(--gold-light);margin-bottom:6px;">Hero &amp; Identity Editor</div>
                                <p style="font-size:0.84rem;color:rgba(255,255,255,0.8);margin:0 0 14px;">Update the Hero portrait, headline, 4 impact counters, signature quote, or office details in real time.</p>
                                <button type="button" wire:click="setTab('settings')" class="adm-btn adm-btn-gold adm-btn-sm">Edit Site Identity &rarr;</button>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            {{-- =============================================================
                 TAB 2: HERO & SITE IDENTITY STUDIO
            ============================================================== --}}
            @if ($tab === 'settings')
                <form wire:submit="saveSettings">
                    <div class="adm-panel">
                        <div class="adm-panel-head">
                            <h2 class="adm-panel-title">Hero Section &amp; Portrait</h2>
                            <button type="submit" class="adm-btn adm-btn-primary">
                                <span wire:loading.remove wire:target="saveSettings">Publish Changes Live</span>
                                <span wire:loading wire:target="saveSettings">Saving...</span>
                            </button>
                        </div>
                        <div class="adm-panel-body">
                            <div class="adm-field">
                                <label class="adm-label">Primary Hero Portrait</label>
                                <div class="adm-upload-zone">
                                    <div class="adm-upload-preview">
                                        @if ($heroPhotoUpload)
                                            <img src="{{ $heroPhotoUpload->temporaryUrl() }}" alt="Preview">
                                        @else
                                            <img src="{{ asset($settingsForm['hero_image'] ?? 'assets/images/shugaba/photos/hero-cp-uniform-hd.jpg') }}" alt="Hero Portrait">
                                        @endif
                                    </div>
                                    <div style="flex:1;">
                                        <div style="font-size:0.86rem;font-weight:600;color:var(--brand-ink);margin-bottom:6px;">Upload New Hero Portrait (JPG / PNG / WebP, max 5MB)</div>
                                        <input type="file" wire:model="heroPhotoUpload" accept="image/*" style="font-size:0.82rem;">
                                        @error('heroPhotoUpload') <span class="adm-error">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="adm-field">
                                <label class="adm-label">Top Credential Badge</label>
                                <input type="text" wire:model="settingsForm.hero_badge" class="adm-input">
                            </div>

                            <div class="adm-form-grid">
                                <div class="adm-field">
                                    <label class="adm-label">Hero Main Title</label>
                                    <input type="text" wire:model="settingsForm.hero_title_main" class="adm-input" required>
                                </div>
                                <div class="adm-field">
                                    <label class="adm-label">Hero Gold Accent Name</label>
                                    <input type="text" wire:model="settingsForm.hero_title_accent" class="adm-input">
                                </div>
                            </div>

                            <div class="adm-field">
                                <label class="adm-label">Hero Motto</label>
                                <input type="text" wire:model="settingsForm.hero_motto" class="adm-input" required>
                            </div>

                            <div class="adm-field" style="margin-bottom:0;">
                                <label class="adm-label">Hero Executive Summary</label>
                                <textarea rows="3" wire:model="settingsForm.hero_desc" class="adm-textarea" required></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="adm-panel">
                        <div class="adm-panel-head">
                            <h2 class="adm-panel-title">Homepage Impact Metrics (4 Cards)</h2>
                        </div>
                        <div class="adm-panel-body">
                            <div class="adm-form-grid">
                                @foreach ([1, 2, 3, 4] as $n)
                                    <div style="padding:18px;border-radius:14px;background:var(--brand-tint);border:1px solid var(--brand-border);">
                                        <div style="font-size:0.72rem;font-weight:700;letter-spacing:0.14em;text-transform:uppercase;color:var(--brand);margin-bottom:12px;">Metric Card 0{{ $n }}</div>
                                        <div class="adm-form-grid" style="gap:10px;">
                                            <div class="adm-field" style="margin-bottom:10px;">
                                                <label class="adm-label">Number</label>
                                                <input type="text" wire:model="settingsForm.stat_{{ $n }}_num" class="adm-input">
                                            </div>
                                            <div class="adm-field" style="margin-bottom:10px;">
                                                <label class="adm-label">Suffix (+ / s)</label>
                                                <input type="text" wire:model="settingsForm.stat_{{ $n }}_suffix" class="adm-input">
                                            </div>
                                        </div>
                                        <div class="adm-field" style="margin-bottom:10px;">
                                            <label class="adm-label">Label</label>
                                            <input type="text" wire:model="settingsForm.stat_{{ $n }}_label" class="adm-input">
                                        </div>
                                        <div class="adm-field" style="margin-bottom:0;">
                                            <label class="adm-label">Short Caption</label>
                                            <input type="text" wire:model="settingsForm.stat_{{ $n }}_desc" class="adm-input">
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="adm-two-col">
                        <div class="adm-panel">
                            <div class="adm-panel-head">
                                <h2 class="adm-panel-title">Signature Quote &amp; Biography Preview</h2>
                            </div>
                            <div class="adm-panel-body">
                                <div class="adm-field">
                                    <label class="adm-label">Signature Statesman Quote</label>
                                    <textarea rows="3" wire:model="settingsForm.quote_text" class="adm-textarea"></textarea>
                                </div>
                                <div class="adm-field">
                                    <label class="adm-label">Quote Attribution</label>
                                    <input type="text" wire:model="settingsForm.quote_author" class="adm-input">
                                </div>
                                <div class="adm-field">
                                    <label class="adm-label">Biography Preview Heading</label>
                                    <input type="text" wire:model="settingsForm.bio_heading" class="adm-input">
                                </div>
                                <div class="adm-field">
                                    <label class="adm-label">Biography Lead Paragraph</label>
                                    <textarea rows="3" wire:model="settingsForm.bio_lead" class="adm-textarea"></textarea>
                                </div>
                                <div class="adm-field" style="margin-bottom:0;">
                                    <label class="adm-label">Biography Narrative Body</label>
                                    <textarea rows="4" wire:model="settingsForm.bio_body" class="adm-textarea"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="adm-panel">
                            <div class="adm-panel-head">
                                <h2 class="adm-panel-title">Office Contact &amp; Footer</h2>
                            </div>
                            <div class="adm-panel-body">
                                <div class="adm-field">
                                    <label class="adm-label">Official Contact Email</label>
                                    <input type="email" wire:model="settingsForm.contact_email" class="adm-input" required>
                                </div>
                                <div class="adm-field">
                                    <label class="adm-label">Office Locations</label>
                                    <input type="text" wire:model="settingsForm.contact_locations" class="adm-input">
                                </div>
                                <div class="adm-field">
                                    <label class="adm-label">Correspondence Hours</label>
                                    <input type="text" wire:model="settingsForm.contact_hours" class="adm-input">
                                </div>
                                <div class="adm-field" style="margin-bottom:22px;">
                                    <label class="adm-label">Footer Brand Statement</label>
                                    <textarea rows="3" wire:model="settingsForm.footer_tagline" class="adm-textarea"></textarea>
                                </div>
                                <button type="submit" class="adm-btn adm-btn-primary" style="width:100%;">Save All Site Settings</button>
                            </div>
                        </div>
                    </div>
                </form>
            @endif

            {{-- =============================================================
                 TAB 3: INITIATIVES STUDIO
            ============================================================== --}}
            @if ($tab === 'initiatives')
                <div class="adm-toolbar">
                    <div class="adm-search-wrap">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        <input type="text" wire:model.live.debounce.250ms="search" class="adm-search-input" placeholder="Search initiatives by title or location...">
                    </div>
                    <button type="button" wire:click="openCreate('initiative')" class="adm-btn adm-btn-primary">+ Create Initiative</button>
                </div>

                <div class="adm-item-grid">
                    @foreach ($initiatives as $item)
                        <article class="adm-item-card" wire:key="adm-init-{{ $item->id }}">
                            <div class="adm-item-thumb {{ $item->fit === 'contain' ? 'is-contain' : '' }}">
                                <img src="{{ asset($item->image) }}" alt="{{ $item->title }}">
                            </div>
                            <div class="adm-item-body">
                                <div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;">
                                    <span class="adm-pill adm-pill-brand">{{ $item->category_label }}</span>
                                    <span class="adm-pill {{ $item->is_published ? 'adm-pill-live' : 'adm-pill-draft' }}">{{ $item->is_published ? 'Live' : 'Draft' }}</span>
                                    @if ($item->is_featured)
                                        <span class="adm-pill adm-pill-gold">Featured</span>
                                    @endif
                                </div>
                                <h3 class="adm-item-title">{{ $item->title }}</h3>
                                <p class="adm-item-excerpt">{{ $item->summary }}</p>
                                <div class="adm-item-actions">
                                    <div style="display:flex;gap:6px;">
                                        <button type="button" wire:click="openEdit('initiative', {{ $item->id }})" class="adm-btn adm-btn-ghost adm-btn-sm">Edit</button>
                                        <button type="button" wire:click="toggleFeatured('initiative', {{ $item->id }})" class="adm-btn adm-btn-ghost adm-btn-sm">{{ $item->is_featured ? 'Unfeature' : 'Feature' }}</button>
                                    </div>
                                    <div style="display:flex;gap:6px;">
                                        <button type="button" wire:click="togglePublish('initiative', {{ $item->id }})" class="adm-btn adm-btn-ghost adm-btn-sm">{{ $item->is_published ? 'Hide' : 'Publish' }}</button>
                                        <button type="button" wire:click="deleteItem('initiative', {{ $item->id }})" wire:confirm="Delete this initiative permanently?" class="adm-btn adm-btn-danger adm-btn-sm">Delete</button>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif

            {{-- =============================================================
                 TAB 4: BULLETIN & PRESS STUDIO
            ============================================================== --}}
            @if ($tab === 'dispatches')
                <div class="adm-toolbar">
                    <div class="adm-search-wrap">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        <input type="text" wire:model.live.debounce.250ms="search" class="adm-search-input" placeholder="Search dispatches...">
                    </div>
                    <button type="button" wire:click="openCreate('dispatch')" class="adm-btn adm-btn-primary">+ Write New Dispatch</button>
                </div>

                <div class="adm-item-grid">
                    @foreach ($dispatches as $article)
                        <article class="adm-item-card" wire:key="adm-disp-{{ $article->id }}">
                            <div class="adm-item-thumb {{ $article->fit === 'contain' ? 'is-contain' : '' }}">
                                <img src="{{ asset($article->image) }}" alt="{{ $article->title }}">
                            </div>
                            <div class="adm-item-body">
                                <div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;">
                                    <span class="adm-pill adm-pill-brand">{{ $article->category }}</span>
                                    <span class="adm-pill {{ $article->is_published ? 'adm-pill-live' : 'adm-pill-draft' }}">{{ $article->is_published ? 'Live' : 'Draft' }}</span>
                                    @if ($article->is_featured)
                                        <span class="adm-pill adm-pill-gold">Homepage</span>
                                    @endif
                                </div>
                                <h3 class="adm-item-title">{{ $article->title }}</h3>
                                <p class="adm-item-excerpt">{{ $article->excerpt }}</p>
                                <div class="adm-item-actions">
                                    <div style="display:flex;gap:6px;">
                                        <button type="button" wire:click="openEdit('dispatch', {{ $article->id }})" class="adm-btn adm-btn-ghost adm-btn-sm">Edit</button>
                                        <button type="button" wire:click="toggleFeatured('dispatch', {{ $article->id }})" class="adm-btn adm-btn-ghost adm-btn-sm">{{ $article->is_featured ? 'Unpin' : 'Pin' }}</button>
                                    </div>
                                    <div style="display:flex;gap:6px;">
                                        <button type="button" wire:click="togglePublish('dispatch', {{ $article->id }})" class="adm-btn adm-btn-ghost adm-btn-sm">{{ $article->is_published ? 'Hide' : 'Publish' }}</button>
                                        <button type="button" wire:click="deleteItem('dispatch', {{ $article->id }})" wire:confirm="Delete this dispatch permanently?" class="adm-btn adm-btn-danger adm-btn-sm">Delete</button>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif

            {{-- =============================================================
                 TAB 5: AWARDS & HONOURS VAULT
            ============================================================== --}}
            @if ($tab === 'awards')
                <div class="adm-toolbar">
                    <div class="adm-search-wrap">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        <input type="text" wire:model.live.debounce.250ms="search" class="adm-search-input" placeholder="Search awards & honours...">
                    </div>
                    <button type="button" wire:click="openCreate('award')" class="adm-btn adm-btn-primary">+ Add Award Plaque</button>
                </div>

                <div class="adm-item-grid">
                    @foreach ($awards as $award)
                        <article class="adm-item-card" wire:key="adm-award-{{ $award->id }}">
                            <div class="adm-item-thumb is-contain">
                                <img src="{{ asset($award->image) }}" alt="{{ $award->title }}">
                            </div>
                            <div class="adm-item-body">
                                <div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;">
                                    <span class="adm-pill adm-pill-gold">{{ $award->year_label }}</span>
                                    <span class="adm-pill adm-pill-brand">{{ $award->category }}</span>
                                    <span class="adm-pill {{ $award->is_published ? 'adm-pill-live' : 'adm-pill-draft' }}">{{ $award->is_published ? 'Live' : 'Draft' }}</span>
                                </div>
                                <h3 class="adm-item-title">{{ $award->title }}</h3>
                                <p class="adm-item-excerpt">{{ $award->issuer }}</p>
                                <div class="adm-item-actions">
                                    <button type="button" wire:click="openEdit('award', {{ $award->id }})" class="adm-btn adm-btn-ghost adm-btn-sm">Edit</button>
                                    <div style="display:flex;gap:6px;">
                                        <button type="button" wire:click="togglePublish('award', {{ $award->id }})" class="adm-btn adm-btn-ghost adm-btn-sm">{{ $award->is_published ? 'Hide' : 'Publish' }}</button>
                                        <button type="button" wire:click="deleteItem('award', {{ $award->id }})" wire:confirm="Remove this award permanently?" class="adm-btn adm-btn-danger adm-btn-sm">Delete</button>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif

            {{-- =============================================================
                 TAB 6: VISUAL GALLERY MANAGER
            ============================================================== --}}
            @if ($tab === 'gallery')
                <div class="adm-toolbar">
                    <div class="adm-search-wrap">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        <input type="text" wire:model.live.debounce.250ms="search" class="adm-search-input" placeholder="Search gallery photos...">
                    </div>
                    <button type="button" wire:click="openCreate('gallery')" class="adm-btn adm-btn-primary">+ Upload Gallery Photo</button>
                </div>

                <div class="adm-item-grid">
                    @foreach ($galleryItems as $photo)
                        <article class="adm-item-card" wire:key="adm-gal-{{ $photo->id }}">
                            <div class="adm-item-thumb {{ $photo->fit === 'contain' ? 'is-contain' : '' }}">
                                <img src="{{ asset($photo->image) }}" alt="{{ $photo->title }}">
                            </div>
                            <div class="adm-item-body">
                                <div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;">
                                    <span class="adm-pill adm-pill-brand">{{ $photo->category_label }}</span>
                                    <span class="adm-pill {{ $photo->is_published ? 'adm-pill-live' : 'adm-pill-draft' }}">{{ $photo->is_published ? 'Live' : 'Hidden' }}</span>
                                </div>
                                <h3 class="adm-item-title">{{ $photo->title }}</h3>
                                <p class="adm-item-excerpt">{{ $photo->location }} &bull; {{ $photo->caption }}</p>
                                <div class="adm-item-actions">
                                    <button type="button" wire:click="openEdit('gallery', {{ $photo->id }})" class="adm-btn adm-btn-ghost adm-btn-sm">Edit</button>
                                    <div style="display:flex;gap:6px;">
                                        <button type="button" wire:click="togglePublish('gallery', {{ $photo->id }})" class="adm-btn adm-btn-ghost adm-btn-sm">{{ $photo->is_published ? 'Hide' : 'Show' }}</button>
                                        <button type="button" wire:click="deleteItem('gallery', {{ $photo->id }})" wire:confirm="Delete this photo from the gallery?" class="adm-btn adm-btn-danger adm-btn-sm">Delete</button>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif

            {{-- =============================================================
                 TAB 7: CORRESPONDENCE INBOX
            ============================================================== --}}
            @if ($tab === 'inbox')
                <div class="adm-toolbar">
                    <div class="adm-search-wrap">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        <input type="text" wire:model.live.debounce.250ms="search" class="adm-search-input" placeholder="Search sender, email, or message...">
                    </div>
                    <div style="display:flex;gap:8px;">
                        <button type="button" wire:click="$set('inboxFilter', 'all')" class="adm-btn {{ $inboxFilter === 'all' ? 'adm-btn-primary' : 'adm-btn-ghost' }} adm-btn-sm">All ({{ $stats['messages_total'] }})</button>
                        <button type="button" wire:click="$set('inboxFilter', 'unread')" class="adm-btn {{ $inboxFilter === 'unread' ? 'adm-btn-gold' : 'adm-btn-ghost' }} adm-btn-sm">Unread ({{ $stats['messages_unread'] }})</button>
                    </div>
                </div>

                <div class="adm-inbox-grid">
                    <div>
                        @forelse ($messages as $msg)
                            <button type="button" wire:click="selectMessage({{ $msg->id }})" class="adm-msg-row {{ ! $msg->is_read ? 'unread' : '' }} {{ $selectedMessage && $selectedMessage->id === $msg->id ? 'selected' : '' }}">
                                <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:4px;">
                                    <strong style="font-size:0.92rem;color:var(--brand-ink);">{{ $msg->name }}</strong>
                                    <span class="adm-pill {{ ! $msg->is_read ? 'adm-pill-gold' : 'adm-pill-brand' }}">{{ ! $msg->is_read ? 'Unread' : $msg->category }}</span>
                                </div>
                                <div style="font-size:0.78rem;color:var(--ink-muted);margin-bottom:6px;">{{ $msg->email }} &bull; {{ $msg->created_at->diffForHumans() }}</div>
                                <p style="margin:0;font-size:0.83rem;color:var(--ink-2);display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">{{ $msg->message }}</p>
                            </button>
                        @empty
                            <div class="adm-panel"><div class="adm-panel-body" style="color:var(--ink-muted);">No matching correspondence found.</div></div>
                        @endforelse
                    </div>

                    <div class="adm-panel">
                        @if ($selectedMessage)
                            <div class="adm-panel-head">
                                <div>
                                    <span class="adm-pill adm-pill-brand" style="margin-bottom:6px;">{{ $selectedMessage->category }}</span>
                                    <h2 class="adm-panel-title">{{ $selectedMessage->name }}</h2>
                                    <div style="font-size:0.82rem;color:var(--ink-muted);margin-top:2px;">
                                        {{ $selectedMessage->email }}
                                        @if ($selectedMessage->organization) &bull; {{ $selectedMessage->organization }} @endif
                                    </div>
                                </div>
                                <div style="display:flex;gap:8px;">
                                    <button type="button" wire:click="toggleMessageRead({{ $selectedMessage->id }})" class="adm-btn adm-btn-ghost adm-btn-sm">{{ $selectedMessage->is_read ? 'Mark Unread' : 'Mark Read' }}</button>
                                    <button type="button" wire:click="deleteMessage({{ $selectedMessage->id }})" wire:confirm="Delete this message?" class="adm-btn adm-btn-danger adm-btn-sm">Delete</button>
                                </div>
                            </div>
                            <div class="adm-panel-body">
                                <div style="font-size:0.76rem;color:var(--ink-muted);margin-bottom:14px;">Received {{ $selectedMessage->created_at->format('F j, Y \a\t g:i A') }}</div>
                                <div style="padding:20px;border-radius:14px;background:var(--brand-tint);color:var(--ink);font-size:0.95rem;line-height:1.8;white-space:pre-line;margin-bottom:22px;">{{ $selectedMessage->message }}</div>
                                <a href="mailto:{{ $selectedMessage->email }}?subject={{ rawurlencode('Re: ' . $selectedMessage->category . ' — Office of CP Usman Musa Shugaba') }}" class="adm-btn adm-btn-primary">
                                    Reply via Official Email &nearr;
                                </a>
                            </div>
                        @else
                            <div class="adm-panel-body" style="color:var(--ink-muted);">Select a message from the left to inspect its full correspondence.</div>
                        @endif
                    </div>
                </div>
            @endif

            {{-- =============================================================
                 TAB 8: ACCOUNT & SECURITY
            ============================================================== --}}
            @if ($tab === 'account')
                <div class="adm-two-col">
                    <div class="adm-panel">
                        <div class="adm-panel-head">
                            <h2 class="adm-panel-title">Executive Profile</h2>
                        </div>
                        <div class="adm-panel-body">
                            <form wire:submit="saveProfile">
                                <div class="adm-field">
                                    <label class="adm-label">Administrator Name</label>
                                    <input type="text" wire:model="profileName" class="adm-input" required>
                                    @error('profileName') <span class="adm-error">{{ $message }}</span> @enderror
                                </div>
                                <div class="adm-field">
                                    <label class="adm-label">Sign-In Email Address</label>
                                    <input type="email" wire:model="profileEmail" class="adm-input" required>
                                    @error('profileEmail') <span class="adm-error">{{ $message }}</span> @enderror
                                </div>
                                <button type="submit" class="adm-btn adm-btn-primary">Update Profile</button>
                            </form>
                        </div>
                    </div>

                    <div class="adm-panel">
                        <div class="adm-panel-head">
                            <h2 class="adm-panel-title">Change Password</h2>
                        </div>
                        <div class="adm-panel-body">
                            <form wire:submit="updatePassword">
                                <div class="adm-field">
                                    <label class="adm-label">Current Password</label>
                                    <input type="password" wire:model="currentPassword" class="adm-input" required>
                                    @error('currentPassword') <span class="adm-error">{{ $message }}</span> @enderror
                                </div>
                                <div class="adm-field">
                                    <label class="adm-label">New Password (min 8 characters)</label>
                                    <input type="password" wire:model="newPassword" class="adm-input" required>
                                    @error('newPassword') <span class="adm-error">{{ $message }}</span> @enderror
                                </div>
                                <div class="adm-field">
                                    <label class="adm-label">Confirm New Password</label>
                                    <input type="password" wire:model="newPasswordConfirmation" class="adm-input" required>
                                </div>
                                <button type="submit" class="adm-btn adm-btn-gold">Update Security Password</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endif
        </main>
    </div>

    {{-- =====================================================================
         SLIDE-OVER EDITORIAL STUDIO DRAWER (CREATE / EDIT)
    ====================================================================== --}}
    @if ($drawerOpen)
        <div class="adm-drawer-overlay" wire:click.self="closeDrawer" role="dialog" aria-modal="true">
            <div class="adm-drawer-panel">
                <div class="adm-drawer-head">
                    <div>
                        <div style="font-size:0.7rem;font-weight:700;letter-spacing:0.16em;text-transform:uppercase;color:var(--gold-light);margin-bottom:3px;">
                            {{ $editingId ? 'Edit Record' : 'Create New' }}
                        </div>
                        <h3 class="font-display" style="font-size:1.6rem;margin:0;color:#fff;">
                            @if ($drawerType === 'initiative') Initiative Studio
                            @elseif ($drawerType === 'dispatch') Bulletin Dispatch Studio
                            @elseif ($drawerType === 'award') Award &amp; Honour Vault
                            @elseif ($drawerType === 'gallery') Gallery Photo Studio
                            @endif
                        </h3>
                    </div>
                    <button type="button" wire:click="closeDrawer" class="adm-side-link" style="width:38px;height:38px;border-radius:50%;padding:0;" aria-label="Close drawer">&times;</button>
                </div>

                <div class="adm-drawer-body">
                    {{-- INITIATIVE FORM --}}
                    @if ($drawerType === 'initiative')
                        <form id="drawer-form" wire:submit="saveInitiative">
                            <div class="adm-field">
                                <label class="adm-label">Photo Upload (or keep current)</label>
                                <div class="adm-upload-zone">
                                    <div class="adm-upload-preview">
                                        <img src="{{ $photoUpload ? $photoUpload->temporaryUrl() : asset($initiativeForm['image']) }}" alt="Preview">
                                    </div>
                                    <div style="flex:1;">
                                        <input type="file" wire:model="photoUpload" accept="image/*" style="font-size:0.82rem;">
                                        @error('photoUpload') <span class="adm-error">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="adm-form-grid">
                                <div class="adm-field">
                                    <label class="adm-label">Category *</label>
                                    <select wire:model="initiativeForm.category" class="adm-select">
                                        <option value="education">Education</option>
                                        <option value="infrastructure">Infrastructure</option>
                                        <option value="youth">Youth &amp; Careers</option>
                                        <option value="security">Security &amp; Peace</option>
                                    </select>
                                </div>
                                <div class="adm-field">
                                    <label class="adm-label">Image Framing</label>
                                    <select wire:model="initiativeForm.fit" class="adm-select">
                                        <option value="top">Portrait Top Focus</option>
                                        <option value="center">Center Landscape Crop</option>
                                        <option value="contain">Full Uncropped (Contain)</option>
                                    </select>
                                </div>
                            </div>
                            <div class="adm-field">
                                <label class="adm-label">Title *</label>
                                <input type="text" wire:model="initiativeForm.title" class="adm-input" required>
                                @error('initiativeForm.title') <span class="adm-error">{{ $message }}</span> @enderror
                            </div>
                            <div class="adm-form-grid">
                                <div class="adm-field">
                                    <label class="adm-label">Location *</label>
                                    <input type="text" wire:model="initiativeForm.location" class="adm-input" required>
                                </div>
                                <div class="adm-field">
                                    <label class="adm-label">Impact Headline *</label>
                                    <input type="text" wire:model="initiativeForm.impact" class="adm-input" required>
                                </div>
                            </div>
                            <div class="adm-field">
                                <label class="adm-label">Short Summary *</label>
                                <textarea rows="2" wire:model="initiativeForm.summary" class="adm-textarea" required></textarea>
                            </div>
                            <div class="adm-field">
                                <label class="adm-label">Full Description *</label>
                                <textarea rows="5" wire:model="initiativeForm.details" class="adm-textarea" required></textarea>
                            </div>
                            <div style="display:flex;gap:20px;">
                                <label style="display:inline-flex;align-items:center;gap:8px;font-size:0.86rem;font-weight:600;">
                                    <input type="checkbox" wire:model="initiativeForm.is_published" style="accent-color:var(--brand);"> Published Live
                                </label>
                                <label style="display:inline-flex;align-items:center;gap:8px;font-size:0.86rem;font-weight:600;">
                                    <input type="checkbox" wire:model="initiativeForm.is_featured" style="accent-color:var(--brand);"> Feature on Homepage
                                </label>
                            </div>
                        </form>
                    @endif

                    {{-- DISPATCH FORM --}}
                    @if ($drawerType === 'dispatch')
                        <form id="drawer-form" wire:submit="saveDispatch">
                            <div class="adm-field">
                                <label class="adm-label">Cover Image</label>
                                <div class="adm-upload-zone">
                                    <div class="adm-upload-preview">
                                        <img src="{{ $photoUpload ? $photoUpload->temporaryUrl() : asset($dispatchForm['image']) }}" alt="Preview">
                                    </div>
                                    <div style="flex:1;">
                                        <input type="file" wire:model="photoUpload" accept="image/*" style="font-size:0.82rem;">
                                        @error('photoUpload') <span class="adm-error">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="adm-form-grid">
                                <div class="adm-field">
                                    <label class="adm-label">Category *</label>
                                    <select wire:model="dispatchForm.category" class="adm-select">
                                        <option value="Public Service">Public Service</option>
                                        <option value="Philanthropy">Philanthropy</option>
                                        <option value="Infrastructure">Infrastructure</option>
                                        <option value="Leadership">Leadership</option>
                                    </select>
                                </div>
                                <div class="adm-field">
                                    <label class="adm-label">Image Framing</label>
                                    <select wire:model="dispatchForm.fit" class="adm-select">
                                        <option value="top">Portrait Top Focus</option>
                                        <option value="center">Center Crop</option>
                                        <option value="contain">Full Uncropped (Contain)</option>
                                    </select>
                                </div>
                            </div>
                            <div class="adm-form-grid">
                                <div class="adm-field">
                                    <label class="adm-label">Date / Tagline *</label>
                                    <input type="text" wire:model="dispatchForm.date_label" class="adm-input" required>
                                </div>
                                <div class="adm-field">
                                    <label class="adm-label">Read Time *</label>
                                    <input type="text" wire:model="dispatchForm.read_time" class="adm-input" required>
                                </div>
                            </div>
                            <div class="adm-field">
                                <label class="adm-label">Headline *</label>
                                <input type="text" wire:model="dispatchForm.title" class="adm-input" required>
                                @error('dispatchForm.title') <span class="adm-error">{{ $message }}</span> @enderror
                            </div>
                            <div class="adm-field">
                                <label class="adm-label">Excerpt *</label>
                                <textarea rows="2" wire:model="dispatchForm.excerpt" class="adm-textarea" required></textarea>
                            </div>
                            <div class="adm-field">
                                <label class="adm-label">Article Body (separate paragraphs with a blank line) *</label>
                                <textarea rows="7" wire:model="dispatchForm.body" class="adm-textarea" required></textarea>
                            </div>
                            <div style="display:flex;gap:20px;">
                                <label style="display:inline-flex;align-items:center;gap:8px;font-size:0.86rem;font-weight:600;">
                                    <input type="checkbox" wire:model="dispatchForm.is_published" style="accent-color:var(--brand);"> Published Live
                                </label>
                                <label style="display:inline-flex;align-items:center;gap:8px;font-size:0.86rem;font-weight:600;">
                                    <input type="checkbox" wire:model="dispatchForm.is_featured" style="accent-color:var(--brand);"> Pin to Homepage
                                </label>
                            </div>
                        </form>
                    @endif

                    {{-- AWARD FORM --}}
                    @if ($drawerType === 'award')
                        <form id="drawer-form" wire:submit="saveAward">
                            <div class="adm-field">
                                <label class="adm-label">Award Plaque / Certificate Image</label>
                                <div class="adm-upload-zone">
                                    <div class="adm-upload-preview">
                                        <img src="{{ $photoUpload ? $photoUpload->temporaryUrl() : asset($awardForm['image']) }}" alt="Preview">
                                    </div>
                                    <div style="flex:1;">
                                        <input type="file" wire:model="photoUpload" accept="image/*" style="font-size:0.82rem;">
                                        @error('photoUpload') <span class="adm-error">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="adm-form-grid">
                                <div class="adm-field">
                                    <label class="adm-label">Category *</label>
                                    <input type="text" wire:model="awardForm.category" class="adm-input" required>
                                </div>
                                <div class="adm-field">
                                    <label class="adm-label">Year / Label *</label>
                                    <input type="text" wire:model="awardForm.year_label" class="adm-input" required>
                                </div>
                            </div>
                            <div class="adm-field">
                                <label class="adm-label">Award Title *</label>
                                <input type="text" wire:model="awardForm.title" class="adm-input" required>
                            </div>
                            <div class="adm-field">
                                <label class="adm-label">Conferring Body / Issuer *</label>
                                <input type="text" wire:model="awardForm.issuer" class="adm-input" required>
                            </div>
                            <div class="adm-field">
                                <label class="adm-label">Official Citation *</label>
                                <textarea rows="4" wire:model="awardForm.citation" class="adm-textarea" required></textarea>
                            </div>
                            <label style="display:inline-flex;align-items:center;gap:8px;font-size:0.86rem;font-weight:600;">
                                <input type="checkbox" wire:model="awardForm.is_published" style="accent-color:var(--brand);"> Display on Homepage Carousel
                            </label>
                        </form>
                    @endif

                    {{-- GALLERY FORM --}}
                    @if ($drawerType === 'gallery')
                        <form id="drawer-form" wire:submit="saveGallery">
                            <div class="adm-field">
                                <label class="adm-label">Gallery Photograph</label>
                                <div class="adm-upload-zone">
                                    <div class="adm-upload-preview">
                                        <img src="{{ $photoUpload ? $photoUpload->temporaryUrl() : asset($galleryForm['image']) }}" alt="Preview">
                                    </div>
                                    <div style="flex:1;">
                                        <input type="file" wire:model="photoUpload" accept="image/*" style="font-size:0.82rem;">
                                        @error('photoUpload') <span class="adm-error">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="adm-form-grid">
                                <div class="adm-field">
                                    <label class="adm-label">Category *</label>
                                    <select wire:model="galleryForm.category" class="adm-select">
                                        <option value="executive">Executive Service</option>
                                        <option value="community">Community Outreach</option>
                                        <option value="education">Education &amp; Youth</option>
                                    </select>
                                </div>
                                <div class="adm-field">
                                    <label class="adm-label">Image Framing</label>
                                    <select wire:model="galleryForm.fit" class="adm-select">
                                        <option value="top">Portrait Top Focus</option>
                                        <option value="center">Center Landscape Crop</option>
                                        <option value="contain">Full Uncropped (Contain)</option>
                                    </select>
                                </div>
                            </div>
                            <div class="adm-field">
                                <label class="adm-label">Photo Title *</label>
                                <input type="text" wire:model="galleryForm.title" class="adm-input" required>
                            </div>
                            <div class="adm-field">
                                <label class="adm-label">Location / Date *</label>
                                <input type="text" wire:model="galleryForm.location" class="adm-input" required>
                            </div>
                            <div class="adm-field">
                                <label class="adm-label">Caption *</label>
                                <textarea rows="3" wire:model="galleryForm.caption" class="adm-textarea" required></textarea>
                            </div>
                            <label style="display:inline-flex;align-items:center;gap:8px;font-size:0.86rem;font-weight:600;">
                                <input type="checkbox" wire:model="galleryForm.is_published" style="accent-color:var(--brand);"> Visible in Visual Journey Gallery
                            </label>
                        </form>
                    @endif
                </div>

                <div class="adm-drawer-foot">
                    <button type="button" wire:click="closeDrawer" class="adm-btn adm-btn-ghost">Cancel</button>
                    <button type="submit" form="drawer-form" class="adm-btn adm-btn-primary">
                        <span wire:loading.remove>Save &amp; Publish</span>
                        <span wire:loading>Saving...</span>
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- Live Toast Feedback --}}
    @if ($toast)
        <div class="adm-toast" role="status">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="#E7CC84" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
            <span>{{ $toast }}</span>
            <button type="button" wire:click="dismissToast" style="background:none;border:none;color:rgba(255,255,255,0.65);font-size:1.1rem;line-height:1;">&times;</button>
        </div>
    @endif
</div>
