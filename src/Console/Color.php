<?php

declare(strict_types=1);

namespace AhmedEssam\MicroserviceInstaller\Console;

/**
 * Color Utility Class
 * 
 * Provides ANSI color codes for console output.
 */
final class Color
{
    // Foreground colors
    public const BLACK = '30';
    public const RED = '31';
    public const GREEN = '32';
    public const YELLOW = '33';
    public const BLUE = '34';
    public const MAGENTA = '35';
    public const CYAN = '36';
    public const WHITE = '37';
    public const GRAY = '90';

    // Background colors
    public const BG_BLACK = '40';
    public const BG_RED = '41';
    public const BG_GREEN = '42';
    public const BG_YELLOW = '43';
    public const BG_BLUE = '44';
    public const BG_MAGENTA = '45';
    public const BG_CYAN = '46';
    public const BG_WHITE = '47';

    // Styles
    public const BOLD = '1';
    public const DIM = '2';
    public const UNDERLINE = '4';
    public const BLINK = '5';
    public const REVERSE = '7';
    public const HIDDEN = '8';

    /**
     * Apply color to text
     */
    public static function apply(string $text, string $color, ?string $style = null): string
    {
        $codes = [$color];

        if ($style !== null) {
            array_unshift($codes, $style);
        }

        return sprintf("\033[%sm%s\033[0m", implode(';', $codes), $text);
    }

    /**
     * Green text (success)
     */
    public static function green(string $text, ?string $style = null): string
    {
        return self::apply($text, self::GREEN, $style);
    }

    /**
     * Red text (error)
     */
    public static function red(string $text, ?string $style = null): string
    {
        return self::apply($text, self::RED, $style);
    }

    /**
     * Yellow text (warning)
     */
    public static function yellow(string $text, ?string $style = null): string
    {
        return self::apply($text, self::YELLOW, $style);
    }

    /**
     * Blue text (info)
     */
    public static function blue(string $text, ?string $style = null): string
    {
        return self::apply($text, self::BLUE, $style);
    }

    /**
     * Cyan text (action)
     */
    public static function cyan(string $text, ?string $style = null): string
    {
        return self::apply($text, self::CYAN, $style);
    }

    /**
     * Gray text (muted)
     */
    public static function gray(string $text, ?string $style = null): string
    {
        return self::apply($text, self::GRAY, $style);
    }

    /**
     * Magenta text
     */
    public static function magenta(string $text, ?string $style = null): string
    {
        return self::apply($text, self::MAGENTA, $style);
    }

    /**
     * Bold text
     */
    public static function bold(string $text): string
    {
        return self::apply($text, self::WHITE, self::BOLD);
    }
}
