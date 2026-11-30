<?php

// GREEN PHASE:
// Implement the simplest validation that makes the tests pass.

function isValidEmail($email)
{
    if ($email === '' || preg_match('/\s/', $email)) {
        return false;
    }

    if (substr_count($email, '@') !== 1) {
        return false;
    }

    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}
