<?php
/**
 * Login page.
 * Checks the email and password and, if they are correct, creates the
 * session (user_id, username, role_id) and opens the dashboard.
 */
require_once __DIR__ . '/includes/init.php';

$errors = [];
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Server-side validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    if ($password === '') {
        $errors[] = 'Please enter your password.';
    }

    // Check the email and password in the database
    if (empty($errors)) {
        $user = new User(Database::getConnection());
        $loggedInUser = $user->login($email, $password);

        if ($loggedInUser !== null) {
            Auth::login($loggedInUser);
            redirect('dashboard.php');
        }
        $errors[] = 'Wrong email or password.';
    }
}

$pageTitle = 'Login';
$useValidation = true; // loads js/validation.js
require __DIR__ . '/includes/header.php';
?>

<section class="container form-page">
    <div class="form-card">
        <h1>Login</h1>

        <?php if (isset($_GET['registered'])): ?>
            <p class="alert alert-success">Registration completed. You can now log in.</p>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= e($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form id="login-form" method="post" action="login.php" novalidate>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" maxlength="100" value="<?= e($email) ?>">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password">
            </div>

            <button type="submit" class="btn btn-full">Login</button>
        </form>

        <p class="form-footer">No account yet? <a href="register.php">Register</a></p>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
