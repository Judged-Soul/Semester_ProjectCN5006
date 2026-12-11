<?php
/**
 * Registration page.
 * Shows the registration form and, when it is sent, registers the user
 * through the User class (server-side validation, password hash, save).
 */
require_once __DIR__ . '/includes/init.php';

$errors = [];
$username = '';
$email = '';
$roleId = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $roleId = (int) ($_POST['role_id'] ?? 0);
    $code = trim($_POST['registration_code'] ?? '');

    $user = new User(Database::getConnection());
    $errors = $user->register($username, $email, $password, $roleId, $code);

    if (empty($errors)) {
        redirect('login.php?registered=1');
    }
}

$pageTitle = 'Register';
$useValidation = true; // loads js/validation.js
require __DIR__ . '/includes/header.php';
?>

<section class="container form-page">
    <div class="form-card">
        <h1>Register</h1>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= e($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form id="register-form" method="post" action="register.php" novalidate>
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" maxlength="30" value="<?= e($username) ?>">
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" maxlength="100" value="<?= e($email) ?>">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password">
                <small class="hint">At least 8 characters, with a letter and a number.</small>
            </div>

            <div class="form-group">
                <label for="role_id">Role</label>
                <select id="role_id" name="role_id">
                    <option value="">-- Choose a role --</option>
                    <?php foreach (ROLE_NAMES as $id => $name): ?>
                        <option value="<?= $id ?>" <?= $roleId === $id ? 'selected' : '' ?>><?= e($name) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="registration_code">Registration code</label>
                <input type="text" id="registration_code" name="registration_code">
                <small class="hint">Given to you by the library management.</small>
            </div>

            <button type="submit" class="btn btn-full">Register</button>
        </form>

        <p class="form-footer">Already have an account? <a href="login.php">Login</a></p>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
