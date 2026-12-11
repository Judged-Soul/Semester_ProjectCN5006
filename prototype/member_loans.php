<?php
/**
 * Member page: the member's loans (placeholder - built in Part B).
 */
require_once __DIR__ . '/includes/init.php';
Auth::requireRole(ROLE_MEMBER);

$pageTitle = 'My loans';
require __DIR__ . '/includes/placeholder.php';
