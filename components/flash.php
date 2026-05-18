<?php
// Displays and clears a one-time flash message stored in $_SESSION['flash'].
if (!function_exists('get_flash')) {
    // In case this component is included without config.php loaded.
    return;
}

$flash = get_flash();
if (!$flash) {
    return;
}

$type = (string)($flash['type'] ?? 'info');
$message = (string)($flash['message'] ?? '');
if ($message === '') {
    return;
}

$allowed = ['success', 'info', 'warning', 'danger', 'primary', 'secondary', 'light', 'dark'];
if (!in_array($type, $allowed, true)) {
    $type = 'info';
}
?>

<div class="row mt-2">
    <div class="col-12">
        <div class="alert alert-<?php echo htmlspecialchars($type, ENT_QUOTES, 'UTF-8'); ?> alert-dismissible fade show" role="alert">
            <?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
</div>

