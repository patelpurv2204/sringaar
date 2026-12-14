<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminOrderTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }

    private function customer(): User
    {
        return User::factory()->create(['is_admin' => false]);
    }

    private function order(array $attributes = []): Order
    {
        return Order::create(array_merge([
            'order_reference'  => 'S-20261014-TESTREF1',
            'customer_name'    => 'Ananya Sharma',
            'customer_phone'   => '9876543210',
            'customer_email'   => 'ananya@example.com',
            'customer_address' => '14 Assi Ghat Road, Varanasi',
            'payment_method'   => 'cod',
            'amount'           => 6799,
            'status'           => 'pending',
            'items'            => [
                'lines' => [
                    ['sku' => 'p1', 'name' => 'Royal Purple Kanjivaram Silk Saree', 'qty' => 1, 'price' => 5999],
                ],
                'uplift_pct'  => 10,
                'uplift_ship' => 200,
            ],
        ], $attributes));
    }

    /* ---------------- access control ---------------- */

    public function test_guest_cannot_see_orders(): void
    {
        $this->get('/admin/orders')->assertRedirect(route('login'));
    }

    public function test_non_admin_cannot_see_orders(): void
    {
        $this->actingAs($this->customer())->get('/admin/orders')->assertForbidden();
    }

    public function test_non_admin_cannot_change_order_status(): void
    {
        $order = $this->order();

        $this->actingAs($this->customer())
            ->patch("/admin/orders/{$order->id}/status", ['status' => 'shipped'])
            ->assertForbidden();

        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'pending']);
    }

    /* ---------------- listing ---------------- */

    public function test_admin_sees_placed_orders(): void
    {
        $order = $this->order();

        $this->actingAs($this->admin())
            ->get('/admin/orders')
            ->assertOk()
            ->assertSee($order->order_reference)
            ->assertSee('Ananya Sharma')
            ->assertSee('6,799')
            ->assertSee('Royal Purple Kanjivaram Silk Saree');
    }

    public function test_admin_can_filter_orders_by_status(): void
    {
        $this->order(['order_reference' => 'S-PENDING', 'status' => 'pending']);
        $this->order(['order_reference' => 'S-SHIPPED', 'status' => 'shipped']);

        $this->actingAs($this->admin())
            ->get('/admin/orders?status=shipped')
            ->assertOk()
            ->assertSee('S-SHIPPED')
            ->assertDontSee('S-PENDING');
    }

    public function test_dashboard_surfaces_pending_orders(): void
    {
        $this->order(['status' => 'pending']);

        $this->actingAs($this->admin())
            ->get('/admin')
            ->assertOk()
            ->assertSee('Pending orders')
            ->assertSee('S-20261014-TESTREF1');
    }

    /* ---------------- status updates ---------------- */

    public function test_admin_can_update_an_order_status(): void
    {
        $order = $this->order();

        $this->actingAs($this->admin())
            ->patch("/admin/orders/{$order->id}/status", ['status' => 'shipped'])
            ->assertRedirect();

        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'shipped']);
    }

    public function test_unknown_status_is_rejected(): void
    {
        $order = $this->order();

        $this->actingAs($this->admin())
            ->patch("/admin/orders/{$order->id}/status", ['status' => 'teleported'])
            ->assertSessionHasErrors('status');

        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'pending']);
    }
}
