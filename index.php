<?php
declare(strict_types=1);

session_start();
require_once __DIR__ . '/config/database.php';

$allowedPages = ['home', 'index', 'products', 'cart', 'contact'];
$page = strtolower((string) filter_input(INPUT_GET, 'page', FILTER_UNSAFE_RAW));
if ($page === '' || $page === null) {
    $page = 'home';
}
if (!in_array($page, $allowedPages, true)) {
    http_response_code(404);
    echo 'Page not found.';
    exit;
}

$flash = null;
$databaseError = null;

try {
    $database = pixel_haven_database();

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $page === 'index') {
        $action = (string) ($_POST['action'] ?? '');

        if ($action === 'register') {
            $name = trim((string) ($_POST['name'] ?? ''));
            $email = strtolower(trim((string) ($_POST['email'] ?? '')));
            $password = (string) ($_POST['password'] ?? '');
            $confirm = (string) ($_POST['confirm'] ?? '');

            if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8 || $password !== $confirm) {
                $flash = ['type' => 'error', 'text' => 'Please provide a valid name, email, and matching password of at least 8 characters.'];
            } else {
                $statement = $database->prepare('SELECT id FROM users WHERE email = :email');
                $statement->execute(['email' => $email]);
                if ($statement->fetch()) {
                    $flash = ['type' => 'error', 'text' => 'An account with that email already exists.'];
                } else {
                    $statement = $database->prepare('INSERT INTO users (name, email, password_hash) VALUES (:name, :email, :password_hash)');
                    $statement->execute([
                        'name' => $name,
                        'email' => $email,
                        'password_hash' => password_hash($password, PASSWORD_DEFAULT),
                    ]);
                    $_SESSION['user_id'] = (int) $database->lastInsertId();
                    $_SESSION['user_name'] = $name;
                    $flash = ['type' => 'success', 'text' => 'Account created and you are now logged in.'];
                }
            }
        } elseif ($action === 'login') {
            $email = strtolower(trim((string) ($_POST['email'] ?? '')));
            $password = (string) ($_POST['password'] ?? '');
            $statement = $database->prepare('SELECT id, name, password_hash FROM users WHERE email = :email');
            $statement->execute(['email' => $email]);
            $user = $statement->fetch();

            if ($user && password_verify($password, $user['password_hash'])) {
                $_SESSION['user_id'] = (int) $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $flash = ['type' => 'success', 'text' => 'Logged in successfully.'];
            } else {
                $flash = ['type' => 'error', 'text' => 'The email or password is incorrect.'];
            }
        }
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $page === 'contact') {
        $subject = trim((string) ($_POST['subject'] ?? ''));
        $message = trim((string) ($_POST['message'] ?? ''));
        if ($subject === '' || $message === '') {
            $flash = ['type' => 'error', 'text' => 'Please enter both a subject and message.'];
        } elseif (strlen($subject) > 150 || strlen($message) > 2000) {
            $flash = ['type' => 'error', 'text' => 'The subject or message is too long.'];
        } else {
            $userId = (int) ($_SESSION['user_id'] ?? 0);
            if ($userId === 0) {
                $statement = $database->prepare('SELECT id FROM users WHERE email = :email');
                $statement->execute(['email' => 'demo@pixelhaven.local']);
                $userId = (int) ($statement->fetch()['id'] ?? 0);
            }
            if ($userId === 0) {
                throw new RuntimeException('No customer record is available for contact messages.');
            }
            $statement = $database->prepare('INSERT INTO messages (user_id, subject, message) VALUES (:user_id, :subject, :message)');
            $statement->execute(['user_id' => $userId, 'subject' => $subject, 'message' => $message]);
            $flash = ['type' => 'success', 'text' => 'Your message was saved.'];
        }
    }
} catch (Throwable $error) {
    $databaseError = 'Database unavailable: ' . $error->getMessage();
}

$scriptDirectory = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php')), '/');
$projectBase = $scriptDirectory === '' ? '/' : $scriptDirectory . '/';
$htmlFile = __DIR__ . '/html/' . $page . '.html';
if (!is_file($htmlFile)) {
    http_response_code(404);
    echo 'Page not found.';
    exit;
}

$html = file_get_contents($htmlFile);
if ($html === false) {
    http_response_code(500);
    echo 'Unable to load page.';
    exit;
}

$html = preg_replace("/<base\\s+href=[\"'][^\"']*[\"']\\s*>/i", '<base href="' . htmlspecialchars($projectBase, ENT_QUOTES, 'UTF-8') . '">', $html, 1);
$html = preg_replace('/<script src="js\/preview\.js" defer><\/script>/i', '', $html);
$html = preg_replace_callback(
    '/href="html\/([a-z]+)\.html([^"]*)"/i',
    static function (array $matches): string {
        $suffix = $matches[2];
        if (str_starts_with($suffix, '?')) {
            $suffix = '&' . substr($suffix, 1);
        }
        return 'href="index.php?page=' . $matches[1] . $suffix . '"';
    },
    $html
) ?? $html;

if ($page === 'products' && isset($database)) {
    try {
        $products = $database->query('SELECT id, name, category, description, price, stock FROM products ORDER BY id DESC')->fetchAll();
        $cards = '';
        $imageNames = [
            'Laptops' => 'laptop.jpg',
            'Computers' => 'computer.jpg',
            'Phones' => 'phone.jpg',
            'Gaming' => 'gaming.jpg',
            'Audio' => 'audio.jpg',
            'Accessories' => 'accessories.jpg',
        ];
        foreach ($products as $product) {
            $name = (string) $product['name'];
            $category = (string) $product['category'];
            $description = (string) $product['description'];
            $image = $imageNames[$category] ?? 'hero.jpg';
            $cards .= '<article class="product-card" data-product data-name="' . htmlspecialchars(strtolower($name . ' ' . $description), ENT_QUOTES, 'UTF-8') . '" data-category="' . htmlspecialchars($category, ENT_QUOTES, 'UTF-8') . '">'
                . '<div class="product-image"><img src="images/' . htmlspecialchars($image, ENT_QUOTES, 'UTF-8') . '" alt="' . htmlspecialchars($category, ENT_QUOTES, 'UTF-8') . '" loading="lazy"><span class="stock-label">' . ((int) $product['stock'] > 0 ? 'In stock' : 'Out of stock') . '</span></div>'
                . '<div class="product-body"><span class="eyebrow">' . htmlspecialchars($category, ENT_QUOTES, 'UTF-8') . '</span><h3>' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . '</h3><p class="muted">' . htmlspecialchars($description, ENT_QUOTES, 'UTF-8') . '</p>'
                . '<div class="product-bottom"><strong>EC$' . number_format((float) $product['price'], 2) . '</strong><a class="outline-button" href="index.php?page=contact&amp;product=' . urlencode($name) . '" title="Ask about this product">Inquire &rarr;</a></div></div></article>';
        }
        $html = preg_replace(
            '/<div class="product-grid">.*?<\\/div><p id="no-products"/s',
            '<div class="product-grid">' . $cards . '</div><p id="no-products"',
            $html,
            1
        ) ?? $html;
        $html = preg_replace('/<p id="product-count"[^>]*>.*?<\\/p>/s', '<p id="product-count" role="status" class="muted mt-3">' . count($products) . ' product' . (count($products) === 1 ? '' : 's') . '</p>', $html, 1) ?? $html;
    } catch (Throwable $error) {
        $databaseError = 'Unable to load products: ' . $error->getMessage();
    }
}

if ($page === 'contact') {
    $html = preg_replace('/<form data-preview-form/', '<form method="post" action="index.php?page=contact"', $html, 1) ?? $html;
    $html = preg_replace('/<input id="sender"[^>]*>/', '<input id="sender" name="sender" value="' . htmlspecialchars((string) ($_SESSION['user_name'] ?? 'Demo customer'), ENT_QUOTES, 'UTF-8') . '" readonly>', $html, 1) ?? $html;
    $html = preg_replace('/<input id="subject"([^>]*)>/', '<input id="subject" name="subject" $1>', $html, 1) ?? $html;
    $html = preg_replace('/<textarea id="message"/', '<textarea id="message" name="message"', $html, 1) ?? $html;
    $html = preg_replace('/<button class="primary-button" type="button" data-preview-submit>/', '<button class="primary-button" type="submit">', $html, 1) ?? $html;
}

if ($page === 'index') {
    $html = preg_replace('/<form id="login-panel" data-preview-form/', '<form id="login-panel" method="post" action="index.php?page=index"', $html, 1) ?? $html;
    $html = preg_replace('/<form id="register-form" data-preview-form/', '<form id="register-form" method="post" action="index.php?page=index"', $html, 1) ?? $html;
    $html = preg_replace('/<input id="login-email"/', '<input type="hidden" name="action" value="login"><input id="login-email" name="email"', $html, 1) ?? $html;
    $html = preg_replace('/<input id="login-password"/', '<input id="login-password" name="password"', $html, 1) ?? $html;
    $html = preg_replace('/<button class="primary-button" type="button" data-preview-submit>Log in/', '<button class="primary-button" type="submit">Log in', $html, 1) ?? $html;
    $html = preg_replace('/<input id="name"/', '<input type="hidden" name="action" value="register"><input id="name" name="name"', $html, 1) ?? $html;
    $html = preg_replace('/<input id="register-email"/', '<input id="register-email" name="email"', $html, 1) ?? $html;
    $html = preg_replace('/<input id="password"/', '<input id="password" name="password"', $html, 1) ?? $html;
    $html = preg_replace('/<input id="confirm"/', '<input id="confirm" name="confirm"', $html, 1) ?? $html;
    $html = preg_replace('/<button class="primary-button" type="button" data-preview-submit>Create account/', '<button class="primary-button" type="submit">Create account', $html, 1) ?? $html;
}

$notice = $flash;
if ($databaseError !== null) {
    $notice = ['type' => 'error', 'text' => $databaseError];
}
if ($notice !== null) {
    $noticeHtml = '<p class="notice" role="status">' . htmlspecialchars($notice['text'], ENT_QUOTES, 'UTF-8') . '</p>';
    $html = preg_replace('/<main([^>]*)>/', '<main$1>' . $noticeHtml, $html, 1) ?? $html;
}

header('Content-Type: text/html; charset=UTF-8');
echo $html;
