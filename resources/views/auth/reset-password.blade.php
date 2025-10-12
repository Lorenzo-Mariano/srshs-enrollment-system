<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">

    <style>
        /* ✅ Base layout */
        .reset-body {
            font-family: 'Noto Sans', sans-serif;
            background: linear-gradient(135deg, #ffffff 0%, #043b1b 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        /* ✅ Card container */
        .reset-container {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            max-width: 400px;
            width: 100%;
            text-align: center;
            border: 1px solid #d1fae5; /* light green accent border */
        }

        /* ✅ Heading style */
        .reset-container h2 {
            color: #043b1b;
            margin-bottom: 1.5rem;
            font-weight: 800;
            font-size: 1.8rem;
            letter-spacing: 0.5px;
        }

        /* ✅ Input styling */
        .reset-input {
            width: 100%;
            padding: 0.8rem;
            margin-top: 0.3rem;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.2s ease;
        }

        .reset-input:focus {
            outline: none;
            border-color: #047857;
            box-shadow: 0 0 0 3px rgba(4, 120, 87, 0.25);
        }

        /* ✅ Button styling */
        .reset-button {
            background-color: #043b1b;
            color: white;
            border: none;
            padding: 0.9rem 0;
            border-radius: 10px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 600;
            width: 100%;
            transition: all 0.3s ease;
            box-shadow: 0 6px 12px rgba(4, 59, 27, 0.3);
        }

        .reset-button:hover {
            background-color: #065f2c;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(4, 59, 27, 0.45);
        }

        /* ✅ Message boxes */
        .message {
            margin-bottom: 1rem;
            padding: 0.9rem;
            border-radius: 8px;
            font-size: 0.9rem;
            text-align: left;
        }

        .message.success {
            background-color: #e8f5e9;
            color: #2e7d32;
            border-left: 5px solid #2e7d32;
        }

        .message.error {
            background-color: #fbe9e7;
            color: #c62828;
            border-left: 5px solid #c62828;
        }

        /* ✅ Links */
        a {
            display: inline-block;
            margin-top: 1rem;
            color: #043b1b;
            text-decoration: none;
            font-weight: 600;
        }

        a:hover {
            text-decoration: underline;
            color: #0a5a1c;
        }
    </style>
</head>
<body class="reset-body">
    <div class="reset-container">
        <h2>Reset Password</h2>

        @if ($errors->any())
            <div class="message error">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('password.store') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <div class="text-left mb-4">
                <label for="email" class="font-semibold text-gray-700">Email</label>
                <input id="email" type="email" name="email"
                       value="{{ old('email', $request->email) }}"
                       required class="reset-input">
            </div>

            <div class="text-left mb-4">
                <label for="password" class="font-semibold text-gray-700">New Password</label>
                <input id="password" type="password" name="password" required class="reset-input">
            </div>

            <div class="text-left mb-6">
                <label for="password_confirmation" class="font-semibold text-gray-700">Confirm Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required class="reset-input">
            </div>

            <button type="submit" class="reset-button">Reset Password</button>
        </form>
    </div>
</body>
</html>
