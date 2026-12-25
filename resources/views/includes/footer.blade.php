<footer class="sg-footer">
    <div class="sg-container">
        <div class="sg-footer-grid">
            <div>
                <a href="{{ route('home') }}" class="sg-brand" style="margin-bottom:18px;">
                    <span class="sg-crest" aria-hidden="true">UMS</span>
                    <span class="sg-brand-text">
                        <span class="sg-brand-name" style="color:#fff;">Usman Musa Shugaba</span>
                        <span class="sg-brand-sub">Commissioner of Police</span>
                    </span>
                </a>
                <p style="font-size:0.92rem;line-height:1.78;color:rgba(255,255,255,0.74);max-width:340px;">
                    {{ \App\Models\SiteSetting::getValue('footer_tagline', 'Dedicated to disciplined national service, executive security excellence, and lasting humanitarian impact across Kaduna, Abuja, and the Federal Republic of Nigeria.') }}
                </p>
                <div class="sg-socials" aria-label="Social profiles">
                    <a href="{{ route('contact') }}" class="sg-social-btn" aria-label="X / Twitter">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                    </a>
                    <a href="{{ route('contact') }}" class="sg-social-btn" aria-label="LinkedIn">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/></svg>
                    </a>
                    <a href="{{ route('contact') }}" class="sg-social-btn" aria-label="Instagram">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>
                    </a>
                    <a href="{{ route('contact') }}" class="sg-social-btn" aria-label="Facebook">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5z"/></svg>
                    </a>
                </div>
            </div>

            <div>
                <h5 class="sg-footer-title">Navigation</h5>
                <ul class="sg-footer-links">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('about') }}">Full Biography</a></li>
                    <li><a href="{{ route('about') }}#personal-life">Personal Life</a></li>
                    <li><a href="{{ route('home') }}#awards">Awards &amp; Honours</a></li>
                    <li><a href="{{ route('home') }}#gallery">Visual Gallery</a></li>
                    <li><a href="{{ route('initiatives') }}">Initiatives &amp; Philanthropy</a></li>
                    <li><a href="{{ route('bulletin') }}">Bulletin &amp; Press Archive</a></li>
                </ul>
            </div>

            <div>
                <h5 class="sg-footer-title">Verified Records</h5>
                <ul class="sg-footer-links">
                    <li><a href="https://ha.wikipedia.org/wiki/Usman_Musa_Shugaba" target="_blank" rel="noopener noreferrer">Wikipedia Profile (Hausa) &nearr;</a></li>
                    <li><a href="https://www.premiumtimesng.com/news/more-news/538678-aisha-buhari-decorates-police-adc-with-new-rank-html" target="_blank" rel="noopener noreferrer">Premium Times Coverage &nearr;</a></li>
                    <li><a href="{{ route('initiatives') }}?category=education">3,000+ Orphans Education</a></li>
                    <li><a href="{{ route('initiatives') }}?category=infrastructure">45+ Boreholes &amp; Mosques</a></li>
                    <li><a href="{{ route('initiatives') }}?category=youth">Youth Careers &amp; Sports</a></li>
                </ul>
            </div>

            <div>
                <h5 class="sg-footer-title">Official Contact</h5>
                <ul class="sg-footer-links">
                    <li style="color:rgba(255,255,255,0.78);font-size:0.9rem;">
                        <strong style="color:#E4C67B;display:block;font-size:0.75rem;letter-spacing:0.1em;text-transform:uppercase;margin-bottom:2px;">Correspondence</strong>
                        @php($ftEmail = \App\Models\SiteSetting::getValue('contact_email', 'info@cpums.com'))
                        <a href="mailto:{{ $ftEmail }}">{{ $ftEmail }}</a>
                    </li>
                    <li style="color:rgba(255,255,255,0.78);font-size:0.9rem;">
                        <strong style="color:#E4C67B;display:block;font-size:0.75rem;letter-spacing:0.1em;text-transform:uppercase;margin-bottom:2px;">Locations</strong>
                        {{ \App\Models\SiteSetting::getValue('contact_locations', 'Abuja, FCT & Kaduna South, Kaduna State, Nigeria') }}
                    </li>
                </ul>
            </div>
        </div>

        <div class="sg-footer-bottom">
            <p style="margin:0;">&copy; {{ date('Y') }} Office of CP Usman Musa Shugaba. All Rights Reserved.</p>
            <div class="sg-footer-legal">
                <a href="{{ route('about') }}">Biography</a>
                <a href="{{ route('initiatives') }}">Community Impact</a>
                <a href="{{ route('contact') }}">Official Inquiries</a>
                <a href="{{ route('admin') }}">Executive Portal</a>
            </div>
        </div>
    </div>
</footer>
