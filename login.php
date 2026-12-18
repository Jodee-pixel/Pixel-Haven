<?php
declare(strict_types=1);

session_start();
require_once __DIR__ . '/config/database.php';

if (isset($_GET['logout'])) {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            (bool) $params['secure'],
            (bool) $params['httponly']
        );
    }
    session_destroy();
    header('Location: login.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim((string) ($_POST['email'] ?? '')));
    $password = (string) ($_POST['password'] ?? '');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
        $error = 'Enter a valid email address and password.';
    } else {
        try {
            $database = pixel_haven_database();
            $statement = $database->prepare(
                'SELECT id, name, password_hash FROM users WHERE email = :email LIMIT 1'
            );
            $statement->execute(['email' => $email]);
            $user = $statement->fetch();

            if ($user && password_verify($password, $user['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = (int) $user['id'];
                $_SESSION['user_name'] = (string) $user['name'];
                header('Location: index.php?page=home');
                exit;
            }

            $error = 'Email or password is incorrect.';
        } catch (Throwable $exception) {
            error_log('Pixel Haven login database error: ' . $exception->getMessage());
            $error = 'Unable to connect to the database.';
        }
    }
}

$loggedIn = isset($_SESSION['user_id']);
$userName = (string) ($_SESSION['user_name'] ?? '');
?>
<!doctype html>
<html lang="en" data-bs-theme="dark">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login | Pixel Haven</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="css/style.css">
  <script src="js/script.js" defer></script>
</head>
<body>
<header class="site-header">
  <nav class="shell nav-wrap" aria-label="Main navigation">
    <a class="brand" href="index.php?page=home"><span class="brand-mark" aria-hidden="true">▦</span> Pixel<span class="accent">Haven</span></a>
  </nav>
</header>
<main class="shell main-content">
  <section class="page-heading">
    <span class="eyebrow">MEMBER ACCESS</span>
    <h1>Log in to Pixel Haven</h1>
  </section>

  <?php if ($error !== ''): ?>
    <p class="notice" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
  <?php endif; ?>
  <?php if ($loggedIn): ?>
    <div class="panel stack">
      <h2>Welcome, <?= htmlspecialchars($userName, ENT_QUOTES, 'UTF-8') ?></h2>
      <p>You are logged in.</p>
      <div>
        <a class="primary-button" href="index.php?page=home">Continue</a>
        <a class="outline-button" href="login.php?logout=1">Log out</a>
      </div>
    </div>
  <?php else: ?>
    <form method="post" action="login.php" class="panel stack auth-form">
      <label for="email">Email address</label>
      <input id="email" name="email" type="email" required maxlength="190" autocomplete="email" value="<?= htmlspecialchars($email ?? '', ENT_QUOTES, 'UTF-8') ?>">

      <label for="password">Password</label>
      <input id="password" name="password" type="password" required autocomplete="current-password">

      <button class="primary-button" type="submit">Log in</button>
      <p class="muted">Need an account? <a href="index.php?page=index">Register</a></p>
    </form>
  <?php endif; ?>
</main>
</body>
</html>
