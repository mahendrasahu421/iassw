<?php

namespace App\Services;

use Illuminate\Support\Str;

/**
 * Pure-PHP, zero-dependency PDF 1.4 generator producing the exact 2-page
 * Official IASSW Membership Invoice PDF (matching Monmouth_University.pdf)
 * for automatic email attachment and direct admin/member download.
 */
class InvoicePdfService
{
    private const PAGE_W = 595.28; // A4 width in pt
    private const PAGE_H = 841.89; // A4 height in pt

    /**
     * Generate raw binary PDF bytes for the Official 2-page IASSW Membership Invoice.
     */
    public static function generate(array $data = []): string
    {
        $memberName  = self::clean($data['member_name'] ?? 'Monmouth University');
        $department  = self::clean($data['institution_department'] ?? ($data['institution_name'] ?? ''));
        if (strcasecmp($department, $memberName) === 0) {
            $department = '';
        }
        $countryName = self::clean($data['country_name'] ?? 'United States');
        $memberNo    = self::clean($data['membership_number'] ?? '553-1-5-USA');
        $invoiceNo   = self::clean($data['invoice_number'] ?? 'IASSWS-2027-156');
        $invoiceDate = self::formatDisplayDate($data['invoice_date'] ?? null, date('d/m/y'));
        $dueDate     = self::formatDisplayDate($data['due_date'] ?? null, '31/03/' . substr((string) ((int) date('Y') + 1), -2));
        $amountRaw   = $data['invoice_amount'] ?? ($data['amount_paid'] ?? '345');
        $amountStr   = '$' . rtrim(rtrim(number_format((float) preg_replace('/[^0-9.]/', '', (string) $amountRaw), 2, '.', ''), '0'), '.');
        if ($amountStr === '$') {
            $amountStr = '$345';
        }
        $planName    = self::clean($data['plan_name'] ?? 'School Membership');
        $memYear     = self::clean($data['membership_year'] ?? ((string) ((int) date('Y') + 1)));
        $periodDesc  = self::clean($data['invoice_period_line'] ?? ("January 1 to December 31, {$memYear}"));
        $loginUrl    = self::clean($data['login_url'] ?? 'https://www.iassw-aiets.org/member/login');
        $loginEmail  = self::clean($data['login_email'] ?? 'member@university.edu');
        $tempPass    = self::clean($data['temp_password'] ?? 'Iassw@2027');
        $helpUrl     = self::clean($data['help_url'] ?? 'https://www.iassw-aiets.org/members/faq');

        // Prepare optional embedded JPEG logo from public/images/signatures/iassw-letterhead-logo.png
        $logoJpeg = self::loadLogoAsJpeg();

        // ==================== PAGE 1 CONTENT STREAM ====================
        $p1 = [];
        $p1[] = '0.8 w 0 0 0 RG'; // 0.8pt black stroke

        // Outer full-page border (matches Monmouth_University.pdf)
        $outerX = 24;
        $outerY = 24;
        $outerW = self::PAGE_W - 48; // 547.28
        $outerH = self::PAGE_H - 48; // 793.89
        $p1[] = self::rect($outerX, $outerY, $outerW, $outerH);

        // Top centred title: INVOICE
        $p1[] = self::textCentered('INVOICE', self::PAGE_W / 2, 782, 18, true, [0, 0, 0]);

        // Left Header: Red bold org name + 4 address lines
        $leftX = 34;
        $p1[] = self::text('International Association of Schools of Social Work (IASSW)', $leftX, 760, 10, true, [0.85, 0.08, 0.08]);
        $p1[] = self::text('C/o CSWE, 333 John Carlyle Street', $leftX, 745, 9.5, false, [0, 0, 0]);
        $p1[] = self::text('Suite 400', $leftX, 731, 9.5, false, [0, 0, 0]);
        $p1[] = self::text('Alexandria Virginia 22314', $leftX, 717, 9.5, false, [0, 0, 0]);
        $p1[] = self::text('U.S.A', $leftX, 703, 9.5, false, [0, 0, 0]);

        // Top-right IASSW AIETS Logo
        if ($logoJpeg) {
            $imgW = 92;
            $imgH = $imgW * ($logoJpeg['h'] / max(1, $logoJpeg['w']));
            $imgX = self::PAGE_W - 34 - $imgW;
            $imgY = 790 - $imgH;
            $p1[] = sprintf("q %.2f 0 0 %.2f %.2f %.2f cm /ImLogo Do Q", $imgW, $imgH, $imgX, $imgY);
        }

        // ---- Bill To & Invoice Metadata Grid (bordered 2-column table) ----
        $gridX = 32;
        $gridW = $outerW - 16; // 531.28
        $col1W = 266;
        $col2W = $gridW - $col1W;
        $rowH  = 29;
        $gridH = $rowH * 4; // 116
        $gridTopY = 678;
        $gridBotY = $gridTopY - $gridH; // 562

        $p1[] = '0.8 w 0 0 0 RG';
        // Left Bill To cell box
        $p1[] = self::rect($gridX, $gridBotY, $col1W, $gridH);
        $p1[] = self::text('Bill To.', $gridX + 8, $gridTopY - 17, 10, true, [0.85, 0.08, 0.08]);
        $billY = $gridTopY - 34;
        foreach (self::wrapText($memberName, 38) as $line) {
            $p1[] = self::text($line, $gridX + 8, $billY, 10, true, [0, 0, 0]);
            $billY -= 14;
        }
        if ($department !== '') {
            foreach (self::wrapText($department, 38) as $line) {
                $p1[] = self::text($line, $gridX + 8, $billY, 9.5, true, [0, 0, 0]);
                $billY -= 14;
            }
        }
        if ($countryName !== '') {
            $p1[] = self::text('(' . $countryName . ')', $gridX + 8, $billY, 9.5, true, [0, 0, 0]);
            $billY -= 14;
        }
        if ($memberNo !== '') {
            $p1[] = self::text($memberNo, $gridX + 8, $billY, 9.5, true, [0, 0, 0]);
        }

        // Right 4 metadata rows (right-aligned bold)
        $metaRows = [
            "Invoice No : {$invoiceNo}",
            "Invoice Date : {$invoiceDate}",
            "Due Date : {$dueDate}",
            "Invoice Amount : {$amountStr}",
        ];
        foreach ($metaRows as $i => $mText) {
            $ry = $gridTopY - (($i + 1) * $rowH);
            $p1[] = self::rect($gridX + $col1W, $ry, $col2W, $rowH);
            $p1[] = self::textRight($mText, $gridX + $gridW - 10, $ry + 10, 9.5, true, [0, 0, 0]);
        }

        // ---- Line Items Table (5 columns) ----
        $tblTopY = $gridBotY - 14; // 548
        $hdrH = 26;
        $dataH = 44;
        $cols = [
            ['w' => 54,  'label' => 'SR No.'],
            ['w' => 235, 'label' => 'Item & Description'],
            ['w' => 44,  'label' => 'Qty'],
            ['w' => 100, 'label' => 'Rate (In USD)'],
            ['w' => $gridW - 433, 'label' => 'Amount (In USD)'],
        ];

        $cx = $gridX;
        foreach ($cols as $col) {
            // Header cell
            $p1[] = self::rect($cx, $tblTopY - $hdrH, $col['w'], $hdrH);
            $p1[] = self::textCentered($col['label'], $cx + ($col['w'] / 2), $tblTopY - 17, 9.5, true, [0, 0, 0]);
            // Data cell
            $p1[] = self::rect($cx, $tblTopY - $hdrH - $dataH, $col['w'], $dataH);
            $cx += $col['w'];
        }

        $dataMidTop = $tblTopY - $hdrH - 16;
        // Col 1: SR No.
        $p1[] = self::text('1', $gridX + 12, $dataMidTop, 9.5, true, [0, 0, 0]);
        // Col 2: Plan & Period
        $col2X = $gridX + $cols[0]['w'];
        $p1[] = self::text($planName, $col2X + 8, $dataMidTop, 9.5, true, [0, 0, 0]);
        $p1[] = self::text($periodDesc, $col2X + 8, $dataMidTop - 15, 9.5, true, [0, 0, 0]);
        // Col 3: Qty
        $col3X = $col2X + $cols[1]['w'];
        $p1[] = self::textCentered('1', $col3X + ($cols[2]['w'] / 2), $dataMidTop, 9.5, true, [0, 0, 0]);
        // Col 4: Rate
        $col4X = $col3X + $cols[2]['w'];
        $p1[] = self::textCentered($amountStr, $col4X + ($cols[3]['w'] / 2), $dataMidTop, 9.5, true, [0, 0, 0]);
        // Col 5: Amount
        $col5X = $col4X + $cols[3]['w'];
        $p1[] = self::textCentered($amountStr, $col5X + ($cols[4]['w'] / 2), $dataMidTop, 9.5, true, [0, 0, 0]);

        // ---- Notes Box ----
        $notesTopY = $tblTopY - $hdrH - $dataH - 16; // 462
        $notesH = 104;
        $notesBotY = $notesTopY - $notesH; // 358
        $p1[] = self::rect($gridX, $notesBotY, $gridW, $notesH);

        $ny = $notesTopY - 16;
        $p1[] = self::text('Notes :', $gridX + 8, $ny, 9.5, true, [0.85, 0.08, 0.08]);
        $ny -= 15;
        $p1[] = self::text('Thank You for supporting your international social work education organisation', $gridX + 8, $ny, 9, false, [0, 0, 0]);
        $ny -= 15;
        $p1[] = self::text('If you are not the contact person of this school, please email us or forward it to the relevant person.', $gridX + 8, $ny, 9, false, [0, 0, 0]);
        $ny -= 16;
        $p1[] = self::text('This invoice is expressed in US DOLLARS. All payments will be acknowledged by a receipt. Multi-year payments are', $gridX + 8, $ny, 9, false, [0, 0, 0]);
        $ny -= 13;
        $p1[] = self::text('encouraged to reduce transaction costs.', $gridX + 8, $ny, 9, false, [0, 0, 0]);
        $ny -= 15;
        $p1[] = self::text('https://www.iassw-aiets.org/multi-year-payments/', $gridX + 8, $ny, 9, false, [0.05, 0.28, 0.78]);

        // ---- Wire Transfer / Electronic Transfer Box ----
        $wireTopY = $notesBotY - 14; // 344
        $wireH = 274;
        $wireBotY = $wireTopY - $wireH; // 70
        $p1[] = self::rect($gridX, $wireBotY, $gridW, $wireH);

        $wy = $wireTopY - 22;
        $wireLines = [
            ['For Wire Transfer/Electronic Transfer:', 0, 16],
            ['Beneficiary Name: International Association of Schools of Social Work', 0, 15],
            ['Beneficiary Address: 1701 Duke St, Suite 200, Alexandria, VA 22314, USA', 0, 26],
            ['Beneficiary Bank: Amalgamated Bank', 0, 15],
            ['SWIFT Code: ANYOUS31', 0, 15],
            ['Beneficiary Account #: 81034736', 0, 20],
            ['Intermediary Bank: Chase Bank, 270 Park Ave, New York, NY 10017, USA', 0, 15],
            ['Intermediary Bank Account#: 310001293', 0, 15],
            ['SWIFT CODE: CHASUS33', 0, 26],
            ['Note: PLEASE INCLUDE YOUR INVOICE NUMBER IN ALL ELECTRONIC TRANSFERS', 0, 15],
        ];
        foreach ($wireLines as [$lineText, $indent, $step]) {
            $p1[] = self::text($lineText, $gridX + 8 + $indent, $wy, 9.5, true, [0, 0, 0]);
            $wy -= $step;
        }

        // ==================== PAGE 2 CONTENT STREAM ====================
        $p2 = [];
        $p2[] = '0.8 w 0 0 0 RG';
        // Outer border box matching Monmouth_University.pdf Page 2
        $p2BoxTop = self::PAGE_H - 28;
        $p2BoxH   = 410;
        $p2[] = self::rect($outerX, $p2BoxTop - $p2BoxH, $outerW, $p2BoxH);

        $y2 = $p2BoxTop - 28;
        $p2[] = self::textCentered('Steps to Log In and Complete Payment', self::PAGE_W / 2, $y2, 11, true, [0, 0, 0]);
        $y2 -= 28;

        $sx = $outerX + 14;
        $p2[] = self::text("Step 1: Click on the link {$loginUrl} to access the login page on the IASSW website.", $sx, $y2, 9.5, false, [0, 0, 0]);
        $y2 -= 20;

        $p2[] = self::text('Step 2: Enter your Login ID and Password by copying them from below.', $sx, $y2, 9.5, false, [0, 0, 0]);
        $y2 -= 18;
        $p2[] = self::text("Username: {$loginEmail}", $sx + 100, $y2, 9.5, true, [0, 0, 0]);
        $y2 -= 16;
        $p2[] = self::text("Password: {$tempPass}", $sx + 100, $y2, 9.5, true, [0, 0, 0]);
        $y2 -= 26;

        $stepParagraphs = [
            "Step 3: Upon successful login, you will be redirected to your Member Portal. On the top menu, you will find the Members section where you can click and choose your membership type. (Your membership type is : {$planName})",
            'Step 4: This action will lead you to the specific membership page. Scroll down to review the pricing details, and select your country of residence from the dropdown menu. Once you choose your residence, click the button "Continue".',
            'Step 5: A Payment page will appear, offering Online Card Payment and Bank / Wire Transfer modes. If you have made a manual payment using a Cheque or Wire Transfer, select the Bank Transfer option and fill in the required details (Bank Name, Transaction ID, Account Holder Name). Alternatively, if you are using a credit or debit card, choose the online option and complete payment.',
            'Step 6: Congratulations! You have now successfully completed the process.',
        ];
        foreach ($stepParagraphs as $para) {
            $wrapped = self::wrapText($para, 94);
            foreach ($wrapped as $idx => $wLine) {
                $p2[] = self::text($wLine, $sx + ($idx > 0 ? 34 : 0), $y2, 9.2, false, [0, 0, 0]);
                $y2 -= 14;
            }
            $y2 -= 5;
        }

        $y2 -= 12;
        $p2[] = self::textCentered('Note: You can refer to our help link for a detailed step-by-step guide to logging in and completing payment', self::PAGE_W / 2, $y2, 9.2, true, [0, 0, 0]);
        $y2 -= 15;
        $p2[] = self::textCentered('Click here:', self::PAGE_W / 2, $y2, 9.2, true, [0, 0, 0]);
        $y2 -= 14;
        $p2[] = self::textCentered($helpUrl, self::PAGE_W / 2, $y2, 9.2, true, [0.05, 0.28, 0.78]);

        return self::assemblePdf([implode("\n", $p1), implode("\n", $p2)], $logoJpeg);
    }

    /**
     * Build a clean downloadable filename matching the Gmail attachment convention (e.g. "Monmouth_University.pdf").
     */
    public static function filename(array $data = []): string
    {
        $base = trim((string) ($data['member_name'] ?? $data['institution_name'] ?? 'IASSW_Invoice'));
        $safe = preg_replace('/[^A-Za-z0-9_\- ]+/', '', $base);
        $safe = preg_replace('/\s+/', '_', trim((string) $safe));
        if ($safe === '') {
            $safe = 'IASSW_Invoice';
        }
        return Str::limit($safe, 60, '') . '.pdf';
    }

    /**
     * Load public/images/signatures/iassw-letterhead-logo.png and convert to baseline JPEG for PDF embedding.
     */
    private static function loadLogoAsJpeg(): ?array
    {
        $path = public_path('images/signatures/iassw-letterhead-logo.png');
        if (!is_file($path) || !function_exists('imagecreatefrompng') || !function_exists('imagejpeg')) {
            return null;
        }
        $src = @imagecreatefrompng($path);
        if (!$src) {
            return null;
        }
        $w = imagesx($src);
        $h = imagesy($src);
        $bg = imagecreatetruecolor($w, $h);
        $white = imagecolorallocate($bg, 255, 255, 255);
        imagefill($bg, 0, 0, $white);
        imagecopy($bg, $src, 0, 0, 0, 0, $w, $h);
        ob_start();
        imagejpeg($bg, null, 92);
        $jpegData = ob_get_clean();
        imagedestroy($src);
        imagedestroy($bg);

        if (!$jpegData) {
            return null;
        }
        return ['data' => $jpegData, 'w' => $w, 'h' => $h];
    }

    private static function rect(float $x, float $y, float $w, float $h): string
    {
        return sprintf('%.2f %.2f %.2f %.2f re S', $x, $y, $w, $h);
    }

    private static function text(string $str, float $x, float $y, float $size, bool $bold = false, array $rgb = [0, 0, 0]): string
    {
        $font = $bold ? '/F2' : '/F1';
        return sprintf(
            'BT %.2f %.2f %.2f rg %s %.2f Tf %.2f %.2f Td (%s) Tj ET',
            $rgb[0],
            $rgb[1],
            $rgb[2],
            $font,
            $size,
            $x,
            $y,
            self::escapePdf($str)
        );
    }

    private static function textCentered(string $str, float $centerX, float $y, float $size, bool $bold = false, array $rgb = [0, 0, 0]): string
    {
        $w = self::approxWidth($str, $size, $bold);
        return self::text($str, $centerX - ($w / 2), $y, $size, $bold, $rgb);
    }

    private static function textRight(string $str, float $rightX, float $y, float $size, bool $bold = false, array $rgb = [0, 0, 0]): string
    {
        $w = self::approxWidth($str, $size, $bold);
        return self::text($str, $rightX - $w, $y, $size, $bold, $rgb);
    }

    private static function approxWidth(string $str, float $size, bool $bold = false): float
    {
        $factor = $bold ? 0.54 : 0.50;
        $sum = 0.0;
        $len = strlen($str);
        for ($i = 0; $i < $len; $i++) {
            $ch = $str[$i];
            if (str_contains('ilI.,:;\'!| ', $ch)) {
                $sum += 0.28;
            } elseif (str_contains('mwMW@%', $ch)) {
                $sum += 0.80;
            } elseif (ctype_upper($ch)) {
                $sum += 0.64;
            } else {
                $sum += $factor;
            }
        }
        return $sum * $size;
    }

    private static function wrapText(string $text, int $maxChars): array
    {
        $wrapped = wordwrap($text, $maxChars, "\n", false);
        return array_values(array_filter(array_map('trim', explode("\n", $wrapped)), fn ($l) => $l !== ''));
    }

    private static function formatDisplayDate(mixed $v, string $fallback): string
    {
        $raw = self::clean($v);
        if ($raw === '') {
            return $fallback;
        }
        if (preg_match('/^\d{2}\/\d{2}\/\d{2}$/', $raw)) {
            return $raw;
        }
        try {
            return \Carbon\Carbon::parse($raw)->format('d/m/y');
        } catch (\Throwable $e) {
            return $raw;
        }
    }

    private static function clean(mixed $v): string
    {
        $s = trim(strip_tags((string) $v));
        $s = str_replace(["\u{2013}", "\u{2014}", "\u{2018}", "\u{2019}", "\u{201C}", "\u{201D}", "\u{00A0}"], ['-', '-', "'", "'", '"', '"', ' '], $s);
        // Convert UTF-8 to Windows-1252 / ASCII safely for standard PDF Helvetica fonts
        if (function_exists('iconv')) {
            $conv = @iconv('UTF-8', 'Windows-1252//TRANSLIT//IGNORE', $s);
            if ($conv !== false) {
                $s = $conv;
            }
        }
        return preg_replace('/\s+/', ' ', $s);
    }

    private static function escapePdf(string $s): string
    {
        return str_replace(['\\', '(', ')', "\r", "\n"], ['\\\\', '\\(', '\\)', ' ', ' '], $s);
    }

    /**
     * Assemble a valid PDF 1.4 binary with Helvetica, Helvetica-Bold, optional JPEG image, and N pages.
     */
    private static function assemblePdf(array $pageStreams, ?array $logoJpeg = null): string
    {
        $objects = [];
        // 1: Catalog, 2: Pages, 3: F1 Helvetica, 4: F2 Helvetica-Bold
        $objects[1] = '<< /Type /Catalog /Pages 2 0 R >>';
        $objects[2] = ''; // filled after page IDs known
        $objects[3] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>';
        $objects[4] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>';

        $nextId = 5;
        $logoObjId = null;
        if ($logoJpeg) {
            $logoObjId = $nextId++;
            $len = strlen($logoJpeg['data']);
            $objects[$logoObjId] = "<< /Type /XObject /Subtype /Image /Width {$logoJpeg['w']} /Height {$logoJpeg['h']} /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /DCTDecode /Length {$len} >>\nstream\n{$logoJpeg['data']}\nendstream";
        }

        $pageIds = [];
        foreach ($pageStreams as $idx => $stream) {
            $contentId = $nextId++;
            $pageId = $nextId++;
            $len = strlen($stream);
            $objects[$contentId] = "<< /Length {$len} >>\nstream\n{$stream}\nendstream";

            $xobjRes = ($idx === 0 && $logoObjId) ? " /XObject << /ImLogo {$logoObjId} 0 R >>" : '';
            $objects[$pageId] = sprintf(
                '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 %.2f %.2f] /Resources << /Font << /F1 3 0 R /F2 4 0 R >>%s >> /Contents %d 0 R >>',
                self::PAGE_W,
                self::PAGE_H,
                $xobjRes,
                $contentId
            );
            $pageIds[] = "{$pageId} 0 R";
        }

        $objects[2] = '<< /Type /Pages /Kids [' . implode(' ', $pageIds) . '] /Count ' . count($pageIds) . ' >>';
        ksort($objects);

        $pdf = "%PDF-1.4\n%\xE2\xE3\xCF\xD3\n";
        $offsets = [0 => 0];
        foreach ($objects as $id => $body) {
            $offsets[$id] = strlen($pdf);
            $pdf .= "{$id} 0 obj\n{$body}\nendobj\n";
        }

        $xrefPos = strlen($pdf);
        $count = count($objects) + 1;
        $pdf .= "xref\n0 {$count}\n";
        $pdf .= "0000000000 65535 f \n";
        foreach ($objects as $id => $_) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$id]);
        }
        $pdf .= "trailer\n<< /Size {$count} /Root 1 0 R >>\nstartxref\n{$xrefPos}\n%%EOF";

        return $pdf;
    }
}
