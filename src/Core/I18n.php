<?php

class I18n
{
    private const ALLOWED = ['es', 'en'];
    private const COOKIE_NAME = 'techfix_lang';
    private static string $locale = 'es';
    private static array $messages = [];

    public static function init(): void
    {
        if (isset($_GET['lang']) && in_array($_GET['lang'], self::ALLOWED, true)) {
            self::$locale = $_GET['lang'];
            $_SESSION['lang'] = self::$locale;
            setcookie(self::COOKIE_NAME, self::$locale, [
                'expires'  => time() + (86400 * 30),
                'path'     => '/',
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
        } elseif (!empty($_SESSION['lang']) && in_array($_SESSION['lang'], self::ALLOWED, true)) {
            self::$locale = $_SESSION['lang'];
        } elseif (!empty($_COOKIE[self::COOKIE_NAME]) && in_array($_COOKIE[self::COOKIE_NAME], self::ALLOWED, true)) {
            self::$locale = $_COOKIE[self::COOKIE_NAME];
            $_SESSION['lang'] = self::$locale;
        }

        $dictFile = dirname(__DIR__, 2) . '/lang/' . self::$locale . '.php';
        self::$messages = is_file($dictFile) ? require $dictFile : [];
    }

    public static function getLocale(): string
    {
        return self::$locale;
    }

    public static function t(string $key, array $params = []): string
    {
        $text = self::$messages[$key] ?? $key;
        foreach ($params as $placeholder => $value) {
            $text = str_replace(':' . $placeholder, (string) $value, $text);
        }
        return $text;
    }

    public static function all(): array
    {
        return self::$messages;
    }
}