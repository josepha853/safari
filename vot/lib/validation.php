<?php
function validate_email(string $email): bool {
    return (bool)filter_var($email, FILTER_VALIDATE_EMAIL);
}

function validate_phone(string $phone): bool {
    return (bool)preg_match('/^(078|073)\d{7}$/', $phone);
}

function validate_name(string $name): bool {
    return (bool)preg_match('/^[A-Za-z\s\'-]{2,}$/', $name);
}

function validate_password(string $password, array $forbiddenParts = []): bool {
    if (strlen($password) < 8) return false;
    if (!preg_match('/[A-Z]/', $password)) return false;
    if (!preg_match('/[a-z]/', $password)) return false;
    if (!preg_match('/\d/', $password)) return false;
    if (!preg_match('/[^A-Za-z\d]/', $password)) return false;
    foreach ($forbiddenParts as $part) {
        if ($part && stripos($password, $part) !== false) return false;
    }
    return true;
}

function validate_jpg_upload(array $file, int $maxBytes = 51200, ?string &$error = null): bool {
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return true; // Optional
    }
    if (($file['error'] ?? 0) !== UPLOAD_ERR_OK) {
        $error = 'Upload error.';
        return false;
    }
    if (($file['size'] ?? 0) > $maxBytes) {
        $error = 'File too large. Max 50KB.';
        return false;
    }
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    if (!in_array($mime, ['image/jpeg', 'image/pjpeg'])) {
        $error = 'Only JPG files are allowed.';
        return false;
    }
    return true;
}
