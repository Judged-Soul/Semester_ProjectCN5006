<?php
/**
 * Librarian page: manage loans and returns (placeholder - built in Part B).
 */
require_once __DIR__ . '/includes/init.php';
Auth::requireRole(ROLE_LIBRARIAN);

$pageTitle = 'Loans';
require __DIR__ . '/includes/placeholder.php';
