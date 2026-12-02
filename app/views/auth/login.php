<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | SiPustaka</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>

<body class="login-body">

<form class="login-card" method="post">
    <div class="login-brand-icon">
        <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#405746" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"/>
            <path d="M8 7h8M8 11h7"/>
        </svg>
    </div>

    <h1>SiPustaka</h1>
    <p>Masuk sebagai petugas perpustakaan</p>

    <?php if ($error): ?>
        <div class="alert error"><?= e($error) ?></div>
    <?php endif; ?>

    <label>
        Username
        <input name="username" required autocomplete="username">
    </label>

    <label>
        Password
        <input
            type="password"
            name="password"
            required
            autocomplete="current-password"
        >
    </label>

    <button class="btn btn-primary full">Masuk</button>

    <small>Akun awal: admin / password123</small>
</form>

</body>
</html>
