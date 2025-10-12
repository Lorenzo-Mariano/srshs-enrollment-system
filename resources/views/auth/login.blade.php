<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Santa Rosa Senior High | Login</title>
  <link rel="icon" href="{{ asset('images/logos/logo.png') }}" type="image/png">
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans:wght@300;400;600;700&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" integrity="sha512-..." crossorigin="anonymous" referrerpolicy="no-referrer" />

  <style>
    :root {
      --primary: #043b1b;
      --primary-dark: #0a5a1c;
      --accent: #ffcd01;
      --light: #f9f9f9;
      --dark: #2c3e50;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Noto Sans', sans-serif;
    }

    body {
      background: linear-gradient(135deg, #ffffff 0%, #043b1b 100%);
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      padding: 1rem;
    }

    .container {
      display: flex;
      max-width: 720px;
      width: 100%;
      background-color: #fff;
      border-radius: 12px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.15);
      overflow: hidden;
    }

    /* Left Logo Panel */
    .left-panel {
      background-color: #eaf3eb;
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 30px;
    }

    .left-panel img {
      width: 280px;      /* slightly bigger logo */
      max-width: 90%;
      height: auto;
      display: block;
      margin: auto;
    }

    /* Right Panel Form */
    .right-panel {
      flex: 1;
      padding: 35px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .right-panel h2 {
      margin-bottom: 25px;
      color: var(--primary);
      font-size: 26px;
      font-weight: 700;
      text-align: center;
      letter-spacing: 1px;
    }

    label {
      display: block;
      margin-bottom: 6px;
      font-weight: 600;
      color: var(--dark);
    }

    input {
      width: 100%;
      padding: 12px;
      font-size: 15px;
      border: 1px solid #ccc;
      border-radius: 6px;
      margin-bottom: 15px;
      transition: 0.3s;
    }

    input:focus {
      outline: none;
      border-color: var(--primary);
      box-shadow: 0 0 0 2px rgba(4, 59, 27, 0.15);
    }

    /* Toggle Password */
    .toggle-password {
      position: absolute;
      right: 12px;
      top: 42px;
      cursor: pointer;
      font-size: 18px;
      color: var(--dark);
    }

    .toggle-password:hover {
      color: var(--primary);
    }

    /* Button */
    .btn {
      background-color: var(--primary);
      color: #fff;
      padding: 12px;
      border: none;
      width: 100%;
      font-size: 16px;
      border-radius: 8px;
      cursor: pointer;
      font-weight: 600;
      box-shadow: 0 4px 10px rgba(4,59,27,0.2);
      transition: all 0.3s ease;
    }

    .btn:hover {
      background-color: var(--primary-dark);
      transform: scale(1.02);
      box-shadow: 0 6px 14px rgba(10,90,28,0.3);
    }

    .btn:active { transform: scale(0.98); }

    /* Links */
    .links {
      display: flex;
      justify-content: flex-end;
      margin-top: 10px;
      font-size: 0.9rem;
    }

    .links a {
      color: var(--primary);
      text-decoration: none;
      font-weight: 600;
      transition: 0.2s;
    }

    .links a:hover { text-decoration: underline; color: var(--primary-dark); }

    /* Messages */
    .message {
      padding: 10px 14px;
      border-radius: 6px;
      margin-bottom: 12px;
      font-size: 14px;
    }

    .message.success { background-color: #16a34a; color: #fff; }
    .message.error { background-color: #dc2626; color: #fff; }

    @media (max-width: 768px) {
      .container { flex-direction: column; max-width: 90%; }
      .left-panel, .right-panel { flex: unset; width: 100%; padding: 20px; }
      .right-panel h2 { font-size: 24px; }
      .left-panel img { width: 200px; }
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="left-panel">
      <a href="/">
        <img src="{{ asset('images/logos/logos.png') }}" alt="School Logo" />
      </a>
    </div>

    <div class="right-panel">
      <h2>Welcome Back</h2>

      {{-- Success or error messages --}}
      @if (session('status'))
        <div class="message success">{{ session('status') }}</div>
      @endif
      @if ($errors->any())
        <div class="message error">
          @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
          @endforeach
        </div>
      @endif

      <!-- Login Form -->
      <form method="POST" action="{{ route('login') }}">
        @csrf
        <!-- Email -->
        <div class="form-group">
          <label for="email">Email</label>
          <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
        </div>
        <!-- Password -->
        <div class="form-group" style="position: relative;">
          <label for="password">Password</label>
          <input id="password" type="password" name="password" required>
          <i class="fa-solid fa-eye toggle-password" onclick="togglePassword()"></i>
        </div>
        <!-- Submit Button -->
        <button type="submit" class="btn">Login</button>
        <!-- Forgot Password -->
        <div class="links">
          <a href="{{ route('password.request') }}">Forgot Password?</a>
        </div>
      </form>
    </div>
  </div>
  
  <script>
    function togglePassword() {
      const passwordField = document.getElementById("password");
      const toggleIcon = document.querySelector(".toggle-password");

      if (passwordField.type === "password") {
        passwordField.type = "text";
        toggleIcon.classList.remove("fa-eye");
        toggleIcon.classList.add("fa-eye-slash");
      } else {
        passwordField.type = "password";
        toggleIcon.classList.remove("fa-eye-slash");
        toggleIcon.classList.add("fa-eye");
      }
    }
  </script>
</body>
</html>
