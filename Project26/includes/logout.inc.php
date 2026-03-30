<?php
        //session_start();
        //session_unset();
        //session_destroy();
        ///header("Location: ../logout.php");
        //exit();
?>


<?php
    session_start();

    // Clear all session variables stored in the current session
    $_SESSION = array();

    // Delete the session cookie from the browser as well
    // This ensures the browser no longer keeps the old session ID after logout
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        // Set the session cookie with an expiration time in the past to remove it from the browser
        setcookie(
            session_name(),
            '',
            time() - 42000,   // set expiry in the past to remove cookie
            $params["path"],
            $params["domain"],
            $params["secure"],
            $params["httponly"]
        );
    }

    // Remove all session data and destroy the session completely
    session_unset();
    session_destroy();

    // Prevent the logout response from being cached by the browser
    // This helps stop authenticated pages from being shown again after logout
    header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
    header("Pragma: no-cache");
    header("Expires: 0");

    // Redirect user to the logout confirmation page
    header("Location: ../logout.php");
    exit();
?>