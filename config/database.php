<?php
declare(strict_types=1);

// Shared session, security helpers, and PDO connection for Food & Recipes.
if (session_status() !== PHP_SESSION_ACTIVE) {
    $isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$dbHost = getenv('DB_HOST') ?: 'localhost';
$dbPort = (int) (getenv('DB_PORT') ?: '3306');
if ($dbPort < 1 || $dbPort > 65535) {
    $dbPort = 3306;
}
$dbName = getenv('DB_NAME') ?: 'food_recipes';
$dbUser = getenv('DB_USER') ?: 'root';
$dbPass = getenv('DB_PASS') ?: '';

try {
    $pdo = new PDO(
        "mysql:host={$dbHost};port={$dbPort};dbname={$dbName};charset=utf8mb4",
        $dbUser,
        $dbPass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $exception) {
    error_log('Food & Recipes database connection failed: ' . $exception->getMessage());
    http_response_code(500);
    exit('Could not connect to the Food & Recipes database. Create food_recipes and import food_recipes.sql.');
}


/**
 * Copy the bundled demo recipe pictures into the persistent Railway uploads
 * volume. Files already uploaded or edited by an administrator are never
 * overwritten.
 */
$seedImagesDirectory = __DIR__ . '/../uploads_seed';
$uploadsDirectory = __DIR__ . '/../uploads';
if (is_dir($seedImagesDirectory)) {
    if (!is_dir($uploadsDirectory) && !@mkdir($uploadsDirectory, 0755, true) && !is_dir($uploadsDirectory)) {
        error_log('Food & Recipes: uploads directory is not writable.');
    } else {
        foreach (glob($seedImagesDirectory . '/*.jpg') ?: [] as $seedImagePath) {
            $seedFilename = basename($seedImagePath);
            $targetImagePath = $uploadsDirectory . DIRECTORY_SEPARATOR . $seedFilename;
            if (!is_file($targetImagePath) && !@copy($seedImagePath, $targetImagePath)) {
                error_log('Food & Recipes: could not copy seed image ' . $seedFilename);
            }
        }
    }
}

function e(mixed $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function csrf_is_valid(): bool
{
    return hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'] ?? '');
}

function csrf_input(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e($_SESSION['csrf_token'] ?? '') . '">';
}

function require_admin(string $loginPath): void
{
    if (empty($_SESSION['admin'])) {
        $_SESSION['error'] = 'Please sign in to access the recipe dashboard.';
        header('Location: ' . $loginPath);
        exit;
    }
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function show_flash(): void
{
    if (empty($_SESSION['flash'])) {
        return;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    $allowed = ['success', 'danger', 'warning', 'info'];
    $type = in_array($flash['type'] ?? '', $allowed, true) ? $flash['type'] : 'info';
    echo '<div class="alert alert-' . $type . ' alert-dismissible fade show shadow-sm" role="alert">';
    echo e($flash['message'] ?? '');
    echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
}

/**
 * Validate and store a recipe image. Returns the new safe filename or null.
 * Existing uploads are never overwritten; files are limited to 5 MB.
 */
function upload_recipe_image(array $file, string $absoluteUploadDirectory): ?string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('The image could not be uploaded. Please try again.');
    }
    if (($file['size'] ?? 0) > 5 * 1024 * 1024) {
        throw new RuntimeException('Please choose an image smaller than 5 MB.');
    }

    $temporaryPath = $file['tmp_name'] ?? '';
    if (!is_uploaded_file($temporaryPath)) {
        throw new RuntimeException('The selected image is not a valid upload.');
    }

    $imageInfo = @getimagesize($temporaryPath);
    $mimeType = (new finfo(FILEINFO_MIME_TYPE))->file($temporaryPath);
    $extensions = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];
    if (!$imageInfo || !isset($extensions[$mimeType])) {
        throw new RuntimeException('Only valid JPG, PNG, or WEBP images are allowed.');
    }

    if (!is_dir($absoluteUploadDirectory) && !mkdir($absoluteUploadDirectory, 0755, true) && !is_dir($absoluteUploadDirectory)) {
        throw new RuntimeException('The upload folder is not available.');
    }

    $filename = bin2hex(random_bytes(16)) . '.' . $extensions[$mimeType];
    $destination = rtrim($absoluteUploadDirectory, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $filename;
    if (!move_uploaded_file($temporaryPath, $destination)) {
        throw new RuntimeException('The image could not be saved. Check folder permissions.');
    }
    return $filename;
}

function remove_recipe_image(?string $filename, string $absoluteUploadDirectory): void
{
    if (!$filename || basename($filename) !== $filename) {
        return;
    }
    $path = rtrim($absoluteUploadDirectory, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $filename;
    if (is_file($path)) {
        unlink($path);
    }
}
