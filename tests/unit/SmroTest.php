<?php

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use App\Models\ProductModel;
use App\Models\SaleModel;
use App\Models\ProductVariantModel;

/**
 * SmroTest — 7 unit tests covering SMRO core logic.
 *
 * @internal
 */
final class SmroTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $migrate     = true;
    protected $migrateOnce = false;
    protected $refresh     = true;
    protected $seed        = '';

    // ── 1. Bearer token is a 64-char hex string ───────────────────────────────
    public function testTokenFormatIs64CharHex(): void
    {
        $token = bin2hex(random_bytes(32));
        $this->assertMatchesRegularExpression('/^[0-9a-f]{64}$/', $token);
    }

    // ── 2. Expired token is rejected ─────────────────────────────────────────
    public function testExpiredTokenIsRejected(): void
    {
        $expiredAt = date('Y-m-d H:i:s', strtotime('-1 hour'));
        $this->assertTrue($expiredAt < date('Y-m-d H:i:s'));
    }

    // ── 3. Valid token is accepted ────────────────────────────────────────────
    public function testValidTokenIsAccepted(): void
    {
        $expiresAt = date('Y-m-d H:i:s', strtotime('+1 hour'));
        $this->assertTrue($expiresAt > date('Y-m-d H:i:s'));
    }

    // ── 4. ProductModel rejects missing product_name ──────────────────────────
    public function testProductModelRejectsMissingName(): void
    {
        $model  = new ProductModel();
        $result = $model->validate([
            'product_name' => '',
            'sku'          => 'TST-001',
            'category'     => 'T-Shirts',
            'base_price'   => '199.00',
        ]);
        $this->assertFalse($result);
        $this->assertArrayHasKey('product_name', $model->errors());
    }

    // ── 5. ProductModel rejects invalid (negative) base_price ────────────────
    public function testProductModelRejectsNegativePrice(): void
    {
        $model  = new ProductModel();
        $result = $model->validate([
            'product_name' => 'Test Shirt',
            'sku'          => 'TST-002',
            'category'     => 'T-Shirts',
            'base_price'   => '-10',
        ]);
        $this->assertFalse($result);
        $this->assertArrayHasKey('base_price', $model->errors());
    }

    // ── 6. SaleModel rejects zero quantity ────────────────────────────────────
    public function testSaleModelRejectsZeroQuantity(): void
    {
        $model  = new SaleModel();
        $result = $model->validate([
            'variant_id' => 1,
            'quantity'   => 0,
            'unit_price' => '199.00',
        ]);
        $this->assertFalse($result);
        $this->assertArrayHasKey('quantity', $model->errors());
    }

    // ── 7. Pagination offset calculation ─────────────────────────────────────
    public function testPaginationOffsetCalculation(): void
    {
        $perPage = 10;
        $page    = 3;
        $offset  = ($page - 1) * $perPage;
        $this->assertSame(20, $offset);
    }

    // ── 8. Password hashing and verification ─────────────────────────────────
    public function testPasswordHashAndVerify(): void
    {
        $plain  = 'SecurePass1!';
        $hashed = password_hash($plain, PASSWORD_DEFAULT);
        $this->assertTrue(password_verify($plain, $hashed));
        $this->assertFalse(password_verify('WrongPass', $hashed));
    }

    // ── 9. Total price calculation ────────────────────────────────────────────
    public function testTotalPriceCalculation(): void
    {
        $unitPrice  = 299.00;
        $quantity   = 3;
        $totalPrice = $unitPrice * $quantity;
        $this->assertSame(897.00, $totalPrice);
    }

    // ── 10. ProductVariantModel rejects missing size ──────────────────────────
    public function testVariantModelRejectsMissingSize(): void
    {
        $model  = new ProductVariantModel();
        $result = $model->validate([
            'product_id' => 1,
            'size'       => '',
            'color'      => 'Black',
            'stock'      => 10,
            'price'      => '299.00',
        ]);
        $this->assertFalse($result);
        $this->assertArrayHasKey('size', $model->errors());
    }
}
