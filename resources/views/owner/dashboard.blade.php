<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Owner Dashboard | AI Builds My Website</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f7fb;
            color: #172033;
        }

        a {
            text-decoration: none;
        }

        .navbar {
            background: #111827;
            color: white;
            padding: 18px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .brand {
            font-size: 21px;
            font-weight: bold;
        }

        .brand span {
            color: #818cf8;
        }

        .navbar-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .navbar-right span {
            color: #d1d5db;
            font-size: 14px;
        }

        .logout-btn {
            background: #ef4444;
            color: white;
            border: none;
            padding: 10px 17px;
            border-radius: 7px;
            cursor: pointer;
            font-weight: bold;
        }

        .container {
            max-width: 1250px;
            margin: 35px auto;
            padding: 0 22px;
        }

        .welcome {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 30px;
        }

        .welcome h1 {
            font-size: 29px;
            margin-bottom: 9px;
        }

        .welcome p {
            color: #6b7280;
            font-size: 15px;
        }

        .primary-btn {
            display: inline-block;
            background: #4f46e5;
            color: white;
            padding: 13px 20px;
            border-radius: 8px;
            font-weight: bold;
            transition: 0.2s;
        }

        .primary-btn:hover {
            background: #4338ca;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 38px;
        }

        .stat-card {
            background: white;
            padding: 24px;
            border-radius: 12px;
            border: 1px solid #e5e7eb;
        }

        .stat-card h3 {
            color: #6b7280;
            font-size: 14px;
            margin-bottom: 13px;
            font-weight: normal;
        }

        .stat-card p {
            font-size: 31px;
            font-weight: bold;
        }

        .section-heading {
            margin-bottom: 20px;
        }

        .section-heading h2 {
            font-size: 22px;
            margin-bottom: 6px;
        }

        .section-heading p {
            color: #6b7280;
            font-size: 14px;
        }

        .business-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px;
        }

        .business-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 13px;
            padding: 25px;
        }

        .business-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 18px;
        }

        .business-header h3 {
            font-size: 20px;
            margin-bottom: 7px;
        }

        .business-type {
            color: #6b7280;
            font-size: 14px;
        }

        .business-icon {
            width: 43px;
            height: 43px;
            border-radius: 10px;
            background: #eef2ff;
            color: #4f46e5;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
            font-weight: bold;
            flex-shrink: 0;
        }

        .website-list {
            margin-bottom: 20px;
        }

        .website-info {
            background: #f8fafc;
            border: 1px solid #e5e7eb;
            padding: 16px;
            border-radius: 9px;
            margin-bottom: 12px;
        }

        .website-info h4 {
            font-size: 15px;
            margin-bottom: 11px;
        }

        .website-status {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            color: #6b7280;
            margin-bottom: 12px;
        }

        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .published {
            background: #dcfce7;
            color: #166534;
        }

        .draft {
            background: #fef3c7;
            color: #92400e;
        }

        .website-link {
            color: #4f46e5;
            font-size: 13px;
            font-weight: bold;
        }

        .no-website {
            background: #f8fafc;
            border: 1px dashed #cbd5e1;
            padding: 18px;
            border-radius: 9px;
            color: #64748b;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .action-heading {
            font-size: 13px;
            color: #6b7280;
            font-weight: bold;
            margin-bottom: 11px;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 9px;
        }

        .actions form {
            margin: 0;
        }

        .action-btn {
            display: inline-block;
            padding: 10px 13px;
            border-radius: 7px;
            font-size: 13px;
            font-weight: bold;
            border: none;
            cursor: pointer;
        }

        .manage {
            background: #e0e7ff;
            color: #3730a3;
        }

        .products {
            background: #f3e8ff;
            color: #6b21a8;
        }

        .enquiries {
            background: #dbeafe;
            color: #1e40af;
        }

        .edit {
            background: #fce7f3;
            color: #9d174d;
        }

        .preview {
            background: #e0f2fe;
            color: #075985;
        }

        .regenerate {
            background: #dcfce7;
            color: #166534;
        }

        .regenerate:hover {
            background: #bbf7d0;
        }

        .laravel-generate {
            background: #ede9fe;
            color: #5b21b6;
        }

        .laravel-generate:hover {
            background: #ddd6fe;
        }

        .delete {
            background: #fee2e2;
            color: #b91c1c;
        }

        .delete:hover {
            background: #fecaca;
        }

        .public-link {
            display: inline-block;
            margin-top: 10px;
        }

        .empty-state {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 13px;
            padding: 55px 25px;
            text-align: center;
        }

        .empty-state h3 {
            font-size: 21px;
            margin-bottom: 10px;
        }

        .empty-state p {
            color: #6b7280;
            margin-bottom: 22px;
            line-height: 1.6;
        }

        .alert-success {
            background: #dcfce7;
            border: 1px solid #86efac;
            color: #166534;
            padding: 14px 18px;
            border-radius: 8px;
            margin-bottom: 22px;
        }

        .alert-error {
            background: #fee2e2;
            border: 1px solid #fca5a5;
            color: #991b1b;
            padding: 14px 18px;
            border-radius: 8px;
            margin-bottom: 22px;
        }

        .protected-label {
            display: inline-block;
            background: #dcfce7;
            color: #166534;
            padding: 9px 12px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: bold;
        }

        /* ANALYTICS SECTION */

        .analytics-section {
            margin-top: 55px;
            padding-top: 35px;
            border-top: 1px solid #e5e7eb;
        }

        .analytics-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .analytics-heading h2 {
            font-size: 25px;
            margin-bottom: 7px;
        }

        .analytics-heading p {
            color: #6b7280;
            font-size: 14px;
        }

        .live-label {
            background: #dcfce7;
            color: #166534;
            padding: 8px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .analytics-metrics {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 25px;
        }

        .analytics-metric {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 13px;
            padding: 23px;
            position: relative;
            overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .analytics-metric:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.08);
        }

        .metric-icon {
            width: 42px;
            height: 42px;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            margin-bottom: 17px;
        }

        .metric-purple {
            background: #ede9fe;
        }

        .metric-green {
            background: #dcfce7;
        }

        .metric-blue {
            background: #dbeafe;
        }

        .metric-orange {
            background: #ffedd5;
        }

        .analytics-metric h3 {
            font-size: 13px;
            color: #6b7280;
            font-weight: normal;
            margin-bottom: 10px;
        }

        .analytics-metric .metric-value {
            font-size: 30px;
            font-weight: bold;
        }

        .analytics-metric .metric-description {
            margin-top: 8px;
            color: #9ca3af;
            font-size: 12px;
        }

        /* WEBSITE VISITOR CARD ANIMATION */

        .visitor-card {
            background: linear-gradient(145deg, #ffffff, #fffaf5);
            border-color: #fed7aa;
        }

        .visitor-card::before {
            content: "";
            position: absolute;
            width: 150px;
            height: 150px;
            border-radius: 50%;
            background: rgba(249, 115, 22, 0.10);
            top: -75px;
            right: -45px;
            animation: visitorGlow 4s ease-in-out infinite alternate;
            pointer-events: none;
        }

        .visitor-card::after {
            content: "";
            position: absolute;
            width: 100%;
            height: 3px;
            left: -100%;
            bottom: 0;
            background: linear-gradient(
                90deg,
                transparent,
                #fb923c,
                #f97316,
                transparent
            );
            animation: visitorLine 4s linear infinite;
            pointer-events: none;
        }

        .visitor-card > * {
            position: relative;
            z-index: 1;
        }

        .visitor-icon {
            background: #ffedd5;
            animation: visitorIconPulse 2.5s ease-in-out infinite;
        }

        .visitor-activity {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            margin-top: 13px;
            color: #c2410c;
            font-size: 11px;
            font-weight: bold;
        }

        .visitor-activity-dot {
            width: 8px;
            height: 8px;
            background: #f97316;
            border-radius: 50%;
            animation: visitorDotPulse 1.5s ease-in-out infinite;
        }

        @keyframes visitorGlow {
            from {
                transform: scale(0.85);
                opacity: 0.45;
            }
            to {
                transform: scale(1.35);
                opacity: 0.9;
            }
        }

        @keyframes visitorLine {
            from {
                left: -100%;
            }
            to {
                left: 100%;
            }
        }

        @keyframes visitorIconPulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.07);
            }
        }

        @keyframes visitorDotPulse {
            0%, 100% {
                opacity: 1;
                box-shadow: 0 0 0 0 rgba(249, 115, 22, 0.4);
            }
            50% {
                opacity: 0.65;
                box-shadow: 0 0 0 6px rgba(249, 115, 22, 0);
            }
        }

        .charts-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .chart-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            padding: 25px;
            min-width: 0;
            transition: box-shadow 0.3s;
        }

        .chart-card:hover {
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.06);
        }

        .chart-card h3 {
            font-size: 17px;
            margin-bottom: 6px;
        }

        .chart-subtitle {
            color: #9ca3af;
            font-size: 13px;
            margin-bottom: 25px;
        }

        .donut-content {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 35px;
            flex-wrap: wrap;
            padding: 10px 0;
        }

        .donut-chart {
            width: 155px;
            height: 155px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            flex-shrink: 0;
            background: conic-gradient(
                #10b981 0deg,
                #10b981 calc(var(--percent) * 3.6deg),
                #e5e7eb calc(var(--percent) * 3.6deg),
                #e5e7eb 360deg
            );
            transform: rotate(-90deg);
            animation: donutReveal 1.2s ease-out;
        }

        .donut-inner {
            width: 112px;
            height: 112px;
            background: white;
            border-radius: 50%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            transform: rotate(90deg);
        }

        .donut-inner strong {
            font-size: 25px;
        }

        .donut-inner span {
            color: #9ca3af;
            font-size: 11px;
            margin-top: 3px;
        }

        @keyframes donutReveal {
            from {
                opacity: 0;
                transform: rotate(-90deg) scale(0.7);
            }
            to {
                opacity: 1;
                transform: rotate(-90deg) scale(1);
            }
        }

        .chart-legend {
            display: flex;
            flex-direction: column;
            gap: 17px;
            min-width: 125px;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 9px;
            font-size: 13px;
            color: #64748b;
        }

        .legend-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .legend-item strong {
            color: #172033;
            display: block;
            margin-top: 4px;
            font-size: 16px;
        }

        .green-dot {
            background: #10b981;
        }

        .gray-dot {
            background: #cbd5e1;
        }

        .purple-dot {
            background: #8b5cf6;
        }

        .blue-dot {
            background: #3b82f6;
        }

        .bar-chart {
            height: 220px;
            display: flex;
            align-items: flex-end;
            justify-content: space-around;
            gap: 15px;
            padding: 15px 5px 0;
            border-bottom: 1px solid #e5e7eb;
        }

        .bar-column {
            flex: 1;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            align-items: center;
            gap: 10px;
            min-width: 0;
        }

        .bar-value {
            font-size: 12px;
            font-weight: bold;
            color: #64748b;
        }

        .bar-track {
            width: 100%;
            max-width: 45px;
            height: 165px;
            display: flex;
            align-items: flex-end;
            background: #f1f5f9;
            border-radius: 8px 8px 0 0;
            overflow: hidden;
        }

        .bar-fill {
            width: 100%;
            height: 0;
            min-height: 0;
            background: linear-gradient(180deg, #818cf8, #4f46e5);
            border-radius: 8px 8px 0 0;
            transition: height 1.1s cubic-bezier(.2,.8,.2,1);
        }

        .bar-fill.animate {
            height: var(--bar-height);
        }

        .bar-label {
            font-size: 12px;
            color: #64748b;
        }

        .chart-note {
            margin-top: 18px;
            color: #9ca3af;
            font-size: 12px;
            text-align: center;
        }

        .footer {
            text-align: center;
            padding: 30px 15px;
            color: #9ca3af;
            font-size: 13px;
        }

        @media (max-width: 1100px) {
            .analytics-metrics {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 850px) {
            .business-grid {
                grid-template-columns: 1fr;
            }

            .charts-grid {
                grid-template-columns: 1fr;
            }

            .analytics-metrics {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 600px) {
            .navbar {
                padding: 16px 5%;
            }

            .navbar-right span {
                display: none;
            }

            .container {
                margin-top: 25px;
            }

            .welcome {
                flex-direction: column;
                align-items: flex-start;
            }

            .welcome h1 {
                font-size: 24px;
            }

            .stats {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .business-card {
                padding: 19px;
            }

            .analytics-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .analytics-metrics {
                grid-template-columns: 1fr;
            }

            .chart-card {
                padding: 20px 15px;
            }

            .donut-content {
                gap: 22px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: 0.01ms !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
</head>

<body>

<nav class="navbar">
    <div class="brand">
        AI <span>Builds</span> My Website
    </div>

    <div class="navbar-right">
        <span>{{ auth()->user()->name }}</span>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">Logout</button>
        </form>
    </div>
</nav>

<main class="container">

    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert-error">
            {{ $errors->first() }}
        </div>
    @endif

    <section class="welcome">
        <div>
            <h1>Welcome back, {{ auth()->user()->name }}!</h1>
            <p>Manage your businesses, websites, products and customer enquiries.</p>
        </div>

        <a href="{{ route('businesses.create') }}" class="primary-btn">
            + Add New Business
        </a>
    </section>

    <section class="stats">

        <div class="stat-card">
            <h3>Total Businesses</h3>
            <p class="animated-counter" data-count="{{ $totalBusinesses }}">0</p>
        </div>

        <div class="stat-card">
            <h3>Generated Websites</h3>
            <p class="animated-counter" data-count="{{ $totalWebsites }}">0</p>
        </div>

        <div class="stat-card">
            <h3>Published Websites</h3>
            <p class="animated-counter" data-count="{{ $publishedWebsites }}">0</p>
        </div>

    </section>

    <section class="section-heading">
        <h2>My Businesses</h2>
        <p>Manage each business and everything associated with it.</p>
    </section>

    @if($businesses->isEmpty())

        <div class="empty-state">
            <h3>Your workspace is empty</h3>

            <p>
                Start by adding your first business.
                You can then upload business information,
                generate a website and manage customer enquiries.
            </p>

            <a href="{{ route('businesses.create') }}" class="primary-btn">
                Create Your First Business
            </a>
        </div>

    @else

        <div class="business-grid">

            @foreach($businesses as $business)

                <article class="business-card">

                    <div class="business-header">
                        <div>
                            <h3>{{ $business->name }}</h3>

                            <p class="business-type">
                                {{ $business->business_type ?? 'Business' }}
                                &middot;
                                {{ $business->city }}
                            </p>
                        </div>

                        <div class="business-icon">
                            {{ strtoupper(substr($business->name, 0, 1)) }}
                        </div>
                    </div>

                    @if($business->websites->isNotEmpty())

                        <div class="website-list">

                            @foreach($business->websites as $website)

                                <div class="website-info">

                                    <h4>{{ $website->title }}</h4>

                                    <div class="website-status">
                                        <span>Website status</span>

                                        @if($website->status === 'published')
                                            <span class="badge published">Published</span>
                                        @else
                                            <span class="badge draft">Draft</span>
                                        @endif
                                    </div>

                                    <div class="actions">

                                        <a href="{{ route('websites.edit', $website->id) }}"
                                           class="action-btn edit">
                                            Edit Website
                                        </a>

                                        <a href="{{ route('websites.preview', $website->id) }}"
                                           class="action-btn preview">
                                            Preview
                                        </a>

                                    </div>

                                    @if($website->status === 'published')

                                        <a href="{{ route('sites.show', $website->slug) }}"
                                           class="website-link public-link"
                                           target="_blank"
                                           rel="noopener noreferrer">
                                            Open Public Website &rarr;
                                        </a>

                                    @endif

                                </div>

                            @endforeach

                        </div>

                    @else

                        <div class="no-website">
                            No website generated yet. Manage your business
                            and generate your first website.
                        </div>

                    @endif

                    <p class="action-heading">BUSINESS MANAGEMENT</p>

                    <div class="actions">

                        <a href="{{ route('businesses.show', $business->id) }}"
                           class="action-btn manage">
                            Manage Business
                        </a>

                        <a href="{{ route('businesses.products.index', $business->id) }}"
                           class="action-btn products">
                            Products
                        </a>

                        <a href="{{ route('businesses.enquiries', $business->id) }}"
                           class="action-btn enquiries">
                            Enquiries
                        </a>

                        {{-- Gemini Website Generation --}}

                        <form method="POST"
                              action="{{ route('businesses.website.generate', $business->id) }}"
                              onsubmit="return confirm('Are you sure you want to {{ $business->websites->isNotEmpty() ? 'regenerate' : 'generate' }} the website for {{ addslashes($business->name) }}? Gemini will generate the website again using the confirmed business information.');">

                            @csrf

                            <button type="submit" class="action-btn regenerate">
                                @if($business->websites->isNotEmpty())
                                    Regenerate with Gemini
                                @else
                                    Generate with Gemini
                                @endif
                            </button>

                        </form>

                        {{-- Laravel Website Generation --}}

                        <form method="POST"
                              action="{{ route('businesses.website.generate.laravel', $business->id) }}"
                              onsubmit="return confirm('Generate the website for {{ addslashes($business->name) }} using the Laravel design engine? This will not call Gemini. Existing manually edited sections and design settings will be preserved.');">

                            @csrf

                            <button type="submit" class="action-btn laravel-generate">
                                @if($business->websites->isNotEmpty())
                                    Regenerate with Laravel
                                @else
                                    Generate with Laravel
                                @endif
                            </button>

                        </form>

                    </div>

                    <div style="margin-top: 18px;">

                        @if((int) $business->id === 1)

                            <span class="protected-label">
                                Original VisionX — Protected
                            </span>

                        @else

                            <form method="POST"
                                  action="{{ route('businesses.destroy', $business->id) }}"
                                  onsubmit="return confirm('Are you sure you want to permanently delete {{ addslashes($business->name) }} and all its associated websites, products, facts, sources and enquiries? This action cannot be undone.');">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="action-btn delete">
                                    Delete Business
                                </button>

                            </form>

                        @endif

                    </div>

                </article>

            @endforeach

        </div>

    @endif

    {{-- ANALYTICS OVERVIEW --}}

    <section class="analytics-section">

        <div class="analytics-heading">
            <div>
                <h2>Workspace Analytics</h2>
                <p>A live overview of your businesses and website activity.</p>
            </div>

            <span class="live-label">● DATABASE OVERVIEW</span>
        </div>

        {{-- Analytics metric cards --}}

        <div class="analytics-metrics">

            <div class="analytics-metric">
                <div class="metric-icon metric-purple">📦</div>

                <h3>Total Products & Courses</h3>

                <div class="metric-value animated-counter"
                     data-count="{{ $totalProducts }}">
                    0
                </div>

                <p class="metric-description">
                    All catalogue items across your businesses
                </p>
            </div>

            <div class="analytics-metric">
                <div class="metric-icon metric-green">✓</div>

                <h3>Active Products & Courses</h3>

                <div class="metric-value animated-counter"
                     data-count="{{ $activeProducts }}">
                    0
                </div>

                <p class="metric-description">
                    Items currently visible on your websites
                </p>
            </div>

            <div class="analytics-metric">
                <div class="metric-icon metric-blue">✉</div>

                <h3>Total Customer Enquiries</h3>

                <div class="metric-value animated-counter"
                     data-count="{{ $totalEnquiries }}">
                    0
                </div>

                <p class="metric-description">
                    New enquiries: {{ $newEnquiries }}
                </p>
            </div>

            {{-- Website Visitors Card --}}

            <div class="analytics-metric visitor-card">

                <div class="metric-icon visitor-icon">👁</div>

                <h3>Total Website Visits</h3>

                <div class="metric-value animated-counter"
                     data-count="{{ $totalWebsiteVisits }}">
                    0
                </div>

                <p class="metric-description">
                    Public page views across your published websites
                </p>

                <div class="visitor-activity">
                    <span class="visitor-activity-dot"></span>
                    Visitor activity tracking enabled
                </div>

            </div>

        </div>

        {{-- Charts --}}

        <div class="charts-grid">

            {{-- Website status chart --}}

            <div class="chart-card">

                <h3>Website Status</h3>

                <p class="chart-subtitle">
                    Published and unpublished websites
                </p>

                <div class="donut-content">

                    <div class="donut-chart"
                         style="--percent: {{ $publishedPercentage }}">

                        <div class="donut-inner">
                            <strong>{{ $publishedPercentage }}%</strong>
                            <span>Published</span>
                        </div>

                    </div>

                    <div class="chart-legend">

                        <div class="legend-item">
                            <span class="legend-dot green-dot"></span>
                            <div>
                                Published
                                <strong>{{ $publishedWebsites }}</strong>
                            </div>
                        </div>

                        <div class="legend-item">
                            <span class="legend-dot gray-dot"></span>
                            <div>
                                Draft / Unpublished
                                <strong>{{ $draftWebsites }}</strong>
                            </div>
                        </div>

                    </div>

                </div>

                <p class="chart-note">
                    Based on all websites belonging to your businesses.
                </p>

            </div>

            {{-- Product status chart --}}

            <div class="chart-card">

                <h3>Catalogue Overview</h3>

                <p class="chart-subtitle">
                    Active and inactive products or courses
                </p>

                <div class="donut-content">

                    <div class="donut-chart"
                         style="--percent: {{ $activeProductPercentage }}">

                        <div class="donut-inner">
                            <strong>{{ $activeProductPercentage }}%</strong>
                            <span>Active</span>
                        </div>

                    </div>

                    <div class="chart-legend">

                        <div class="legend-item">
                            <span class="legend-dot green-dot"></span>
                            <div>
                                Active
                                <strong>{{ $activeProducts }}</strong>
                            </div>
                        </div>

                        <div class="legend-item">
                            <span class="legend-dot gray-dot"></span>
                            <div>
                                Inactive / Draft
                                <strong>{{ $inactiveProducts }}</strong>
                            </div>
                        </div>

                    </div>

                </div>

                <p class="chart-note">
                    Based on your saved catalogue items.
                </p>

            </div>

            {{-- Monthly enquiry chart --}}

            <div class="chart-card">

                <h3>Enquiry Activity</h3>

                <p class="chart-subtitle">
                    Customer enquiries received over the last six months
                </p>

                <div class="bar-chart">

                    @foreach($monthlyEnquiries as $month)

                        <div class="bar-column">

                            <span class="bar-value">
                                {{ $month['count'] }}
                            </span>

                            <div class="bar-track">

                                <div class="bar-fill"
                                     style="--bar-height: {{ $month['height'] }}%">
                                </div>

                            </div>

                            <span class="bar-label">
                                {{ $month['label'] }}
                            </span>

                        </div>

                    @endforeach

                </div>

                <p class="chart-note">
                    Total enquiries: {{ $totalEnquiries }}
                </p>

            </div>

        </div>

    </section>

</main>

<footer class="footer">
    AI Builds My Website &copy; {{ date('Y') }}. All rights reserved.
</footer>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        // Animated number counters
        const counters = document.querySelectorAll('.animated-counter');

        counters.forEach(function (counter) {

            const target = parseInt(counter.dataset.count, 10) || 0;
            const duration = 1000;
            const startTime = performance.now();

            function updateCounter(currentTime) {

                const progress = Math.min(
                    (currentTime - startTime) / duration,
                    1
                );

                const easedProgress = 1 - Math.pow(1 - progress, 3);

                counter.textContent = Math.floor(
                    easedProgress * target
                );

                if (progress < 1) {
                    requestAnimationFrame(updateCounter);
                } else {
                    counter.textContent = target;
                }
            }

            requestAnimationFrame(updateCounter);
        });

        // Animate monthly enquiry bars
        const bars = document.querySelectorAll('.bar-fill');

        setTimeout(function () {
            bars.forEach(function (bar) {
                bar.classList.add('animate');
            });
        }, 200);

    });
</script>

</body>
</html>