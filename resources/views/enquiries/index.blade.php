<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Enquiries - {{ $business->name }}</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            color: #222;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        h1 {
            margin-bottom: 5px;
        }

        .subtitle {
            color: #666;
        }

        .summary {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .summary strong {
            font-size: 28px;
            display: block;
            margin-top: 8px;
        }

        .enquiry-card {
            background: white;
            padding: 22px;
            border-radius: 10px;
            margin-bottom: 18px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .enquiry-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 15px;
        }

        .customer-name {
            font-size: 19px;
            font-weight: bold;
        }

        .status {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            background: #fff3cd;
            color: #856404;
            text-transform: uppercase;
        }

        .details {
            color: #555;
            line-height: 1.8;
        }

        .message {
            background: #f7f8fa;
            padding: 15px;
            border-radius: 7px;
            margin-top: 15px;
            line-height: 1.6;
        }

        .date {
            color: #888;
            font-size: 13px;
            margin-top: 12px;
        }

        .status-form {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 18px;
        }

        select {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            background: white;
        }

        button {
            padding: 10px 16px;
            border: none;
            border-radius: 6px;
            background: #222;
            color: white;
            cursor: pointer;
        }

        button:hover {
            background: #444;
        }

        .success {
            background: #d1e7dd;
            color: #0f5132;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .empty {
            background: white;
            padding: 40px;
            text-align: center;
            border-radius: 10px;
            color: #777;
        }

        .back-button {
            text-decoration: none;
            background: #222;
            color: white;
            padding: 10px 16px;
            border-radius: 6px;
        }

        @media (max-width: 600px) {
            body {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <div>
            <h1>Customer Enquiries</h1>
            <p class="subtitle">
                {{ $business->name }} - {{ $business->city }}
            </p>
        </div>

        <a href="{{ route('businesses.show', $business) }}" class="back-button">
            Back to Business
        </a>
    </div>

    @if(session('status_success'))
        <div class="success">
            {{ session('status_success') }}
        </div>
    @endif

    <div class="summary">
        Total Enquiries
        <strong>{{ $enquiries->count() }}</strong>
    </div>

    @forelse($enquiries as $enquiry)

        <div class="enquiry-card">

            <div class="enquiry-top">
                <div class="customer-name">
                    {{ $enquiry->customer_name }}
                </div>

                <span class="status">
                    {{ $enquiry->status }}
                </span>
            </div>

            <div class="details">
                <div>
                    <strong>Email:</strong>
                    {{ $enquiry->email ?? 'Not provided' }}
                </div>

                <div>
                    <strong>Phone:</strong>
                    {{ $enquiry->phone ?? 'Not provided' }}
                </div>
            </div>

            <div class="message">
                <strong>Message:</strong><br>
                {{ $enquiry->message }}
            </div>

            <div class="date">
                Received:
                {{ $enquiry->created_at->format('d M Y, h:i A') }}
            </div>

            <form
                action="{{ route('enquiries.update-status', $enquiry) }}"
                method="POST"
                class="status-form"
            >
                @csrf
                @method('PATCH')

                <label for="status-{{ $enquiry->id }}">
                    Update Status:
                </label>

                <select
                    name="status"
                    id="status-{{ $enquiry->id }}"
                >
                    <option value="new" {{ $enquiry->status === 'new' ? 'selected' : '' }}>
                        New
                    </option>

                    <option value="contacted" {{ $enquiry->status === 'contacted' ? 'selected' : '' }}>
                        Contacted
                    </option>

                    <option value="resolved" {{ $enquiry->status === 'resolved' ? 'selected' : '' }}>
                        Resolved
                    </option>
                </select>

                <button type="submit">
                    Update Status
                </button>
            </form>

        </div>

    @empty

        <div class="empty">
            <h3>No enquiries yet</h3>
            <p>Customer enquiries will appear here when someone submits your website form.</p>
        </div>

    @endforelse

</div>

</body>
</html>