<?php

declare(strict_types = 1);

namespace App\Core;

final class TextFormatter
{
    /**
     * formatForHtml
     *
     * @param string $string
     * @return string
     */
    public static function formatForHtml(string $string): string
    {
        return htmlspecialchars($string, ENT_SUBSTITUTE | ENT_QUOTES, 'UTF-8');
    }
}