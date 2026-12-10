<?php
const PER_PAGE = 10;
const BASE_URL = '/CredManager';   // folder name inside htdocs

function e(?string $s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function money($n): string { return '৳ ' . number_format((float)$n, 2); }
function redirect(string $path): never { header('Location: ' . BASE_URL . '/' . ltrim($path, '/')); exit; }

// ---- flash messages (shown once after a redirect)
function flash(string $type, string $msg): void { $_SESSION['flash'][] = [$type, $msg]; }
function flashes(): array { $f = $_SESSION['flash'] ?? []; unset($_SESSION['flash']); return $f; }

// ---- CSRF protection
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . csrf_token() . '">'; }
function csrf_ok(?string $t): bool { return $t !== null && hash_equals($_SESSION['csrf'] ?? '', $t); }
function csrf_check(): void
{
    if (!csrf_ok($_POST['csrf'] ?? null)) {
        http_response_code(419);
        exit('Session expired. Go back, refresh the page and try again.');
    }
}

// ---- auth
function is_logged_in(): bool { return !empty($_SESSION['user_id']); }
function require_login(): void { if (!is_logged_in()) { flash('warning', 'Please log in first.'); redirect('login.php'); } }
function uid(): int { return (int)($_SESSION['user_id'] ?? 0); }
function is_admin(): bool { return ($_SESSION['role'] ?? '') === 'admin'; }
function require_admin(): void
{
    require_login();
    if (!is_admin()) { http_response_code(403); redirect('404.php'); }
}

// ---- personal/business scope: SQL fragment + params for the active scope
function scope(string $alias): array
{
    $b = $_SESSION['business_id'] ?? null;
    return $b ? ["$alias.business_id = ?", [(int)$b]] : ["$alias.business_id IS NULL", []];
}

// ---- pagination links (keeps the current search/filter in the URL)
function pagination(int $total, int $page, int $per = PER_PAGE): string
{
    $pages = (int)ceil($total / $per);
    if ($pages <= 1) return '';
    $q = $_GET; $html = '<nav><ul class="pagination justify-content-center flex-wrap">';
    for ($i = 1; $i <= $pages; $i++) {
        $q['page'] = $i;
        $html .= '<li class="page-item' . ($i === $page ? ' active' : '') . '"><a class="page-link" href="?'
               . e(http_build_query($q)) . '">' . $i . '</a></li>';
    }
    return $html . '</ul></nav>';
}
function current_page(): int { return max(1, (int)($_GET['page'] ?? 1)); }

// ---- JSON output for the api/ files
function json_out(array $data, int $code = 200): never
{
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}
function api_guard(): void
{
    if (!is_logged_in()) json_out(['ok' => false, 'message' => 'Please log in again.'], 401);
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_out(['ok' => false, 'message' => 'POST only.'], 405);
    if (!csrf_ok($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null)) json_out(['ok' => false, 'message' => 'Session expired. Refresh the page.'], 419);
}

function valid_date(?string $d): bool
{
    $x = DateTime::createFromFormat('Y-m-d', (string)$d);
    return $x && $x->format('Y-m-d') === $d;
}

// One place that starts a logged-in session (used by Google sign-in).
function login_user(array $u): void
{
    session_regenerate_id(true);           // stops session fixation
    $_SESSION['user_id'] = (int)$u['user_id'];
    $_SESSION['name'] = $u['full_name'];
    $_SESSION['role'] = $u['role'];
    $_SESSION['theme'] = $u['theme'];
    $_SESSION['business_id'] = null;
}