<?php

// Application helper functions
// This file is autoloaded by Composer. Keep it minimal and guard function definitions

if (! function_exists('asset_version')) {
    /**
     * Return an asset path (placeholder) — override if needed.
     */
    function asset_version(string $path): string
    {
        return $path;
    }
}

if (! function_exists('format_price')) {
    function format_price($value): string
    {
        return is_numeric($value) ? '$' . number_format((float) $value, 2) : (string) $value;
    }
}
