<?php
/**
 * Auth class.
 *
 * Handles the PHP session: logging in and out, and protecting pages
 * (login required, and role checks for RBAC).
 */
class Auth
{
    /**
     * Starts the PHP session if it is not started yet.
     *
     * @return void
     */
    public static function startSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /**
     * Logs the user in by saving user_id, username and role_id in the session.
     *
     * @param array $user The user row returned by User::login()
     * @return void
     */
    public static function login(array $user): void
    {
        session_regenerate_id(true); // new session id after login (prevents session fixation)

        $_SESSION['user_id'] = (int) $user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role_id'] = (int) $user['role_id'];
    }

    /**
     * Logs the user out: empties and destroys the session and deletes its cookie.
     *
     * @return void
     */
    public static function logout(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 3600, $params['path'], $params['domain'],
                $params['secure'], $params['httponly']);
        }

        session_destroy();
    }

    /**
     * Checks if a user is logged in.
     *
     * @return bool True if there is an active session with a user
     */
    public static function isLoggedIn(): bool
    {
        return isset($_SESSION['user_id']);
    }

    /**
     * Protects a page from visitors who are not logged in:
     * without an active session they are sent to the login page.
     *
     * @return void
     */
    public static function requireLogin(): void
    {
        if (!self::isLoggedIn()) {
            redirect('login.php');
        }
    }

    /**
     * Allows a page only for one role (RBAC).
     * A logged-in user with another role gets the "Forbidden Action" message.
     *
     * @param int $roleId The role that may open the page (ROLE_MEMBER or ROLE_LIBRARIAN)
     * @return void
     */
    public static function requireRole(int $roleId): void
    {
        self::requireLogin();

        if ($_SESSION['role_id'] !== $roleId) {
            http_response_code(403);
            require __DIR__ . '/../includes/forbidden.php';
            exit;
        }
    }
}
