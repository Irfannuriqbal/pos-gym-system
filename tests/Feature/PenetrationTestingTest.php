<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Transaction;
use App\Models\SecurityLog;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PenetrationTestingTest extends TestCase
{
    use RefreshDatabase;

    protected $admin;
    protected $kasir1;
    protected $kasir2;
    protected $member;

    protected function setUp(): void
    {
        parent::setUp();

        // Create test users
        $this->admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@test.com',
            'password' => bcrypt('Admin@12345'),
            'role' => 'admin',
            'is_active' => true
        ]);

        $this->kasir1 = User::create([
            'name' => 'Kasir 1',
            'email' => 'kasir1@test.com',
            'password' => bcrypt('Kasir@12345'),
            'role' => 'kasir',
            'is_active' => true
        ]);

        $this->kasir2 = User::create([
            'name' => 'Kasir 2',
            'email' => 'kasir2@test.com',
            'password' => bcrypt('Kasir@12345'),
            'role' => 'kasir',
            'is_active' => true
        ]);

        $this->member = User::create([
            'name' => 'Member Test',
            'email' => 'member@test.com',
            'password' => bcrypt('Member@12345'),
            'role' => 'member',
            'is_active' => true
        ]);

        // Create test products
        Product::create([
            'name' => 'Test Product',
            'price' => 50000,
            'sku' => 'TEST001'
        ]);
    }

    /**
     * ========================================
     * 🔓 IDOR (Insecure Direct Object Reference) Tests
     * ========================================
     */

    /**
     * Test 1: Kasir cannot access another Kasir's transaction
     * @test
     */
    public function test_idor_kasir_cannot_access_other_kasir_transaction()
    {
        // Create transaction for kasir1
        $transaction = Transaction::create([
            'cashier_id' => $this->kasir1->id,
            'total' => 100000,
            'status' => 'completed'
        ]);

        // kasir2 tries to access
        $response = $this->actingAs($this->kasir2)
            ->get(route('pos.show-transaction', $transaction->id));

        // Should be forbidden
        $response->assertStatus(403);

        // Should be logged
        $this->assertDatabaseHas('security_logs', [
            'user_id' => $this->kasir2->id,
            'action' => 'IDOR_ATTEMPT',
            'detected_attack' => true,
            'severity' => 'danger'
        ]);
    }

    /**
     * Test 2: Kasir CAN access their own transaction
     * @test
     */
    public function test_authorized_user_can_access_own_transaction()
    {
        // Create transaction for kasir1
        $transaction = Transaction::create([
            'cashier_id' => $this->kasir1->id,
            'total' => 100000,
            'status' => 'completed'
        ]);

        // kasir1 accesses own transaction
        $response = $this->actingAs($this->kasir1)
            ->get(route('pos.show-transaction', $transaction->id));

        // Should be allowed
        $response->assertStatus(200);
    }

    /**
     * Test 3: Member cannot access other member's profile
     * @test
     */
    public function test_idor_member_cannot_access_other_profile()
    {
        $member2 = User::create([
            'name' => 'Member 2',
            'email' => 'member2@test.com',
            'password' => bcrypt('Member@12345'),
            'role' => 'member',
            'is_active' => true
        ]);

        // Member tries to view other member's profile
        $response = $this->actingAs($this->member)
            ->get(route('membership.show', $member2->id));

        // Should be forbidden
        $response->assertStatus(403);

        // Should be logged as attack
        $this->assertDatabaseHas('security_logs', [
            'user_id' => $this->member->id,
            'detected_attack' => true
        ]);
    }

    /**
     * ========================================
     * 🔒 Privilege Escalation Tests
     * ========================================
     */

    /**
     * Test 4: Kasir cannot access admin routes
     * @test
     */
    public function test_privilege_escalation_kasir_cannot_access_admin_dashboard()
    {
        $response = $this->actingAs($this->kasir1)
            ->get('/admin/security/audit-log');

        $response->assertStatus(403);

        // Should log as privilege escalation attempt
        $this->assertDatabaseHas('security_logs', [
            'user_id' => $this->kasir1->id,
            'action' => 'PRIVILEGE_ESCALATION',
            'detected_attack' => true,
            'severity' => 'critical'
        ]);
    }

    /**
     * Test 5: Kasir cannot escalate role via API parameter
     * @test
     */
    public function test_privilege_escalation_role_parameter_ignored()
    {
        $response = $this->actingAs($this->kasir1)
            ->postJson('/api/users/update-profile', [
                'name' => 'Kasir Upgraded',
                'email' => 'kasir1@test.com',
                'role' => 'admin'  // Try to escalate
            ]);

        // Refresh user from database
        $this->kasir1->refresh();

        // Role should still be kasir
        $this->assertEquals('kasir', $this->kasir1->role);

        // Should be logged
        $this->assertDatabaseHas('security_logs', [
            'user_id' => $this->kasir1->id,
            'action' => 'ATTEMPTED_ROLE_ESCALATION',
            'detected_attack' => true
        ]);
    }

    /**
     * Test 6: Only admin can access admin endpoints
     * @test
     */
    public function test_only_admin_can_access_admin_users_endpoint()
    {
        // Kasir tries
        $response = $this->actingAs($this->kasir1)
            ->get('/admin/users');
        $response->assertStatus(403);

        // Admin can
        $response = $this->actingAs($this->admin)
            ->get('/admin/users');
        $response->assertStatus(200);
    }

    /**
     * ========================================
     * 💰 Price Manipulation Tests
     * ========================================
     */

    /**
     * Test 7: Frontend price is ignored, database price used
     * @test
     */
    public function test_price_manipulation_frontend_price_ignored()
    {
        $product = Product::first();

        $response = $this->actingAs($this->kasir1)
            ->postJson('/kasir/pos/add-item', [
                'product_id' => $product->id,
                'quantity' => 2,
                'price' => 1000  // Try to override price
            ]);

        $response->assertStatus(200);

        // Get the added item
        $item = $response->json('item');

        // Price should be from database (50000), not frontend (1000)
        $this->assertEquals($product->price, $item['unit_price']);
        $this->assertNotEquals(1000, $item['unit_price']);
    }

    /**
     * Test 8: Transaction total mismatch is detected
     * @test
     */
    public function test_price_manipulation_total_mismatch_detected()
    {
        $product = Product::first();

        // Correct: 50000 * 2 = 100000, tax=10000, total=110000
        // Attempt: total=50000
        $response = $this->actingAs($this->kasir1)
            ->postJson('/kasir/pos/complete-transaction', [
                'items' => [
                    [
                        'product_id' => $product->id,
                        'quantity' => 2,
                        'unit_price' => $product->price
                    ]
                ],
                'subtotal' => 100000,
                'tax' => 10000,
                'total' => 50000  // MANIPULATED
            ]);

        // Should be rejected
        $response->assertStatus(400);

        // Should log as price manipulation
        $this->assertDatabaseHas('security_logs', [
            'user_id' => $this->kasir1->id,
            'action' => 'PRICE_MANIPULATION',
            'detected_attack' => true,
            'severity' => 'critical'
        ]);

        // Transaction should NOT be created
        $this->assertDatabaseMissing('transactions', [
            'total' => 50000
        ]);
    }

    /**
     * Test 9: Discount cannot exceed maximum (10%)
     * @test
     */
    public function test_price_manipulation_discount_over_limit()
    {
        $response = $this->actingAs($this->kasir1)
            ->postJson('/kasir/pos/apply-discount', [
                'discount_percentage' => 99
            ]);

        // Should be rejected or capped
        if ($response->status() === 200) {
            $discount = $response->json('discount_percentage');
            $this->assertLessThanOrEqual(10, $discount);
        } else {
            $response->assertStatus(400);
        }
    }

    /**
     * Test 10: Backend recalculates total correctly
     * @test
     */
    public function test_price_calculation_verified_on_backend()
    {
        $product = Product::first();

        // Add items
        $this->actingAs($this->kasir1)
            ->postJson('/kasir/pos/add-item', [
                'product_id' => $product->id,
                'quantity' => 2
            ]);

        // Complete with CORRECT total
        $response = $this->actingAs($this->kasir1)
            ->postJson('/kasir/pos/complete-transaction', [
                'items' => [
                    [
                        'product_id' => $product->id,
                        'quantity' => 2,
                        'unit_price' => $product->price
                    ]
                ],
                'subtotal' => ($product->price * 2),
                'tax' => ($product->price * 2) * 0.1,
                'total' => ($product->price * 2) + (($product->price * 2) * 0.1)
            ]);

        // Should succeed
        $response->assertStatus(200);

        // Verify in database
        $this->assertDatabaseHas('transactions', [
            'total' => ($product->price * 2) + (($product->price * 2) * 0.1)
        ]);
    }

    /**
     * ========================================
     * 📊 Audit Logging Tests
     * ========================================
     */

    /**
     * Test 11: IDOR attempts are logged
     * @test
     */
    public function test_audit_logging_idor_attempts()
    {
        $transaction = Transaction::create([
            'cashier_id' => $this->kasir1->id,
            'total' => 100000,
            'status' => 'completed'
        ]);

        // Attempt IDOR
        $this->actingAs($this->kasir2)
            ->get(route('pos.show-transaction', $transaction->id));

        // Verify logged
        $log = SecurityLog::where([
            'user_id' => $this->kasir2->id,
            'action' => 'IDOR_ATTEMPT'
        ])->first();

        $this->assertNotNull($log);
        $this->assertTrue($log->detected_attack);
        $this->assertEquals('danger', $log->severity);
        $this->assertNotNull($log->ip_address);
        $this->assertNotNull($log->user_agent);
    }

    /**
     * Test 12: Privilege escalation attempts are logged
     * @test
     */
    public function test_audit_logging_privilege_escalation()
    {
        // Attempt privilege escalation
        $this->actingAs($this->kasir1)
            ->get('/admin/security/audit-log');

        // Verify logged
        $log = SecurityLog::where([
            'user_id' => $this->kasir1->id,
            'action' => 'PRIVILEGE_ESCALATION'
        ])->first();

        $this->assertNotNull($log);
        $this->assertTrue($log->detected_attack);
        $this->assertEquals('critical', $log->severity);
    }

    /**
     * Test 13: Price manipulation attempts are logged
     * @test
     */
    public function test_audit_logging_price_manipulation()
    {
        $product = Product::first();

        // Attempt price manipulation
        $this->actingAs($this->kasir1)
            ->postJson('/kasir/pos/complete-transaction', [
                'items' => [
                    [
                        'product_id' => $product->id,
                        'quantity' => 1,
                        'unit_price' => $product->price
                    ]
                ],
                'subtotal' => $product->price,
                'tax' => $product->price * 0.1,
                'total' => 1000  // WRONG
            ]);

        // Verify logged
        $log = SecurityLog::where([
            'user_id' => $this->kasir1->id,
            'action' => 'PRICE_MANIPULATION'
        ])->first();

        $this->assertNotNull($log);
        $this->assertTrue($log->detected_attack);
        $this->assertEquals('critical', $log->severity);
    }

    /**
     * ========================================
     * 🛡️ Security Response Tests
     * ========================================
     */

    /**
     * Test 14: 403 response includes error message
     * @test
     */
    public function test_forbidden_response_has_error_message()
    {
        $transaction = Transaction::create([
            'cashier_id' => $this->kasir1->id,
            'total' => 100000
        ]);

        $response = $this->actingAs($this->kasir2)
            ->get(route('pos.show-transaction', $transaction->id));

        $response->assertStatus(403);
        $this->assertStringContainsString('Unauthorized', $response->content());
    }

    /**
     * Test 15: Redirects to access denied page
     * @test
     */
    public function test_redirect_to_access_denied_page()
    {
        $response = $this->actingAs($this->kasir1)
            ->get('/admin/security/audit-log', [], ['HTTP_ACCEPT' => 'text/html']);

        // Should redirect or return error
        $this->assertTrue(
            $response->status() === 403 ||
                $response->status() === 302
        );
    }
}
