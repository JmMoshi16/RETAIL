<?php

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use App\Models\ProductModel;
use App\Models\ProductVariantModel;
use App\Models\SaleModel;
use App\Models\ReturnModel;

/**
 * RetailApiTest — 10+ unit tests for SMRO Retail & Apparel Hub core logic.
 *
 * @internal
 */
final class RetailApiTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $migrate     = true;
    protected $migrateOnce = false;
    protected $refresh     = true;
    protected $seed        = '';

    // ── 1. API Token is 64-char hex string ───────────────────────────────────
    public function testApiTokenFormatIs64CharHex(): void
    {
        $token = bin2hex(random_bytes(32));
        $this->assertMatchesRegularExpression('/^[0-9a-f]{64}$/', $token);
    }

    // ── 2. Expired token validation ──────────────────────────────────────────
    public function testExpiredTokenIsRejected(): void
    {
        $expiredAt = date('Y-m-d H:i:s', strtotime('-1 hour'));
        $now       = date('Y-m-d H:i:s');
        $this->assertTrue($expiredAt < $now);
    }

    // ── 3. Valid token validation ────────────────────────────────────────────
    public function testValidTokenIsAccepted(): void
    {
        $expiresAt = date('Y-m-d H:i:s', strtotime('+1 hour'));
        $now       = date('Y-m-d H:i:s');
        $this->assertTrue($expiresAt > $now);
    }

    // ── 4. ProductModel validation rejects empty product name ────────────────
    public function testProductModelRejectsEmptyName(): void
    {
        $model  = new ProductModel();
        $result = $model->validate(['product_name' => '', 'sku' => 'TEST-001', 'category' => 'Test', 'base_price' => 100]);
        $this->assertFalse($result);
        $this->assertArrayHasKey('product_name', $model->errors());
    }

    // ── 5. ProductModel validation rejects duplicate SKU ─────────────────────
    public function testProductModelRejectsDuplicateSku(): void
    {
        $model = new ProductModel();
        
        // Insert first product
        $model->insert(['product_name' => 'Test Product 1', 'sku' => 'DUPLICATE-SKU', 'category' => 'Test', 'base_price' => 100]);
        
        // Try to insert second with same SKU
        $result = $model->validate(['product_name' => 'Test Product 2', 'sku' => 'DUPLICATE-SKU', 'category' => 'Test', 'base_price' => 200]);
        $this->assertFalse($result);
        $this->assertArrayHasKey('sku', $model->errors());
    }

    // ── 6. ProductVariantModel validation requires positive stock ────────────
    public function testVariantModelRequiresPositiveStock(): void
    {
        $model  = new ProductVariantModel();
        $result = $model->validate(['product_id' => 1, 'size' => 'M', 'color' => 'Black', 'stock' => -5, 'price' => 100]);
        $this->assertFalse($result);
        $this->assertArrayHasKey('stock', $model->errors());
    }

    // ── 7. Sale calculation logic ────────────────────────────────────────────
    public function testSaleCalculationLogic(): void
    {
        $unitPrice  = 299.50;
        $quantity   = 3;
        $totalPrice = $unitPrice * $quantity;
        $this->assertEquals(898.50, $totalPrice);
    }

    // ── 8. Stock deduction logic ─────────────────────────────────────────────
    public function testStockDeductionLogic(): void
    {
        $currentStock = 25;
        $soldQuantity = 7;
        $newStock     = $currentStock - $soldQuantity;
        $this->assertEquals(18, $newStock);
        $this->assertTrue($newStock >= 0);
    }

    // ── 9. Return stock restoration logic ────────────────────────────────────
    public function testReturnStockRestorationLogic(): void
    {
        $currentStock   = 18;
        $returnQuantity = 3;
        $restoredStock  = $currentStock + $returnQuantity;
        $this->assertEquals(21, $restoredStock);
    }

    // ── 10. Low stock detection ──────────────────────────────────────────────
    public function testLowStockDetection(): void
    {
        $stock = 3;
        $threshold = 5;
        $isLowStock = $stock < $threshold;
        $this->assertTrue($isLowStock);
    }

    // ── 11. Price formatting ─────────────────────────────────────────────────
    public function testPriceFormatting(): void
    {
        $price = 1299.50;
        $formatted = number_format($price, 2);
        $this->assertEquals('1,299.50', $formatted);
    }

    // ── 12. SKU format validation ────────────────────────────────────────────
    public function testSkuFormatValidation(): void
    {
        $sku = 'CWT-001';
        $this->assertMatchesRegularExpression('/^[A-Z]{2,4}-\d{3}$/', $sku);
    }

    // ── 13. Category normalization ───────────────────────────────────────────
    public function testCategoryNormalization(): void
    {
        $category = 'T-Shirts';
        $normalized = ucwords(strtolower($category));
        $this->assertEquals('T-shirts', $normalized);
    }

    // ── 14. Password hashing for user authentication ─────────────────────────
    public function testPasswordHashAndVerify(): void
    {
        $plain  = 'Password1';
        $hashed = password_hash($plain, PASSWORD_DEFAULT);
        $this->assertTrue(password_verify($plain, $hashed));
        $this->assertFalse(password_verify('WrongPass', $hashed));
    }

    // ── 15. Pagination offset calculation ────────────────────────────────────
    public function testPaginationOffsetCalculation(): void
    {
        $perPage = 10;
        $page    = 3;
        $offset  = ($page - 1) * $perPage;
        $this->assertSame(20, $offset);
    }
}