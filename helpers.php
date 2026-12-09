<?php
// Returns a base64 "data URI" for a local image file.
// The picture is read from disk on every page load, so it always shows
// the newest version and doesn't depend on a separate image request.
function asset_uri($file) {
    $path = __DIR__ . '/' . $file;
    if (!is_readable($path)) return '';
    $ext  = strtolower(pathinfo($path, PATHINFO_EXTENSION));
    $mime = ($ext === 'jpg' || $ext === 'jpeg') ? 'image/jpeg' : 'image/png';
    return 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($path));
}

// A small "build" stamp (when the newest site file was last changed).
// If you see a new time here after replacing the folder, the new version is loaded.
function build_stamp() {
    $latest = 0;
    foreach (['login.php', 'dashboard.php', 'style.css', 'banner.png', 'helpers.php'] as $f) {
        $t = @filemtime(__DIR__ . '/' . $f);
        if ($t && $t > $latest) $latest = $t;
    }
    return $latest ? date('M j, g:i A', $latest) : 'unknown';
}
