<?php

/**
 * Règles métier sur le mot de passe (mêmes règles que le script du formulaire).
 */
class PasswordValidator
{
    public const MIN_LENGTH = 8;
    public const MAX_LENGTH = 72; // limite de bcrypt (PASSWORD_DEFAULT)

    private const ALLOWED_CHARS = '~^[A-Za-z0-9!?+\-@#/*"\'()\[\]{}$%&]+$~D';

    private const ROWS = [
        'abcdefghijklmnopqrstuvwxyz',
        '0123456789',
        '1234567890',
        'azertyuiop', 'qsdfghjklm', 'wxcvbn',
        'qwertyuiop', 'asdfghjkl', 'zxcvbnm',
    ];

    /**
     * @return string|null message d'erreur, ou null si le mot de passe est valide
     */
    public static function getError(string $password): ?string
    {
        $length = strlen($password);
        if ($length < self::MIN_LENGTH || $length > self::MAX_LENGTH) {
            return 'Le mot de passe doit contenir entre ' . self::MIN_LENGTH . ' et ' . self::MAX_LENGTH . ' caractères.';
        }

        if (!preg_match(self::ALLOWED_CHARS, $password)) {
            return 'Caractère non autorisé dans le mot de passe.';
        }

        // 3 caractères identiques à la suite (111, AAA, aaa...)
        if (preg_match('~(.)\1\1~i', $password)) {
            return 'Le mot de passe ne doit pas contenir 3 caractères identiques à la suite.';
        }

        // Suites (123, abc, azerty, qwerty...) dans les deux sens
        foreach (self::ROWS as $row) {
            foreach ([$row, strrev($row)] as $seq) {
                for ($i = 0; $i <= strlen($seq) - 3; $i++) {
                    if (stripos($password, substr($seq, $i, 3)) !== false) {
                        return 'Le mot de passe ne doit pas contenir de suite (123, abc, azerty, qwerty...).';
                    }
                }
            }
        }

        return null;
    }
}