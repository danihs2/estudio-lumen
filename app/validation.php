<?php
declare(strict_types=1);

function valid_email(string $email): bool
{
    return strlen($email) <= 254 && filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function valid_password(string $password): bool
{
    return strlen($password) >= 8 && hashable_password($password);
}

function hashable_password(string $password): bool
{
    return $password !== '' && strlen($password) <= 72 && !str_contains($password, "\0");
}

function valid_text(string $value, int $limit): bool
{
    return strlen($value) <= $limit * 4
        && preg_match('/\A[^\x00]{0,' . $limit . '}\z/u', $value) === 1;
}
