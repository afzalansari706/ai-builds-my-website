<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @if ($business->sources->contains(fn ($source) => in_array($source->status, ['pending', 'processing'], true)))
        <meta http-equiv="refresh" content="10">
    @endif

    <title>Business Details - AI Builds My Website</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
        }

        .container {
            max-width: 750px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px #ddd;
        }

        input, select {
            width: 100%;
            padding: 12px;
            margin: 8px 0 18px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button, .action-button {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
            margin: 5px 5px 5px 0;
        }

        button:hover, .action-button:hover {
            background: #1d4ed8;
        }

        .dashboard-button {
            background: #374151;
        }

        .dashboard-button:hover {
            background: #1f2937;
        }

        .generate-button {
            background: #15803d;
        }

        .generate-button:hover {
            background: #166534;
        }

        label {
            font-weight: bold;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .source {
            background: #f8fafc;
            padding: 15px;
            margin: 12px 0;
            border: 1px solid #ddd;
            border-radius: 7px;
            overflow-wrap: anywhere;
        }

        .status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
        }

        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .status-processing {
            background: #dbeafe;
            color: #1e40af;
        }

        .status-processed {
            background: #dcfce7;
            color: #166534;
        }

        .status-failed {
            background: #fee2e2;
            color: #991b1b;
        }

        .status-unknown {
            background: #e5e7eb;
            color: #374151;
        }

        .processing-note {
            background: #eff6ff;
            color: #1e40af;
            padding: 12px;
            border-radius: 5px;
            margin: 15px 0;
            font-size: 14px;
        }

        .source-error {
            background: #fee2e2;
            color: #991b1b;
            padding: 10px;
            border-radius: 5px;
            margin-top: 10px;
            font-size: 14px;
        }

        .website-box {
            background: #eff6ff;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            border: 1px solid #bfdbfe;
        }

        a {
            color: #2563eb;
        }
    </style>

</head>

<body>

<div class="container">

    <a href="{{ route('owner.dashboard') }}" class="action-button dashboard-button">
        Dashboard
    </a>

    <h1>Business Details</h1>

    @if (session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <!-- Business Details -->

    <h2>{{ $business->name }}</h2>

    <p>
        <strong>City:</strong>
        {{ $business->city }}
    </p>

    <p>
        <strong>Business Type:</strong>
        {{ $business->business_type ?? 'Not provided' }}
    </p>

    <p>
        <strong>Description:</strong>
        {{ $business->description ?? 'Not provided' }}
    </p>

    <hr>

    <!-- Business Fact Review -->

    <h2>Business Information Verification</h2>

    <p>
        Review the information extracted from your uploaded documents
        and confirm the correct facts before generating your website.
    </p>

    <a
        href="{{ route('businesses.facts.review', $business->id) }}"
        class="action-button"
    >
        Review Business Facts
    </a>

    <hr>

    <!-- Website Generation -->

    <div class="website-box">

        <h2>Generate Your Website</h2>

        <p>
            Generate a website using the business information
            you have verified.
        </p>

        <p>
            Only confirmed facts will be included in the generated website.
        </p>

        <form
            action="{{ route('businesses.website.generate', $business->id) }}"
            method="POST"
        >

            @csrf

            <button type="submit" class="generate-button">
                Generate Website
            </button>

        </form>

    </div>

    <hr>

    <!-- Social Media and Website Links -->

    <h2>Add Business Information Sources</h2>

    <form
        action="{{ route('businesses.sources.store', $business->id) }}"
        method="POST"
    >

        @csrf

        <label>Source Type</label>

        <select name="source_type" required>
            <option value="social">Social Media</option>
            <option value="google_business">Google Business Listing</option>
            <option value="website">Official Website</option>
        </select>

        <label>Platform</label>

        <input
            type="text"
            name="platform"
            value="{{ old('platform') }}"
            placeholder="Instagram, Facebook, LinkedIn..."
        >

        <label>Source URL</label>

        <input
            type="url"
            name="url"
            value="{{ old('url') }}"
            placeholder="https://example.com"
            required
        >

        <button type="submit">Add Source</button>

    </form>

    <hr>

    <!-- File Upload Section -->

    <h2>Upload Business Documents and Photos</h2>

    <p>
        Upload your business price lists, PDF documents,
        product images and shop photographs.
    </p>

    <form
        action="{{ route('businesses.upload', $business->id) }}"
        method="POST"
        enctype="multipart/form-data"
    >

        @csrf

        <label>Select PDF or Image</label>

        <input
            type="file"
            name="file"
            accept=".pdf,.jpg,.jpeg,.png,.webp"
            required
        >

        <p>Supported formats: PDF, JPG, JPEG, PNG and WEBP.</p>

        <p>Maximum file size: 10 MB.</p>

        <button type="submit">
            Upload File
        </button>

    </form>

    <hr>

    <!-- Display Submitted Sources -->

    <h2>Submitted Sources</h2>

    @if ($business->sources->contains(fn ($source) => in_array($source->status, ['pending', 'processing'], true)))
        <div class="processing-note">
            Some sources are still being processed. This page automatically refreshes every 10 seconds.
        </div>
    @endif

    @forelse ($business->sources->sortByDesc('created_at') as $source)

        <div class="source">

            <p>
                <strong>Type:</strong>
                {{ ucfirst(str_replace('_', ' ', $source->source_type)) }}
            </p>

            @if ($source->url)

                <p>
                    <strong>URL:</strong>

                    <a
                        href="{{ $source->url }}"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        {{ $source->url }}
                    </a>
                </p>

            @endif

            @if ($source->original_filename)

                <p>
                    <strong>Uploaded File:</strong>
                    {{ $source->original_filename }}
                </p>

            @endif

            <p>
                <strong>Status:</strong>

                @php
                    $statusClass = match ($source->status) {
                        'pending' => 'status-pending',
                        'processing' => 'status-processing',
                        'processed' => 'status-processed',
                        'failed' => 'status-failed',
                        default => 'status-unknown',
                    };
                @endphp

                <span class="status {{ $statusClass }}">
                    {{ ucfirst($source->status) }}
                </span>
            </p>

            @if ($source->status === 'pending')
                <p>Waiting for background processing to start.</p>
            @elseif ($source->status === 'processing')
                <p>Extracting information from this source. Please wait.</p>
            @elseif ($source->status === 'processed')
                <p>Source processing completed successfully.</p>
            @elseif ($source->status === 'failed')
                <div class="source-error">
                    <strong>Processing Error:</strong>
                    {{ $source->error_message ?? 'An unknown processing error occurred.' }}
                </div>
            @endif

            @if ($source->processed_at)
                <p>
                    <strong>Last Processed:</strong>
                    {{ $source->processed_at->format('d M Y, h:i A') }}
                </p>
            @endif

        </div>

    @empty

        <p>No sources added yet.</p>

    @endforelse

    <hr>

    <a href="{{ route('businesses.create') }}">
        Register Another Business
    </a>

</div>

</body>
</html>