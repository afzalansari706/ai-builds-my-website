<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @php
        $type = strtolower($business->business_type ?? '');

        if (
            str_contains($type, 'coach') ||
            str_contains($type, 'education') ||
            str_contains($type, 'academy') ||
            str_contains($type, 'school')
        ) {
            $itemLabel = 'Course';
        } elseif (
            str_contains($type, 'restaurant') ||
            str_contains($type, 'food') ||
            str_contains($type, 'cafe')
        ) {
            $itemLabel = 'Menu Item';
        } elseif (
            str_contains($type, 'salon') ||
            str_contains($type, 'beauty')
        ) {
            $itemLabel = 'Service';
        } else {
            $itemLabel = 'Product';
        }
    @endphp

    <title>Add {{ $itemLabel }} | {{ $business->name }}</title>

    <style>
        * {
            box-sizing: border-box;
        }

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

        h1 {
            margin-bottom: 8px;
        }

        .subtitle {
            color: #64748b;
            margin-bottom: 25px;
        }

        label {
            display: block;
            font-weight: bold;
            margin: 18px 0 7px;
        }

        input,
        textarea,
        select {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 15px;
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        .help {
            color: #64748b;
            font-size: 13px;
            margin-top: 5px;
        }

        .button {
            display: inline-block;
            padding: 12px 20px;
            border: none;
            border-radius: 6px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            font-size: 15px;
            cursor: pointer;
            margin-top: 22px;
        }

        .back-button {
            background: #475569;
            margin-left: 8px;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .required {
            color: #dc2626;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Add {{ $itemLabel }}</h1>

    <p class="subtitle">
        Add information about what {{ $business->name }} offers.
    </p>

    @if ($errors->any())
        <div class="error">
            <strong>Please correct the following errors:</strong>

            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form
        action="{{ route('businesses.products.store', $business->id) }}"
        method="POST"
        enctype="multipart/form-data"
    >

        @csrf

        <label for="name">
            {{ $itemLabel }} Name <span class="required">*</span>
        </label>

        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name') }}"
            placeholder="Enter {{ strtolower($itemLabel) }} name"
            required
        >

        <label for="description">Description</label>

        <textarea
            id="description"
            name="description"
            placeholder="Describe your {{ strtolower($itemLabel) }}..."
        >{{ old('description') }}</textarea>

        <label for="price">Price (₹)</label>

        <input
            type="number"
            id="price"
            name="price"
            value="{{ old('price') }}"
            min="0"
            step="0.01"
            placeholder="Enter price"
        >

        <label for="specifications">Specifications / Additional Details</label>

        <textarea
            id="specifications"
            name="specifications"
            placeholder="Enter each detail on a new line"
        >{{ old('specifications') }}</textarea>

        <p class="help">
            Example: Duration: 3 months, Mode: Online, Certificate included.
            Enter each detail on a separate line.
        </p>

        <label for="image">Image</label>

        <input
            type="file"
            id="image"
            name="image"
            accept=".jpg,.jpeg,.png,.webp"
        >

        <p class="help">
            Supported formats: JPG, JPEG, PNG and WEBP. Maximum size: 5 MB.
        </p>

        <label for="status">Status</label>

        <select id="status" name="status" required>
            <option value="draft" {{ old('status', 'draft') === 'draft' ? 'selected' : '' }}>
                Draft
            </option>

            <option value="active" {{ old('status') === 'active' ? 'selected' : '' }}>
                Active - Show on public website
            </option>

            <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>
                Inactive
            </option>
        </select>

        <button type="submit" class="button">
            Save {{ $itemLabel }}
        </button>

        <a
            href="{{ route('businesses.products.index', $business->id) }}"
            class="button back-button"
        >
            Cancel
        </a>

    </form>

</div>

</body>
</html>