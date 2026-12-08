<?php

namespace App\Services;

use InvalidArgumentException;

/**
 * Self-contained ISO/IEC 18004 QR Code SVG generator (Byte mode, Error Correction Level M, Versions 1-10).
 */
final class QrCodeGenerator
{
    /**
     * EC Level M specification per version: [maxBytes, blocks: [[count, dataCw, ecCw], ...], alignmentPositions].
     *
     * @var array<int, array{max_bytes: int, blocks: list<array{0: int, 1: int, 2: int}>, align: list<int>}>
     */
    private const array VERSIONS = [
        1 => ['max_bytes' => 14, 'blocks' => [[1, 16, 10]], 'align' => []],
        2 => ['max_bytes' => 26, 'blocks' => [[1, 28, 16]], 'align' => [6, 18]],
        3 => ['max_bytes' => 42, 'blocks' => [[1, 44, 26]], 'align' => [6, 22]],
        4 => ['max_bytes' => 62, 'blocks' => [[2, 32, 18]], 'align' => [6, 26]],
        5 => ['max_bytes' => 84, 'blocks' => [[2, 43, 24]], 'align' => [6, 30]],
        6 => ['max_bytes' => 106, 'blocks' => [[4, 27, 16]], 'align' => [6, 34]],
        7 => ['max_bytes' => 122, 'blocks' => [[4, 31, 18]], 'align' => [6, 22, 38]],
        8 => ['max_bytes' => 152, 'blocks' => [[2, 38, 22], [2, 39, 22]], 'align' => [6, 24, 42]],
        9 => ['max_bytes' => 180, 'blocks' => [[3, 36, 22], [2, 37, 22]], 'align' => [6, 26, 46]],
        10 => ['max_bytes' => 213, 'blocks' => [[4, 43, 26], [1, 44, 26]], 'align' => [6, 28, 50]],
    ];

    /** @var list<int> */
    private array $gfExp = [];

    /** @var list<int> */
    private array $gfLog = [];

    public function __construct()
    {
        $this->initGaloisTables();
    }

    public function toSvg(string $payload, int $sizePx = 220, string $darkColor = '#2D211B', string $lightColor = '#FFFFFF'): string
    {
        $matrix = $this->buildMatrix($payload);
        $modules = count($matrix);
        $quietZone = 2;
        $viewSize = $modules + ($quietZone * 2);

        $paths = [];
        for ($r = 0; $r < $modules; $r++) {
            for ($c = 0; $c < $modules; $c++) {
                if ($matrix[$r][$c]) {
                    $x = $c + $quietZone;
                    $y = $r + $quietZone;
                    $paths[] = "M{$x},{$y}h1v1h-1z";
                }
            }
        }

        $d = implode('', $paths);
        $escapedDark = htmlspecialchars($darkColor, ENT_QUOTES, 'UTF-8');
        $escapedLight = htmlspecialchars($lightColor, ENT_QUOTES, 'UTF-8');

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 {$viewSize} {$viewSize}" width="{$sizePx}" height="{$sizePx}" shape-rendering="crispEdges" role="img" aria-label="QR Code">
  <rect width="{$viewSize}" height="{$viewSize}" fill="{$escapedLight}"/>
  <path d="{$d}" fill="{$escapedDark}"/>
</svg>
SVG;
    }

    /**
     * @return list<list<bool>>
     */
    public function buildMatrix(string $payload): array
    {
        $byteLength = strlen($payload);
        $version = $this->selectVersion($byteLength);
        $spec = self::VERSIONS[$version];

        $totalDataCw = 0;
        foreach ($spec['blocks'] as [$count, $dataCw, $ecCw]) {
            $totalDataCw += $count * $dataCw;
        }

        $codewords = $this->encodeDataCodewords($payload, $version, $totalDataCw);
        $finalStream = $this->interleaveBlocks($codewords, $spec['blocks']);

        $size = ($version * 4) + 17;
        $matrix = array_fill(0, $size, array_fill(0, $size, false));
        $reserved = array_fill(0, $size, array_fill(0, $size, false));

        $this->placeFunctionPatterns($matrix, $reserved, $version, $size, $spec['align']);
        $this->placeDataBits($matrix, $reserved, $finalStream, $size);

        $bestMask = 0;
        $bestPenalty = PHP_INT_MAX;
        $bestMatrix = $matrix;

        for ($mask = 0; $mask < 8; $mask++) {
            $candidate = $this->applyMask($matrix, $reserved, $size, $mask);
            $this->placeFormatInfo($candidate, $size, $mask);
            if ($version >= 7) {
                $this->placeVersionInfo($candidate, $version, $size);
            }
            $penalty = $this->evaluatePenalty($candidate, $size);
            if ($penalty < $bestPenalty) {
                $bestPenalty = $penalty;
                $bestMask = $mask;
                $bestMatrix = $candidate;
            }
        }

        return $bestMatrix;
    }

    private function selectVersion(int $byteLength): int
    {
        foreach (self::VERSIONS as $version => $spec) {
            if ($byteLength <= $spec['max_bytes']) {
                return $version;
            }
        }

        throw new InvalidArgumentException("QR payload length ({$byteLength} bytes) exceeds supported limit (213 bytes).");
    }

    /**
     * @return list<int>
     */
    private function encodeDataCodewords(string $payload, int $version, int $totalDataCw): array
    {
        $bits = [];
        $pushBits = function (int $value, int $length) use (&$bits): void {
            for ($i = $length - 1; $i >= 0; $i--) {
                $bits[] = ($value >> $i) & 1;
            }
        };

        // Byte mode indicator: 0100
        $pushBits(0b0100, 4);

        $lengthBits = $version >= 10 ? 16 : 8;
        $len = strlen($payload);
        $pushBits($len, $lengthBits);

        for ($i = 0; $i < $len; $i++) {
            $pushBits(ord($payload[$i]), 8);
        }

        $maxDataBits = $totalDataCw * 8;
        $terminator = min(4, $maxDataBits - count($bits));
        for ($i = 0; $i < $terminator; $i++) {
            $bits[] = 0;
        }

        while (count($bits) % 8 !== 0) {
            $bits[] = 0;
        }

        $codewords = [];
        $bitCount = count($bits);
        for ($i = 0; $i < $bitCount; $i += 8) {
            $byte = 0;
            for ($b = 0; $b < 8; $b++) {
                $byte = ($byte << 1) | $bits[$i + $b];
            }
            $codewords[] = $byte;
        }

        $padBytes = [0xEC, 0x11];
        $padIndex = 0;
        while (count($codewords) < $totalDataCw) {
            $codewords[] = $padBytes[$padIndex % 2];
            $padIndex++;
        }

        return $codewords;
    }

    /**
     * @param  list<int>  $dataCodewords
     * @param  list<array{0: int, 1: int, 2: int}>  $blockSpecs
     * @return list<int>
     */
    private function interleaveBlocks(array $dataCodewords, array $blockSpecs): array
    {
        $dataBlocks = [];
        $ecBlocks = [];
        $offset = 0;
        $maxDataLen = 0;
        $maxEcLen = 0;

        foreach ($blockSpecs as [$count, $dataCw, $ecCw]) {
            for ($i = 0; $i < $count; $i++) {
                $block = array_slice($dataCodewords, $offset, $dataCw);
                $offset += $dataCw;
                $dataBlocks[] = $block;
                $ecBlocks[] = $this->computeReedSolomon($block, $ecCw);
                $maxDataLen = max($maxDataLen, $dataCw);
                $maxEcLen = max($maxEcLen, $ecCw);
            }
        }

        $result = [];
        for ($i = 0; $i < $maxDataLen; $i++) {
            foreach ($dataBlocks as $block) {
                if (isset($block[$i])) {
                    $result[] = $block[$i];
                }
            }
        }

        for ($i = 0; $i < $maxEcLen; $i++) {
            foreach ($ecBlocks as $block) {
                if (isset($block[$i])) {
                    $result[] = $block[$i];
                }
            }
        }

        return $result;
    }

    private function initGaloisTables(): void
    {
        $this->gfExp = array_fill(0, 512, 0);
        $this->gfLog = array_fill(0, 256, 0);
        $x = 1;
        for ($i = 0; $i < 255; $i++) {
            $this->gfExp[$i] = $x;
            $this->gfLog[$x] = $i;
            $x <<= 1;
            if ($x & 0x100) {
                $x ^= 0x11D;
            }
        }
        for ($i = 255; $i < 512; $i++) {
            $this->gfExp[$i] = $this->gfExp[$i - 255];
        }
    }

    private function gfMul(int $a, int $b): int
    {
        if ($a === 0 || $b === 0) {
            return 0;
        }

        return $this->gfExp[$this->gfLog[$a] + $this->gfLog[$b]];
    }

    /**
     * @param  list<int>  $data
     * @return list<int>
     */
    private function computeReedSolomon(array $data, int $ecCount): array
    {
        $gen = [1];
        for ($i = 0; $i < $ecCount; $i++) {
            $next = array_fill(0, count($gen) + 1, 0);
            $factor = $this->gfExp[$i];
            foreach ($gen as $j => $coef) {
                $next[$j] ^= $coef;
                $next[$j + 1] ^= $this->gfMul($coef, $factor);
            }
            $gen = $next;
        }

        $buffer = array_merge($data, array_fill(0, $ecCount, 0));
        $dataLen = count($data);
        for ($i = 0; $i < $dataLen; $i++) {
            $coef = $buffer[$i];
            if ($coef !== 0) {
                for ($j = 0; $j <= $ecCount; $j++) {
                    $buffer[$i + $j] ^= $this->gfMul($gen[$j], $coef);
                }
            }
        }

        return array_slice($buffer, $dataLen);
    }

    /**
     * @param  list<list<bool>>  $matrix
     * @param  list<list<bool>>  $reserved
     * @param  list<int>  $alignPositions
     */
    private function placeFunctionPatterns(array &$matrix, array &$reserved, int $version, int $size, array $alignPositions): void
    {
        $this->placeFinderPattern($matrix, $reserved, 0, 0, $size);
        $this->placeFinderPattern($matrix, $reserved, 0, $size - 7, $size);
        $this->placeFinderPattern($matrix, $reserved, $size - 7, 0, $size);

        // Timing patterns
        for ($i = 8; $i < $size - 8; $i++) {
            $dark = ($i % 2) === 0;
            $matrix[6][$i] = $dark;
            $reserved[6][$i] = true;
            $matrix[$i][6] = $dark;
            $reserved[$i][6] = true;
        }

        // Alignment patterns
        foreach ($alignPositions as $r) {
            foreach ($alignPositions as $c) {
                if (($r <= 8 && $c <= 8) || ($r <= 8 && $c >= $size - 8) || ($r >= $size - 8 && $c <= 8)) {
                    continue;
                }
                $this->placeAlignmentPattern($matrix, $reserved, $r, $c);
            }
        }

        // Dark module
        $matrix[(4 * $version) + 9][8] = true;
        $reserved[(4 * $version) + 9][8] = true;

        // Reserve format info strips
        for ($i = 0; $i < 9; $i++) {
            if ($i !== 6) {
                $reserved[8][$i] = true;
                $reserved[$i][8] = true;
            }
        }
        for ($i = $size - 8; $i < $size; $i++) {
            $reserved[8][$i] = true;
            $reserved[$i][8] = true;
        }

        // Reserve version info areas for V7+
        if ($version >= 7) {
            for ($i = 0; $i < 6; $i++) {
                for ($j = 0; $j < 3; $j++) {
                    $reserved[$i][$size - 11 + $j] = true;
                    $reserved[$size - 11 + $j][$i] = true;
                }
            }
        }
    }

    /**
     * @param  list<list<bool>>  $matrix
     * @param  list<list<bool>>  $reserved
     */
    private function placeFinderPattern(array &$matrix, array &$reserved, int $top, int $left, int $size): void
    {
        for ($dr = -1; $dr <= 7; $dr++) {
            for ($dc = -1; $dc <= 7; $dc++) {
                $r = $top + $dr;
                $c = $left + $dc;
                if ($r < 0 || $r >= $size || $c < 0 || $c >= $size) {
                    continue;
                }
                $reserved[$r][$c] = true;
                if ($dr === -1 || $dr === 7 || $dc === -1 || $dc === 7) {
                    $matrix[$r][$c] = false;
                } elseif ($dr === 0 || $dr === 6 || $dc === 0 || $dc === 6 || ($dr >= 2 && $dr <= 4 && $dc >= 2 && $dc <= 4)) {
                    $matrix[$r][$c] = true;
                } else {
                    $matrix[$r][$c] = false;
                }
            }
        }
    }

    /**
     * @param  list<list<bool>>  $matrix
     * @param  list<list<bool>>  $reserved
     */
    private function placeAlignmentPattern(array &$matrix, array &$reserved, int $centerRow, int $centerCol): void
    {
        for ($dr = -2; $dr <= 2; $dr++) {
            for ($dc = -2; $dc <= 2; $dc++) {
                $r = $centerRow + $dr;
                $c = $centerCol + $dc;
                $reserved[$r][$c] = true;
                $matrix[$r][$c] = (max(abs($dr), abs($dc)) !== 1);
            }
        }
    }

    /**
     * @param  list<list<bool>>  $matrix
     * @param  list<list<bool>>  $reserved
     * @param  list<int>  $stream
     */
    private function placeDataBits(array &$matrix, array $reserved, array $stream, int $size): void
    {
        $totalBits = count($stream) * 8;
        $bitIdx = 0;
        $upward = true;

        for ($col = $size - 1; $col >= 1; $col -= 2) {
            if ($col === 6) {
                $col--;
            }

            for ($step = 0; $step < $size; $step++) {
                $row = $upward ? ($size - 1 - $step) : $step;
                for ($dx = 0; $dx <= 1; $dx++) {
                    $c = $col - $dx;
                    if ($reserved[$row][$c]) {
                        continue;
                    }
                    $bit = false;
                    if ($bitIdx < $totalBits) {
                        $byte = $stream[intdiv($bitIdx, 8)];
                        $bit = (($byte >> (7 - ($bitIdx % 8))) & 1) === 1;
                        $bitIdx++;
                    }
                    $matrix[$row][$c] = $bit;
                }
            }

            $upward = ! $upward;
        }
    }

    /**
     * @param  list<list<bool>>  $matrix
     * @param  list<list<bool>>  $reserved
     * @return list<list<bool>>
     */
    private function applyMask(array $matrix, array $reserved, int $size, int $mask): array
    {
        $result = $matrix;
        for ($r = 0; $r < $size; $r++) {
            for ($c = 0; $c < $size; $c++) {
                if ($reserved[$r][$c]) {
                    continue;
                }
                $invert = match ($mask) {
                    0 => (($r + $c) % 2) === 0,
                    1 => ($r % 2) === 0,
                    2 => ($c % 3) === 0,
                    3 => (($r + $c) % 3) === 0,
                    4 => ((intdiv($r, 2) + intdiv($c, 3)) % 2) === 0,
                    5 => (($r * $c) % 2 + ($r * $c) % 3) === 0,
                    6 => (((($r * $c) % 2) + (($r * $c) % 3)) % 2) === 0,
                    7 => (((($r + $c) % 2) + (($r * $c) % 3)) % 2) === 0,
                    default => false,
                };
                if ($invert) {
                    $result[$r][$c] = ! $result[$r][$c];
                }
            }
        }

        return $result;
    }

    /**
     * @param  list<list<bool>>  $matrix
     */
    private function placeFormatInfo(array &$matrix, int $size, int $mask): void
    {
        // EC Level M = 00
        $data = (0b00 << 3) | $mask;
        $rem = $data << 10;
        for ($i = 14; $i >= 10; $i--) {
            if (($rem >> $i) & 1) {
                $rem ^= (0x537 << ($i - 10));
            }
        }
        $bits = (($data << 10) | $rem) ^ 0x5412;

        $coords1 = [
            [8, 0], [8, 1], [8, 2], [8, 3], [8, 4], [8, 5], [8, 7], [8, 8],
            [7, 8], [5, 8], [4, 8], [3, 8], [2, 8], [1, 8], [0, 8],
        ];

        for ($i = 0; $i < 15; $i++) {
            $dark = (($bits >> (14 - $i)) & 1) === 1;
            [$r1, $c1] = $coords1[$i];
            $matrix[$r1][$c1] = $dark;

            if ($i < 7) {
                $matrix[$size - 1 - $i][8] = $dark;
            } else {
                $matrix[8][$size - 15 + $i] = $dark;
            }
        }
    }

    /**
     * @param  list<list<bool>>  $matrix
     */
    private function placeVersionInfo(array &$matrix, int $version, int $size): void
    {
        $rem = $version << 12;
        for ($i = 17; $i >= 12; $i--) {
            if (($rem >> $i) & 1) {
                $rem ^= (0x1F25 << ($i - 12));
            }
        }
        $bits = ($version << 12) | $rem;

        for ($i = 0; $i < 18; $i++) {
            $dark = (($bits >> $i) & 1) === 1;
            $r = intdiv($i, 3);
            $c = $size - 11 + ($i % 3);
            $matrix[$r][$c] = $dark;
            $matrix[$c][$r] = $dark;
        }
    }

    /**
     * @param  list<list<bool>>  $matrix
     */
    private function evaluatePenalty(array $matrix, int $size): int
    {
        $penalty = 0;

        // Rule 1: 5+ consecutive same-color modules in rows/cols
        for ($r = 0; $r < $size; $r++) {
            $runColor = $matrix[$r][0];
            $runLen = 1;
            for ($c = 1; $c < $size; $c++) {
                if ($matrix[$r][$c] === $runColor) {
                    $runLen++;
                } else {
                    if ($runLen >= 5) {
                        $penalty += $runLen - 2;
                    }
                    $runColor = $matrix[$r][$c];
                    $runLen = 1;
                }
            }
            if ($runLen >= 5) {
                $penalty += $runLen - 2;
            }
        }

        for ($c = 0; $c < $size; $c++) {
            $runColor = $matrix[0][$c];
            $runLen = 1;
            for ($r = 1; $r < $size; $r++) {
                if ($matrix[$r][$c] === $runColor) {
                    $runLen++;
                } else {
                    if ($runLen >= 5) {
                        $penalty += $runLen - 2;
                    }
                    $runColor = $matrix[$r][$c];
                    $runLen = 1;
                }
            }
            if ($runLen >= 5) {
                $penalty += $runLen - 2;
            }
        }

        // Rule 2: 2x2 blocks of same color
        for ($r = 0; $r < $size - 1; $r++) {
            for ($c = 0; $c < $size - 1; $c++) {
                $color = $matrix[$r][$c];
                if ($matrix[$r][$c + 1] === $color && $matrix[$r + 1][$c] === $color && $matrix[$r + 1][$c + 1] === $color) {
                    $penalty += 3;
                }
            }
        }

        return $penalty;
    }
}
