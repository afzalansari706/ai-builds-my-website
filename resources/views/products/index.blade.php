<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Catalogue - {{ $business->name }}</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
            color: #172033;
        }

        .container {
            max-width: 1000px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px #ddd;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .header h1 {
            margin-bottom: 8px;
        }

        .header p {
            color: #64748b;
        }

        .product {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            margin: 18px 0;
            background: #fff;
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .product img {
            width: 180px;
            height: 180px;
            object-fit: cover;
            border-radius: 7px;
        }

        .product-details {
            flex: 1;
            min-width: 220px;
        }

        .status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
        }

        .status-draft {
            background: #fef3c7;
            color: #92400e;
        }

        .status-active {
            background: #dcfce7;
            color: #166534;
        }

        .status-inactive {
            background: #fee2e2;
            color: #991b1b;
        }

        .button {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 10px 16px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
            margin: 5px 5px 5px 0;
        }

        .button:hover {
            opacity: 0.9;
        }

        .add-button {
            background: #16a34a;
            padding: 12px 18px;
            font-weight: bold;
        }

        .delete-button {
            background: #dc2626;
        }

        .back-button {
            background: #475569;
        }

        .empty {
            background: #eff6ff;
            padding: 25px;
            border-radius: 8px;
            color: #1e40af;
            text-align: center;
        }

        .empty h3 {
            margin-bottom: 10px;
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

        hr {
            border: 0;
            border-top: 1px solid #ddd;
            margin: 25px 0;
        }

        @media (max-width: 600px) {
            body {
                padding: 12px;
            }

            .container {
                padding: 18px;
            }

            .header {
                align-items: flex-start;
                flex-direction: column;
            }

            .product img {
                width: 100%;
                height: 200px;
            }
        }
    </style>
</head>

<body>

@php
    $businessType = strtolower($business->business_type ?? '');

    if (
        str_contains($businessType, 'coach') ||
        str_contains($businessType, 'education') ||
        str_contains($businessType, 'academy') ||
        str_contains($businessType, 'school')
    ) {
        $itemLabel = 'Course';
        $itemsLabel = 'Courses';
    } elseif (
        str_contains($businessType, 'restaurant') ||
        str_contains($businessType, 'food') ||
        str_contains($businessType, 'cafe')
    ) {
        $itemLabel = 'Menu Item';
        $itemsLabel = 'Menu Items';
    } elseif (
        str_contains($businessType, 'salon') ||
        str_contains($businessType, 'beauty')
    ) {
        $itemLabel = 'Service';
        $itemsLabel = 'Services';
    } else {
        $itemLabel = 'Product';
        $itemsLabel = 'Products';
    }
@endphp

<div class="container">

    <div class="header">

        <div>
            <h1>{{ $itemsLabel }} Catalogue</h1>
            <h2>{{ $business->name }}</h2>

            <p>
                Manage your {{ strtolower($itemsLabel) }} and control what
                appears on your public website.
            </p>
        </div>

        <a
            href="{{ route('businesses.products.create', $business->id) }}"
            class="button add-button"
        >
            + Add {{ $itemLabel }}
        </a>

    </div>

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

    <hr>

    <h2>{{ $itemsLabel }} ({{ $products->count() }})</h2>

    @forelse ($products as $product)

        <div class="product">

            @if ($product->image_path)

                <img
                    src="{{ asset('storage/' . $product->image_path) }}"
                    alt="{{ $product->name }}"
                >

            @else

                <div style="width:180px; height:180px; background:#f1f5f9; display:flex; align-items:center; justify-content:center; border-radius:7px;">
                    No Image
                </div>

            @endif

            <div class="product-details">

                <h3>{{ $product->name }}</h3>

                <p>
                    {{ $product->description ?? 'No description provided.' }}
                </p>

                <p>
                    <strong>Price:</strong>

                    {{ $product->price !== null
                        ? '₹' . number_format((float) $product->price, 2)
                        : 'Not provided' }}
                </p>

                <p>
                    <strong>Status:</strong>

                    <span class="status status-{{ $product->status }}">
                        {{ ucfirst($product->status) }}
                    </span>
                </p>

                @if ($product->specifications)

                    <p><strong>Specifications:</strong></p>

                    <ul>
                        @foreach ($product->specifications as $specification)
                            <li>{{ $specification }}</li>
                        @endforeach
                    </ul>

                @endif

                <a
                    href="{{ route('businesses.products.edit', [$business->id, $product->id]) }}"
                    class="button"
                >
                    Edit {{ $itemLabel }}
                </a>

                <form
                    action="{{ route('businesses.products.destroy', [$business->id, $product->id]) }}"
                    method="POST"
                    style="display:inline;"
                    onsubmit="return confirm('Are you sure you want to delete this item?');"
                >
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="button delete-button">
                        Delete {{ $itemLabel }}
                    </button>
                </form>

            </div>

        </div>

    @empty

        <div class="empty">

            <h3>No {{ strtolower($itemsLabel) }} added yet.</h3>

            <p>
                Start adding your {{ strtolower($itemsLabel) }}.
                Active items can be displayed on your public website.
            </p>

            <a
                href="{{ route('businesses.products.create', $business->id) }}"
                class="button add-button"
            >
                + Add Your First {{ $itemLabel }}
            </a>

        </div>

    @endforelse

    <hr>

    <a
        href="{{ route('businesses.show', $business->id) }}"
        class="button back-button"
    >
        Back to Business
    </a>

</div>

</body>
</html>