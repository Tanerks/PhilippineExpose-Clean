<?php
session_start();

// Unset all session variables
$_SESSION = array();

// Destroy the session cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// Destroy the session
session_destroy();

$redirect_url = 'index.php';
?>

<!DOCTYPE html>
<html>

<head>
    <title>Logged Out</title>
</head>

<body>
    <p>You have been logged out.</p>
    <script>
        window.location.href = '<?php echo $redirect_url; ?>';
    </script>
</body>

</html>