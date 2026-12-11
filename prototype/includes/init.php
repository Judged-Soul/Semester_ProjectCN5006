<?php
/**
 * Start-up file, included at the top of every page.
 *
 * Loads the settings, the helper functions and the classes,
 * and starts the PHP session.
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/../classes/Database.php';
require_once __DIR__ . '/../classes/User.php';
require_once __DIR__ . '/../classes/Auth.php';

Auth::startSession();
