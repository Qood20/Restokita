<?php

namespace Tests\Unit;

use App\Services\QrCodeGenerator;
use PHPUnit\Framework\TestCase;

class QrCodeGeneratorTest extends TestCase
{
    public function test_it_generates_valid_svg_qr_code_for_table_url(): void
    {
        $generator = new QrCodeGenerator;
        $svg = $generator->toSvg('http://localhost:8000/pesan/AbCdEfGhIjKlMnOpQrStUvWxYz123456', 180);

        $this->assertStringStartsWith('<svg ', $svg);
        $this->assertStringContainsString('viewBox="0 0 ', $svg);
        $this->assertStringContainsString('<path d="M', $svg);
    }

    public function test_it_builds_square_matrix_with_expected_finder_pattern(): void
    {
        $generator = new QrCodeGenerator;
        $matrix = $generator->buildMatrix('https://restokita.test/pesan/token1234567890');

        $size = count($matrix);
        $this->assertGreaterThanOrEqual(21, $size);
        $this->assertCount($size, $matrix[0]);

        // Top-left finder pattern outer & inner dark modules
        $this->assertTrue($matrix[0][0]);
        $this->assertTrue($matrix[0][6]);
        $this->assertTrue($matrix[6][0]);
        $this->assertFalse($matrix[1][1]);
        $this->assertTrue($matrix[3][3]);
    }
}
