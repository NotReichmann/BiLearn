<?php

namespace App\Support;

/**
 * Converts between the plain text typed in the module form and the safe HTML stored in modules.content_html.
 *
 *   ## Heading      <->  <h2>
 *   - item          <->  <ul><li>
 *   blank line      <->  new paragraph
 */
class LessonText
{
    /** Plain text -> HTML. Everything is escaped first, so typed HTML or scripts show as text. */
    public static function toHtml(?string $text): string
    {
        $html = '';
        $paragraph = [];
        $list = [];

        $flush = function () use (&$html, &$paragraph, &$list) {
            if ($paragraph) {
                $html .= '<p>'.implode('<br>', $paragraph).'</p>';
                $paragraph = [];
            }
            if ($list) {
                $html .= '<ul>'.implode('', array_map(fn ($i) => "<li>$i</li>", $list)).'</ul>';
                $list = [];
            }
        };

        foreach (preg_split('/\R/u', trim((string) $text)) as $line) {
            $line = trim($line);

            if ($line === '') {
                $flush();
            } elseif (str_starts_with($line, '## ')) {
                $flush();
                $html .= '<h2>'.e(trim(substr($line, 3))).'</h2>';
            } elseif (str_starts_with($line, '- ')) {
                if ($paragraph) {
                    $flush();
                }
                $list[] = e(trim(substr($line, 2)));
            } else {
                if ($list) {
                    $flush();
                }
                $paragraph[] = e($line);
            }
        }
        $flush();

        return $html;
    }

    /** HTML -> plain text, for showing a lesson in the edit form. Exact for text made by toHtml(). */
    public static function fromHtml(?string $html): string
    {
        $html = (string) $html;
        $html = preg_replace('~<br\s*/?>~i', "\n", $html);
        $html = preg_replace('~<h[1-6][^>]*>(.*?)</h[1-6]>~is', "\n\n## $1\n\n", $html);
        $html = preg_replace('~<li[^>]*>(.*?)</li>~is', "\n- $1", $html);
        $html = preg_replace('~</(ul|ol|p|pre|div|table|blockquote)>~i', "\n\n", $html);

        $text = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return self::normalize($text);
    }

    /** True when the stored HTML uses formatting the text form cannot keep (bold, code, links, ...). */
    public static function hasRichFormatting(?string $html): bool
    {
        $html = (string) $html;

        return strip_tags($html, '<p><br><h2><ul><li>') !== $html;
    }

    /** Line endings -> \n, trimmed lines, at most one blank line in a row. */
    public static function normalize(?string $text): string
    {
        $lines = array_map('trim', preg_split('/\R/u', (string) $text));

        return trim(preg_replace("/\n{3,}/", "\n\n", implode("\n", $lines)));
    }
}
