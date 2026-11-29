<!DOCTYPE html>
<html>
<head>
    <title>Review Business Facts</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
            color: #333;
            margin: 0;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        .card {
            background: white;
            padding: 22px;
            margin-bottom: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        h1, h2, h3 {
            margin-top: 0;
        }

        a {
            color: #0d6efd;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        .success {
            background: #d1e7dd;
            color: #0f5132;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 5px;
        }

        .error {
            background: #f8d7da;
            color: #842029;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 5px;
        }

        .info {
            background: #e7f1ff;
            color: #084298;
            padding: 13px;
            border-radius: 6px;
            margin: 15px 0;
            line-height: 1.5;
        }

        .warning {
            background: #fff3cd;
            color: #664d03;
            padding: 13px;
            border-radius: 6px;
            margin: 15px 0;
            line-height: 1.5;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            min-width: 750px;
        }

        th, td {
            padding: 14px;
            border-bottom: 1px solid #ddd;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: #eee;
        }

        button {
            padding: 9px 13px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            color: white;
            font-weight: bold;
        }

        button:hover {
            opacity: 0.85;
        }

        .confirm {
            background: #198754;
        }

        .reject {
            background: #dc3545;
        }

        .actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .status {
            font-weight: bold;
            white-space: nowrap;
        }

        .status-unverified {
            color: #856404;
            background: #fff3cd;
            padding: 6px 10px;
            border-radius: 5px;
            display: inline-block;
        }

        .status-confirmed {
            color: #155724;
            background: #d4edda;
            padding: 6px 10px;
            border-radius: 5px;
            display: inline-block;
        }

        .status-rejected {
            color: #721c24;
            background: #f8d7da;
            padding: 6px 10px;
            border-radius: 5px;
            display: inline-block;
        }

        .status-conflict {
            color: #842029;
            background: #f8d7da;
            padding: 6px 10px;
            border-radius: 5px;
            display: inline-block;
        }

        .conflict-row {
            background: #fff8f8;
        }

        .conflict-note {
            margin-top: 8px;
            padding: 10px;
            background: #fff0f0;
            color: #842029;
            border-left: 4px solid #dc3545;
            border-radius: 4px;
            font-size: 13px;
            line-height: 1.5;
        }

        .product-card {
            border: 1px solid #dce2ea;
            border-radius: 8px;
            padding: 15px;
            min-width: 260px;
            background: #fff;
        }

        .product-name {
            font-size: 17px;
            font-weight: bold;
            color: #172b4d;
            margin-bottom: 12px;
        }

        .product-detail {
            margin-bottom: 10px;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .product-detail strong {
            display: block;
            color: #555;
            font-size: 12px;
            text-transform: uppercase;
            margin-bottom: 3px;
        }

        .product-price {
            font-size: 18px;
            font-weight: bold;
            color: #198754;
        }

        .product-specifications {
            background: #f4f6f9;
            border-radius: 6px;
            padding: 10px;
            margin-top: 8px;
            line-height: 1.6;
        }

        .empty {
            padding: 20px;
            text-align: center;
            color: #666;
        }

        @media (max-width: 750px) {
            body {
                padding: 12px;
            }

            .card {
                padding: 15px;
            }

            .actions {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="card">

        <h1>Review Business Information</h1>

        <h3>{{ $business->name }}</h3>

        <p>City: {{ $business->city }}</p>

        <p>
            Review the extracted information before generating your website.
            Confirm only information you know to be correct.
        </p>

        <a href="{{ route('businesses.show', $business->id) }}">
            Back to Business
        </a>

    </div>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="card">

        <h2>Extracted Facts</h2>

        <p>
            Review the information collected from your uploaded documents
            and other business sources.
        </p>

        <div class="info">
            <strong>Important:</strong>
            Extracted information remains unverified until you review it.
            Only confirm facts that are accurate for your business.
        </div>

        @if($facts->isEmpty())

            <div class="empty">
                <p>No facts have been extracted yet.</p>
            </div>

        @else

            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>Information</th>
                            <th>Extracted Value</th>
                            <th>Source</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($facts as $fact)

                            <tr class="{{ $fact->verification_status === 'conflict' ? 'conflict-row' : '' }}">

                                <td>
                                    <strong>
                                        {{ ucwords(str_replace('_', ' ', $fact->fact_key)) }}
                                    </strong>
                                </td>

                                <td>

                                    @if($fact->fact_key === 'product')

                                        @php
                                            $productParts = explode(' | ', $fact->fact_value);

                                            $productName = $productParts[0] ?? 'Unnamed Product';
                                            $description = '';
                                            $price = '';
                                            $specifications = '';

                                            foreach (array_slice($productParts, 1) as $part) {
                                                if (str_starts_with($part, 'Description:')) {
                                                    $description = trim(substr($part, strlen('Description:')));
                                                } elseif (str_starts_with($part, 'Price:')) {
                                                    $price = trim(substr($part, strlen('Price:')));
                                                } elseif (str_starts_with($part, 'Specifications:')) {
                                                    $specifications = trim(substr($part, strlen('Specifications:')));
                                                }
                                            }
                                        @endphp

                                        <div class="product-card">

                                            <div class="product-name">
                                                {{ $productName }}
                                            </div>

                                            @if($description)
                                                <div class="product-detail">
                                                    <strong>Description</strong>
                                                    {{ $description }}
                                                </div>
                                            @endif

                                            @if($price)
                                                <div class="product-detail">
                                                    <strong>Price</strong>
                                                    <span class="product-price">{{ $price }}</span>
                                                </div>
                                            @endif

                                            @if($specifications)
                                                <div class="product-detail">
                                                    <strong>Specifications</strong>
                                                    <div class="product-specifications">
                                                        {{ $specifications }}
                                                    </div>
                                                </div>
                                            @endif

                                        </div>

                                    @else

                                        {{ $fact->fact_value }}

                                    @endif

                                    @if($fact->verification_status === 'conflict' && $fact->notes)
                                        <div class="conflict-note">
                                            <strong>Conflict detected:</strong>
                                            {{ $fact->notes }}
                                        </div>
                                    @endif

                                </td>

                                <td>
                                    {{ $fact->source?->original_filename ?? $fact->source?->url ?? 'Unknown' }}
                                </td>

                                <td class="status">

                                    @if($fact->verification_status === 'conflict')

                                        <span class="status-conflict">
                                            ⚠ Conflict
                                        </span>

                                    @elseif($fact->verification_status === 'confirmed')

                                        <span class="status-confirmed">
                                            ✓ Confirmed
                                        </span>

                                    @elseif($fact->verification_status === 'rejected')

                                        <span class="status-rejected">
                                            ✕ Rejected
                                        </span>

                                    @else

                                        <span class="status-unverified">
                                            Unverified
                                        </span>

                                    @endif

                                </td>

                                <td>

                                    @if(in_array($fact->verification_status, ['unverified', 'conflict']))

                                        <div class="actions">

                                            <form method="POST"
                                                action="{{ route('businesses.facts.confirm', [$business->id, $fact->id]) }}">

                                                @csrf

                                                <button type="submit" class="confirm">
                                                    Confirm
                                                </button>

                                            </form>

                                            <form method="POST"
                                                action="{{ route('businesses.facts.reject', [$business->id, $fact->id]) }}">

                                                @csrf

                                                <button type="submit" class="reject">
                                                    Reject
                                                </button>

                                            </form>

                                        </div>

                                    @else

                                        No action available

                                    @endif

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @endif

    </div>

</div>

</body>
</html>