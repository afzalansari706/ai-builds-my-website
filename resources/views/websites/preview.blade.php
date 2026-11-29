@include('websites.public')

<style>
    .draft-preview-toolbar {
        position: fixed;
        top: 15px;
        right: 20px;
        z-index: 999999;
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 16px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 30px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
        font-family: Arial, sans-serif;
    }

    .draft-preview-toolbar span {
        color: #92400e;
        background: #fef3c7;
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
    }

    .draft-preview-toolbar a {
        color: #2563eb;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
    }

    .draft-preview-toolbar a:hover {
        text-decoration: underline;
    }
</style>

<div class="draft-preview-toolbar">
    <span>Draft Preview</span>

    <a href="{{ route('businesses.show', $website->business_id) }}">
        ← Back to Dashboard
    </a>
</div>