<?php

namespace Tests\Feature\Api;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AdminOrderStatisticsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_order_statistics(): void
    {
        $admin = User::create([
            'name' => 'Admin Toko',
            'email' => 'admin-stats@example.com',
            'password' => 'password123',
            'role' => 'admin',
        ]);

        $customer = User::create([
            'name' => 'Pembeli Satu',
            'email' => 'buyer-stats@example.com',
            'password' => 'password123',
            'role' => 'customer',
        ]);

        Order::create([
            'code' => 'ORD-TEST-001',
            'user_id' => $customer->id,
            'recipient_name' => 'Pembeli Satu',
            'phone' => '08123456789',
            'address' => 'Jl. Sudirman No. 1, Purwokerto',
            'shipping_courier' => 'JNE',
            'shipping_service' => 'REG',
            'shipping_eta' => '2-3 hari',
            'subtotal' => 150000,
            'shipping_cost' => 15000,
            'grand_total' => 165000,
            'status' => 'completed',
            'ordered_at' => now(),
        ]);

        Sanctum::actingAs($admin);

        $response = $this->getJson('/api/v1/admin/orders/statistics');

        $response->assertOk()
            ->assertJsonPath('data.total_orders', 1)
            ->assertJsonPath('data.total_revenue', 165000)
            ->assertJsonPath('data.orders_by_status.completed', 1);
    }

    public function test_customer_cannot_access_admin_order_statistics(): void
    {
        $customer = User::create([
            'name' => 'Pelanggan Biasa',
            'email' => 'regular@example.com',
            'password' => 'password123',
            'role' => 'customer',
        ]);

        Sanctum::actingAs($customer);

        $response = $this->getJson('/api/v1/admin/orders/statistics');

        $response->assertForbidden();
    }
}