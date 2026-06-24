<?php

namespace Tests;

use App\ReportHelper;
use PHPUnit\Framework\TestCase;

class ReportHelperTest extends TestCase
{
    private ReportHelper $helper;

    protected function setUp(): void
    {
        $this->helper = new ReportHelper();
    }

    // --- Build Aspiration Text ---

    public function testBuildAspirationTextForPengajuan(): void
    {
        $result = $this->helper->buildAspirationText(2, 'Meja Baru', 'Butuh segera');
        $this->assertEquals('[PENGAJUAN BARANG: Meja Baru] Butuh segera', $result);
    }

    public function testBuildAspirationTextForKerusakan(): void
    {
        $result = $this->helper->buildAspirationText(1, '', 'AC rusak');
        $this->assertEquals('AC rusak', $result);
    }

    public function testBuildAspirationTextForKehilangan(): void
    {
        $result = $this->helper->buildAspirationText(3, '', 'Proyektor hilang');
        $this->assertEquals('Proyektor hilang', $result);
    }

    public function testBuildAspirationTextPengajuanWithEmptySaranaText(): void
    {
        $result = $this->helper->buildAspirationText(2, '', 'Butuh segera');
        $this->assertEquals('Butuh segera', $result);
    }

    // --- Damage Update Type ---

    public function testDetermineDamageUpdateTypeRusakRingan(): void
    {
        $this->assertEquals('rusak_ringan', $this->helper->determineDamageUpdateType('Rusak Ringan'));
    }

    public function testDetermineDamageUpdateTypeRusakBerat(): void
    {
        $this->assertEquals('rusak_berat', $this->helper->determineDamageUpdateType('Rusak Berat'));
    }

    public function testDetermineDamageUpdateTypeUnknown(): void
    {
        $this->assertNull($this->helper->determineDamageUpdateType('Baik'));
    }

    public function testDetermineDamageUpdateTypeEmpty(): void
    {
        $this->assertNull($this->helper->determineDamageUpdateType(''));
    }

    // --- Should Update Sarana ---

    public function testShouldUpdateSaranaForKerusakan(): void
    {
        $this->assertTrue($this->helper->shouldUpdateSarana(1));
    }

    public function testShouldUpdateSaranaForPengajuan(): void
    {
        $this->assertFalse($this->helper->shouldUpdateSarana(2));
    }

    public function testShouldUpdateSaranaForKehilangan(): void
    {
        $this->assertFalse($this->helper->shouldUpdateSarana(3));
    }

    // --- Status Badge Class ---

    public function testGetStatusBadgeClassSelesai(): void
    {
        $this->assertEquals('success', $this->helper->getStatusBadgeClass('Selesai'));
    }

    public function testGetStatusBadgeClassProses(): void
    {
        $this->assertEquals('warning', $this->helper->getStatusBadgeClass('Proses'));
    }

    public function testGetStatusBadgeClassMenunggu(): void
    {
        $this->assertEquals('secondary', $this->helper->getStatusBadgeClass('Menunggu'));
    }

    public function testGetStatusBadgeClassUnknown(): void
    {
        $this->assertEquals('secondary', $this->helper->getStatusBadgeClass('Unknown'));
    }

    // --- Can Complete Report ---

    public function testCanCompleteReportWithFeedback(): void
    {
        $this->assertTrue($this->helper->canCompleteReport('Sudah diperbaiki'));
    }

    public function testCanCompleteReportWithoutFeedback(): void
    {
        $this->assertFalse($this->helper->canCompleteReport(null));
    }

    public function testCanCompleteReportWithEmptyFeedback(): void
    {
        $this->assertFalse($this->helper->canCompleteReport(''));
    }

    // --- Truncate Text ---

    public function testTruncateTextShortString(): void
    {
        $this->assertEquals('Hello', $this->helper->truncateText('Hello', 100));
    }

    public function testTruncateTextExactLength(): void
    {
        $this->assertEquals('Hello', $this->helper->truncateText('Hello', 5));
    }

    public function testTruncateTextLongString(): void
    {
        $result = $this->helper->truncateText('Hello World', 5);
        $this->assertEquals('Hello...', $result);
    }

    // --- Generate Photo Filename ---

    public function testGeneratePhotoFilenameHasCorrectExtension(): void
    {
        $filename = $this->helper->generatePhotoFilename('photo.jpg');
        $this->assertStringEndsWith('.jpg', $filename);
    }

    public function testGeneratePhotoFilenameHasCorrectExtensionPng(): void
    {
        $filename = $this->helper->generatePhotoFilename('image.PNG');
        $this->assertStringEndsWith('.png', $filename);
    }

    public function testGeneratePhotoFilenameIsUnique(): void
    {
        $name1 = $this->helper->generatePhotoFilename('photo.jpg');
        $name2 = $this->helper->generatePhotoFilename('photo.jpg');
        $this->assertNotEquals($name1, $name2);
    }

    public function testGeneratePhotoFilenameContainsDatePattern(): void
    {
        $filename = $this->helper->generatePhotoFilename('photo.jpg');
        $this->assertMatchesRegularExpression('/^\d{8}_\d{6}_[a-f0-9]{16}\.jpg$/', $filename);
    }
}
