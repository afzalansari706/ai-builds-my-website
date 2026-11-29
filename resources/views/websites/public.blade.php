<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $website->title }}</title>

    <meta name="description"
          content="{{ $website->seo_data['description'] ?? $website->title }}">

    @php
        $design = $website->design_settings ?? [];

        $primaryColor = $design['primary_color'] ?? '#1e40af';
        $secondaryColor = $design['secondary_color'] ?? '#2563eb';

        if (!preg_match('/^#[0-9A-Fa-f]{6}$/', $primaryColor)) {
            $primaryColor = '#1e40af';
        }

        if (!preg_match('/^#[0-9A-Fa-f]{6}$/', $secondaryColor)) {
            $secondaryColor = '#2563eb';
        }

        $gradientStyle = in_array(
            $design['gradient_style'] ?? 'diagonal',
            ['linear', 'diagonal', 'radial'],
            true
        ) ? ($design['gradient_style'] ?? 'diagonal') : 'diagonal';

        $themeMode = in_array(
            $design['theme_mode'] ?? 'light',
            ['light', 'dark'],
            true
        ) ? ($design['theme_mode'] ?? 'light') : 'light';

        $animationsEnabled = (bool) ($design['animations_enabled'] ?? true);

        $animationStyle = in_array(
            $design['animation_style'] ?? 'slide',
            ['fade', 'slide'],
            true
        ) ? ($design['animation_style'] ?? 'slide') : 'slide';

        $fontFamily = in_array(
            $design['font_family'] ?? 'modern',
            ['modern', 'elegant', 'classic'],
            true
        ) ? ($design['font_family'] ?? 'modern') : 'modern';

        $gradientBackground = match ($gradientStyle) {
            'linear' => "linear-gradient(90deg, {$primaryColor}, {$secondaryColor})",
            'radial' => "radial-gradient(circle, {$primaryColor}, {$secondaryColor})",
            default => "linear-gradient(135deg, {$primaryColor}, {$secondaryColor})",
        };

        $fontStack = match ($fontFamily) {
            'elegant' => "Georgia, 'Times New Roman', serif",
            'classic' => "'Trebuchet MS', Arial, sans-serif",
            default => "'Segoe UI', Arial, sans-serif",
        };

        $sections = $website->sections->keyBy('section_key');

        $hero = $sections->get('hero');
        $about = $sections->get('about');
        $offerings = $sections->get('offerings');
        $contact = $sections->get('contact');

        $heroContent = $hero?->content ?? [];
        $aboutContent = $about?->content ?? [];
        $offeringContent = $offerings?->content ?? [];
        $contactContent = $contact?->content ?? [];

        $items = $offeringContent['courses']
            ?? $offeringContent['services']
            ?? $offeringContent['products']
            ?? $offeringContent['items']
            ?? [];

        $products = $website->business->products
            ->where('status', 'active')
            ->values();

        /*
         * Determine the catalogue heading from the business category.
         */

        $businessCategoryText = strtolower(
            ($website->business->business_type ?? '') . ' ' .
            ($website->business->name ?? '')
        );

        if (
            str_contains($businessCategoryText, 'coach') ||
            str_contains($businessCategoryText, 'education') ||
            str_contains($businessCategoryText, 'academy') ||
            str_contains($businessCategoryText, 'school') ||
            str_contains($businessCategoryText, 'college') ||
            str_contains($businessCategoryText, 'tuition') ||
            str_contains($businessCategoryText, 'institute') ||
            str_contains($businessCategoryText, 'class')
        ) {
            $catalogueTitle = 'Our Courses';
            $catalogueDescription = 'Explore our available courses.';
            $catalogueItemLabel = 'Course';
        } elseif (
            str_contains($businessCategoryText, 'restaurant') ||
            str_contains($businessCategoryText, 'cafe') ||
            str_contains($businessCategoryText, 'food') ||
            str_contains($businessCategoryText, 'bakery')
        ) {
            $catalogueTitle = 'Our Menu';
            $catalogueDescription = 'Explore our menu.';
            $catalogueItemLabel = 'Menu Item';
        } elseif (
            str_contains($businessCategoryText, 'salon') ||
            str_contains($businessCategoryText, 'beauty') ||
            str_contains($businessCategoryText, 'spa') ||
            str_contains($businessCategoryText, 'parlour')
        ) {
            $catalogueTitle = 'Our Services';
            $catalogueDescription = 'Explore our available services.';
            $catalogueItemLabel = 'Service';
        } else {
            $catalogueTitle = 'Our Products';
            $catalogueDescription = 'Explore our available products.';
            $catalogueItemLabel = 'Product';
        }

        $standardKeys = [
            'hero',
            'about',
            'offerings',
            'contact',
        ];

        $categorySections = $website->sections
            ->reject(fn ($section) => in_array(
                $section->section_key,
                $standardKeys,
                true
            ))
            ->filter(fn ($section) => $section->is_visible);

        $hasGeneratedFrontend = !empty($website->generated_html)
            && !empty($website->generated_css);
    @endphp

    <style>
        :root {
            --primary-color: {{ $primaryColor }};
            --secondary-color: {{ $secondaryColor }};
            --hero-gradient: {{ $gradientBackground }};
            --font-family: {{ $fontStack }};

            --page-background: #f8fafc;
            --surface-color: #ffffff;
            --soft-surface: #eff6ff;
            --text-color: #1e293b;
            --heading-color: #172554;
            --muted-color: #64748b;
            --card-border: #e2e8f0;
            --input-border: #cbd5e1;
            --contact-text: #ffffff;
            --shadow-color: rgba(15,23,42,0.07);
        }

        body.dark-theme {
            --page-background: #0f172a;
            --surface-color: #1e293b;
            --soft-surface: #172554;
            --text-color: #e2e8f0;
            --heading-color: #f8fafc;
            --muted-color: #94a3b8;
            --card-border: #334155;
            --input-border: #475569;
            --contact-text: #ffffff;
            --shadow-color: rgba(0,0,0,0.25);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: var(--font-family);
            background: var(--page-background);
            color: var(--text-color);
            line-height: 1.7;
            transition: background 0.3s ease, color 0.3s ease;
        }

        a {
            text-decoration: none;
        }

        /* LOADING SCREEN */

        .page-loader {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--hero-gradient);
            transition: opacity 0.5s ease, visibility 0.5s ease;
        }

        .page-loader.hidden {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
        }

        .loader-content {
            text-align: center;
            color: white;
        }

        .loader-logo {
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 18px;
            animation: loaderPulse 1.4s ease-in-out infinite;
        }

        .loader-spinner {
            width: 42px;
            height: 42px;
            border: 4px solid rgba(255,255,255,0.3);
            border-top-color: white;
            border-radius: 50%;
            margin: auto;
            animation: spinLoader 0.8s linear infinite;
        }

        .loader-text {
            margin-top: 15px;
            font-size: 14px;
            letter-spacing: 2px;
        }

        @keyframes spinLoader {
            to {
                transform: rotate(360deg);
            }
        }

        @keyframes loaderPulse {
            50% {
                opacity: 0.55;
                transform: scale(1.04);
            }
        }

        /* NAVBAR */

        .navbar {
            background: var(--surface-color);
            padding: 18px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 3px 20px var(--shadow-color);
        }

        .logo {
            font-size: 25px;
            font-weight: 800;
            color: var(--primary-color);
        }

        .nav-links {
            display: flex;
            gap: 25px;
            flex-wrap: wrap;
        }

        .nav-links a {
            color: var(--text-color);
            font-weight: 600;
        }

        .nav-links a:hover {
            color: var(--primary-color);
        }

        /* HERO */

        .hero {
            min-height: 450px;
            padding: 100px 8%;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: white;
            background: var(--hero-gradient);
            background-size: 200% 200%;
            position: relative;
            overflow: hidden;
            isolation: isolate;
        }

        @if($animationsEnabled)
            .hero {
                animation: gradientFlow 12s ease infinite;
            }

            @keyframes gradientFlow {
                0% {
                    background-position: 0% 50%;
                }

                50% {
                    background-position: 100% 50%;
                }

                100% {
                    background-position: 0% 50%;
                }
            }
        @endif

        .hero-content {
            max-width: 850px;
            position: relative;
            z-index: 2;
        }

        .hero h1 {
            font-size: clamp(38px, 6vw, 64px);
            line-height: 1.2;
            margin-bottom: 22px;
        }

        .hero p {
            font-size: 20px;
            color: rgba(255,255,255,0.88);
        }

        .hero-button {
            display: inline-block;
            margin-top: 28px;
            background: white;
            color: var(--primary-color);
            padding: 14px 30px;
            border-radius: 35px;
            font-weight: 700;
        }

        /* FLOATING PARTICLES */

        .particles-container {
            position: absolute;
            inset: 0;
            overflow: hidden;
            pointer-events: none;
            z-index: 1;
        }

        .particle {
            position: absolute;
            bottom: -30px;
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background: rgba(255,255,255,0.55);
            animation: floatParticle linear infinite;
        }

        .particle:nth-child(1) {
            left: 8%;
            animation-duration: 13s;
        }

        .particle:nth-child(2) {
            left: 22%;
            animation-duration: 17s;
            animation-delay: 2s;
        }

        .particle:nth-child(3) {
            left: 38%;
            animation-duration: 15s;
            animation-delay: 4s;
        }

        .particle:nth-child(4) {
            left: 55%;
            animation-duration: 18s;
            animation-delay: 1s;
        }

        .particle:nth-child(5) {
            left: 72%;
            animation-duration: 14s;
            animation-delay: 3s;
        }

        .particle:nth-child(6) {
            left: 88%;
            animation-duration: 16s;
            animation-delay: 5s;
        }

        @keyframes floatParticle {
            0% {
                transform: translateY(0);
                opacity: 0;
            }

            15% {
                opacity: 0.8;
            }

            100% {
                transform: translateY(-550px) translateX(45px);
                opacity: 0;
            }
        }

        .container {
            width: 84%;
            max-width: 1150px;
            margin: auto;
        }

        .section {
            padding: 75px 0;
        }

        .section-heading {
            text-align: center;
            margin-bottom: 40px;
        }

        .section-heading h2 {
            font-size: 34px;
            color: var(--heading-color);
            margin-bottom: 10px;
        }

        .section-heading p {
            color: var(--muted-color);
        }

        .about-card {
            background: var(--surface-color);
            color: var(--text-color);
            padding: 45px;
            border-radius: 20px;
            box-shadow: 0 10px 35px var(--shadow-color);
            text-align: center;
            max-width: 850px;
            margin: auto;
            border: 1px solid var(--card-border);
        }

        .about-card p {
            font-size: 18px;
            white-space: pre-line;
        }

        .offerings,
        .dynamic-section {
            background: var(--soft-surface);
        }

        .offer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 25px;
        }

        .offer-card {
            background: var(--surface-color);
            color: var(--text-color);
            padding: 30px;
            border-radius: 18px;
            box-shadow: 0 8px 25px var(--shadow-color);
            border: 1px solid var(--card-border);
        }

        .offer-card h3 {
            color: var(--primary-color);
            font-size: 20px;
        }

        .offer-card p {
            margin-top: 10px;
            white-space: pre-line;
        }

        .dynamic-description {
            max-width: 850px;
            margin: 0 auto 25px;
            text-align: center;
            color: var(--muted-color);
            font-size: 17px;
            white-space: pre-line;
        }

        /* FALLBACK PRODUCT CATALOGUE */

        .products-section {
            background: var(--page-background);
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(min(100%, 280px), 320px));
            justify-content: center;
            gap: 30px;
        }

        .product-card {
            width: 100%;
            max-width: 320px;
            background: var(--surface-color);
            color: var(--text-color);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 8px 25px var(--shadow-color);
            border: 1px solid var(--card-border);
        }

        .product-image,
        .product-placeholder {
            width: 100%;
            height: 220px;
            display: block;
            object-fit: contain;
            background: var(--soft-surface);
            padding: 10px;
        }

        .product-placeholder {
            display: flex;
            justify-content: center;
            align-items: center;
            color: var(--muted-color);
        }

        .product-details {
            padding: 22px;
        }

        .product-details h3 {
            color: var(--primary-color);
            font-size: 20px;
            margin-bottom: 8px;
        }

        .product-description {
            color: var(--muted-color);
            font-size: 14px;
            margin-bottom: 15px;
            white-space: pre-line;
        }

        .product-price {
            color: var(--primary-color);
            font-size: 21px;
            font-weight: 800;
        }

        /* CONTACT */

        .contact {
            background: var(--hero-gradient);
            color: white;
        }

        .contact .section-heading h2,
        .contact .section-heading p {
            color: white;
        }

        .contact-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .contact-card {
            background: rgba(255,255,255,0.12);
            border: 1px solid rgba(255,255,255,0.2);
            padding: 28px;
            border-radius: 16px;
        }

        .contact-card h3 {
            color: white;
            margin-bottom: 12px;
        }

        .contact-card p,
        .contact-card a {
            color: white;
            overflow-wrap: anywhere;
        }

        /* ENQUIRY FORM */

        .enquiry-section {
            background: var(--soft-surface);
        }

        .enquiry-card {
            background: var(--surface-color);
            color: var(--text-color);
            max-width: 700px;
            margin: auto;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 35px var(--shadow-color);
            border: 1px solid var(--card-border);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--text-color);
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid var(--input-border);
            border-radius: 9px;
            font-size: 15px;
            font-family: inherit;
            outline: none;
            background: var(--page-background);
            color: var(--text-color);
        }

        .form-group textarea {
            min-height: 130px;
            resize: vertical;
        }

        .submit-button {
            width: 100%;
            padding: 15px;
            background: var(--hero-gradient);
            color: white;
            border: none;
            border-radius: 9px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
        }

        .success-message {
            background: #dcfce7;
            color: #166534;
            padding: 15px;
            border-radius: 9px;
            margin-bottom: 22px;
        }

        .error-message {
            color: #dc2626;
            font-size: 14px;
            margin-top: 5px;
        }

        .general-error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .footer {
            background: #0f172a;
            color: #cbd5e1;
            padding: 25px;
            text-align: center;
            font-size: 14px;
        }

        /* GEMINI FRONTEND PRODUCT CATALOGUE */

        .ai-product-catalogue {
            width: 100%;
            padding: 75px 5%;
            background: var(--page-background);
            color: var(--text-color);
        }

        .ai-product-container {
            width: 100%;
            max-width: 1150px;
            margin: 0 auto;
        }

        .ai-product-heading {
            text-align: center;
            margin-bottom: 35px;
        }

        .ai-product-heading h2 {
            color: var(--heading-color);
            font-size: clamp(28px, 4vw, 38px);
            margin-bottom: 10px;
        }

        .ai-product-heading p {
            color: var(--muted-color);
            font-size: 16px;
        }

        .ai-product-grid {
            display: grid;
            grid-template-columns: repeat(
                auto-fit,
                minmax(min(100%, 260px), 300px)
            );
            justify-content: center;
            align-items: stretch;
            gap: 28px;
            width: 100%;
        }

        .ai-product-card {
            width: 100%;
            max-width: 300px;
            min-width: 0;
            justify-self: center;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            background: var(--surface-color);
            color: var(--text-color);
            border: 1px solid var(--card-border);
            border-radius: 18px;
            box-shadow: 0 12px 30px var(--shadow-color);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .ai-product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 18px 38px var(--shadow-color);
        }

        .ai-product-image,
        .ai-product-placeholder {
            width: 100%;
            height: 230px;
            flex-shrink: 0;
            display: block;
            object-fit: contain;
            padding: 14px;
            background: var(--soft-surface);
        }

        .ai-product-placeholder {
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--muted-color);
            font-size: 14px;
        }

        .ai-product-details {
            display: flex;
            flex-direction: column;
            flex: 1;
            padding: 22px;
            background: var(--surface-color);
            color: var(--text-color);
        }

        .ai-product-details h3 {
            color: var(--primary-color);
            font-size: 20px;
            line-height: 1.4;
            margin-bottom: 10px;
        }

        .ai-product-description {
            color: var(--muted-color);
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 15px;
            white-space: pre-line;
        }

        .ai-product-specifications {
            list-style: none;
            padding: 12px 0;
            margin: 0 0 15px;
            border-top: 1px solid var(--card-border);
            border-bottom: 1px solid var(--card-border);
        }

        .ai-product-specifications li {
            color: var(--text-color);
            font-size: 13px;
            line-height: 1.7;
            padding: 2px 0;
        }

        .ai-product-specifications li::before {
            content: "✓";
            color: var(--primary-color);
            font-weight: 700;
            margin-right: 8px;
        }

        .ai-product-price {
            color: var(--primary-color);
            font-size: 22px;
            font-weight: 800;
            margin-top: auto;
            padding-top: 10px;
        }

        @media (max-width: 700px) {
            .navbar {
                padding: 16px 5%;
                flex-wrap: wrap;
                gap: 15px;
            }

            .nav-links {
                gap: 15px;
            }

            .container {
                width: 90%;
            }

            .hero {
                min-height: 400px;
                padding: 70px 6%;
            }

            .section {
                padding: 55px 0;
            }

            .about-card {
                padding: 28px;
            }

            .section-heading h2 {
                font-size: 28px;
            }

            .enquiry-card {
                padding: 25px;
            }

            .product-grid {
                grid-template-columns: minmax(0, 320px);
            }

            .ai-product-catalogue {
                padding: 50px 5%;
            }

            .ai-product-grid {
                grid-template-columns: minmax(0, 300px);
            }

            .ai-product-card {
                max-width: 300px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>

    @if($hasGeneratedFrontend)
        <style>
            {!! $website->generated_css !!}
        </style>

        {{-- Keep Laravel catalogue colours consistent even if Gemini CSS differs. --}}
        <style>
            .ai-site-root .ai-product-catalogue {
                background: var(--page-background) !important;
                color: var(--text-color) !important;
            }

            .ai-site-root .ai-product-heading h2 {
                color: var(--heading-color) !important;
            }

            .ai-site-root .ai-product-heading p {
                color: var(--muted-color) !important;
            }

            .ai-site-root .ai-product-card {
                background: var(--surface-color) !important;
                color: var(--text-color) !important;
                border: 1px solid var(--card-border) !important;
                box-shadow: 0 12px 30px var(--shadow-color) !important;
            }

            .ai-site-root .ai-product-image,
            .ai-site-root .ai-product-placeholder {
                background: var(--soft-surface) !important;
            }

            .ai-site-root .ai-product-placeholder {
                color: var(--muted-color) !important;
            }

            .ai-site-root .ai-product-details {
                background: var(--surface-color) !important;
                color: var(--text-color) !important;
            }

            .ai-site-root .ai-product-details h3 {
                color: var(--primary-color) !important;
            }

            .ai-site-root .ai-product-description {
                color: var(--muted-color) !important;
            }

            .ai-site-root .ai-product-specifications {
                border-color: var(--card-border) !important;
            }

            .ai-site-root .ai-product-specifications li {
                color: var(--text-color) !important;
            }

            .ai-site-root .ai-product-specifications li::before {
                color: var(--primary-color) !important;
            }

            .ai-site-root .ai-product-price {
                color: var(--primary-color) !important;
            }
        </style>
    @endif
</head>

<body class="{{ $themeMode === 'dark' ? 'dark-theme' : '' }}">

@if(!$hasGeneratedFrontend)

    {{-- EXISTING LARAVEL FALLBACK DESIGN --}}

    @if($animationsEnabled)
        <div class="page-loader" id="pageLoader">
            <div class="loader-content">
                <div class="loader-logo">{{ $website->title }}</div>
                <div class="loader-spinner"></div>
                <div class="loader-text">LOADING EXPERIENCE</div>
            </div>
        </div>
    @endif

    <header class="navbar">

        <div class="logo">
            {{ $website->title }}
        </div>

        <nav class="nav-links">

            @if($about && $about->is_visible)
                <a href="#about">About</a>
            @endif

            @if($offerings && $offerings->is_visible)
                <a href="#offerings">{{ $offerings->title }}</a>
            @endif

            @foreach($categorySections as $section)
                <a href="#section-{{ $section->id }}">
                    {{ $section->title }}
                </a>
            @endforeach

            @if($products->isNotEmpty())
                <a href="#products">{{ $catalogueItemLabel }}s</a>
            @endif

            @if($contact && $contact->is_visible)
                <a href="#contact">Contact</a>
            @endif

            <a href="#enquiry">Enquire</a>

        </nav>

    </header>

    <section class="hero">

        @if($animationsEnabled)
            <div class="particles-container" aria-hidden="true">
                <span class="particle"></span>
                <span class="particle"></span>
                <span class="particle"></span>
                <span class="particle"></span>
                <span class="particle"></span>
                <span class="particle"></span>
            </div>
        @endif

        <div class="hero-content">

            <h1>
                {{ $heroContent['heading'] ?? $hero?->title ?? $website->title }}
            </h1>

            @if(!empty($heroContent['subheading']))
                <p>{{ $heroContent['subheading'] }}</p>
            @endif

            <a href="#enquiry" class="hero-button">
                Send an Enquiry
            </a>

        </div>

    </section>

    @if($about && $about->is_visible && !empty($aboutContent['description']))

        <section class="section" id="about">

            <div class="container">

                <div class="section-heading">
                    <h2>{{ $about->title }}</h2>
                    <p>Learn more about our business</p>
                </div>

                <div class="about-card">
                    <p>{{ $aboutContent['description'] }}</p>
                </div>

            </div>

        </section>

    @endif

    @if($offerings && $offerings->is_visible)

        <section class="section offerings" id="offerings">

            <div class="container">

                <div class="section-heading">
                    <h2>{{ $offerings->title }}</h2>
                    <p>
                        {{ $offeringContent['intro'] ?? 'Explore our offerings' }}
                    </p>
                </div>

                @if(!empty($items))

                    <div class="offer-grid">

                        @foreach($items as $item)

                            <div class="offer-card">
                                <h3>{{ $item }}</h3>
                            </div>

                        @endforeach

                    </div>

                @endif

            </div>

        </section>

    @endif

    @foreach($categorySections as $section)

        @php
            $content = $section->content ?? [];

            $description = $content['description'] ?? '';
            $intro = $content['intro'] ?? '';
            $categoryItems = $content['items'] ?? [];
        @endphp

        <section
            class="section dynamic-section"
            id="section-{{ $section->id }}"
        >

            <div class="container">

                <div class="section-heading">
                    <h2>{{ $section->title }}</h2>
                </div>

                @if(!empty($description))
                    <p class="dynamic-description">
                        {{ $description }}
                    </p>
                @endif

                @if(!empty($intro))
                    <p class="dynamic-description">
                        {{ $intro }}
                    </p>
                @endif

                @if(!empty($categoryItems))

                    <div class="offer-grid">

                        @foreach($categoryItems as $item)

                            <div class="offer-card">
                                <h3>{{ $item }}</h3>
                            </div>

                        @endforeach

                    </div>

                @endif

            </div>

        </section>

    @endforeach

    @if($products->isNotEmpty())

        <section class="section products-section" id="products">

            <div class="container">

                <div class="section-heading">
                    <h2>{{ $catalogueTitle }}</h2>
                    <p>{{ $catalogueDescription }}</p>
                </div>

                <div class="product-grid">

                    @foreach($products as $product)

                        @php
                            $productImageExists = !empty($product->image_path)
                                && \Illuminate\Support\Facades\Storage::disk('public')->exists($product->image_path);
                        @endphp

                        <div class="product-card">

                            @if($productImageExists)

                                <img
                                    class="product-image"
                                    src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($product->image_path) }}"
                                    alt="{{ $product->name }}"
                                    loading="lazy"
                                >

                            @else

                                <div class="product-placeholder">
                                    {{ $catalogueItemLabel }} Image
                                </div>

                            @endif

                            <div class="product-details">

                                <h3>{{ $product->name }}</h3>

                                @if($product->description)
                                    <p class="product-description">
                                        {{ $product->description }}
                                    </p>
                                @endif

                                @if($product->price !== null)
                                    <p class="product-price">
                                        ₹{{ number_format((float) $product->price, 2) }}
                                    </p>
                                @endif

                            </div>

                        </div>

                    @endforeach

                </div>

            </div>

        </section>

    @endif

    @if($contact && $contact->is_visible)

        <section class="section contact" id="contact">

            <div class="container">

                <div class="section-heading">
                    <h2>{{ $contact->title }}</h2>
                    <p>We would love to hear from you</p>
                </div>

                <div class="contact-grid">

                    @if(!empty($contactContent['phone']))

                        <div class="contact-card">
                            <h3>Phone</h3>
                            <p>
                                <a href="tel:{{ $contactContent['phone'] }}">
                                    {{ $contactContent['phone'] }}
                                </a>
                            </p>
                        </div>

                    @endif

                    @if(!empty($contactContent['email']))

                        <div class="contact-card">
                            <h3>Email</h3>
                            <p>
                                <a href="mailto:{{ $contactContent['email'] }}">
                                    {{ $contactContent['email'] }}
                                </a>
                            </p>
                        </div>

                    @endif

                    @if(!empty($contactContent['address']))

                        <div class="contact-card">
                            <h3>Address</h3>
                            <p>{{ $contactContent['address'] }}</p>
                        </div>

                    @endif

                </div>

            </div>

        </section>

    @endif

@else

    {{-- GEMINI-GENERATED BUSINESS-SPECIFIC FRONTEND --}}

    {!! $website->generated_html !!}

    {{-- LARAVEL-CONTROLLED REAL CATALOGUE --}}

    @if($products->isNotEmpty())

        <section class="ai-site-root">

            <section class="ai-product-catalogue" id="products">

                <div class="ai-product-container">

                    <div class="ai-product-heading">
                        <h2>{{ $catalogueTitle }}</h2>
                        <p>{{ $catalogueDescription }}</p>
                    </div>

                    <div class="ai-product-grid">

                        @foreach($products as $product)

                            @php
                                $productImageExists = !empty($product->image_path)
                                    && \Illuminate\Support\Facades\Storage::disk('public')->exists($product->image_path);

                                $specifications = $product->specifications ?? [];
                            @endphp

                            <article class="ai-product-card">

                                @if($productImageExists)

                                    <img
                                        class="ai-product-image"
                                        src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($product->image_path) }}"
                                        alt="{{ $product->name }}"
                                        loading="lazy"
                                    >

                                @else

                                    <div class="ai-product-placeholder">
                                        {{ $catalogueItemLabel }} image unavailable
                                    </div>

                                @endif

                                <div class="ai-product-details">

                                    <h3>{{ $product->name }}</h3>

                                    @if($product->description)
                                        <p class="ai-product-description">
                                            {{ $product->description }}
                                        </p>
                                    @endif

                                    @if(is_array($specifications) && count($specifications))

                                        <ul class="ai-product-specifications">

                                            @foreach($specifications as $specification)
                                                <li>{{ $specification }}</li>
                                            @endforeach

                                        </ul>

                                    @endif

                                    @if($product->price !== null)
                                        <p class="ai-product-price">
                                            ₹{{ number_format((float) $product->price, 2) }}
                                        </p>
                                    @endif

                                </div>

                            </article>

                        @endforeach

                    </div>

                </div>

            </section>

        </section>

    @endif

@endif

{{-- LARAVEL-CONTROLLED ENQUIRY FORM --}}

<section class="section enquiry-section" id="enquiry">

    <div class="container">

        <div class="section-heading">
            <h2>Send Us an Enquiry</h2>
            <p>Have a question? Fill out the form and we'll get back to you.</p>
        </div>

        <div class="enquiry-card">

            @if(session('enquiry_success'))
                <div class="success-message">
                    {{ session('enquiry_success') }}
                </div>
            @endif

            @if($errors->has('contact'))
                <div class="general-error">
                    {{ $errors->first('contact') }}
                </div>
            @endif

            <form
                action="{{ route('enquiries.store', $website->slug) }}"
                method="POST"
            >

                @csrf

                <div class="form-group">

                    <label for="customer_name">Your Name *</label>

                    <input
                        type="text"
                        id="customer_name"
                        name="customer_name"
                        value="{{ old('customer_name') }}"
                        placeholder="Enter your name"
                        maxlength="255"
                        required
                    >

                    @error('customer_name')
                        <div class="error-message">{{ $message }}</div>
                    @enderror

                </div>

                <div class="form-group">

                    <label for="email">Email Address</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Enter your email"
                        maxlength="255"
                    >

                    @error('email')
                        <div class="error-message">{{ $message }}</div>
                    @enderror

                </div>

                <div class="form-group">

                    <label for="phone">Phone Number</label>

                    <input
                        type="tel"
                        id="phone"
                        name="phone"
                        value="{{ old('phone') }}"
                        placeholder="Enter your phone number"
                        maxlength="20"
                    >

                    @error('phone')
                        <div class="error-message">{{ $message }}</div>
                    @enderror

                </div>

                <div class="form-group">

                    <label for="message">Your Message *</label>

                    <textarea
                        id="message"
                        name="message"
                        placeholder="How can we help you?"
                        maxlength="5000"
                        required
                    >{{ old('message') }}</textarea>

                    @error('message')
                        <div class="error-message">{{ $message }}</div>
                    @enderror

                </div>

                <button type="submit" class="submit-button">
                    Submit Enquiry
                </button>

            </form>

            <p style="margin-top: 15px; color: var(--muted-color); font-size: 13px;">
                Please provide at least an email address or phone number.
            </p>

        </div>

    </div>

</section>

@if($hasGeneratedFrontend)
    <style>
        .enquiry-section {
            padding: 65px 5%;
            background: var(--soft-surface, #f1f5f9);
        }

        .enquiry-card {
            max-width: 700px;
            margin: auto;
            padding: 35px;
            border-radius: 18px;
            background: var(--surface-color, #ffffff);
            color: var(--text-color, #1e293b);
            box-shadow: 0 10px 35px rgba(15, 23, 42, 0.08);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid var(--input-border, #cbd5e1);
            border-radius: 9px;
            font-size: 15px;
            font-family: inherit;
            background: var(--page-background, #f8fafc);
            color: var(--text-color, #1e293b);
        }

        .form-group textarea {
            min-height: 130px;
            resize: vertical;
        }

        .submit-button {
            width: 100%;
            padding: 15px;
            background: var(--primary-color, #1e40af);
            color: white;
            border: none;
            border-radius: 9px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
        }

        .success-message {
            background: #dcfce7;
            color: #166534;
            padding: 15px;
            border-radius: 9px;
            margin-bottom: 22px;
        }

        .error-message {
            color: #dc2626;
            font-size: 14px;
            margin-top: 5px;
        }

        .general-error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .enquiry-section .section-heading h2 {
            color: var(--heading-color, #172554);
        }

        .enquiry-section .section-heading p {
            color: var(--muted-color, #64748b);
        }

        @media (max-width: 600px) {
            .enquiry-card {
                padding: 22px;
            }
        }
    </style>
@endif

<footer class="footer">

    <p>
        &copy; {{ date('Y') }} {{ $website->title }}.
        All rights reserved.
    </p>

    <p>Website generated with AI Builds My Website.</p>

</footer>

@include('websites.partials.mascot')

@if($animationsEnabled && !$hasGeneratedFrontend)
    <script>
        (function () {
            const loader = document.getElementById('pageLoader');

            function hideLoader() {
                if (loader) {
                    loader.classList.add('hidden');
                }
            }

            window.addEventListener('load', function () {
                setTimeout(hideLoader, 350);
            });

            if (document.readyState === 'complete') {
                setTimeout(hideLoader, 350);
            }

            setTimeout(hideLoader, 3000);

            const prefersReducedMotion = window.matchMedia(
                '(prefers-reduced-motion: reduce)'
            ).matches;

            if (prefersReducedMotion) {
                return;
            }

            const animationStyle = @json($animationStyle);

            const elements = document.querySelectorAll(
                '.hero-content, .section-heading, .about-card, ' +
                '.offer-card, .product-card, .contact-card, .enquiry-card'
            );

            if (!('IntersectionObserver' in window)) {
                return;
            }

            const observer = new IntersectionObserver(
                function (entries, currentObserver) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('visible');
                            currentObserver.unobserve(entry.target);
                        }
                    });
                },
                {
                    threshold: 0.12
                }
            );

            elements.forEach(function (element) {
                element.classList.add('reveal');

                element.classList.add(
                    animationStyle === 'fade'
                        ? 'fade-animation'
                        : 'slide-animation'
                );

                observer.observe(element);
            });
        })();
    </script>
@endif

</body>
</html>