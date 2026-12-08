<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Pure-PHP Binary PDF Generator untuk Dokumen Resmi E-LKPJ
 * Tidak bergantung pada library eksternal / Composer / CDN.
 */
class ElkpjPdf {
    private $orientation = 'P';
    private $pageW = 595.28;
    private $pageH = 841.89;
    private $marginL = 34;
    private $marginR = 34;
    private $marginT = 36;
    private $marginB = 40;

    private $pages = [];
    private $currentPage = -1;
    private $y = 0;

    private $docBab = '';
    private $docTitle = 'Laporan Keterangan Pertanggungjawaban (LKPJ)';
    private $docSubtitle = '';
    private $wilayah = 'Pemerintah Daerah';
    private $tahun = '';

    private $fontFamily = 'F1'; // F1=Helvetica, F2=Helvetica-Bold, F3=Helvetica-Oblique
    private $fontSize = 9;

    // Calibrated Helvetica glyph classes
    private static $tinyChars   = "ijlI|!.,:; '`";
    private static $narrowChars = "frt()-[]/\\\"";
    private static $wideChars   = "MWmw@%#GOQDHNU&";

    public function init($orientation = 'P', $meta = []) {
        $this->orientation = strtoupper($orientation) === 'L' ? 'L' : 'P';
        if ($this->orientation === 'L') {
            $this->pageW = 841.89;
            $this->pageH = 595.28;
        } else {
            $this->pageW = 595.28;
            $this->pageH = 841.89;
        }
        $this->pages = [];
        $this->currentPage = -1;
        $this->docBab      = (string)($meta['bab'] ?? '');
        $this->docTitle    = (string)($meta['title'] ?? $this->docTitle);
        $this->docSubtitle = (string)($meta['subtitle'] ?? '');
        $this->wilayah     = (string)($meta['wilayah'] ?? 'Pemerintah Daerah');
        $this->tahun       = (string)($meta['tahun'] ?? '');
        $this->addPage(true);
    }

    public function getContentWidth() {
        return $this->pageW - $this->marginL - $this->marginR;
    }

    public function getY() {
        return $this->y;
    }

    public function setY($y) {
        $this->y = $y;
    }

    public function addPage($isFirst = false) {
        $this->pages[] = '';
        $this->currentPage = count($this->pages) - 1;
        $this->y = $this->marginT;

        if ($isFirst) {
            $this->drawCoverHeader();
        } else {
            $this->drawContinuationHeader();
        }
    }

    private function out($cmd) {
        $this->pages[$this->currentPage] .= $cmd . "\n";
    }

    private function setFont($style = '', $size = 9) {
        $s = strtoupper($style);
        if ($s === 'B') $this->fontFamily = 'F2';
        elseif ($s === 'I') $this->fontFamily = 'F3';
        else $this->fontFamily = 'F1';
        $this->fontSize = $size;
        $this->out(sprintf('BT /%s %.2F Tf ET', $this->fontFamily, $this->fontSize));
    }

    private function setTextRgb($r, $g, $b) {
        $this->out(sprintf('%.3F %.3F %.3F rg', $r / 255, $g / 255, $b / 255));
    }

    private function setFillRgb($r, $g, $b) {
        $this->out(sprintf('%.3F %.3F %.3F rg', $r / 255, $g / 255, $b / 255));
    }

    private function setDrawRgb($r, $g, $b, $width = 0.6) {
        $this->out(sprintf('%.3F %.3F %.3F RG %.2F w', $r / 255, $g / 255, $b / 255, $width));
    }

    private function toPdfStr($text) {
        $str = (string)$text;
        $replacements = [
            "\xE2\x80\x93" => '-',
            "\xE2\x80\x94" => '-',
            "\xE2\x80\x98" => "'",
            "\xE2\x80\x99" => "'",
            "\xE2\x80\x9C" => '"',
            "\xE2\x80\x9D" => '"',
            "\xE2\x80\xA2" => '*',
            "\xC2\xA0"     => ' ',
            "\xE2\x80\xA6" => '...',
            "\xE2\x89\xA4" => '<=',
            "\xE2\x89\xA5" => '>=',
        ];
        $str = strtr($str, $replacements);
        if (function_exists('iconv')) {
            $conv = @iconv('UTF-8', 'windows-1252//TRANSLIT//IGNORE', $str);
            if ($conv !== false) {
                $str = $conv;
            }
        }
        $str = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $str);
        return '(' . $str . ')';
    }

    private function pdfY($topY) {
        return $this->pageH - $topY;
    }

    private function drawRect($x, $topY, $w, $h, $style = 'S') {
        $by = $this->pageH - ($topY + $h);
        $op = ($style === 'FD' || $style === 'DF') ? 'B' : ($style === 'F' ? 'f' : 'S');
        $this->out(sprintf('%.2F %.2F %.2F %.2F re %s', $x, $by, $w, $h, $op));
    }

    private function drawLine($x1, $y1, $x2, $y2) {
        $this->out(sprintf('%.2F %.2F m %.2F %.2F l S', $x1, $this->pdfY($y1), $x2, $this->pdfY($y2)));
    }

    private function measureTextWidth($text, $fontSize = 9, $bold = false) {
        $str = (string)$text;
        $len = function_exists('mb_strlen') ? mb_strlen($str, 'UTF-8') : strlen($str);
        if ($len === 0) return 0;
        $sum = 0;
        for ($i = 0; $i < $len; $i++) {
            $ch = function_exists('mb_substr') ? mb_substr($str, $i, 1, 'UTF-8') : $str[$i];
            if (strpos(self::$tinyChars, $ch) !== false) $sum += 0.27;
            elseif (strpos(self::$narrowChars, $ch) !== false) $sum += 0.36;
            elseif (strpos(self::$wideChars, $ch) !== false) $sum += 0.78;
            elseif (ctype_upper($ch)) $sum += 0.66;
            elseif (ctype_digit($ch)) $sum += 0.56;
            else $sum += 0.51;
        }
        return $sum * $fontSize * ($bold ? 1.07 : 1.0);
    }

    private function wrapLines($text, $maxW, $fontSize = 9, $bold = false) {
        $text = str_replace(["\r\n", "\r"], "\n", (string)$text);
        $paras = explode("\n", $text);
        $lines = [];
        $usableW = max(14, $maxW);

        foreach ($paras as $p) {
            $p = trim($p);
            if ($p === '') {
                $lines[] = '';
                continue;
            }
            $words = preg_split('/\s+/', $p);
            $cur = '';
            foreach ($words as $w) {
                $cand = ($cur === '') ? $w : ($cur . ' ' . $w);
                if ($this->measureTextWidth($cand, $fontSize, $bold) <= $usableW) {
                    $cur = $cand;
                } else {
                    if ($cur !== '') {
                        $lines[] = $cur;
                        $cur = '';
                    }
                    if ($this->measureTextWidth($w, $fontSize, $bold) > $usableW) {
                        $chars = preg_split('//u', $w, -1, PREG_SPLIT_NO_EMPTY);
                        $chunk = '';
                        foreach ($chars as $ch) {
                            if ($this->measureTextWidth($chunk . $ch, $fontSize, $bold) <= $usableW) {
                                $chunk .= $ch;
                            } else {
                                if ($chunk !== '') $lines[] = $chunk;
                                $chunk = $ch;
                            }
                        }
                        $cur = $chunk;
                    } else {
                        $cur = $w;
                    }
                }
            }
            if ($cur !== '') {
                $lines[] = $cur;
            }
        }
        return empty($lines) ? [''] : $lines;
    }

    private function drawTextLine($x, $topBaselineY, $text, $align = 'L', $boxW = 0, $fontSize = 9, $bold = false) {
        $tx = $x;
        if ($boxW > 0 && ($align === 'C' || $align === 'R')) {
            $tw = $this->measureTextWidth($text, $fontSize, $bold);
            if ($align === 'C') $tx = $x + max(0, ($boxW - $tw) / 2);
            elseif ($align === 'R') $tx = $x + max(0, $boxW - $tw);
        }
        $this->out(sprintf('BT %.2F %.2F Td %s Tj ET', $tx, $this->pdfY($topBaselineY), $this->toPdfStr($text)));
    }

    private function drawCoverHeader() {
        $cw = $this->getContentWidth();

        // Top deep accent bar + formal centered government letterhead
        $this->setFillRgb(6, 78, 59);
        $this->drawRect($this->marginL, $this->y, $cw, 3.5, 'F');
        $this->y += 10;

        $this->setFont('B', 9.5);
        $this->setTextRgb(6, 95, 70);
        $govName = 'PEMERINTAH ' . strtoupper($this->wilayah);
        $this->drawTextLine($this->marginL, $this->y + 8, $govName, 'C', $cw, 9.5, true);
        $this->y += 14;

        $this->setFont('B', 11.5);
        $this->setTextRgb(15, 23, 42);
        $lkpjHeading = 'LAPORAN KETERANGAN PERTANGGUNGJAWABAN (LKPJ)' . ($this->tahun !== '' ? ' TAHUN ANGGARAN ' . $this->tahun : '');
        $this->drawTextLine($this->marginL, $this->y + 9, $lkpjHeading, 'C', $cw, 11.5, true);
        $this->y += 16;

        // Formal double-line Kop divider
        $this->setDrawRgb(15, 23, 42, 1.4);
        $this->drawLine($this->marginL, $this->y, $this->marginL + $cw, $this->y);
        $this->setDrawRgb(100, 116, 139, 0.5);
        $this->drawLine($this->marginL, $this->y + 2.4, $this->marginL + $cw, $this->y + 2.4);
        $this->y += 11;

        // Document chapter title & subtitle
        $this->setFont('B', 12);
        $this->setTextRgb(15, 23, 42);
        $titleLines = $this->wrapLines($this->docTitle, $cw, 12, true);
        foreach ($titleLines as $tl) {
            $this->drawTextLine($this->marginL, $this->y + 10, $tl, 'L', 0, 12, true);
            $this->y += 15;
        }

        if ($this->docSubtitle !== '') {
            $this->setFont('I', 8.8);
            $this->setTextRgb(71, 85, 105);
            $subLines = $this->wrapLines($this->docSubtitle, $cw, 8.8, false);
            foreach ($subLines as $sl) {
                $this->drawTextLine($this->marginL, $this->y + 8.5, $sl, 'L', 0, 8.8, false);
                $this->y += 12;
            }
        }
        $this->y += 6;
    }

    private function drawContinuationHeader() {
        $cw = $this->getContentWidth();
        $this->setFont('B', 8);
        $this->setTextRgb(100, 116, 139);
        $leftTxt = 'LAPORAN KETERANGAN PERTANGGUNGJAWABAN (LKPJ) - ' . strtoupper($this->wilayah);
        $rightTxt = ($this->docBab !== '' ? 'BAB ' . strtoupper($this->docBab) . ' ' : '') . ($this->tahun !== '' ? '(' . $this->tahun . ')' : '');
        $linesL = $this->wrapLines($leftTxt, $cw * 0.72, 8, true);
        $this->drawTextLine($this->marginL, $this->y + 8, $linesL[0], 'L', 0, 8, true);
        if ($rightTxt !== '') {
            $this->drawTextLine($this->marginL, $this->y + 8, $rightTxt, 'R', $cw, 8, true);
        }
        $this->y += 12;
        $this->setDrawRgb(203, 213, 225, 0.7);
        $this->drawLine($this->marginL, $this->y, $this->marginL + $cw, $this->y);
        $this->y += 10;
    }

    /**
     * Draw 2-column structured metadata grid card.
     * Supports ['label' => ..., 'value' => ...] items or 'Label: Value' strings.
     */
    public function drawMetadataBar($pairs) {
        if (empty($pairs)) return;
        $cw = $this->getContentWidth();

        $normalized = [];
        foreach ($pairs as $p) {
            if (is_array($p)) {
                $normalized[] = ['label' => (string)($p['label'] ?? ''), 'value' => (string)($p['value'] ?? '')];
            } else {
                $str = (string)$p;
                $pos = strpos($str, ':');
                if ($pos !== false) {
                    $normalized[] = ['label' => trim(substr($str, 0, $pos)), 'value' => trim(substr($str, $pos + 1))];
                } else {
                    $normalized[] = ['label' => '', 'value' => $str];
                }
            }
        }

        $halfW = ($cw - 24) / 2;
        $labelW = 92;
        $valW = max(50, $halfW - $labelW - 6);
        $rows = array_chunk($normalized, 2);

        $rowHeights = [];
        $wrappedGrid = [];
        foreach ($rows as $rIdx => $pairRow) {
            $maxLines = 1;
            $wrappedRow = [];
            foreach ($pairRow as $cIdx => $cell) {
                $vLines = $this->wrapLines($cell['value'], $valW, 8.5, false);
                $wrappedRow[$cIdx] = ['label' => $cell['label'], 'lines' => $vLines];
                if (count($vLines) > $maxLines) $maxLines = count($vLines);
            }
            $wrappedGrid[$rIdx] = $wrappedRow;
            $rowHeights[$rIdx] = $maxLines * 11.5 + 4;
        }

        $boxH = array_sum($rowHeights) + 12;
        $this->setFillRgb(248, 250, 252);
        $this->setDrawRgb(203, 213, 225, 0.8);
        $this->drawRect($this->marginL, $this->y, $cw, $boxH, 'FD');

        // Left emerald accent bar
        $this->setFillRgb(5, 150, 105);
        $this->drawRect($this->marginL, $this->y, 3.5, $boxH, 'F');

        $cy = $this->y + 7;
        foreach ($wrappedGrid as $rIdx => $pairRow) {
            foreach ($pairRow as $cIdx => $cell) {
                $cx = $this->marginL + 11 + ($cIdx * ($halfW + 8));
                if ($cell['label'] !== '') {
                    $this->setFont('B', 8.5);
                    $this->setTextRgb(71, 85, 105);
                    $this->drawTextLine($cx, $cy + 8.5, $cell['label'] . ' :', 'L', 0, 8.5, true);
                }
                $this->setFont('', 8.5);
                $this->setTextRgb(15, 23, 42);
                $vy = $cy + 8.5;
                foreach ($cell['lines'] as $vl) {
                    $this->drawTextLine($cx + ($cell['label'] !== '' ? $labelW : 0), $vy, $vl, 'L', 0, 8.5, false);
                    $vy += 11.5;
                }
            }
            $cy += $rowHeights[$rIdx];
        }

        $this->y += $boxH + 10;
    }

    public function drawSectionHeading($heading, $badge = '') {
        if (trim((string)$heading) === '') return;
        $cw = $this->getContentWidth();
        // Prevent orphan section headings near page bottom
        if ($this->y + 70 > $this->pageH - $this->marginB) {
            $this->addPage(false);
        }
        $this->y += 3;

        $textW = $badge !== '' ? ($cw - 110) : ($cw - 20);
        $lines = $this->wrapLines($heading, $textW, 9.5, true);
        $boxH = count($lines) * 12.5 + 10;

        $this->setFillRgb(241, 245, 249);
        $this->setDrawRgb(203, 213, 225, 0.8);
        $this->drawRect($this->marginL, $this->y, $cw, $boxH, 'FD');

        $this->setFillRgb(5, 150, 105);
        $this->drawRect($this->marginL, $this->y, 4, $boxH, 'F');

        $this->setFont('B', 9.5);
        $this->setTextRgb(15, 23, 42);
        $ty = $this->y + 13.5;
        foreach ($lines as $ln) {
            $this->drawTextLine($this->marginL + 10, $ty, $ln, 'L', 0, 9.5, true);
            $ty += 12.5;
        }

        if ($badge !== '') {
            $this->setFont('B', 8);
            $this->setTextRgb(6, 95, 70);
            $this->drawTextLine($this->marginL + $cw - 100, $this->y + 13, $badge, 'R', 90, 8, true);
        }

        $this->y += $boxH + 6;
    }

    /**
     * Build clean header layout supporting optional multi-row colspan/rowspan.
     */
    private function resolveHeaderLayout($headers, $headerRows, $colWidths, $fontSize, $lineH, $padX, $padY) {
        $colCount = count($headers);
        $layoutCells = [];

        if (!empty($headerRows) && count($headerRows) >= 2 && count($headerRows) <= 3) {
            $numHeaderRows = count($headerRows);
            $grid = array_fill(0, $numHeaderRows, array_fill(0, $colCount, null));
            $valid = true;
            $rawCells = [];

            for ($r = 0; $r < $numHeaderRows; $r++) {
                $cCursor = 0;
                foreach ($headerRows[$r] as $cell) {
                    while ($cCursor < $colCount && $grid[$r][$cCursor] !== null) {
                        $cCursor++;
                    }
                    if ($cCursor >= $colCount) {
                        $valid = false;
                        break 2;
                    }
                    $cs = max(1, (int)($cell['colspan'] ?? 1));
                    $rs = max(1, (int)($cell['rowspan'] ?? 1));
                    if ($cCursor + $cs > $colCount || $r + $rs > $numHeaderRows) {
                        $valid = false;
                        break 2;
                    }
                    for ($rr = 0; $rr < $rs; $rr++) {
                        for ($cc = 0; $cc < $cs; $cc++) {
                            if ($grid[$r + $rr][$cCursor + $cc] !== null) {
                                $valid = false;
                                break 4;
                            }
                            $grid[$r + $rr][$cCursor + $cc] = true;
                        }
                    }
                    $rawCells[] = [
                        'text' => (string)($cell['text'] ?? ''),
                        'row'  => $r,
                        'col'  => $cCursor,
                        'rs'   => $rs,
                        'cs'   => $cs
                    ];
                    $cCursor += $cs;
                }
            }

            if ($valid) {
                for ($r = 0; $r < $numHeaderRows; $r++) {
                    for ($c = 0; $c < $colCount; $c++) {
                        if ($grid[$r][$c] === null) {
                            $valid = false;
                            break 2;
                        }
                    }
                }
            }

            if ($valid && !empty($rawCells)) {
                $colOffsets = [0];
                $acc = 0;
                for ($c = 0; $c < $colCount; $c++) {
                    $acc += $colWidths[$c];
                    $colOffsets[$c + 1] = $acc;
                }

                // Compute each header row minimum height (non-rowspanned first, then expand if rowspanned is taller)
                $rowHeights = array_fill(0, $numHeaderRows, ($lineH + ($padY * 2)));
                foreach ($rawCells as $idx => $rc) {
                    $w = $colOffsets[$rc['col'] + $rc['cs']] - $colOffsets[$rc['col']];
                    $wLines = $this->wrapLines($rc['text'], $w - ($padX * 2), $fontSize, true);
                    $rawCells[$idx]['w'] = $w;
                    $rawCells[$idx]['xOff'] = $colOffsets[$rc['col']];
                    $rawCells[$idx]['lines'] = $wLines;
                    $neededH = count($wLines) * $lineH + ($padY * 2);
                    if ($rc['rs'] === 1) {
                        if ($neededH > $rowHeights[$rc['row']]) $rowHeights[$rc['row']] = $neededH;
                    }
                }
                foreach ($rawCells as $rc) {
                    if ($rc['rs'] > 1) {
                        $neededH = count($rc['lines']) * $lineH + ($padY * 2);
                        $curSpanH = 0;
                        for ($rr = 0; $rr < $rc['rs']; $rr++) $curSpanH += $rowHeights[$rc['row'] + $rr];
                        if ($neededH > $curSpanH) {
                            $extra = ($neededH - $curSpanH) / $rc['rs'];
                            for ($rr = 0; $rr < $rc['rs']; $rr++) $rowHeights[$rc['row'] + $rr] += $extra;
                        }
                    }
                }

                $rowYOffs = [0];
                $accY = 0;
                for ($r = 0; $r < $numHeaderRows; $r++) {
                    $accY += $rowHeights[$r];
                    $rowYOffs[$r + 1] = $accY;
                }

                foreach ($rawCells as $rc) {
                    $h = 0;
                    for ($rr = 0; $rr < $rc['rs']; $rr++) $h += $rowHeights[$rc['row'] + $rr];
                    $layoutCells[] = [
                        'xOff'  => $rc['xOff'],
                        'yOff'  => $rowYOffs[$rc['row']],
                        'w'     => $rc['w'],
                        'h'     => $h,
                        'row'   => $rc['row'],
                        'lines' => $rc['lines']
                    ];
                }
                return ['totalH' => $accY, 'cells' => $layoutCells];
            }
        }

        // Single-row fallback
        $maxLines = 1;
        $xOff = 0;
        $items = [];
        for ($c = 0; $c < $colCount; $c++) {
            $wLines = $this->wrapLines((string)$headers[$c], $colWidths[$c] - ($padX * 2), $fontSize, true);
            if (count($wLines) > $maxLines) $maxLines = count($wLines);
            $items[] = ['xOff' => $xOff, 'w' => $colWidths[$c], 'lines' => $wLines];
            $xOff += $colWidths[$c];
        }
        $totalH = $maxLines * $lineH + ($padY * 2);
        foreach ($items as $it) {
            $layoutCells[] = [
                'xOff'  => $it['xOff'],
                'yOff'  => 0,
                'w'     => $it['w'],
                'h'     => $totalH,
                'row'   => 0,
                'lines' => $it['lines']
            ];
        }
        return ['totalH' => $totalH, 'cells' => $layoutCells];
    }

    public function drawTable($headers, $rows, $colWidths = [], $alignments = [], $headerRows = []) {
        if (empty($headers)) return;
        $cw = $this->getContentWidth();
        $colCount = count($headers);

        if (empty($colWidths) || count($colWidths) !== $colCount) {
            $colWidths = $this->autoColumnWidths($headers, $rows, $cw);
        }

        $fontSize = ($colCount >= 11) ? 6.8 : (($colCount >= 8) ? 7.4 : (($colCount >= 6) ? 8.0 : 8.5));
        $lineH = $fontSize + 3.0;
        $padX = ($colCount >= 9) ? 3.5 : 4.5;
        $padY = 4.2;

        $headerLayout = $this->resolveHeaderLayout($headers, $headerRows, $colWidths, $fontSize, $lineH, $padX, $padY);
        $headerTotalH = $headerLayout['totalH'];

        $renderHeader = function() use ($headerLayout, $headerTotalH, $fontSize, $lineH, $padX) {
            if ($this->y + $headerTotalH > $this->pageH - $this->marginB) {
                $this->addPage(false);
            }
            $baseY = $this->y;
            $this->setDrawRgb(4, 120, 87, 0.7);
            foreach ($headerLayout['cells'] as $hc) {
                if ((int)$hc['row'] === 0) $this->setFillRgb(6, 95, 70);
                else $this->setFillRgb(15, 118, 110);

                $cx = $this->marginL + $hc['xOff'];
                $cy = $baseY + $hc['yOff'];
                $this->drawRect($cx, $cy, $hc['w'], $hc['h'], 'FD');

                $this->setFont('B', $fontSize);
                $this->setTextRgb(255, 255, 255);
                $textBlockH = count($hc['lines']) * $lineH;
                $ty = $cy + max(2.5, ($hc['h'] - $textBlockH) / 2) + $fontSize - 0.8;
                foreach ($hc['lines'] as $hl) {
                    $this->drawTextLine($cx + $padX, $ty, $hl, 'C', $hc['w'] - ($padX * 2), $fontSize, true);
                    $ty += $lineH;
                }
            }
            $this->y = $baseY + $headerTotalH;
        };

        $renderHeader();

        if (empty($rows)) {
            $this->setFillRgb(255, 255, 255);
            $this->setDrawRgb(203, 213, 225, 0.6);
            $this->drawRect($this->marginL, $this->y, $cw, 22, 'FD');
            $this->setFont('I', $fontSize);
            $this->setTextRgb(100, 116, 139);
            $this->drawTextLine($this->marginL, $this->y + 14, 'Belum ada data untuk ditampilkan.', 'C', $cw, $fontSize, false);
            $this->y += 28;
            return;
        }

        foreach ($rows as $rIdx => $row) {
            // Detect summary/total rows so official tables highlight them cleanly
            $firstNonEmpty = '';
            foreach ($row as $cv) {
                $t = trim((string)$cv);
                if ($t !== '') { $firstNonEmpty = strtolower($t); break; }
            }
            $isSummaryRow = (bool)preg_match('/^(total|jumlah|sub\s*total|rata-?rata)\b/i', $firstNonEmpty);

            $wrappedCells = [];
            $maxLines = 1;
            for ($c = 0; $c < $colCount; $c++) {
                $val = isset($row[$c]) ? (string)$row[$c] : '';
                $wLines = $this->wrapLines($val, $colWidths[$c] - ($padX * 2), $fontSize, $isSummaryRow);
                $wrappedCells[$c] = $wLines;
                if (count($wLines) > $maxLines) $maxLines = count($wLines);
            }

            $isAlt = ($rIdx % 2 === 1);
            $lineCursor = 0;

            // Render row; split cleanly across pages if taller than remaining / page body height
            while ($lineCursor < $maxLines) {
                $avail = ($this->pageH - $this->marginB) - $this->y;
                $minSliceH = $lineH + ($padY * 2);

                if ($avail < $minSliceH) {
                    $this->addPage(false);
                    $renderHeader();
                    $avail = ($this->pageH - $this->marginB) - $this->y;
                }

                $linesLeft = $maxLines - $lineCursor;
                $fullSliceH = $linesLeft * $lineH + ($padY * 2);

                if ($fullSliceH > $avail) {
                    $freshPageMaxH = ($this->pageH - $this->marginB) - ($this->marginT + 22 + $headerTotalH);
                    if ($lineCursor === 0 && $fullSliceH <= $freshPageMaxH) {
                        $this->addPage(false);
                        $renderHeader();
                        continue;
                    }
                    $fitLines = max(1, (int)floor(($avail - ($padY * 2)) / $lineH));
                } else {
                    $fitLines = $linesLeft;
                }

                $sliceH = $fitLines * $lineH + ($padY * 2);
                $x = $this->marginL;
                $this->setDrawRgb(203, 213, 225, 0.55);

                for ($c = 0; $c < $colCount; $c++) {
                    if ($isSummaryRow) $this->setFillRgb(226, 232, 240);
                    elseif ($isAlt) $this->setFillRgb(248, 250, 252);
                    else $this->setFillRgb(255, 255, 255);
                    $this->drawRect($x, $this->y, $colWidths[$c], $sliceH, 'FD');

                    $this->setFont($isSummaryRow ? 'B' : '', $fontSize);
                    $this->setTextRgb(15, 23, 42);
                    $align = isset($alignments[$c]) ? $alignments[$c] : 'L';
                    $ty = $this->y + $padY + $fontSize;
                    $endLine = min(count($wrappedCells[$c]), $lineCursor + $fitLines);
                    for ($li = $lineCursor; $li < $endLine; $li++) {
                        $cl = $wrappedCells[$c][$li];
                        if ($cl !== '') {
                            $this->drawTextLine($x + $padX, $ty, $cl, $align, $colWidths[$c] - ($padX * 2), $fontSize, $isSummaryRow);
                        }
                        $ty += $lineH;
                    }
                    $x += $colWidths[$c];
                }

                // Crisp left/right outer table frame stroke
                $this->setDrawRgb(100, 116, 139, 0.8);
                $this->drawLine($this->marginL, $this->y, $this->marginL, $this->y + $sliceH);
                $this->drawLine($this->marginL + $cw, $this->y, $this->marginL + $cw, $this->y + $sliceH);

                $this->y += $sliceH;
                $lineCursor += $fitLines;

                if ($lineCursor < $maxLines) {
                    $this->addPage(false);
                    $renderHeader();
                }
            }
        }
        // Bottom crisp table rule
        $this->setDrawRgb(100, 116, 139, 0.8);
        $this->drawLine($this->marginL, $this->y, $this->marginL + $cw, $this->y);
        $this->y += 10;
    }

    private function autoColumnWidths($headers, $rows, $totalW) {
        $colCount = count($headers);
        $minW = array_fill(0, $colCount, 30.0);
        $desired = array_fill(0, $colCount, 60.0);

        $sampleCount = min(count($rows), 50);
        for ($c = 0; $c < $colCount; $c++) {
            $hStr = (string)$headers[$c];
            $hLower = strtolower($hStr);
            $lengths = [function_exists('mb_strlen') ? mb_strlen($hStr, 'UTF-8') : strlen($hStr)];
            for ($r = 0; $r < $sampleCount; $r++) {
                $val = isset($rows[$r][$c]) ? (string)$rows[$r][$c] : '';
                $lengths[] = function_exists('mb_strlen') ? mb_strlen($val, 'UTF-8') : strlen($val);
            }
            sort($lengths);
            $p90Len = $lengths[(int)floor((count($lengths) - 1) * 0.90)];

            if ($c === 0 && ($hLower === 'no' || $hLower === 'no.' || $p90Len <= 4)) {
                $minW[$c] = 24.0;
                $desired[$c] = 28.0;
            } elseif (strpos($hLower, '(%)') !== false || strpos($hLower, 'satuan') !== false || strpos($hLower, 'tahun') !== false || preg_match('/\b20\d{2}\b/', $hLower)) {
                $minW[$c] = 36.0;
                $desired[$c] = max(46.0, min(80.0, 26.0 + $p90Len * 3.2));
            } elseif (strpos($hLower, '(rp') !== false || strpos($hLower, 'pagu') !== false || strpos($hLower, 'anggaran') !== false || strpos($hLower, 'realisasi') !== false || strpos($hLower, 'target') !== false || strpos($hLower, 'capaian') !== false) {
                $minW[$c] = 44.0;
                $desired[$c] = max(62.0, min(115.0, 30.0 + $p90Len * 3.6));
            } else {
                $minW[$c] = 48.0;
                $desired[$c] = max(72.0, min(260.0, 36.0 + sqrt(max(1, $p90Len)) * 14.0));
            }
        }

        $sumDesired = array_sum($desired);
        $widths = [];
        for ($c = 0; $c < $colCount; $c++) {
            $widths[$c] = max($minW[$c], ($desired[$c] / max(1, $sumDesired)) * $totalW);
        }

        // Exact normalization so sum === $totalW without exceeding right margin
        $sumW = array_sum($widths);
        if ($sumW > 0) {
            $scale = $totalW / $sumW;
            $acc = 0.0;
            for ($c = 0; $c < $colCount; $c++) {
                if ($c === $colCount - 1) {
                    $widths[$c] = round($totalW - $acc, 2);
                } else {
                    $widths[$c] = round($widths[$c] * $scale, 2);
                    $acc += $widths[$c];
                }
            }
        }
        return $widths;
    }

    public function drawNarrativeBlock($title, $narrativeText) {
        $narrativeText = trim((string)$narrativeText);
        if ($narrativeText === '') return;

        $this->drawSectionHeading($title);
        $cw = $this->getContentWidth();
        $fontSize = 9.2;
        $lineH = 13.8;
        $padX = 12;
        $padY = 10;

        $paras = preg_split("/\r\n|\n|\r/", $narrativeText);
        $allChunks = [];
        foreach ($paras as $p) {
            $p = trim($p);
            if ($p === '') {
                $allChunks[] = ['type' => 'gap', 'lines' => []];
                continue;
            }
            $wrapped = $this->wrapLines($p, $cw - ($padX * 2) - 4, $fontSize, false);
            $allChunks[] = ['type' => 'para', 'lines' => $wrapped];
        }

        // Render inside framed boxes split cleanly across page breaks
        $lineItems = [];
        foreach ($allChunks as $ch) {
            if ($ch['type'] === 'gap') {
                $lineItems[] = '';
            } else {
                foreach ($ch['lines'] as $ln) $lineItems[] = $ln;
                $lineItems[] = '';
            }
        }
        while (!empty($lineItems) && end($lineItems) === '') array_pop($lineItems);
        if (empty($lineItems)) return;

        $idx = 0;
        $total = count($lineItems);
        while ($idx < $total) {
            $avail = ($this->pageH - $this->marginB) - $this->y;
            if ($avail < ($lineH + ($padY * 2))) {
                $this->addPage(false);
                $avail = ($this->pageH - $this->marginB) - $this->y;
            }

            $fitCount = min($total - $idx, max(1, (int)floor(($avail - ($padY * 2)) / $lineH)));
            $slice = array_slice($lineItems, $idx, $fitCount);
            $boxH = count($slice) * $lineH + ($padY * 2);

            $this->setFillRgb(255, 255, 255);
            $this->setDrawRgb(203, 213, 225, 0.85);
            $this->drawRect($this->marginL, $this->y, $cw, $boxH, 'FD');

            $this->setFillRgb(5, 150, 105);
            $this->drawRect($this->marginL, $this->y, 3, $boxH, 'F');

            $this->setFont('', $fontSize);
            $this->setTextRgb(30, 41, 59);
            $ty = $this->y + $padY + $fontSize;
            foreach ($slice as $ln) {
                if ($ln !== '') {
                    $this->drawTextLine($this->marginL + $padX, $ty, $ln, 'L', 0, $fontSize, false);
                }
                $ty += $lineH;
            }

            $this->y += $boxH + 8;
            $idx += $fitCount;
            if ($idx < $total) {
                $this->addPage(false);
            }
        }
    }

    public function output($filename = 'Dokumen_ELKPJ.pdf') {
        $totalPages = count($this->pages);
        $cw = $this->getContentWidth();
        $footerY = $this->pageH - 22;

        for ($i = 0; $i < $totalPages; $i++) {
            $this->currentPage = $i;
            $this->setDrawRgb(148, 163, 184, 0.8);
            $this->drawLine($this->marginL, $footerY - 9, $this->marginL + $cw, $footerY - 9);
            $this->setFont('', 7.8);
            $this->setTextRgb(100, 116, 139);
            $leftTxt = 'Sistem E-LKPJ  |  Pemerintah ' . $this->wilayah;
            $midTxt = $this->tahun !== '' ? 'Tahun Anggaran ' . $this->tahun : '';
            $rightTxt = 'Halaman ' . ($i + 1) . ' dari ' . $totalPages;
            $this->drawTextLine($this->marginL, $footerY + 1, $leftTxt, 'L', 0, 7.8, false);
            if ($midTxt !== '') {
                $this->drawTextLine($this->marginL, $footerY + 1, $midTxt, 'C', $cw, 7.8, false);
            }
            $this->drawTextLine($this->marginL, $footerY + 1, $rightTxt, 'R', $cw, 7.8, false);
        }

        $objects = [];
        $addObj = function($content) use (&$objects) {
            $objects[] = $content;
            return count($objects);
        };

        $catalogId = $addObj('');
        $pagesId = $addObj('');
        $font1Id = $addObj("<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>");
        $font2Id = $addObj("<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>");
        $font3Id = $addObj("<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Oblique /Encoding /WinAnsiEncoding >>");

        $pageIds = [];
        foreach ($this->pages as $stream) {
            $compressed = function_exists('gzcompress') ? gzcompress($stream) : false;
            if ($compressed !== false) {
                $contentObjId = $addObj("<< /Filter /FlateDecode /Length " . strlen($compressed) . " >>\nstream\n" . $compressed . "\nendstream");
            } else {
                $contentObjId = $addObj("<< /Length " . strlen($stream) . " >>\nstream\n" . $stream . "\nendstream");
            }
            $pId = $addObj(sprintf(
                "<< /Type /Page /Parent %d 0 R /MediaBox [0 0 %.2F %.2F] /Resources << /Font << /F1 %d 0 R /F2 %d 0 R /F3 %d 0 R >> >> /Contents %d 0 R >>",
                $pagesId,
                $this->pageW,
                $this->pageH,
                $font1Id,
                $font2Id,
                $font3Id,
                $contentObjId
            ));
            $pageIds[] = $pId;
        }

        $kidsStr = implode(' ', array_map(function($id) { return $id . ' 0 R'; }, $pageIds));
        $objects[$pagesId - 1] = "<< /Type /Pages /Kids [ {$kidsStr} ] /Count " . count($pageIds) . " >>";
        $objects[$catalogId - 1] = "<< /Type /Catalog /Pages {$pagesId} 0 R >>";

        $pdf = "%PDF-1.4\n%\xE2\xE3\xCF\xD3\n";
        $offsets = [0];
        foreach ($objects as $idx => $body) {
            $offsets[] = strlen($pdf);
            $pdf .= ($idx + 1) . " 0 obj\n" . $body . "\nendobj\n";
        }
        $xrefOffset = strlen($pdf);
        $pdf .= "xref\n0 " . (count($objects) + 1) . "\n0000000000 65535 f \n";
        for ($i = 1; $i <= count($objects); $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }
        $pdf .= "trailer\n<< /Size " . (count($objects) + 1) . " /Root {$catalogId} 0 R >>\nstartxref\n{$xrefOffset}\n%%EOF";

        while (ob_get_level() > 0) {
            ob_end_clean();
        }
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . strlen($pdf));
        header('Cache-Control: private, max-age=0, must-revalidate');
        header('Pragma: public');
        echo $pdf;
        exit;
    }
}
