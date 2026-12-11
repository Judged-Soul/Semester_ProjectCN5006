<?php
/**
 * Application settings.
 *
 * Change the database settings below if your MySQL user or password is
 * different. Laragon's default is user "root" with an empty password.
 */

// Database connection settings
const DB_HOST = 'localhost';
const DB_NAME = 'cn5006_library';
const DB_USER = 'root';
const DB_PASS = '';

// Role ids. They must match the rows of the `roles` table.
const ROLE_MEMBER = 1;
const ROLE_LIBRARIAN = 2;

// Role names shown on the pages
const ROLE_NAMES = [
    ROLE_MEMBER    => 'Member',
    ROLE_LIBRARIAN => 'Librarian',
];

// Registration codes given by the library management (one code per role)
const REGISTRATION_CODES = [
    ROLE_MEMBER    => 'MEMB2026',
    ROLE_LIBRARIAN => 'LIBR2026',
];
