<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $metaTitle = $title ?? 'CP Usman Musa Shugaba — Official Portal | Public Service, Leadership & Philanthropy';
        $metaDescription = $description ?? 'Official portal of Commissioner of Police Usman Musa Shugaba — Chief Personal Security Officer (CPSO) to the President of Nigeria, UN peacekeeping veteran, and philanthropist.';
        $metaKeywords = $keywords ?? 'CP Usman Musa Shugaba, Usman Musa Shugaba, Commissioner of Police Nigeria, CPSO President Bola Tinubu, Kaduna philanthropy, orphan education Kaduna, Unguwan Muazu, Nigeria Police Force';
        $metaCanonical = $canonical ?? url()->current();
        $metaImage = $ogImage ?? asset('assets/images/shugaba/photos/hero-cp-uniform-hd.jpg');
        $metaImageAlt = $ogImageAlt ?? 'CP Usman Musa Shugaba — Commissioner of Police, Federal Republic of Nigeria';
        $metaOgType = $ogType ?? 'website';
    @endphp
    <meta name="description" content="{{ $metaDescription }}">
    <meta name="keywords" content="{{ $metaKeywords }}">
    <meta name="author" content="Office of CP Usman Musa Shugaba">
    <meta name="robots" content="{{ $robots ?? 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1' }}">
    <meta name="theme-color" content="#030163">
    <link rel="canonical" href="{{ $metaCanonical }}">

    {{-- Open Graph / Social Sharing --}}
    <meta property="og:site_name" content="CP Usman Musa Shugaba">
    <meta property="og:locale" content="en_NG">
    <meta property="og:type" content="{{ $metaOgType }}">
    <meta property="og:title" content="{{ $ogTitle ?? $metaTitle }}">
    <meta property="og:description" content="{{ $ogDescription ?? $metaDescription }}">
    <meta property="og:image" content="{{ $metaImage }}">
    <meta property="og:image:alt" content="{{ $metaImageAlt }}">
    <meta property="og:url" content="{{ $ogUrl ?? $metaCanonical }}">

    {{-- Twitter / X Cards --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $ogTitle ?? $metaTitle }}">
    <meta name="twitter:description" content="{{ $ogDescription ?? $metaDescription }}">
    <meta name="twitter:image" content="{{ $metaImage }}">
    <meta name="twitter:image:alt" content="{{ $metaImageAlt }}">

    <title>{{ $metaTitle }}</title>

    @if (! empty($jsonLd))
        @foreach ($jsonLd as $schema)
            <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
        @endforeach
    @endif

    <link rel="shortcut icon" type="image/svg+xml" href="{{ asset('assets/images/favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/shugaba.css') }}">
    @livewireStyles
</head>
<body class="shugaba-body">
    @include('includes.nav')

    <main id="main-content">
        {{ $slot }}
    </main>

    @include('includes.footer')

    <button id="sg-back-top" class="sg-back-top" type="button" aria-label="Back to top">
        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M18 15l-6-6-6 6"/>
        </svg>
    </button>

    {{-- Global Social Share Modal --}}
    <div id="sg-share-modal" class="sg-share-modal" role="dialog" aria-modal="true" aria-labelledby="sg-share-heading">
        <div class="sg-share-card">
            <div class="sg-share-head">
                <div>
                    <span class="sg-eyebrow" style="margin-bottom:4px;">Share Update</span>
                    <h3 id="sg-share-heading" class="sg-heading" style="font-size:1.55rem;margin:0;">Share to Social Media</h3>
                </div>
                <button id="sg-share-close" type="button" class="sg-share-close" aria-label="Close share dialog">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>

            <div class="sg-share-preview">
                <div id="sg-share-title" class="sg-share-preview-title"></div>
                <div id="sg-share-excerpt" class="sg-share-preview-text"></div>
            </div>

            <div class="sg-share-grid">
                <a id="sg-share-whatsapp" href="#" target="_blank" rel="noopener noreferrer" class="sg-share-net sg-net-whatsapp">
                    <span class="sg-share-net-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 0 1 2.41 5.83c0 4.54-3.7 8.23-8.24 8.23-1.48 0-2.93-.39-4.19-1.15l-.3-.17-3.12.82.83-3.04-.2-.32a8.188 8.188 0 0 1-1.26-4.38c.01-4.54 3.7-8.24 8.25-8.24m4.52 10.22c-.25-.12-1.47-.72-1.7-.81-.23-.08-.39-.12-.56.12-.17.25-.64.81-.78.97-.14.17-.29.19-.54.06-.25-.12-1.05-.39-2-1.23-.74-.66-1.23-1.47-1.38-1.72-.14-.25-.02-.38.11-.51.11-.11.25-.29.37-.43.12-.15.17-.25.25-.41.08-.17.04-.31-.02-.43-.06-.12-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.43.06-.66.31-.23.25-.87.85-.87 2.07s.89 2.4 1.01 2.56c.12.17 1.75 2.67 4.23 3.74.59.26 1.05.41 1.41.52.59.19 1.13.16 1.56.1.48-.07 1.47-.6 1.67-1.18.21-.58.21-1.07.14-1.18-.06-.1-.23-.16-.47-.29"/></svg>
                    </span>
                    <span>WhatsApp</span>
                </a>

                <a id="sg-share-x" href="#" target="_blank" rel="noopener noreferrer" class="sg-share-net sg-net-x">
                    <span class="sg-share-net-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                    </span>
                    <span>X / Twitter</span>
                </a>

                <a id="sg-share-facebook" href="#" target="_blank" rel="noopener noreferrer" class="sg-share-net sg-net-fb">
                    <span class="sg-share-net-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="19" height="19" fill="currentColor"><path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5z"/></svg>
                    </span>
                    <span>Facebook</span>
                </a>

                <a id="sg-share-linkedin" href="#" target="_blank" rel="noopener noreferrer" class="sg-share-net sg-net-li">
                    <span class="sg-share-net-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="19" height="19" fill="currentColor"><path d="M19 3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77z"/></svg>
                    </span>
                    <span>LinkedIn</span>
                </a>

                <a id="sg-share-telegram" href="#" target="_blank" rel="noopener noreferrer" class="sg-share-net sg-net-tg">
                    <span class="sg-share-net-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="19" height="19" fill="currentColor"><path d="M9.78 18.65l.28-4.23 7.68-6.92c.34-.31-.07-.46-.52-.19L7.74 13.3 3.64 12c-.88-.25-.89-.86.2-1.3l15.97-6.16c.73-.33 1.43.18 1.15 1.3l-2.72 12.81c-.19.91-.74 1.13-1.5.71L12.6 16.3l-1.99 1.93c-.23.23-.42.42-.83.42z"/></svg>
                    </span>
                    <span>Telegram</span>
                </a>

                <a id="sg-share-email" href="#" class="sg-share-net sg-net-email">
                    <span class="sg-share-net-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                    </span>
                    <span>Email</span>
                </a>
            </div>

            <div class="sg-share-link-box">
                <input id="sg-share-url-input" type="text" readonly class="sg-share-url-input" aria-label="Shareable link">
                <button id="sg-share-copy" type="button" class="sg-btn sg-btn-primary" style="padding:10px 18px;font-size:0.82rem;">Copy Link</button>
            </div>

            <button id="sg-share-native" type="button" class="sg-btn sg-btn-outline-brand" style="width:100%;margin-top:12px;display:none;padding:11px 18px;font-size:0.84rem;">
                More Device Share Options...
            </button>
        </div>
    </div>

    {!! str_replace(
        'data-update-uri="/livewire/update"',
        'data-update-uri="'.url('/livewire/update').'"',
        \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts(['url' => url('/livewire/livewire.js')])
    ) !!}
    <script src="{{ asset('assets/js/shugaba.js') }}"></script>
</body>
</html>
