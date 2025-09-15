<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Middleware Test</title>
    @vite([])
    <style>
        body { font-family: sans-serif; padding: 40px; text-align: center; }
        .message { background: #e7f7e7; border: 1px solid #c3e6cb; border-radius: 5px; padding: 20px; margin: 20px auto; max-width: 500px; }
        .data-table { margin: 20px auto; border-collapse: collapse; width: 100%; max-width: 500px; text-align: left; }
        .data-table th, .data-table td { padding: 8px; border-bottom: 1px solid #ddd; }
        .data-table th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <div class="message">
        <h1>Success!</h1>
        <p>If you see this, the request has passed the middleware.</p>
    </div>

    <div class="message">
        <h2>Request Information</h2>
        <table class="data-table">
            <tr><th>Auth Status</th><td>{{ Auth::check() ? 'Authenticated' : 'Guest' }}</td></tr>
            @if(Auth::check())
                <tr><th>User ID</th><td>{{ Auth::id() }}</td></tr>
                <tr><th>User Name</th><td>{{ Auth::user()->name }}</td></tr>
                <tr><th>User Email</th><td>{{ Auth::user()->email }}</td></tr>
                <tr><th>Email Verified</th><td>{{ Auth::user()->email_verified_at ? 'Yes' : 'No' }}</td></tr>
            @endif
            <tr><th>IP Address</th><td>{{ request()->ip() }}</td></tr>
            <tr><th>User Agent</th><td>{{ request()->userAgent() }}</td></tr>
            <tr><th>Path</th><td>{{ request()->path() }}</td></tr>
            <tr><th>Method</th><td>{{ request()->method() }}</td></tr>
        </table>
    </div>
</body>
</html>
