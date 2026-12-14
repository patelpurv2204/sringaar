<?php

namespace Tests\Feature;

use App\Mail\NewOrderNotification;
use App\Mail\OrderBill;
use App\Models\Order;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class OrderBillTest extends TestCase
{
    use RefreshDatabase;

    private function order(array $attributes = []): Order
    {
        return Order::create(array_merge([
            'order_reference'  => 'S-20261014-BILLREF',
            'customer_name'    => 'Ananya Sharma',
            'customer_phone'   => '9876543210',
            'customer_email'   => 'ananya@example.com',
            'customer_address' => '14 Assi Ghat Road, Varanasi 221001',
            'payment_method'   => 'cod',
            'amount'           => 6799,
            'status'           => 'pending',
            'items'            => [
                'lines' => [
                    ['sku' => 'p1', 'name' => 'Royal Purple Kanjivaram Silk Saree', 'qty' => 1, 'price' => 5999],
                    ['sku' => 'p5', 'name' => 'Ivory Gold Kanjivaram Saree', 'qty' => 1, 'price' => 7299],
                ],
                'uplift_pct'  => 10,
                'uplift_ship' => 200,
            ],
        ], $attributes));
    }

    private function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }

    /* ---------------- the printable bill ---------------- */

    public function test_unsigned_bill_url_is_rejected(): void
    {
        $order = $this->order();

        $this->get('/bill/' . $order->id)->assertForbidden();
    }

    public function test_signed_bill_url_renders_the_invoice(): void
    {
        $order = $this->order();

        $this->get(URL::signedRoute('bill', ['order' => $order->id]))
            ->assertOk()
            ->assertSee('BILL', false)
            ->assertSee($order->order_reference, false)
            ->assertSee('Ananya Sharma')
            ->assertSee('14 Assi Ghat Road, Varanasi 221001')
            ->assertSee('Royal Purple Kanjivaram Silk Saree')
            ->assertSee('Ivory Gold Kanjivaram Saree')
            ->assertSee('₹' . number_format($order->amount), false);
    }

    public function test_tampering_with_the_signature_is_rejected(): void
    {
        $order = $this->order();
        $url    = URL::signedRoute('bill', ['order' => $order->id]);

        $this->get($url . 'x')->assertForbidden();
    }

    /* ---------------- bill link handed to the storefront ---------------- */

    public function test_order_api_returns_a_signed_bill_url(): void
    {
        $response = $this->postJson('/api/orders', [
            'name'       => 'Meera Iyer',
            'phone'      => '9123456780',
            'email'      => 'meera@example.com',
            'address'    => '42 Park Street, Kolkata 700016',
            'pay_method' => 'cod',
            'items'      => [['id' => 'p1', 'qty' => 1, 'price' => 5999]],
        ])->assertOk()->assertJsonStructure(['success', 'order_reference', 'bill_url']);

        $order = Order::where('customer_email', 'meera@example.com')->firstOrFail();
        $expected = URL::signedRoute('bill', ['order' => $order->id]);

        $this->assertSame($expected, $response->json('bill_url'));

        // The link the browser is given must actually render the bill.
        $this->get((string) $response->json('bill_url'))->assertOk();
    }

    /* ---------------- notifications ---------------- */

    public function test_owner_notification_goes_to_the_configured_address(): void
    {
        Mail::fake();
        Setting::set('order_notify_email', 'patelpurv71@gmail.com');

        $this->postJson('/api/orders', [
            'name'       => 'Ananya Sharma',
            'phone'      => '9876543210',
            'email'      => 'ananya@example.com',
            'address'    => '12 MG Road, Bengaluru 560001',
            'pay_method' => 'cod',
            'items'      => [['id' => 'p1', 'qty' => 1, 'price' => 5999]],
        ])->assertOk();

        $this->assertSame('patelpurv71@gmail.com', Setting::orderNotifyEmail());

        Mail::assertSent(
            NewOrderNotification::class,
            fn (NewOrderNotification $m) => $m->hasTo('patelpurv71@gmail.com')
        );
    }

    public function test_owner_notification_falls_back_to_the_env_address(): void
    {
        Mail::fake();

        Setting::set('order_notify_email', null); // no dashboard override

        $this->postJson('/api/orders', [
            'name'       => 'Ananya Sharma',
            'phone'      => '9876543210',
            'email'      => 'ananya@example.com',
            'address'    => '12 MG Road, Bengaluru 560001',
            'pay_method' => 'cod',
            'items'      => [['id' => 'p1', 'qty' => 1, 'price' => 5999]],
        ])->assertOk();

        $expected = Setting::orderNotifyEmail();

        $this->assertNotSame('', $expected);
        Mail::assertSent(NewOrderNotification::class, fn (NewOrderNotification $m) => $m->hasTo($expected));
    }

    public function test_emails_link_to_the_printable_bill(): void
    {
        Mail::fake();

        $this->postJson('/api/orders', [
            'name'       => 'Ananya Sharma',
            'phone'      => '9876543210',
            'email'      => 'ananya@example.com',
            'address'    => '12 MG Road, Bengaluru 560001',
            'pay_method' => 'cod',
            'items'      => [['id' => 'p1', 'qty' => 1, 'price' => 5999]],
        ])->assertOk();

        $order = Order::where('customer_email', 'ananya@example.com')->firstOrFail();
        $bill  = URL::signedRoute('bill', ['order' => $order->id]);

        $needle = '/bill/' . $order->id;

        Mail::assertSent(OrderBill::class, fn (OrderBill $m) => str_contains($m->render(), $needle));
        Mail::assertSent(NewOrderNotification::class, fn (NewOrderNotification $m) => str_contains($m->render(), $needle));
    }

    /* ---------------- admin notifications screen ---------------- */

    public function test_guest_cannot_see_notifications_settings(): void
    {
        $this->get('/admin/notifications')->assertRedirect(route('login'));
    }

    public function test_non_admin_cannot_change_notifications(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user)
            ->post('/admin/notifications', ['order_notify_email' => 'thief@example.com'])
            ->assertForbidden();

        $this->assertNotSame('thief@example.com', Setting::orderNotifyEmail());
    }

    public function test_admin_can_set_the_owner_notification_email(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/notifications', [
                'order_notify_email' => 'patelpurv71@gmail.com',
                'invoice_legal_name' => 'Sringaar Saree Atelier',
                'invoice_gstin'      => '09ABCDE1234F1Z5',
                'invoice_note'       => 'Thanks for shopping with us.',
            ])
            ->assertRedirect(route('admin.notifications'))
            ->assertSessionHas('admin_ok');

        $this->assertSame('patelpurv71@gmail.com', Setting::orderNotifyEmail());
        $this->assertSame('Sringaar Saree Atelier', Setting::invoiceLegalName());
        $this->assertSame('09ABCDE1234F1Z5', Setting::invoiceGstin());
        $this->assertSame('Thanks for shopping with us.', Setting::invoiceNote());
    }

    public function test_notifications_form_validates_the_email(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/notifications', ['order_notify_email' => 'not-an-email'])
            ->assertSessionHasErrors('order_notify_email');
    }

    public function test_bill_shows_the_admin_gstin(): void
    {
        Setting::set('invoice_gstin', '09ABCDE1234F1Z5');
        $order = $this->order();

        $this->get(URL::signedRoute('bill', ['order' => $order->id]))
            ->assertOk()
            ->assertSee('09ABCDE1234F1Z5', false)
            ->assertSee('TAX INVOICE', false);
    }
}
