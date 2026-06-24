<?php

namespace Tests;

use App\SaranaHelper;
use PHPUnit\Framework\TestCase;

class SaranaHelperTest extends TestCase
{
    private SaranaHelper $helper;

    protected function setUp(): void
    {
        $this->helper = new SaranaHelper();
    }

    // --- Redirect Page Mapping ---

    public function testGetRedirectPageForKelas(): void
    {
        $this->assertEquals('sarana_kelas', $this->helper->getRedirectPage(1));
    }

    public function testGetRedirectPageForPerpustakaan(): void
    {
        $this->assertEquals('sarana_perpustakaan', $this->helper->getRedirectPage(2));
    }

    public function testGetRedirectPageForLabKomputer(): void
    {
        $this->assertEquals('sarana_labkomputer', $this->helper->getRedirectPage(3));
    }

    public function testGetRedirectPageForLapangan(): void
    {
        $this->assertEquals('sarana_lapangan', $this->helper->getRedirectPage(4));
    }

    public function testGetRedirectPageForToilet(): void
    {
        $this->assertEquals('sarana_toilet', $this->helper->getRedirectPage(5));
    }

    public function testGetRedirectPageForUnknownCategory(): void
    {
        $this->assertEquals('sarana_kelas', $this->helper->getRedirectPage(99));
    }

    public function testGetRedirectPageForZero(): void
    {
        $this->assertEquals('sarana_kelas', $this->helper->getRedirectPage(0));
    }

    // --- Page Map ---

    public function testGetPageMapContainsAllCategories(): void
    {
        $map = $this->helper->getPageMap();
        $this->assertCount(5, $map);
        $this->assertArrayHasKey(1, $map);
        $this->assertArrayHasKey(5, $map);
    }

    // --- Build Redirect URL ---

    public function testBuildRedirectUrlDefault(): void
    {
        $url = $this->helper->buildRedirectUrl(1);
        $this->assertEquals('/pengaduan-sarana/admin/index.php?page=sarana_kelas', $url);
    }

    public function testBuildRedirectUrlCustomBasePath(): void
    {
        $url = $this->helper->buildRedirectUrl(2, '/admin/index.php');
        $this->assertEquals('/admin/index.php?page=sarana_perpustakaan', $url);
    }

    public function testBuildRedirectUrlUnknownCategoryFallsBack(): void
    {
        $url = $this->helper->buildRedirectUrl(99);
        $this->assertEquals('/pengaduan-sarana/admin/index.php?page=sarana_kelas', $url);
    }

    // --- Calculate Total ---

    public function testCalculateTotalNormal(): void
    {
        $this->assertEquals(13, $this->helper->calculateTotal(10, 2, 1));
    }

    public function testCalculateTotalAllZeros(): void
    {
        $this->assertEquals(0, $this->helper->calculateTotal(0, 0, 0));
    }

    public function testCalculateTotalOnlyGood(): void
    {
        $this->assertEquals(50, $this->helper->calculateTotal(50, 0, 0));
    }

    // --- Calculate Damage Percentage ---

    public function testCalculateDamagePercentageNormal(): void
    {
        $this->assertEquals(30.0, $this->helper->calculateDamagePercentage(2, 1, 10));
    }

    public function testCalculateDamagePercentageZeroTotal(): void
    {
        $this->assertEquals(0.0, $this->helper->calculateDamagePercentage(2, 1, 0));
    }

    public function testCalculateDamagePercentageNoDamage(): void
    {
        $this->assertEquals(0.0, $this->helper->calculateDamagePercentage(0, 0, 10));
    }

    public function testCalculateDamagePercentageAllDamaged(): void
    {
        $this->assertEquals(100.0, $this->helper->calculateDamagePercentage(5, 5, 10));
    }

    // --- Adjust After Damage Report ---

    public function testAdjustAfterDamageReportRusakRingan(): void
    {
        $result = $this->helper->adjustAfterDamageReport(10, 2, 1, 'Rusak Ringan');
        $this->assertEquals(9, $result['jumlah_baik']);
        $this->assertEquals(3, $result['jumlah_rusak_ringan']);
        $this->assertEquals(1, $result['jumlah_rusak_berat']);
    }

    public function testAdjustAfterDamageReportRusakBerat(): void
    {
        $result = $this->helper->adjustAfterDamageReport(10, 2, 1, 'Rusak Berat');
        $this->assertEquals(9, $result['jumlah_baik']);
        $this->assertEquals(2, $result['jumlah_rusak_ringan']);
        $this->assertEquals(2, $result['jumlah_rusak_berat']);
    }

    public function testAdjustAfterDamageReportUnknownKondisi(): void
    {
        $result = $this->helper->adjustAfterDamageReport(10, 2, 1, 'Baik');
        $this->assertEquals(10, $result['jumlah_baik']);
        $this->assertEquals(2, $result['jumlah_rusak_ringan']);
        $this->assertEquals(1, $result['jumlah_rusak_berat']);
    }

    public function testAdjustAfterDamageReportDoesNotGoNegative(): void
    {
        $result = $this->helper->adjustAfterDamageReport(0, 2, 1, 'Rusak Ringan');
        $this->assertEquals(0, $result['jumlah_baik']);
        $this->assertEquals(3, $result['jumlah_rusak_ringan']);
    }

    public function testAdjustAfterDamageReportFromZeroRusakBerat(): void
    {
        $result = $this->helper->adjustAfterDamageReport(0, 2, 1, 'Rusak Berat');
        $this->assertEquals(0, $result['jumlah_baik']);
        $this->assertEquals(2, $result['jumlah_rusak_berat']);
    }
}
