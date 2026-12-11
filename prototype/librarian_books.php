<?php
/**
 * Librarian page: manage the book copies (placeholder - built in Part B).
 */
require_once __DIR__ . '/includes/init.php';
Auth::requireRole(ROLE_LIBRARIAN);

$pageTitle = 'Manage books';
require __DIR__ . '/includes/placeholder.php';
