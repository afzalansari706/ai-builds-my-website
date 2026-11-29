<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Product - {{ $product->name }}</title>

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

        label {
            display: block;
            font-weight: bold;
            margin-top: 18px;
        }

        input, textarea, select {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        button, .button {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
            margin-top: 20px;
        }

        .button-secondary {
            background: #475569;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 5px;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 15px;
        }

        .current-image {
            margin-top: 12px;
        }

        .current-image img {
            width: 200px;
            height: 200px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #ddd;
        }

        .help {
            color: #64748b;
            font-size: 13px;
        }

        hr {
            border: 0;
            border-top: 1px solid #ddd;
            margin: 25px 0;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Edit Product</h1>

    <p>Business: <strong>{{ $business->name }}</strong></p>

    <p>Update product details and manage its image.</p>

    @if (session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="error">
            <strong>Please correct the following errors:</strong>

            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <hr>

    <form
        action="{{ route('businesses.products.update', [$business->id, $product->id]) }}"
        method="POST"
        enctype="multipart/form-data"
    >

        @csrf
        @method('PUT')

        <label for="name">Product Name</label>

        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name', $product->name) }}"
            required
        >

        <label for="description">Description</label>

        <textarea
            id="description"
            name="description"
        >{{ old('description', $product->description) }}</textarea>

        <label for="price">Price (INR)</label>

        <input
            type="number"
            id="price"
            name="price"
            value="{{ old('price', $product->price) }}"
            min="0"
            step="0.01"
        >

        <label for="specifications">Specifications</label>

        <textarea
            id="specifications"
            name="specifications"
            placeholder="Enter one specification per line"
        >{{ old('specifications', is_array($product->specifications) ? implode("\n", $product->specifications) : '') }}</textarea>

        <p class="help">
            Example: Frame: TR90<br>
            Colour: Black<br>
            Fit: Medium
        </p>

        <hr>

        <h2>Product Image</h2>

        @if ($product->image_path)

            <p><strong>Current Image:</strong></p>

            <div class="current-image">
                <img
                    src="{{ asset('storage/' . $product->image_path) }}"
                    alt="{{ $product->name }}"
                >
            </div>

        @else

            <p>No product image uploaded yet.</p>

        @endif

        <label for="image">Upload or Replace Image</label>

        <input
            type="file"
            id="image"
            name="image"
            accept=".jpg,.jpeg,.png,.webp"
        >

        <p class="help">
            Supported formats: JPG, JPEG, PNG and WEBP.<br>
            Maximum file size: 5 MB.<br>
            Leave empty to keep the current image.
        </p>

        <hr>

        <h2>Product Visibility</h2>

        <label for="status">Product Status</label>

        <select id="status" name="status" required>

            <option value="draft"
                {{ old('status', $product->status) === 'draft' ? 'selected' : '' }}>
                Draft - Not displayed publicly
            </option>

            <option value="active"
                {{ old('status', $product->status) === 'active' ? 'selected' : '' }}>
                Active - Eligible for public display
            </option>

            <option value="inactive"
                {{ old('status', $product->status) === 'inactive' ? 'selected' : '' }}>
                Inactive - Hidden from public display
            </option>

        </select>

        <button type="submit">
            Save Product Changes
        </button>

        <a
            href="{{ route('businesses.products.index', $business->id) }}"
            class="button button-secondary"
        >
            Cancel
        </a>

    </form>

</div>

</body>
</html>