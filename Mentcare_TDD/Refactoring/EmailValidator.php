<?php

// REFACTORING PHASE:
// The validation is split into small helper functions for readability.

function hasInvalidInput(string $email): bool
{
    return $email === '' || preg_match('/\s/', $email) === 1;
}

function hasValidEmailStructure(string $email): bool
{
    if (substr_count($email, '@') !== 1) {
        return false;
    }

    [$username, $domain] = explode('@', $email, 2);

    return $username !== ''
        && $domain !== ''
        && strpos($domain, '.') !== false;
}

function isValidEmail(string $email): bool
{
    if (hasInvalidInput($email)) {
        return false;
    }

    if (!hasValidEmailStructure($email)) {
        return false;
    }

    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}
