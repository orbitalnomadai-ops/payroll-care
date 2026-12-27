<?php
$httpsEnabled = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
if (session_status() !== PHP_SESSION_ACTIVE) {
    ini_set('session.use_only_cookies', '1');
    ini_set('session.use_strict_mode', '1');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $httpsEnabled,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function payrollcare_login_url(): string
{
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $root = preg_replace('~/(?:Controller|includes)/[^/]*$~i', '', $script);
    return rtrim((string)$root, '/') . '/login.php';
}

function payrollcare_require_login(): void
{
    if (empty($_SESSION['email']) || empty($_SESSION['userType'])) {
        header('Location: ' . payrollcare_login_url());
        exit;
    }
}

function payrollcare_require_hr(): void
{
    payrollcare_require_login();
    if ($_SESSION['userType'] !== 'users1') {
        http_response_code(403);
        exit('Forbidden: HR permission required.');
    }
}

function payrollcare_require_employee(): void
{
    payrollcare_require_login();
    if ($_SESSION['userType'] !== 'users2') {
        http_response_code(403);
        exit('Forbidden: employee permission required.');
    }
}

function payrollcare_csrf_token(): string
{
    if (!isset($_SESSION['payrollcare_csrf_token']) || !is_string($_SESSION['payrollcare_csrf_token']) || strlen($_SESSION['payrollcare_csrf_token']) !== 64) {
        $_SESSION['payrollcare_csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['payrollcare_csrf_token'];
}

function payrollcare_csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(payrollcare_csrf_token(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '">';
}

function payrollcare_verify_csrf(): void
{
    $submitted = $_POST['csrf_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    if (!is_string($submitted) || !hash_equals(payrollcare_csrf_token(), $submitted)) {
        http_response_code(403);
        exit('Invalid or expired security token. Refresh the page and try again.');
    }
}

function payrollcare_require_post(): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        http_response_code(405);
        header('Allow: POST');
        exit('Method not allowed.');
    }
    payrollcare_verify_csrf();
}

if (isset($_SESSION['last_activity']) && time() - (int)$_SESSION['last_activity'] > 1800) {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $cookie = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $cookie['path'], $cookie['domain'], $cookie['secure'], $cookie['httponly']);
    }
    session_destroy();

    // Avoid redirecting login.php to itself after an expired session.
    // Süresi dolan bir oturumdan sonra login.php sayfasının kendisine yönlendirilmesini önler.
    $currentScript = basename(str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? ''));
    if (strtolower($currentScript) !== 'login.php') {
        header('Location: ' . payrollcare_login_url());
        exit;
    }

    session_start();
}
$_SESSION['last_activity'] = time();

function payrollcare_escape($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
