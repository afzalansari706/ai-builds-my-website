<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Your Business</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 40px;
        }

        .container {
            max-width: 550px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px #ddd;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            margin: 8px 0 18px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            background: #2563eb;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        label {
            font-weight: bold;
        }

        .error {
            color: red;
            font-size: 14px;
        }
    </style>
</head>
<body>

<div class="container">

    <h2>AI Builds My Website</h2>
    <p>Enter your business details to get started.</p>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('businesses.store') }}" method="POST">

        @csrf

        <label>Business Name</label>
        <input
            type="text"
            name="name"
            value="{{ old('name') }}"
            placeholder="e.g. VisionX Eyewear"
            required
        >

        <label>City</label>
        <input
            type="text"
            name="city"
            value="{{ old('city') }}"
            placeholder="e.g. Mumbai"
            required
        >

        <label>Business Type</label>
        <input
            type="text"
            name="business_type"
            value="{{ old('business_type') }}"
            placeholder="e.g. Eyewear Store"
        >

        <label>Business Description</label>
        <textarea
            name="description"
            rows="4"
            placeholder="Describe your business..."
        >{{ old('description') }}</textarea>

        <button type="submit">Continue</button>

    </form>

</div>

</body>
</html>