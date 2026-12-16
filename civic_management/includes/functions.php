<?php
function e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): never {
    header('Location: ' . $url);
    exit;
}

function current_user(): ?array {
    return $_SESSION['user'] ?? null;
}

function require_login(): void {
    if (!current_user()) {
        redirect('../login.php');
    }
}

function require_role(string ...$roles): void {
    require_login();
    if (!in_array(current_user()['role'], $roles, true)) {
        http_response_code(403);
        exit('Access denied.');
    }
}

function set_flash(string $message, string $type = 'success'): void {
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}

function show_flash(): void {
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        echo '<div class="alert alert-' . e($f['type']) . '">' . e($f['message']) . '</div>';
        unset($_SESSION['flash']);
    }
}

function create_notification(PDO $dbh, int $userId, ?int $complaintId, string $message): void {
    $stmt = $dbh->prepare("INSERT INTO notifications(user_id, complaint_id, message) VALUES(?,?,?)");
    $stmt->execute([$userId, $complaintId, $message]);
}

function upload_image(string $field, string $folder): ?string {
    if (empty($_FILES[$field]['name'])) return null;
    if ($_FILES[$field]['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Image upload failed.');
    }
    if ($_FILES[$field]['size'] > 3 * 1024 * 1024) {
        throw new RuntimeException('Image must be smaller than 3 MB.');
    }
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($_FILES[$field]['tmp_name']);
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if (!isset($allowed[$mime])) {
        throw new RuntimeException('Only JPG, PNG and WEBP images are allowed.');
    }
    $dir = __DIR__ . '/../uploads/' . $folder;
    if (!is_dir($dir)) mkdir($dir, 0775, true);
    $name = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
    if (!move_uploaded_file($_FILES[$field]['tmp_name'], $dir . '/' . $name)) {
        throw new RuntimeException('Could not save uploaded image.');
    }
    return $folder . '/' . $name;
}

function complaint_visible_to_user(array $complaint): bool {
    $u = current_user();
    if (!$u) return false;
    if ($u['role'] === 'admin') return true;
    if ($u['role'] === 'citizen') return (int)$complaint['citizen_id'] === (int)$u['id'];
    return (int)($complaint['officer_id'] ?? 0) === (int)$u['id'];
}

function log_complaint_update(PDO $dbh, int $complaintId, int $userId, string $status, string $remarks = ''): void {
    $stmt = $dbh->prepare("INSERT INTO complaint_updates(complaint_id, updated_by, status, remarks) VALUES(?,?,?,?)");
    $stmt->execute([$complaintId, $userId, $status, $remarks]);
}
