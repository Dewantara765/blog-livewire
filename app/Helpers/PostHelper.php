<?php

namespace App\Helpers;

class PostHelper
{
    public static function getPreview($content)
    {
        $dom = new \DOMDocument();
        @$dom->loadHTML($content, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);  // Suppress warnings for malformed HTML
        // Get first image
        $images = $dom->getElementsByTagName('img');
        $firstImage = $images->length > 0 ? $images->item(0)->getAttribute('src') : null;
        // Get plain text and first 10 words
        $plainText = strip_tags($content);
        $words = explode(' ', $plainText);
        $firstTenWords = implode(' ', array_slice($words, 0, 10));
        if (count($words) > 10) {
            $firstTenWords .= '...';  // Add ellipsis if truncated
        }
        return [
            'firstImage' => $firstImage,
            'previewText' => $firstTenWords,
        ];
    }
}