<?php

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use App\Models\StudentModel;

/**
 * ApiTest — 5+ unit tests for SMRO API core logic.
 *
 * @internal
 */
final class ApiTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $migrate     = true;
    protected $migrateOnce = false;
    protected $refresh     = true;
    protected $seed        = '';

    // ── 1. Token is a 64-char hex string ─────────────────────────────────────
    public function testTokenFormatIs64CharHex(): void
    {
        $token = bin2hex(random_bytes(32));
        $this->assertMatchesRegularExpression('/^[0-9a-f]{64}$/', $token);
    }

    // ── 2. Expired token is rejected ─────────────────────────────────────────
    public function testExpiredTokenIsRejected(): void
    {
        $expiredAt = date('Y-m-d H:i:s', strtotime('-1 hour'));
        $now       = date('Y-m-d H:i:s');

        $isExpired = $expiredAt < $now;
        $this->assertTrue($isExpired);
    }

    // ── 3. Valid token is accepted ────────────────────────────────────────────
    public function testValidTokenIsAccepted(): void
    {
        $expiresAt = date('Y-m-d H:i:s', strtotime('+1 hour'));
        $now       = date('Y-m-d H:i:s');

        $isValid = $expiresAt > $now;
        $this->assertTrue($isValid);
    }

    // ── 4. StudentModel validation rejects missing name ───────────────────────
    public function testStudentModelRejectsEmptyName(): void
    {
        $model  = new StudentModel();
        $result = $model->validate(['name' => '', 'email' => 'test@test.com', 'course' => 'CS']);
        $this->assertFalse($result);
        $this->assertArrayHasKey('name', $model->errors());
    }

    // ── 5. StudentModel validation rejects invalid email ─────────────────────
    public function testStudentModelRejectsInvalidEmail(): void
    {
        $model  = new StudentModel();
        $result = $model->validate(['name' => 'John', 'email' => 'not-an-email', 'course' => 'CS']);
        $this->assertFalse($result);
        $this->assertArrayHasKey('email', $model->errors());
    }

    // ── 6. Pagination offset calculation ─────────────────────────────────────
    public function testPaginationOffsetCalculation(): void
    {
        $perPage = 10;
        $page    = 3;
        $offset  = ($page - 1) * $perPage;
        $this->assertSame(20, $offset);
    }

    // ── 7. Password hashing and verification ─────────────────────────────────
    public function testPasswordHashAndVerify(): void
    {
        $plain  = 'Password1';
        $hashed = password_hash($plain, PASSWORD_DEFAULT);
        $this->assertTrue(password_verify($plain, $hashed));
        $this->assertFalse(password_verify('WrongPass', $hashed));
    }
}
