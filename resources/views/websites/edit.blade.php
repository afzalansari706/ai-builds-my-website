<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Website - {{ $website->title }}</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            color: #1f2937;
        }

        .navbar {
            background: #111827;
            color: white;
            padding: 18px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .navbar h2 {
            margin: 0;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            margin-left: 18px;
        }

        .container {
            max-width: 950px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .heading {
            margin-bottom: 25px;
        }

        .heading h1 {
            margin-bottom: 8px;
        }

        .heading p {
            color: #6b7280;
        }

        .card {
            background: white;
            padding: 28px;
            border-radius: 14px;
            margin-bottom: 22px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.04);
        }

        .card h2 {
            margin-top: 0;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 15px;
        }

        label {
            display: block;
            font-weight: bold;
            margin: 18px 0 8px;
        }

        input, textarea, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 15px;
            font-family: inherit;
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99,102,241,0.12);
        }

        input[type="color"] {
            height: 48px;
            padding: 4px;
            cursor: pointer;
        }

        .offering-row {
            display: flex;
            gap: 10px;
            margin-bottom: 12px;
        }

        .offering-row input {
            flex: 1;
        }

        .remove-btn {
            background: #fee2e2;
            color: #b91c1c;
            border: none;
            padding: 0 16px;
            border-radius: 8px;
            cursor: pointer;
        }

        .add-btn {
            background: #e0e7ff;
            color: #3730a3;
            border: none;
            padding: 11px 16px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }

        .save-btn, .publish-btn, .unpublish-btn {
            border: none;
            padding: 14px 22px;
            border-radius: 9px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            color: white;
        }

        .save-btn {
            background: #4f46e5;
        }

        .publish-btn {
            background: #15803d;
        }

        .unpublish-btn {
            background: #dc2626;
        }

        .preview-btn, .public-btn {
            display: inline-block;
            padding: 14px 22px;
            border-radius: 9px;
            text-decoration: none;
            font-weight: bold;
        }

        .preview-btn {
            background: #e5e7eb;
            color: #111827;
        }

        .public-btn {
            background: #dbeafe;
            color: #1d4ed8;
            margin-top: 12px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 14px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .errors {
            background: #fee2e2;
            color: #991b1b;
            padding: 14px 30px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .status-card {
            border-left: 5px solid #d97706;
        }

        .status-card.published {
            border-left-color: #16a34a;
        }

        .status-badge {
            display: inline-block;
            padding: 7px 15px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 13px;
            background: #fef3c7;
            color: #92400e;
        }

        .status-badge.published {
            background: #dcfce7;
            color: #166534;
        }

        .public-url {
            overflow-wrap: anywhere;
            color: #1d4ed8;
            margin-top: 10px;
        }

        .footer-actions {
            margin: 25px 0 50px;
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            align-items: center;
        }

        .visibility-option {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 18px;
        }

        .visibility-option input {
            width: auto;
        }

        .visibility-option label {
            margin: 0;
        }

        .section-note {
            color: #6b7280;
            font-size: 14px;
        }

        .design-description {
            color: #6b7280;
            line-height: 1.6;
            margin-bottom: 22px;
        }

        .design-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .design-field {
            min-width: 0;
        }

        .design-field label {
            margin-top: 0;
        }

        .design-field small {
            display: block;
            color: #6b7280;
            margin-top: 7px;
        }

        .design-toggle {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 24px;
        }

        .design-toggle input {
            width: 20px;
            height: 20px;
            cursor: pointer;
        }

        .design-toggle label {
            margin: 0;
        }

        .design-save-btn {
            background: #7c3aed;
            color: white;
            border: none;
            padding: 14px 22px;
            border-radius: 9px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 24px;
        }

        .design-save-btn:hover {
            background: #6d28d9;
        }

        .gradient-preview {
            height: 100px;
            border-radius: 12px;
            margin-top: 22px;
            background: linear-gradient(135deg, #1e40af, #2563eb);
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            font-size: 18px;
            font-weight: bold;
        }

        @media(max-width: 600px) {
            .card {
                padding: 20px;
            }

            .offering-row {
                flex-direction: column;
            }

            .remove-btn {
                padding: 10px;
            }

            .footer-actions form {
                width: 100%;
            }

            .footer-actions button,
            .footer-actions a {
                width: 100%;
                text-align: center;
            }

            .design-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<nav class="navbar">
    <h2>Website Builder</h2>

    <div>
        <a href="{{ route('owner.dashboard') }}">Dashboard</a>
        <a href="{{ route('websites.preview', $website) }}">Preview</a>
    </div>
</nav>

@php
    $sections = $website->sections->keyBy('section_key');

    $hero = $sections->get('hero');
    $about = $sections->get('about');
    $offerings = $sections->get('offerings');
    $contact = $sections->get('contact');

    $heroContent = $hero?->content ?? [];
    $aboutContent = $about?->content ?? [];
    $offeringContent = $offerings?->content ?? [];
    $contactContent = $contact?->content ?? [];

    $offeringItems = $offeringContent['courses']
        ?? $offeringContent['services']
        ?? $offeringContent['products']
        ?? $offeringContent['items']
        ?? [];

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
        ));

    $isPublished = $website->status === 'published';

    $design = $website->design_settings ?? [];

    $primaryColor = $design['primary_color'] ?? '#1e40af';
    $secondaryColor = $design['secondary_color'] ?? '#2563eb';
    $gradientStyle = $design['gradient_style'] ?? 'diagonal';
    $themeMode = $design['theme_mode'] ?? 'light';
    $animationsEnabled = (bool) ($design['animations_enabled'] ?? true);
    $animationStyle = $design['animation_style'] ?? 'slide';
    $fontFamily = $design['font_family'] ?? 'modern';
@endphp

<div class="container">

    <div class="heading">
        <h1>Edit Your Website</h1>
        <p>Customize the content and appearance of {{ $website->business->name }}.</p>
    </div>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="errors">
            <strong>Please fix the following errors:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card status-card {{ $isPublished ? 'published' : '' }}">

        <h2>Website Publishing</h2>

        @if($isPublished)

            <span class="status-badge published">Published</span>

            <p>Your website is live and accessible to visitors.</p>

            <p class="public-url">
                {{ route('sites.show', $website->slug) }}
            </p>

            <a
                href="{{ route('sites.show', $website->slug) }}"
                target="_blank"
                class="public-btn"
            >
                Open Live Website
            </a>

            <form
                method="POST"
                action="{{ route('websites.unpublish', $website) }}"
                style="margin-top: 20px;"
                onsubmit="return confirm('Are you sure you want to unpublish this website?');"
            >
                @csrf

                <button type="submit" class="unpublish-btn">
                    Unpublish Website
                </button>
            </form>

        @else

            <span class="status-badge">Draft</span>

            <p>Your website is not publicly available yet.</p>

            <form
                method="POST"
                action="{{ route('websites.publish', $website) }}"
                style="margin-top: 20px;"
                onsubmit="return confirm('Publish this website now?');"
            >
                @csrf

                <button type="submit" class="publish-btn">
                    Publish Website
                </button>
            </form>

        @endif

    </div>

    <!-- Website Appearance Customizer -->

    <form
        method="POST"
        action="{{ route('websites.design.update', $website) }}"
        class="card"
    >
        @csrf
        @method('PUT')

        <h2>Website Appearance</h2>

        <p class="design-description">
            Personalize your website with your own colours, gradient,
            theme, animations and typography. These settings are saved
            separately from your website content.
        </p>

        <div class="design-grid">

            <div class="design-field">
                <label for="primary_color">Primary Colour</label>

                <input
                    type="color"
                    id="primary_color"
                    name="primary_color"
                    value="{{ old('primary_color', $primaryColor) }}"
                    required
                >

                <small>Main colour used in your website design.</small>
            </div>

            <div class="design-field">
                <label for="secondary_color">Secondary Colour</label>

                <input
                    type="color"
                    id="secondary_color"
                    name="secondary_color"
                    value="{{ old('secondary_color', $secondaryColor) }}"
                    required
                >

                <small>Second colour used in your gradient.</small>
            </div>

            <div class="design-field">
                <label for="gradient_style">Gradient Style</label>

                <select id="gradient_style" name="gradient_style" required>
                    <option value="linear" {{ old('gradient_style', $gradientStyle) === 'linear' ? 'selected' : '' }}>
                        Horizontal Gradient
                    </option>

                    <option value="diagonal" {{ old('gradient_style', $gradientStyle) === 'diagonal' ? 'selected' : '' }}>
                        Diagonal Gradient
                    </option>

                    <option value="radial" {{ old('gradient_style', $gradientStyle) === 'radial' ? 'selected' : '' }}>
                        Radial Gradient
                    </option>
                </select>
            </div>

            <div class="design-field">
                <label for="theme_mode">Website Theme</label>

                <select id="theme_mode" name="theme_mode" required>
                    <option value="light" {{ old('theme_mode', $themeMode) === 'light' ? 'selected' : '' }}>
                        Light Theme
                    </option>

                    <option value="dark" {{ old('theme_mode', $themeMode) === 'dark' ? 'selected' : '' }}>
                        Dark Theme
                    </option>
                </select>
            </div>

            <div class="design-field">
                <label for="animation_style">Animation Effect</label>

                <select id="animation_style" name="animation_style" required>
                    <option value="fade" {{ old('animation_style', $animationStyle) === 'fade' ? 'selected' : '' }}>
                        Fade In
                    </option>

                    <option value="slide" {{ old('animation_style', $animationStyle) === 'slide' ? 'selected' : '' }}>
                        Slide Up
                    </option>
                </select>
            </div>

            <div class="design-field">
                <label for="font_family">Typography</label>

                <select id="font_family" name="font_family" required>
                    <option value="modern" {{ old('font_family', $fontFamily) === 'modern' ? 'selected' : '' }}>
                        Modern
                    </option>

                    <option value="elegant" {{ old('font_family', $fontFamily) === 'elegant' ? 'selected' : '' }}>
                        Elegant
                    </option>

                    <option value="classic" {{ old('font_family', $fontFamily) === 'classic' ? 'selected' : '' }}>
                        Classic
                    </option>
                </select>
            </div>

        </div>

        <div class="design-toggle">

            <input
                type="hidden"
                name="animations_enabled"
                value="0"
            >

            <input
                type="checkbox"
                id="animations_enabled"
                name="animations_enabled"
                value="1"
                {{ old('animations_enabled', $animationsEnabled) ? 'checked' : '' }}
            >

            <label for="animations_enabled">
                Enable website animations
            </label>

        </div>

        <div class="gradient-preview" id="gradient-preview">
            Your Website Preview
        </div>

        <button type="submit" class="design-save-btn">
            Save Appearance Settings
        </button>

    </form>

    <!-- Website Content Editor -->

    <form method="POST" action="{{ route('websites.update', $website) }}">
        @csrf
        @method('PUT')

        <div class="card">
            <h2>Hero Section</h2>

            <label>Website Heading</label>
            <input
                type="text"
                name="hero_title"
                value="{{ old('hero_title', $heroContent['heading'] ?? $hero?->title ?? $website->title) }}"
                required
            >

            <label>Subtitle</label>
            <textarea name="hero_subheading">{{ old('hero_subheading', $heroContent['subheading'] ?? '') }}</textarea>
        </div>

        <div class="card">
            <h2>About Us</h2>

            <label>Section Heading</label>
            <input
                type="text"
                name="about_title"
                value="{{ old('about_title', $about?->title ?? 'About Us') }}"
                required
            >

            <label>Description</label>
            <textarea name="about_description">{{ old('about_description', $aboutContent['description'] ?? '') }}</textarea>
        </div>

        <div class="card">
            <h2>Courses, Services & Products</h2>

            <label>Section Heading</label>
            <input
                type="text"
                name="offerings_title"
                value="{{ old('offerings_title', $offerings?->title ?? 'What We Offer') }}"
                required
            >

            <label>Introduction</label>
            <textarea name="offerings_intro">{{ old('offerings_intro', $offeringContent['intro'] ?? '') }}</textarea>

            <label>Courses / Services / Products</label>

            <div id="offerings-container">

                @forelse(old('offerings', $offeringItems) as $item)

                    <div class="offering-row">
                        <input
                            type="text"
                            name="offerings[]"
                            value="{{ $item }}"
                            placeholder="Enter a course or service"
                        >

                        <button
                            type="button"
                            class="remove-btn"
                            onclick="removeItem(this)"
                        >
                            Remove
                        </button>
                    </div>

                @empty

                    <div class="offering-row">
                        <input
                            type="text"
                            name="offerings[]"
                            placeholder="Enter a course or service"
                        >

                        <button
                            type="button"
                            class="remove-btn"
                            onclick="removeItem(this)"
                        >
                            Remove
                        </button>
                    </div>

                @endforelse

            </div>

            <button
                type="button"
                class="add-btn"
                onclick="addItem('offerings-container', 'offerings[]')"
            >
                + Add Course / Service
            </button>
        </div>

        @foreach($categorySections as $section)

            @php
                $content = $section->content ?? [];
                $items = $content['items'] ?? [];

                $oldSection = old(
                    'category_sections.' . $section->section_key
                );

                $visible = $oldSection !== null
                    ? (bool) ($oldSection['is_visible'] ?? false)
                    : (bool) $section->is_visible;
            @endphp

            <div class="card">

                <h2>{{ ucfirst(str_replace('_', ' ', $section->section_key)) }} Section</h2>

                <p class="section-note">
                    This section was generated for your business category.
                </p>

                <label>Section Heading</label>

                <input
                    type="text"
                    name="category_sections[{{ $section->section_key }}][title]"
                    value="{{ old(
                        'category_sections.' . $section->section_key . '.title',
                        $section->title
                    ) }}"
                    required
                >

                <label>Description</label>

                <textarea
                    name="category_sections[{{ $section->section_key }}][description]"
                >{{ old(
                    'category_sections.' . $section->section_key . '.description',
                    $content['description'] ?? ''
                ) }}</textarea>

                <label>Introduction</label>

                <textarea
                    name="category_sections[{{ $section->section_key }}][intro]"
                >{{ old(
                    'category_sections.' . $section->section_key . '.intro',
                    $content['intro'] ?? ''
                ) }}</textarea>

                <label>Items</label>

                <div id="category-items-{{ $section->id }}">

                    @forelse(old(
                        'category_sections.' . $section->section_key . '.items',
                        $items
                    ) as $item)

                        <div class="offering-row">

                            <input
                                type="text"
                                name="category_sections[{{ $section->section_key }}][items][]"
                                value="{{ $item }}"
                                placeholder="Enter an item"
                            >

                            <button
                                type="button"
                                class="remove-btn"
                                onclick="removeItem(this)"
                            >
                                Remove
                            </button>

                        </div>

                    @empty

                        <div class="offering-row">

                            <input
                                type="text"
                                name="category_sections[{{ $section->section_key }}][items][]"
                                placeholder="Enter an item"
                            >

                            <button
                                type="button"
                                class="remove-btn"
                                onclick="removeItem(this)"
                            >
                                Remove
                            </button>

                        </div>

                    @endforelse

                </div>

                <button
                    type="button"
                    class="add-btn"
                    onclick="addItem(
                        'category-items-{{ $section->id }}',
                        'category_sections[{{ $section->section_key }}][items][]'
                    )"
                >
                    + Add Item
                </button>

                <div class="visibility-option">

                    <input
                        type="checkbox"
                        id="visible-{{ $section->id }}"
                        name="category_sections[{{ $section->section_key }}][is_visible]"
                        value="1"
                        {{ $visible ? 'checked' : '' }}
                    >

                    <label for="visible-{{ $section->id }}">
                        Display this section on my website
                    </label>

                </div>

            </div>

        @endforeach

        <div class="card">

            <h2>Contact Information</h2>

            <label>Section Heading</label>

            <input
                type="text"
                name="contact_title"
                value="{{ old('contact_title', $contact?->title ?? 'Contact Us') }}"
                required
            >

            <label>Phone Number</label>

            <input
                type="text"
                name="phone"
                value="{{ old('phone', $contactContent['phone'] ?? '') }}"
            >

            <label>Email Address</label>

            <input
                type="email"
                name="email"
                value="{{ old('email', $contactContent['email'] ?? '') }}"
            >

            <label>Address</label>

            <textarea name="address">{{ old('address', $contactContent['address'] ?? '') }}</textarea>

        </div>

        <div class="footer-actions">

            <button type="submit" class="save-btn">
                Save Changes
            </button>

            <a
                href="{{ route('websites.preview', $website) }}"
                class="preview-btn"
            >
                View Preview
            </a>

        </div>

    </form>

</div>

<script>
    function addItem(containerId, inputName) {

        const container = document.getElementById(containerId);

        if (!container) {
            return;
        }

        if (container.children.length >= 30) {
            alert('You can add a maximum of 30 items.');
            return;
        }

        const row = document.createElement('div');
        row.className = 'offering-row';

        const input = document.createElement('input');
        input.type = 'text';
        input.name = inputName;
        input.placeholder = 'Enter an item';

        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'remove-btn';
        button.textContent = 'Remove';

        button.onclick = function () {
            removeItem(button);
        };

        row.appendChild(input);
        row.appendChild(button);

        container.appendChild(row);
    }

    function removeItem(button) {

        const row = button.parentElement;
        const container = row.parentElement;

        if (container.children.length > 1) {
            row.remove();
        } else {
            const input = row.querySelector('input');

            if (input) {
                input.value = '';
            }
        }
    }

    // Live gradient preview inside the editor.

    const primaryInput = document.getElementById('primary_color');
    const secondaryInput = document.getElementById('secondary_color');
    const gradientSelect = document.getElementById('gradient_style');
    const gradientPreview = document.getElementById('gradient-preview');

    function updateGradientPreview() {

        const primary = primaryInput.value;
        const secondary = secondaryInput.value;
        const style = gradientSelect.value;

        let gradient;

        if (style === 'radial') {
            gradient = `radial-gradient(circle, ${primary}, ${secondary})`;
        } else if (style === 'linear') {
            gradient = `linear-gradient(90deg, ${primary}, ${secondary})`;
        } else {
            gradient = `linear-gradient(135deg, ${primary}, ${secondary})`;
        }

        gradientPreview.style.background = gradient;
    }

    primaryInput.addEventListener('input', updateGradientPreview);
    secondaryInput.addEventListener('input', updateGradientPreview);
    gradientSelect.addEventListener('change', updateGradientPreview);

    updateGradientPreview();
</script>

</body>
</html>