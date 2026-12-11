<?php
/**
 * Small helper functions used by many pages.
 */

/**
 * Escapes text so it can be printed safely inside HTML (protects against XSS).
 *
 * @param mixed $text The text to escape
 * @return string The escaped text
 */
function e($text): string
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

/**
 * Sends the browser to another page and stops the current script.
 *
 * @param string $page The page to go to, for example "login.php"
 * @return void
 */
function redirect(string $page): void
{
    header('Location: ' . $page);
    exit;
}
