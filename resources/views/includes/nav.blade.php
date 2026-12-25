<header id="sg-header" class="sg-header">
    <div class="sg-container">
        <div class="sg-nav-inner">
            <a href="{{ route('home') }}" class="sg-brand" aria-label="CP Usman Musa Shugaba Home">
                <span class="sg-crest" aria-hidden="true">UMS</span>
                <span class="sg-brand-text">
                    <span class="sg-brand-name">Usman Musa Shugaba</span>
                    <span class="sg-brand-sub">Commissioner of Police</span>
                </span>
            </a>

            <nav aria-label="Primary navigation">
                <ul class="sg-nav-links">
                    <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
                    <li><a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">Biography</a></li>
                    <li><a href="{{ route('initiatives') }}" class="{{ request()->routeIs('initiatives') ? 'active' : '' }}">Initiatives</a></li>
                    <li><a href="{{ route('bulletin') }}" class="{{ request()->routeIs('bulletin') ? 'active' : '' }}">Bulletin</a></li>
                    <li><a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a></li>
                </ul>
            </nav>

            <div class="sg-nav-actions">
                <a href="{{ route('contact') }}" class="sg-nav-cta">Official Inquiries</a>
                <button id="sg-mobile-toggle" class="sg-mobile-toggle" type="button" aria-label="Open menu">
                    <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                        <line x1="4" y1="7" x2="20" y2="7"/>
                        <line x1="4" y1="12" x2="20" y2="12"/>
                        <line x1="4" y1="17" x2="15" y2="17"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>
</header>

<div id="sg-drawer-backdrop" class="sg-drawer-backdrop" aria-hidden="true"></div>
<aside id="sg-drawer" class="sg-drawer" aria-label="Mobile navigation">
    <div class="sg-drawer-head">
        <a href="{{ route('home') }}" class="sg-brand">
            <span class="sg-crest" aria-hidden="true">UMS</span>
            <span class="sg-brand-text">
                <span class="sg-brand-name" style="color:#fff;">Usman M. Shugaba</span>
                <span class="sg-brand-sub">Commissioner of Police</span>
            </span>
        </a>
        <button id="sg-drawer-close" class="sg-drawer-close" type="button" aria-label="Close menu">
            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <line x1="18" y1="6" x2="6" y2="18"/>
                <line x1="6" y1="6" x2="18" y2="18"/>
            </svg>
        </button>
    </div>

    <ul class="sg-drawer-nav">
        <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home <span>&rarr;</span></a></li>
        <li><a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">Biography <span>&rarr;</span></a></li>
        <li><a href="{{ route('initiatives') }}" class="{{ request()->routeIs('initiatives') ? 'active' : '' }}">Initiatives &amp; Philanthropy <span>&rarr;</span></a></li>
        <li><a href="{{ route('bulletin') }}" class="{{ request()->routeIs('bulletin') ? 'active' : '' }}">Bulletin &amp; Media <span>&rarr;</span></a></li>
        <li><a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contact Office <span>&rarr;</span></a></li>
    </ul>

    <div class="sg-drawer-foot">
        <p style="margin-bottom:8px;color:#E4C67B;font-weight:600;letter-spacing:0.12em;text-transform:uppercase;font-size:0.72rem;">Office of CP Usman Musa Shugaba</p>
        <p style="margin-bottom:6px;">Abuja &amp; Kaduna, Federal Republic of Nigeria</p>
        <p style="margin:0;">info@cpums.com</p>
    </div>
</aside>
