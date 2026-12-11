<?php
/**
 * Member page: the member's reservations (placeholder - built in Part B).
 */
require_once __DIR__ . '/includes/init.php';
Auth::requireRole(ROLE_MEMBER);

$pageTitle = 'My reservations';
require __DIR__ . '/includes/placeholder.php';
