<?php

namespace App\Support\PenyewaanReklame;

/**
 * Generator PDF 1.4 A4 Landscape murni PHP tanpa dependensi Composer eksternal.
 */
class SimplePdfReport
{
    /**
     * @param list<array{kode: string, space: string, wilayah: string, alamat: string, ukuran: string, status: string, penyewa: string, masa_tayang: string, harga: string}> $rows
     */
    public static function build(array $rows, string $title, string $subtitle, string $printedAt): string
    {
        $pageWidth = 842;  // A4 Landscape width in pt
        $pageHeight = 595; // A4 Landscape height in pt
        $marginX = 28;
        $usableWidth = $pageWidth - ($marginX * 2);

        $pagesContent = [];
        $rowsPerPage = 16;
        $chunks = $rows === [] ? [[]] : array_chunk($rows, $rowsPerPage);

        foreach ($chunks as $pageIndex => $chunk) {
            $stream = '';
            $y = $pageHeight - 36;

            // Header dokumen
            $stream .= "0.043 0.059 0.078 rg\n";
            $stream .= self::text($marginX, $y, 'F2', 13, 'RESTU GURU PROMOSINDO - DIVISI ADVERTISING');
            $stream .= self::text($pageWidth - $marginX - 155, $y, 'F1', 8.5, "Cetak: {$printedAt} | Hal " . ($pageIndex + 1) . '/' . count($chunks));
            $y -= 15;

            $stream .= "0.32 0.37 0.43 rg\n";
            $stream .= self::text($marginX, $y, 'F1', 9.5, "{$title} - {$subtitle}");
            $y -= 10;

            // Garis pemisah header
            $stream .= "0.043 0.059 0.078 RG 1.2 w {$marginX} {$y} m " . ($pageWidth - $marginX) . " {$y} l S\n";
            $y -= 18;

            // Header tabel
            $cols = [
                ['label' => 'No', 'w' => 24],
                ['label' => 'Kode', 'w' => 68],
                ['label' => 'Wilayah & Lokasi', 'w' => 226],
                ['label' => 'Ukuran', 'w' => 76],
                ['label' => 'Status', 'w' => 56],
                ['label' => 'Penyewa / Materi', 'w' => 144],
                ['label' => 'Masa Tayang', 'w' => 112],
                ['label' => 'Harga Deal', 'w' => 80],
            ];

            $stream .= "0.043 0.059 0.078 rg {$marginX} " . ($y - 6) . " {$usableWidth} 20 re f\n";
            $stream .= "1 1 1 rg\n";
            $cx = $marginX + 4;
            foreach ($cols as $col) {
                $stream .= self::text($cx, $y + 1, 'F2', 8, $col['label']);
                $cx += $col['w'];
            }
            $y -= 24;

            if ($chunk === []) {
                $stream .= "0.35 0.40 0.46 rg\n";
                $stream .= self::text($marginX + 4, $y, 'F1', 9, 'Tidak ada data titik reklame yang sesuai filter.');
            } else {
                foreach ($chunk as $i => $row) {
                    $rowNum = ($pageIndex * $rowsPerPage) + $i + 1;
                    if ($i % 2 === 1) {
                        $stream .= "0.965 0.973 0.980 rg {$marginX} " . ($y - 16) . " {$usableWidth} 26 re f\n";
                    }

                    $stream .= "0.06 0.08 0.10 rg\n";
                    $cx = $marginX + 4;

                    $stream .= self::text($cx, $y, 'F1', 8, (string) $rowNum);
                    $cx += $cols[0]['w'];

                    $stream .= self::text($cx, $y, 'F2', 8, self::clip($row['kode'], 12));
                    $stream .= self::text($cx, $y - 10, 'F1', 7, self::clip($row['space'], 12));
                    $cx += $cols[1]['w'];

                    $stream .= self::text($cx, $y, 'F2', 8, self::clip($row['wilayah'], 34));
                    $stream .= self::text($cx, $y - 10, 'F1', 7, self::clip($row['alamat'], 52));
                    $cx += $cols[2]['w'];

                    $stream .= self::text($cx, $y, 'F1', 7.5, self::clip($row['ukuran'], 16));
                    $cx += $cols[3]['w'];

                    $stream .= self::text($cx, $y, 'F2', 8, self::clip($row['status'], 11));
                    $cx += $cols[4]['w'];

                    $stream .= self::text($cx, $y, 'F1', 7.5, self::clip($row['penyewa'], 32));
                    $cx += $cols[5]['w'];

                    $stream .= self::text($cx, $y, 'F1', 7.5, self::clip($row['masa_tayang'], 25));
                    $cx += $cols[6]['w'];

                    $stream .= self::text($cx, $y, 'F1', 7.5, self::clip($row['harga'], 18));

                    $lineY = $y - 16;
                    $stream .= "0.86 0.88 0.91 RG 0.4 w {$marginX} {$lineY} m " . ($pageWidth - $marginX) . " {$lineY} l S\n";
                    $y -= 26;
                }
            }

            // Footer
            $stream .= "0.45 0.50 0.56 rg\n";
            $stream .= self::text($marginX, 24, 'F1', 7.5, 'SIPR - Sistem Informasi Penyewaan Reklame | Restu Guru Promosindo');

            $pagesContent[] = $stream;
        }

        return self::assemblePdf($pagesContent, $pageWidth, $pageHeight);
    }

    private static function text(float $x, float $y, string $font, float $size, string $text): string
    {
        $clean = self::escapePdfText($text);

        return sprintf("BT /%s %.1F Tf %.1F %.1F Td (%s) Tj ET\n", $font, $size, $x, $y, $clean);
    }

    private static function clip(string $value, int $maxChars): string
    {
        $clean = self::toAscii($value);
        if (strlen($clean) <= $maxChars) {
            return $clean;
        }

        return substr($clean, 0, max(1, $maxChars - 3)) . '...';
    }

    private static function toAscii(string $value): string
    {
        $replaced = str_replace(['–', '—', '·', '“', '”', '‘', '’'], ['-', '-', '-', '"', '"', "'", "'"], $value);

        return preg_replace('/[^\x20-\x7E]/', ' ', $replaced) ?? $replaced;
    }

    private static function escapePdfText(string $value): string
    {
        $ascii = self::toAscii($value);

        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $ascii);
    }

    /**
     * @param list<string> $streams
     */
    private static function assemblePdf(array $streams, int $width, int $height): string
    {
        $objects = [];
        // 1: Catalog, 2: Pages, 3: F1 Helvetica, 4: F2 Helvetica-Bold
        $objects[1] = '<< /Type /Catalog /Pages 2 0 R >>';
        $objects[3] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>';
        $objects[4] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >>';

        $pageRefs = [];
        $nextId = 5;

        foreach ($streams as $stream) {
            $pageId = $nextId++;
            $contentId = $nextId++;
            $pageRefs[] = "{$pageId} 0 R";

            $objects[$pageId] = "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 {$width} {$height}] "
                . "/Resources << /Font << /F1 3 0 R /F2 4 0 R >> >> /Contents {$contentId} 0 R >>";
            $len = strlen($stream);
            $objects[$contentId] = "<< /Length {$len} >>\nstream\n{$stream}endstream";
        }

        $objects[2] = '<< /Type /Pages /Kids [' . implode(' ', $pageRefs) . '] /Count ' . count($pageRefs) . ' >>';
        ksort($objects);

        $pdf = "%PDF-1.4\n";
        $offsets = [0];

        foreach ($objects as $id => $body) {
            $offsets[$id] = strlen($pdf);
            $pdf .= "{$id} 0 obj\n{$body}\nendobj\n";
        }

        $xrefPos = strlen($pdf);
        $maxId = max(array_keys($objects));
        $pdf .= "xref\n0 " . ($maxId + 1) . "\n";
        $pdf .= "0000000000 65535 f \n";

        for ($i = 1; $i <= $maxId; $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }

        $pdf .= "trailer\n<< /Size " . ($maxId + 1) . " /Root 1 0 R >>\nstartxref\n{$xrefPos}\n%%EOF\n";

        return $pdf;
    }
}
