<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Sistem Troubleshoot</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      background: linear-gradient(135deg, #6C63FF, #42a5f5);
    }

    .login-container {
      background: rgba(255, 255, 255, 0.15);
      backdrop-filter: blur(15px);
      border-radius: 20px;
      padding: 40px 30px;
      width: 350px;
      box-shadow: 0 8px 32px rgba(0,0,0,0.25);
      text-align: center;
      color: #fff;
      animation: fadeIn 1s ease-in-out;
    }

    h1 {
      margin-bottom: 30px;
      font-size: 24px;
      letter-spacing: 1px;
    }

    label {
      display: block;
      text-align: left;
      margin-bottom: 5px;
      font-weight: 500;
    }

    .password-container {
      position: relative;
    }

    input {
      width: 100%;
      padding: 12px 15px;
      margin-bottom: 20px;
      border: none;
      border-radius: 10px;
      background: rgba(255, 255, 255, 0.25);
      color: #fff;
      font-size: 14px;
      transition: all 0.3s ease;
    }

    input::placeholder {
      color: rgba(255,255,255,0.7);
    }

    input:focus {
      outline: none;
      background: rgba(255, 255, 255, 0.4);
      box-shadow: 0 0 10px rgba(255,255,255,0.5);
    }

    .toggle-password {
      position: absolute;
      right: 12px;
      top: 46%; /* Naik sedikit dari versi sebelumnya */
      transform: translateY(-50%);
      cursor: pointer;
      color: rgba(255,255,255,0.85);
      font-size: 17px;
      user-select: none;
      transition: color 0.2s ease;
      display: flex;
      align-items: center;
    }

    .toggle-password.active svg {
      fill: #42a5f5;
      opacity: 1;
    }

    .toggle-password svg {
      width: 20px;
      height: 20px;
      fill: white;
      opacity: 0.85;
      transition: opacity 0.3s ease, fill 0.3s ease;
    }

    .toggle-password:hover svg {
      opacity: 1;
    }

    button {
      width: 100%;
      padding: 12px;
      border: none;
      border-radius: 10px;
      background: #fff;
      color: #6C63FF;
      font-weight: 600;
      font-size: 16px;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    button:hover {
      background: #6C63FF;
      color: #fff;
      box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }

    p.error {
      color: #ff6b6b;
      margin-bottom: 20px;
      font-weight: 500;
    }

    @keyframes fadeIn {
      from {opacity: 0; transform: translateY(-20px);}
      to {opacity: 1; transform: translateY(0);}
    }
  </style>
</head>
<body>
  <div class="login-container">
    <h1>🔐 Login Sistem Troubleshoot</h1>

    @if(session('error'))
      <p class="error">{{ session('error') }}</p>
    @endif

    <form method="POST" action="{{ route('login.post') }}">
      @csrf

      <label>Email:</label>
      <input type="email" name="email" placeholder="Masukkan email" required>

      <label>Password:</label>
      <div class="password-container">
        <input type="password" name="password" id="password" placeholder="Masukkan password" required>
        <span class="toggle-password" onclick="togglePassword()">
          <svg id="eye-open" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M12 5C7 5 2.73 8.11 1 12c1.73 3.89 6 7 11 7s9.27-3.11 11-7c-1.73-3.89-6-7-11-7zm0 12a5 5 0 1 1 0-10 5 5 0 0 1 0 10z"/><circle cx="12" cy="12" r="2.5"/></svg>
          <svg id="eye-closed" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" style="display:none;"><path d="M12 5c-1.72 0-3.36.37-4.86 1.03L7.7 7.6C8.96 7.21 10.45 7 12 7c5 0 9.27 3.11 11 7-.61 1.37-1.52 2.61-2.68 3.66l1.44 1.44A11.82 11.82 0 0 0 23 12c-1.73-3.89-6-7-11-7zM2.1 2.1 0.69 3.51l2.75 2.75A11.83 11.83 0 0 0 1 12c1.73 3.89 6 7 11 7 1.81 0 3.55-.35 5.12-.99l2.37 2.37 1.41-1.41L2.1 2.1zM12 17c-5 0-9.27-3.11-11-7 1.08-2.42 3.02-4.38 5.48-5.45L8.9 6.97A5 5 0 0 0 12 17z"/></svg>
        </span>
      </div>

      <button type="submit">Login</button>
    </form>
  </div>

  <script>
    function togglePassword() {
      const password = document.getElementById('password');
      const eyeOpen = document.getElementById('eye-open');
      const eyeClosed = document.getElementById('eye-closed');
      const toggleBtn = document.querySelector('.toggle-password');

      if (password.type === 'password') {
        password.type = 'text';
        eyeOpen.style.display = 'none';
        eyeClosed.style.display = 'block';
        toggleBtn.classList.add('active');
      } else {
        password.type = 'password';
        eyeOpen.style.display = 'block';
        eyeClosed.style.display = 'none';
        toggleBtn.classList.remove('active');
      }
    }
  </script>
</body>
</html>
