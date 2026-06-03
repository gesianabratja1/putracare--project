<?php

declare(strict_types=1);

session_start();
require __DIR__ . '/db.php';

$flash = $_SESSION['staff_flash'] ?? null;
unset($_SESSION['staff_flash']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $pdo = getPdo();

    if ($pdo instanceof PDO) {
       $statement = $pdo->prepare('SELECT id, full_name, username, password_hash, role, linked_vet_id, team_label FROM users WHERE username = :username AND is_active = 1 LIMIT 1');
        $statement->execute(['username' => $username]);
        $user = $statement->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            unset($user['password_hash']);
            $_SESSION['staff_user'] = $user;
            if (!empty($_POST['remember'])) {
                $params = session_get_cookie_params();
                setcookie(session_name(), session_id(), time() + 60 * 60 * 24 * 30, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
            }
            header('Location: management.php');
            exit;
        }
    }
    $_SESSION['staff_flash'] = 'Kredencialet nuk janë të sakta ose databaza nuk është gati.';
    header('Location: staff_login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="sq">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>PutraCare | Hyrje Stafi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet" />
    <style>
      :root {
        --green-deep:   #0d4a38;
        --green-mid:    #147d64;
        --green-light:  #1fa97f;
        --green-mist:   #c8ede3;
        --cream:        #f2f9f6;
        --glass-bg:     rgba(255,255,255,0.18);
        --glass-border: rgba(255,255,255,0.35);
        --shadow-card:  0 32px 80px rgba(13,74,56,0.28);
        --text-dark:    #0d2b22;
        --text-mid:     #3d6659;
        --error:        #c0392b;
      }

      *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

      body {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'DM Sans', sans-serif;
        background: var(--green-deep);
        overflow: hidden;
        position: relative;
      }
      .bg {
        position: fixed;
        inset: 0;
        z-index: 0;
        background: radial-gradient(ellipse 80% 70% at 20% 10%, #1a6b50 0%, transparent 60%),
                    radial-gradient(ellipse 60% 80% at 80% 80%, #0a3d2c 0%, transparent 60%),
                    radial-gradient(ellipse 50% 50% at 50% 50%, #0d4a38 0%, #071e15 100%);
      }
      .blob {
        position: absolute;
        border-radius: 50%;
        filter: blur(70px);
        opacity: 0.55;
        animation: drift 12s ease-in-out infinite alternate;
      }
      .blob--1 {
        width: 420px; height: 420px;
        background: #1fa97f;
        top: -120px; left: -80px;
        animation-delay: 0s;
      }
      .blob--2 {
        width: 300px; height: 300px;
        background: #0d7a5a;
        bottom: -80px; right: 40px;
        animation-delay: -4s;
      }
      .blob--3 {
        width: 200px; height: 200px;
        background: #2dd4a0;
        top: 50%; left: 60%;
        animation-delay: -8s;
      }

      @keyframes drift {
        from { transform: translate(0, 0) scale(1); }
        to   { transform: translate(30px, 20px) scale(1.08); }
      }
      .paws {
        position: fixed;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        overflow: hidden;
      }
      .paw {
        position: absolute;
        font-size: 1.6rem;
        opacity: 0.07;
        animation: floatPaw 18s linear infinite;
      }
      .paw:nth-child(1)  { left:  8%; animation-delay:  0s; animation-duration: 20s; }
      .paw:nth-child(2)  { left: 22%; animation-delay: -5s; animation-duration: 16s; font-size: 1.1rem; }
      .paw:nth-child(3)  { left: 42%; animation-delay: -9s; animation-duration: 22s; font-size: 2rem; }
      .paw:nth-child(4)  { left: 65%; animation-delay: -3s; animation-duration: 18s; }
      .paw:nth-child(5)  { left: 82%; animation-delay: -14s; animation-duration: 24s; font-size: 1.3rem; }

      @keyframes floatPaw {
        from { transform: translateY(110vh) rotate(-15deg); opacity: 0; }
        10%  { opacity: 0.07; }
        90%  { opacity: 0.07; }
        to   { transform: translateY(-20vh) rotate(15deg); opacity: 0; }
      }

      .login-wrap {
        position: relative;
        z-index: 1;
        width: 100%;
        max-width: 880px;
        padding: 1.5rem;
        display: flex;
        align-items: stretch;
        gap: 0;
        animation: cardIn 0.7s cubic-bezier(0.22,1,0.36,1) both;
      }

      @keyframes cardIn {
        from { opacity: 0; transform: translateY(28px) scale(0.97); }
        to   { opacity: 1; transform: translateY(0) scale(1); }
      }

      .login-visual {
        flex: 1;
        background: linear-gradient(145deg, #0d5f48 0%, #0a3d2c 100%);
        border-radius: 28px 0 0 28px;
        padding: 3rem 2rem;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 1.5rem;
        border: 1px solid rgba(255,255,255,0.12);
        border-right: none;
        position: relative;
        overflow: hidden;
      }

      .login-visual::before {
        content: '';
        position: absolute;
        inset: 0;
        background: radial-gradient(ellipse 70% 60% at 50% 30%, rgba(31,169,127,0.25) 0%, transparent 70%);
      }

      .visual-icon {
        font-size: 5rem;
        line-height: 1;
        filter: drop-shadow(0 8px 24px rgba(0,0,0,0.4));
        animation: pulse 3s ease-in-out infinite;
        position: relative;
        z-index: 1;
      }
      @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50%       { transform: scale(1.06); }
      }

      .visual-title {
        font-family: 'DM Serif Display', serif;
        font-size: 2rem;
        color: #fff;
        text-align: center;
        line-height: 1.2;
        position: relative;
        z-index: 1;
      }
      .visual-title em {
        display: block;
        font-size: 1rem;
        font-family: 'DM Sans', sans-serif;
        font-style: normal;
        color: rgba(255,255,255,0.55);
        margin-top: 0.4rem;
        letter-spacing: 0.06em;
        text-transform: uppercase;
      }

      .visual-dots {
        display: flex;
        gap: 0.45rem;
        position: relative;
        z-index: 1;
      }
      .visual-dots span {
        width: 8px; height: 8px;
        border-radius: 50%;
        background: rgba(255,255,255,0.25);
      }
      .visual-dots span.active { background: #2dd4a0; }

      .login-form-side {
        flex: 1.1;
        background: var(--glass-bg);
        backdrop-filter: blur(28px) saturate(1.4);
        -webkit-backdrop-filter: blur(28px) saturate(1.4);
        border: 1px solid var(--glass-border);
        border-radius: 0 28px 28px 0;
        padding: 3rem 2.5rem;
        display: flex;
        flex-direction: column;
        justify-content: center;
        gap: 1.75rem;
        box-shadow: var(--shadow-card);
      }

      .form-header { display: flex; flex-direction: column; gap: 0.35rem; }

      .form-header h1 {
        font-family: 'DM Serif Display', serif;
        font-size: 2.2rem;
        color: #fff;
        line-height: 1.1;
      }

      .form-header p {
        color: rgba(255,255,255,0.55);
        font-size: 0.92rem;
        font-weight: 300;
      }

      .flash-error {
        background: rgba(192,57,43,0.18);
        border: 1px solid rgba(192,57,43,0.4);
        border-radius: 14px;
        padding: 0.75rem 1rem;
        color: #fca5a5;
        font-size: 0.88rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
      }
      .fields { display: flex; flex-direction: column; gap: 1.1rem; }

      .field-group { display: flex; flex-direction: column; gap: 0.4rem; }

      .field-group label {
        font-size: 0.82rem;
        font-weight: 600;
        color: rgba(255,255,255,0.7);
        letter-spacing: 0.05em;
        text-transform: uppercase;
      }

      .field-wrap {
        position: relative;
        display: flex;
        align-items: center;
      }

      .field-icon {
        position: absolute;
        left: 1rem;
        color: rgba(255,255,255,0.35);
        font-size: 1rem;
        pointer-events: none;
        line-height: 1;
      }

      .field-wrap input {
        width: 100%;
        background: rgba(255,255,255,0.1);
        border: 1px solid rgba(255,255,255,0.18);
        border-radius: 14px;
        padding: 0.85rem 1rem 0.85rem 2.75rem;
        color: #fff;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.97rem;
        transition: border-color 0.2s, background 0.2s, box-shadow 0.2s;
        outline: none;
      }
      .field-wrap input::placeholder { color: rgba(255,255,255,0.3); }
      .field-wrap input:focus {
        border-color: #2dd4a0;
        background: rgba(255,255,255,0.15);
        box-shadow: 0 0 0 3px rgba(45,212,160,0.18);
      }
      .pwd-toggle {
        position: absolute;
        right: 1rem;
        background: none;
        border: none;
        cursor: pointer;
        color: rgba(255,255,255,0.35);
        font-size: 1.1rem;
        line-height: 1;
        padding: 0.25rem;
        transition: color 0.2s;
      }
      .pwd-toggle:hover { color: rgba(255,255,255,0.75); }

      /* Remember me */
      .remember-row {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        margin-top: -0.2rem;
      }

      .remember-row input[type="checkbox"] {
        appearance: none;
        -webkit-appearance: none;
        width: 18px; height: 18px;
        border: 2px solid rgba(255,255,255,0.3);
        border-radius: 6px;
        background: rgba(255,255,255,0.08);
        cursor: pointer;
        position: relative;
        transition: border-color 0.2s, background 0.2s;
        flex-shrink: 0;
      }
      .remember-row input[type="checkbox"]:checked {
        background: #2dd4a0;
        border-color: #2dd4a0;
      }
      .remember-row input[type="checkbox"]:checked::after {
        content: '✓';
        position: absolute;
        top: 50%; left: 50%;
        transform: translate(-50%, -50%);
        color: #0d4a38;
        font-size: 0.72rem;
        font-weight: 900;
      }

      .remember-row label {
        color: rgba(255,255,255,0.6);
        font-size: 0.9rem;
        cursor: pointer;
        user-select: none;
      }

      .btn-login {
        width: 100%;
        padding: 1rem;
        border: none;
        border-radius: 14px;
        background: linear-gradient(135deg, #1fa97f 0%, #147d64 100%);
        color: #fff;
        font-family: 'DM Sans', sans-serif;
        font-size: 1rem;
        font-weight: 600;
        letter-spacing: 0.03em;
        cursor: pointer;
        position: relative;
        overflow: hidden;
        transition: transform 0.15s, box-shadow 0.2s;
        box-shadow: 0 6px 24px rgba(20,125,100,0.45);
      }
      .btn-login::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, rgba(255,255,255,0.12) 0%, transparent 50%);
        border-radius: inherit;
      }
      .btn-login:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 32px rgba(20,125,100,0.55);
      }
      .btn-login:active { transform: translateY(0); }

      .back-link {
        text-align: center;
        font-size: 0.875rem;
        color: rgba(255,255,255,0.4);
      }
      .back-link a {
        color: #2dd4a0;
        text-decoration: none;
        font-weight: 500;
        transition: color 0.2s;
      }
      .back-link a:hover { color: #fff; }

      @media (max-width: 640px) {
        .login-wrap { max-width: 420px; flex-direction: column; }
        .login-visual { border-radius: 28px 28px 0 0; border-right: 1px solid rgba(255,255,255,0.12); border-bottom: none; padding: 2rem 1.5rem; }
        .visual-title { font-size: 1.5rem; }
        .login-form-side { border-radius: 0 0 28px 28px; padding: 2rem 1.5rem; }
      }
    </style>
  </head>
  <body>

    <div class="bg"></div>
    <div class="blob blob--1"></div>
    <div class="blob blob--2"></div>
    <div class="blob blob--3"></div>

    <div class="paws" aria-hidden="true">
      <span class="paw">🐾</span>
      <span class="paw">🐾</span>
      <span class="paw">🐾</span>
      <span class="paw">🐾</span>
      <span class="paw">🐾</span>
    </div>

    <div class="login-wrap">

      <div class="login-visual" aria-hidden="true">
        <span class="visual-icon">🩺</span>
        <div class="visual-title">
          PutraCare
          <em>Klinikë Veterinare</em>
        </div>
        <div class="visual-dots">
          <span class="active"></span>
          <span></span>
          <span></span>
        </div>
      </div>

      <div class="login-form-side">
        <div class="form-header">
          <h1>Mirë se vjen 👋</h1>
          <p>Hyr në panelin e klinikës me kredencialet e tua.</p>
        </div>

        <?php if ($flash): ?>
          <div class="flash-error" role="alert">
            <span>⚠️</span>
            <?= htmlspecialchars($flash, ENT_QUOTES, 'UTF-8') ?>
          </div>
        <?php endif; ?>

        <form class="fields" method="post" novalidate>

          <div class="field-group">
            <label for="username">Username</label>
            <div class="field-wrap">
              <span class="field-icon">👤</span>
              <input
                id="username"
                name="username"
                type="text"
                placeholder="Shkruaj username-in"
                autocomplete="username"
                required
                autofocus
              />
            </div>
          </div>

          <div class="field-group">
            <label for="password">Password</label>
            <div class="field-wrap">
              <span class="field-icon">🔒</span>
              <input
                id="password"
                name="password"
                type="password"
                placeholder="Shkruaj passwordin"
                autocomplete="current-password"
                required
              />
              <button
                type="button"
                class="pwd-toggle"
                id="pwd-toggle"
                aria-label="Shfaq ose fshih passwordin"
              >
                <span id="pwd-eye">👁️</span>
              </button>
            </div>
          </div>

          <div class="remember-row">
            <input type="checkbox" id="remember" name="remember" value="1" />
            <label for="remember">Remember me</label>
          </div>

          <button class="btn-login" type="submit">
            Hyr në panel
          </button>

        </form>

    <script>
      (function () {
        var btn   = document.getElementById('pwd-toggle');
        var input = document.getElementById('password');
        var eye   = document.getElementById('pwd-eye');
        var shown = false;

        btn.addEventListener('click', function () {
          shown = !shown;
          input.type   = shown ? 'text' : 'password';
          eye.textContent = shown ? '🙈' : '👁️';
          btn.setAttribute('aria-label', shown ? 'Fshih passwordin' : 'Shfaq passwordin');
        });
      })();
    </script>

  </body>
</html>
