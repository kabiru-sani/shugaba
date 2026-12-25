<div>
    {{-- Page Hero --}}
    <section class="sg-page-hero">
        <div class="sg-container">
            <div class="sg-breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span>/</span>
                <span class="current">Contact</span>
            </div>
            <h1 class="sg-hero-title" style="max-width:780px;margin-bottom:18px;">
                Connect With the <span class="gold-accent">Office</span>
            </h1>
            <p class="sg-lead sg-lead-light" style="max-width:660px;">
                For official correspondence, community development proposals, educational outreach inquiries, and press communications.
            </p>
        </div>
    </section>

    {{-- Contact Grid --}}
    <section class="sg-section">
        <div class="sg-container">
            <div class="sg-contact-grid">
                {{-- Left Sovereign Info Panel --}}
                <div class="sg-contact-panel">
                    <span class="sg-eyebrow sg-eyebrow-light">Official Channels</span>
                    <h2 class="sg-heading sg-heading-light" style="font-size:2.2rem;margin-bottom:14px;">Office of CP Usman Musa Shugaba</h2>
                    <p style="color:rgba(255,255,255,0.78);font-size:0.94rem;line-height:1.78;margin-bottom:26px;">
                        All messages are carefully reviewed by the liaison team and routed to the appropriate desk for timely response.
                    </p>

                    <div class="sg-contact-info-item">
                        <div class="sg-contact-icon">
                            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                        </div>
                        <div>
                            <div style="font-size:0.74rem;font-weight:700;letter-spacing:0.14em;text-transform:uppercase;color:#E4C67B;margin-bottom:4px;">Official Email</div>
                            <a href="mailto:{{ $contactEmail }}" style="color:#fff;font-weight:600;font-size:0.98rem;">{{ $contactEmail }}</a>
                        </div>
                    </div>

                    <div class="sg-contact-info-item">
                        <div class="sg-contact-icon">
                            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        </div>
                        <div>
                            <div style="font-size:0.74rem;font-weight:700;letter-spacing:0.14em;text-transform:uppercase;color:#E4C67B;margin-bottom:4px;">Primary Presence</div>
                            <div style="color:#fff;font-weight:600;font-size:0.96rem;">{{ $contactLocations }}</div>
                        </div>
                    </div>

                    <div class="sg-contact-info-item">
                        <div class="sg-contact-icon">
                            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        </div>
                        <div>
                            <div style="font-size:0.74rem;font-weight:700;letter-spacing:0.14em;text-transform:uppercase;color:#E4C67B;margin-bottom:4px;">Correspondence Hours</div>
                            <div style="color:rgba(255,255,255,0.84);font-size:0.93rem;">{{ $contactHours }}</div>
                        </div>
                    </div>
                </div>

                {{-- Right Interactive Livewire Form --}}
                <div class="sg-contact-form-card">
                    <span class="sg-eyebrow">Direct Correspondence</span>
                    <h2 class="sg-heading" style="font-size:2.1rem;margin-bottom:10px;">Send a Message</h2>
                    <p style="color:var(--ink-secondary);font-size:0.94rem;margin-bottom:26px;">
                        Complete the form below and our office will get back to you promptly.
                    </p>

                    @if ($submitted)
                        <div class="sg-alert-success">
                            Thank you for reaching out. Your correspondence has been received by the Office of CP Usman Musa Shugaba.
                        </div>
                    @endif

                    <form wire:submit="submit">
                        <div class="sg-form-row">
                            <div class="sg-field">
                                <label for="contact-name" class="sg-label">Full Name *</label>
                                <input id="contact-name" type="text" wire:model="name" class="sg-input" placeholder="Your full name" required>
                                @error('name') <span class="sg-error">{{ $message }}</span> @enderror
                            </div>

                            <div class="sg-field">
                                <label for="contact-email" class="sg-label">Email Address *</label>
                                <input id="contact-email" type="email" wire:model="email" class="sg-input" placeholder="you@example.com" required>
                                @error('email') <span class="sg-error">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="sg-form-row">
                            <div class="sg-field">
                                <label for="contact-org" class="sg-label">Organization / Community</label>
                                <input id="contact-org" type="text" wire:model="organization" class="sg-input" placeholder="Optional">
                                @error('organization') <span class="sg-error">{{ $message }}</span> @enderror
                            </div>

                            <div class="sg-field">
                                <label for="contact-category" class="sg-label">Inquiry Type *</label>
                                <select id="contact-category" wire:model="category" class="sg-input">
                                    <option value="General Inquiry">General Inquiry</option>
                                    <option value="Community & Philanthropy">Community &amp; Philanthropy</option>
                                    <option value="Education & Scholarships">Education &amp; Scholarships</option>
                                    <option value="Press & Media">Press &amp; Media</option>
                                    <option value="Official Invitation">Official Invitation</option>
                                </select>
                                @error('category') <span class="sg-error">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="sg-field">
                            <label for="contact-message" class="sg-label">Message *</label>
                            <textarea id="contact-message" rows="5" wire:model="message" class="sg-input" placeholder="Write your message here..." required></textarea>
                            @error('message') <span class="sg-error">{{ $message }}</span> @enderror
                        </div>

                        <button type="submit" class="sg-btn sg-btn-primary">
                            <span wire:loading.remove wire:target="submit">Submit Correspondence</span>
                            <span wire:loading wire:target="submit">Sending...</span>
                            <svg class="arrow-shift" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5l7 7-7 7"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
