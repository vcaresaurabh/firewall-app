<?php

namespace App\Support;

/**
 * Formatting for the rich message page that opens when a notification is clicked.
 * Everything is HTML-escaped FIRST, then these markers become tags, so no user HTML ever reaches the page:
 *
 *   **bold**   *italic*   ==highlight==   [red]coloured text[/red]   [link text](https://example.com)
 *   # Heading (own line)   - list item (own lines)   blank line = new paragraph
 *
 * Colours: red, orange, green, blue, purple, gray. The same rules run in the admin preview (resources/views/admin/push.blade.php).
 */
class PushMarkup
{
    public const COLORS = ['red', 'orange', 'green', 'blue', 'purple', 'gray'];

    public static function render(?string $text): string
    {
        $text = str_replace(["\r\n", "\r"], "\n", trim((string) $text));
        if ($text === '') {
            return '';
        }

        $html = [];
        foreach (preg_split('/\n{2,}/', $text) as $block) {
            $lines = explode("\n", $block);

            if (count(array_filter($lines, fn ($l) => preg_match('/^\s*[-•]\s+/', $l))) === count($lines)) {
                $items = array_map(fn ($l) => '<li>'.self::inline(preg_replace('/^\s*[-•]\s+/', '', $l)).'</li>', $lines);
                $html[] = '<ul>'.implode('', $items).'</ul>';
            } elseif (count($lines) === 1 && preg_match('/^#\s+(.+)$/', $lines[0], $m)) {
                $html[] = '<h3>'.self::inline($m[1]).'</h3>';
            } else {
                $html[] = '<p>'.implode('<br>', array_map([self::class, 'inline'], $lines)).'</p>';
            }
        }

        return implode("\n", $html);
    }

    /** Plain-text version (no markers) for previews and lists. */
    public static function plain(?string $text): string
    {
        $t = (string) $text;
        $t = preg_replace('/\[(?:'.implode('|', self::COLORS).')\](.+?)\[\/(?:'.implode('|', self::COLORS).')\]/s', '$1', $t);
        $t = preg_replace('/\[([^\]\n]+)\]\((https?:\/\/[^\s)]+)\)/', '$1', $t);
        $t = preg_replace('/(\*\*|==)(.+?)\1/s', '$2', $t);
        $t = preg_replace('/^\s*#\s+/m', '', $t);

        return trim(preg_replace('/\s+/', ' ', $t));
    }

    private static function inline(string $line): string
    {
        $s = htmlspecialchars($line, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $colors = implode('|', self::COLORS);

        $s = preg_replace('/\[('.$colors.')\](.+?)\[\/\1\]/', '<span class="pm-c-$1">$2</span>', $s);
        // After escaping, a URL cannot contain " < > so it is safe inside href; only http(s) is linked
        $s = preg_replace('/\[([^\]]+)\]\((https?:\/\/[^\s)]+)\)/', '<a href="$2" target="_blank" rel="noopener noreferrer">$1</a>', $s);
        $s = preg_replace('/\*\*(.+?)\*\*/', '<strong>$1</strong>', $s);
        $s = preg_replace('/(?<![*\w])\*(?!\s)(.+?)(?<!\s)\*(?![*\w])/', '<em>$1</em>', $s);
        $s = preg_replace('/==(.+?)==/', '<mark>$1</mark>', $s);

        return $s;
    }
}
