<?php
/**
 * User class.
 *
 * Works with the `users` table: registers new users (after checking the
 * form data on the server) and checks the email/password when logging in.
 */
class User
{
    /** @var PDO The database connection */
    private PDO $db;

    /**
     * @param PDO $db The database connection (from Database::getConnection())
     */
    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * Registers a new user.
     *
     * The data is validated first. If it is valid, the password is hashed
     * and the user is saved with the role that was chosen.
     *
     * @param string $username Username from the form
     * @param string $email    Email from the form
     * @param string $password Password from the form (plain text, it is hashed here)
     * @param int    $roleId   Chosen role (ROLE_MEMBER or ROLE_LIBRARIAN)
     * @param string $code     Registration code given by the library
     * @return array List of error messages (empty if the user was registered)
     */
    public function register(string $username, string $email, string $password, int $roleId, string $code): array
    {
        $errors = $this->validateRegistration($username, $email, $password, $roleId, $code);

        if (empty($errors)) {
            $stmt = $this->db->prepare(
                'INSERT INTO users (username, email, password_hash, role_id) VALUES (?, ?, ?, ?)'
            );
            $stmt->execute([$username, $email, password_hash($password, PASSWORD_DEFAULT), $roleId]);
        }

        return $errors;
    }

    /**
     * Server-side validation of the registration form.
     * These are the same rules as the JavaScript check in js/validation.js.
     *
     * @param string $username Username from the form
     * @param string $email    Email from the form
     * @param string $password Password from the form
     * @param int    $roleId   Chosen role id
     * @param string $code     Registration code from the form
     * @return array List of error messages (empty if everything is valid)
     */
    private function validateRegistration(string $username, string $email, string $password, int $roleId, string $code): array
    {
        $errors = [];

        if (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $username)) {
            $errors[] = 'Username must be 3-30 characters long and use only letters, numbers or _.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
            $errors[] = 'Please enter a valid email address.';
        }
        if (strlen($password) < 8 || !preg_match('/[A-Za-z]/', $password) || !preg_match('/[0-9]/', $password)) {
            $errors[] = 'Password must be at least 8 characters long and contain a letter and a number.';
        }

        // The registration code must be the code of the chosen role
        if (!isset(REGISTRATION_CODES[$roleId])) {
            $errors[] = 'Please choose a role.';
        } elseif ($code !== REGISTRATION_CODES[$roleId]) {
            $errors[] = 'The registration code is not valid for the chosen role.';
        }

        // Check the database only when the fields themselves are valid
        if (empty($errors)) {
            if ($this->usernameExists($username)) {
                $errors[] = 'This username is already taken.';
            }
            if ($this->emailExists($email)) {
                $errors[] = 'An account with this email already exists.';
            }
        }

        return $errors;
    }

    /**
     * Checks if a username is already used by another account.
     *
     * @param string $username The username to look for
     * @return bool True if the username exists
     */
    public function usernameExists(string $username): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM users WHERE username = ?');
        $stmt->execute([$username]);

        return $stmt->fetchColumn() > 0;
    }

    /**
     * Checks if an email is already used by another account.
     *
     * @param string $email The email to look for
     * @return bool True if the email exists
     */
    public function emailExists(string $email): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM users WHERE email = ?');
        $stmt->execute([$email]);

        return $stmt->fetchColumn() > 0;
    }

    /**
     * Checks the login details.
     *
     * @param string $email    Email from the login form
     * @param string $password Password from the login form
     * @return array|null The user (user_id, username, role_id) or null if the email or password is wrong
     */
    public function login(string $email, string $password): ?array
    {
        $stmt = $this->db->prepare('SELECT user_id, username, password_hash, role_id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            return $user;
        }

        return null;
    }
}
