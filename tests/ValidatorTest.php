<?php

namespace Tests;

use App\Validator;
use PHPUnit\Framework\TestCase;

class ValidatorTest extends TestCase
{
    private Validator $validator;

    protected function setUp(): void
    {
        $this->validator = new Validator();
    }

    // --- Login Validation ---

    public function testValidateLoginInputReturnsNullOnValidInput(): void
    {
        $result = $this->validator->validateLoginInput('user1', 'pass123');
        $this->assertNull($result);
    }

    public function testValidateLoginInputReturnsErrorOnEmptyUsername(): void
    {
        $result = $this->validator->validateLoginInput('', 'pass123');
        $this->assertEquals('empty_fields', $result);
    }

    public function testValidateLoginInputReturnsErrorOnEmptyPassword(): void
    {
        $result = $this->validator->validateLoginInput('user1', '');
        $this->assertEquals('empty_fields', $result);
    }

    public function testValidateLoginInputReturnsErrorOnBothEmpty(): void
    {
        $result = $this->validator->validateLoginInput('', '');
        $this->assertEquals('empty_fields', $result);
    }

    // --- Registration Validation ---

    public function testValidateRegistrationInputReturnsNullOnValidInput(): void
    {
        $result = $this->validator->validateRegistrationInput(
            '12345', 'John', 'XII-A', 'john123', 'secret', 'secret'
        );
        $this->assertNull($result);
    }

    public function testValidateRegistrationInputReturnsErrorOnEmptyNis(): void
    {
        $result = $this->validator->validateRegistrationInput(
            '', 'John', 'XII-A', 'john123', 'secret', 'secret'
        );
        $this->assertEquals('empty_fields', $result);
    }

    public function testValidateRegistrationInputReturnsErrorOnEmptyNama(): void
    {
        $result = $this->validator->validateRegistrationInput(
            '12345', '', 'XII-A', 'john123', 'secret', 'secret'
        );
        $this->assertEquals('empty_fields', $result);
    }

    public function testValidateRegistrationInputReturnsErrorOnEmptyKelas(): void
    {
        $result = $this->validator->validateRegistrationInput(
            '12345', 'John', '', 'john123', 'secret', 'secret'
        );
        $this->assertEquals('empty_fields', $result);
    }

    public function testValidateRegistrationInputReturnsErrorOnEmptyUsername(): void
    {
        $result = $this->validator->validateRegistrationInput(
            '12345', 'John', 'XII-A', '', 'secret', 'secret'
        );
        $this->assertEquals('empty_fields', $result);
    }

    public function testValidateRegistrationInputReturnsErrorOnEmptyPassword(): void
    {
        $result = $this->validator->validateRegistrationInput(
            '12345', 'John', 'XII-A', 'john123', '', ''
        );
        $this->assertEquals('empty_fields', $result);
    }

    public function testValidateRegistrationInputReturnsErrorOnPasswordMismatch(): void
    {
        $result = $this->validator->validateRegistrationInput(
            '12345', 'John', 'XII-A', 'john123', 'secret', 'different'
        );
        $this->assertEquals('password_mismatch', $result);
    }

    // --- Reset Password Validation ---

    public function testValidateResetPasswordInputReturnsNullOnMatch(): void
    {
        $result = $this->validator->validateResetPasswordInput('newpass', 'newpass');
        $this->assertNull($result);
    }

    public function testValidateResetPasswordInputReturnsErrorOnMismatch(): void
    {
        $result = $this->validator->validateResetPasswordInput('newpass', 'other');
        $this->assertEquals('password_mismatch', $result);
    }

    // --- Report Input Validation ---

    public function testValidateReportInputReturnsNullOnValidInput(): void
    {
        $result = $this->validator->validateReportInput('12345', 1, 2, 'Rusak AC', '2024-01-01');
        $this->assertNull($result);
    }

    public function testValidateReportInputReturnsErrorOnEmptyNis(): void
    {
        $result = $this->validator->validateReportInput('', 1, 2, 'Rusak AC', '2024-01-01');
        $this->assertEquals('empty_fields', $result);
    }

    public function testValidateReportInputReturnsErrorOnZeroKategoriLaporan(): void
    {
        $result = $this->validator->validateReportInput('12345', 0, 2, 'Rusak AC', '2024-01-01');
        $this->assertEquals('empty_fields', $result);
    }

    public function testValidateReportInputReturnsErrorOnEmptyIsiAspirasi(): void
    {
        $result = $this->validator->validateReportInput('12345', 1, 2, '', '2024-01-01');
        $this->assertEquals('empty_fields', $result);
    }

    public function testValidateReportInputReturnsErrorOnEmptyTanggal(): void
    {
        $result = $this->validator->validateReportInput('12345', 1, 2, 'Rusak AC', '');
        $this->assertEquals('empty_fields', $result);
    }

    // --- Report Category Validation ---

    public function testValidateReportCategoryKerusakanWithValidSarana(): void
    {
        $result = $this->validator->validateReportCategory(1, 5, '');
        $this->assertNull($result);
    }

    public function testValidateReportCategoryKerusakanWithNullSarana(): void
    {
        $result = $this->validator->validateReportCategory(1, null, '');
        $this->assertEquals('empty_fields', $result);
    }

    public function testValidateReportCategoryKerusakanWithZeroSarana(): void
    {
        $result = $this->validator->validateReportCategory(1, 0, '');
        $this->assertEquals('empty_fields', $result);
    }

    public function testValidateReportCategoryKehilanganWithValidSarana(): void
    {
        $result = $this->validator->validateReportCategory(3, 10, '');
        $this->assertNull($result);
    }

    public function testValidateReportCategoryPengajuanWithValidText(): void
    {
        $result = $this->validator->validateReportCategory(2, null, 'Meja baru');
        $this->assertNull($result);
    }

    public function testValidateReportCategoryPengajuanWithEmptyText(): void
    {
        $result = $this->validator->validateReportCategory(2, null, '');
        $this->assertEquals('empty_fields', $result);
    }

    public function testValidateReportCategoryInvalidCategory(): void
    {
        $result = $this->validator->validateReportCategory(99, 5, 'text');
        $this->assertEquals('empty_fields', $result);
    }

    // --- File Validation ---

    public function testValidateFileExtensionAcceptsJpg(): void
    {
        $this->assertTrue($this->validator->validateFileExtension('photo.jpg'));
    }

    public function testValidateFileExtensionAcceptsJpeg(): void
    {
        $this->assertTrue($this->validator->validateFileExtension('photo.jpeg'));
    }

    public function testValidateFileExtensionAcceptsPng(): void
    {
        $this->assertTrue($this->validator->validateFileExtension('photo.png'));
    }

    public function testValidateFileExtensionAcceptsGif(): void
    {
        $this->assertTrue($this->validator->validateFileExtension('photo.gif'));
    }

    public function testValidateFileExtensionRejectsPdf(): void
    {
        $this->assertFalse($this->validator->validateFileExtension('document.pdf'));
    }

    public function testValidateFileExtensionRejectsExe(): void
    {
        $this->assertFalse($this->validator->validateFileExtension('malware.exe'));
    }

    public function testValidateFileExtensionIsCaseInsensitive(): void
    {
        $this->assertTrue($this->validator->validateFileExtension('photo.JPG'));
    }

    public function testValidateFileSizeAcceptsUnderLimit(): void
    {
        $this->assertTrue($this->validator->validateFileSize(1024 * 1024)); // 1MB
    }

    public function testValidateFileSizeAcceptsExactLimit(): void
    {
        $this->assertTrue($this->validator->validateFileSize(5 * 1024 * 1024));
    }

    public function testValidateFileSizeRejectsOverLimit(): void
    {
        $this->assertFalse($this->validator->validateFileSize(5 * 1024 * 1024 + 1));
    }

    // --- Sarana Input Validation ---

    public function testValidateSaranaInputReturnsTrue(): void
    {
        $this->assertTrue($this->validator->validateSaranaInput(1, 'Kelas', 'Meja', 10, 2, 1));
    }

    public function testValidateSaranaInputRejectZeroKategori(): void
    {
        $this->assertFalse($this->validator->validateSaranaInput(0, 'Kelas', 'Meja', 10, 2, 1));
    }

    public function testValidateSaranaInputRejectEmptyPrasarana(): void
    {
        $this->assertFalse($this->validator->validateSaranaInput(1, '', 'Meja', 10, 2, 1));
    }

    public function testValidateSaranaInputRejectEmptyJenisSarana(): void
    {
        $this->assertFalse($this->validator->validateSaranaInput(1, 'Kelas', '', 10, 2, 1));
    }

    public function testValidateSaranaInputRejectNegativeJumlahBaik(): void
    {
        $this->assertFalse($this->validator->validateSaranaInput(1, 'Kelas', 'Meja', -1, 2, 1));
    }

    public function testValidateSaranaInputRejectNegativeRusakRingan(): void
    {
        $this->assertFalse($this->validator->validateSaranaInput(1, 'Kelas', 'Meja', 10, -1, 1));
    }

    public function testValidateSaranaInputRejectNegativeRusakBerat(): void
    {
        $this->assertFalse($this->validator->validateSaranaInput(1, 'Kelas', 'Meja', 10, 2, -1));
    }

    public function testValidateSaranaInputAcceptsZeroValues(): void
    {
        $this->assertTrue($this->validator->validateSaranaInput(1, 'Kelas', 'Meja', 0, 0, 0));
    }

    // --- Sarana Edit Validation ---

    public function testValidateSaranaEditInputValid(): void
    {
        $this->assertTrue($this->validator->validateSaranaEditInput(1, 10, 2, 1));
    }

    public function testValidateSaranaEditInputRejectZeroId(): void
    {
        $this->assertFalse($this->validator->validateSaranaEditInput(0, 10, 2, 1));
    }

    public function testValidateSaranaEditInputRejectNegativeValues(): void
    {
        $this->assertFalse($this->validator->validateSaranaEditInput(1, -1, 2, 1));
    }
}
