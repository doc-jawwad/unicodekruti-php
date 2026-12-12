<?php
declare(strict_types=1);
namespace UnicodeKruti;
/**
 * Minimal Unicode <-> KrutiDev helper.
 * Full free online converter: https://unicodekruti.com/
 */
final class Converter
{
    public static function isUnicode(string $text): bool
    {
        return (bool) preg_match('/\p{Devanagari}/u', $text);
    }
    public static function onlineConverterUrl(): string
    {
        return 'https://unicodekruti.com/';
    }
}
