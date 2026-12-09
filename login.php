<?php
session_start();
// Never cache this page, so a refresh always shows the newest version
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');

// If the user is already logged in, send them to the dashboard
if (isset($_SESSION['username'])) {
    header("Location: dashboard.php");
    exit();
}

require_once "db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Get username and password from the form
    $username = trim($_POST['username'] ?? "");
    $password = $_POST['password'] ?? "";

    // 2. Connect to the database
    $conn = mysqli_connect($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
    if (!$conn) {
        $error = "Could not connect to the database. Is MySQL running?";
    } else {
        // 3. Prepared statement prevents SQL injection
        $stmt = mysqli_prepare($conn, "SELECT password_hash FROM users WHERE username = ?");
        mysqli_stmt_bind_param($stmt, "s", $username);

        // 4. Execute and fetch the result
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $storedHash);

        // 5. If the user exists, we get their stored hash
        if (mysqli_stmt_fetch($stmt)) {
            // 6. Verify the submitted password against the hash
            if (password_verify($password, $storedHash)) {
                // 7. Success: regenerate session ID, store username, redirect
                session_regenerate_id(true);
                $_SESSION['username'] = $username;
                mysqli_stmt_close($stmt);
                mysqli_close($conn);
                header("Location: dashboard.php");
                exit();
            }
        }

        // 8. User not found OR wrong password (same message for both on purpose)
        $error = "Invalid username or password.";
        mysqli_stmt_close($stmt);
        mysqli_close($conn);
    }
}
?>
<?php
require_once __DIR__ . '/helpers.php';
$v = function ($file) { return $file . '?v=' . @filemtime(__DIR__ . '/' . $file); };
$avatar = asset_uri('logo_photo.png') ?: asset_uri('logo.png');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>NiyunLee - Login</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
    <style><?php echo @file_get_contents(__DIR__ . '/style.css'); ?></style>
    <style>.login-scene { background-image: url('<?php echo asset_uri('banner.png'); ?>'); }</style>
</head>
<body class="login-body">
    <div class="login-scene"></div>
    <i class="ff ff1"></i><i class="ff ff2"></i><i class="ff ff3"></i><i class="ff ff4"></i><i class="ff ff5"></i><i class="ff ff6"></i>
    <img class="side-sprite left" src="<?php echo $v('images/mineral.png'); ?>" alt="">
    <img class="side-sprite right" src="<?php echo $v('images/plush.png'); ?>" alt="">

    <div class="login-card">
        <?php if ($avatar): ?>
            <img class="login-avatar" src="<?php echo $avatar; ?>" alt="NiyunLee logo">
        <?php else: ?>
            <div class="login-avatar avatar-fallback">NL</div>
        <?php endif; ?>
        <h1 class="login-title">NIYUNLEE</h1>
        <p class="login-tag">More Cones, More Cone-tent!</p>
        <h2 class="login-sub">&gt; LOGIN</h2>
        <?php if (!empty($error)) echo "<p class='error'>" . htmlspecialchars($error) . "</p>"; ?>
        <form method="POST" action="">
            <label for="username">USERNAME</label>
            <input type="text" id="username" name="username" required autocomplete="username">

            <label for="password">PASSWORD</label>
            <input type="password" id="password" name="password" required autocomplete="current-password">

            <input type="submit" value="START">
        </form>
        <p class="credit">Logo art by Ditzy &middot; build <?php echo build_stamp(); ?></p>
    </div>
</body>
</html>
