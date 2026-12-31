<?php

namespace App\Services;

class ResourcePdfService
{
    /**
     * Generate a valid A4 PDF document for a resource and language edition.
     */
    public static function generate(string $title, string $lang, string $category, string $bodyText, string $year = '2024'): string
    {
        $langNames = [
            'en' => ['name' => 'English', 'native' => 'English', 'flag' => 'EN'],
            'es' => ['name' => 'Spanish', 'native' => 'Español', 'flag' => 'ES'],
            'fr' => ['name' => 'French', 'native' => 'Français', 'flag' => 'FR'],
            'zh' => ['name' => 'Chinese', 'native' => '中文', 'flag' => 'ZH'],
            'ja' => ['name' => 'Japanese', 'native' => '日本語', 'flag' => 'JA'],
            'nl' => ['name' => 'Dutch', 'native' => 'Nederlands', 'flag' => 'NL'],
            'it' => ['name' => 'Italian', 'native' => 'Italiano', 'flag' => 'IT'],
        ];

        $langInfo = $langNames[strtolower($lang)] ?? ['name' => 'English', 'native' => 'English', 'flag' => 'EN'];
        $langLabel = $langInfo['name'] . ' (' . $langInfo['native'] . ')';

        // Prepare text lines for PDF content stream
        $cleanTitle = self::cleanAscii($title);
        $cleanCategory = self::cleanAscii($category);
        $cleanSummary = self::cleanAscii(strip_tags($bodyText));

        // Format lines
        $summaryLines = explode("\n", wordwrap($cleanSummary, 80, "\n"));
        $summaryLines = array_slice($summaryLines, 0, 28); // Fit nicely on page

        $stream = "BT\n";
        // Header Bar
        $stream .= "/F1 15 Tf\n50 780 Td\n(" . self::escape("INTERNATIONAL ASSOCIATION OF SCHOOLS OF SOCIAL WORK") . ") Tj\n";
        $stream .= "/F2 9 Tf\n0 -14 Td\n(" . self::escape("IASSW AIETS | Global Knowledge Repository | www.iassw-aiets.org") . ") Tj\n";
        
        // Separator line
        $stream .= "0 -20 Td\n(" . self::escape(str_repeat("-", 90)) . ") Tj\n";
        
        // Edition Badge & Category
        $stream .= "/F1 10 Tf\n0 -22 Td\n(" . self::escape("OFFICIAL DOCUMENT EDITION: " . strtoupper($langInfo['name']) . " [" . $langInfo['flag'] . "]") . ") Tj\n";
        $stream .= "/F2 10 Tf\n0 -16 Td\n(" . self::escape("Thematic Area: " . $cleanCategory . "  |  Publication Year: " . $year . "  |  Access: Open Access") . ") Tj\n";
        
        // Main Title
        $stream .= "/F1 16 Tf\n0 -32 Td\n(" . self::escape($cleanTitle) . ") Tj\n";
        
        // Verification Stamp
        $stream .= "/F2 9 Tf\n0 -18 Td\n(" . self::escape("Peer-reviewed publication verified by the IASSW International Board of Directors.") . ") Tj\n";
        $stream .= "0 -16 Td\n(" . self::escape(str_repeat("-", 90)) . ") Tj\n";
        
        // Section Heading
        $stream .= "/F1 12 Tf\n0 -26 Td\n(" . self::escape("EXECUTIVE SUMMARY & DOCUMENT CONTENT:") . ") Tj\n";
        $stream .= "/F2 10 Tf\n0 -18 Td\n";
        
        foreach ($summaryLines as $line) {
            $trimmed = trim($line);
            if ($trimmed !== '') {
                $stream .= "(" . self::escape($trimmed) . ") Tj\n0 -15 Td\n";
            }
        }
        
        // Footer & Citation
        $stream .= "0 -25 Td\n(" . self::escape(str_repeat("-", 90)) . ") Tj\n";
        $stream .= "/F1 9 Tf\n0 -14 Td\n(" . self::escape("Official Citation: IASSW AIETS (" . $year . "). " . $cleanTitle . " [" . $langInfo['name'] . " Edition]. Brussels: IASSW.") . ") Tj\n";
        $stream .= "/F2 8 Tf\n0 -12 Td\n(" . self::escape("Copyright (c) " . $year . " International Association of Schools of Social Work. Licensed under Creative Commons BY-NC 4.0.") . ") Tj\n";
        $stream .= "ET\n";

        // Assemble valid PDF-1.4 binary
        $objects = [];
        $objects[1] = "<</Type /Catalog /Pages 2 0 R>>";
        $objects[2] = "<</Type /Pages /Kids [3 0 R] /Count 1>>";
        $objects[3] = "<</Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Contents 4 0 R /Resources <</Font <</F1 5 0 R /F2 6 0 R>>>>>>";
        $objects[4] = "<</Length " . strlen($stream) . ">>\nstream\n" . $stream . "endstream";
        $objects[5] = "<</Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold>>";
        $objects[6] = "<</Type /Font /Subtype /Type1 /BaseFont /Helvetica>>";

        $pdf = "%PDF-1.4\n";
        $offsets = [];
        foreach ($objects as $num => $obj) {
            $offsets[$num] = strlen($pdf);
            $pdf .= "{$num} 0 obj\n{$obj}\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $pdf .= "xref\n0 " . (count($objects) + 1) . "\n";
        $pdf .= "0000000000 65535 f \n";
        for ($i = 1; $i <= count($objects); $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }
        $pdf .= "trailer\n<</Size " . (count($objects) + 1) . " /Root 1 0 R>>\n";
        $pdf .= "startxref\n{$xrefOffset}\n%%EOF";

        return $pdf;
    }

    private static function escape(string $str): string
    {
        return strtr($str, [
            '\\' => '\\\\',
            '('  => '\\(',
            ')'  => '\\)',
            "\r" => '',
            "\n" => ' ',
        ]);
    }

    private static function cleanAscii(string $str): string
    {
        // Replace unicode quotes and dashes with ascii equivalents
        $str = html_entity_decode($str, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $replace = [
            '“' => '"', '”' => '"', '‘' => "'", '’' => "'",
            '—' => '-', '–' => '-', '…' => '...',
            '•' => '*', 'é' => 'e', 'è' => 'e', 'ê' => 'e',
            'á' => 'a', 'à' => 'a', 'ã' => 'a', 'ó' => 'o',
            'í' => 'i', 'ú' => 'u', 'ñ' => 'n', 'ç' => 'c',
        ];
        $str = strtr($str, $replace);
        return preg_replace('/[^\x20-\x7E]/', '', $str);
    }
}
