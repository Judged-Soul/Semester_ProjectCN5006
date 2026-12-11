<?php
/**
 * Logout: destroys the session and returns to the public page.
 */
require_once __DIR__ . '/includes/init.php';

Auth::logout();
redirect('index.php?logged_out=1');
