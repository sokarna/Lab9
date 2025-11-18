<?php
    session_start();
    $_SESSION['user_name'] = 'John';
    session_destroy();
    echo $_SESSION['user_name'];
    // Remove the session cookie
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), ' ', time() - 2000,
            $params['path'], $params['domain'],
            $params['secure'], $params['httponly']
        );
    }
?>
