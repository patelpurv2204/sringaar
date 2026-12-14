<?php

namespace Tests\Feature;

use App\Mail\NewOrderNotification;
use App\Mail\OrderBill;
use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class OrderEmailTest extends TestCase
{
    use RefreshDatabase;

    private function seedProducts(): void
    {
        Product::create(['name' => 'Ruby Silk Saree', 'sku' => 'p10', 'price' => 1000, 'status' => 1]);
        Product::create(['name' => 'Chiffon Dream', 'sku' => 'p11', 'price' => 500, 'status' => 1]);
    }

    private function codPayload(array $overrides = []): array
    {
        return array_merge([
            'name'     => 'Ananya Sharma',
            'phone'    => '9876543210',
            'email'    => 'ananya@example.com',
            'address'  => '12 MG Road, Bengaluru 560001',
            'items'    => [
                ['id' => 'p10', 'price' => 1000, 'qty' => 2],
                ['id' => 'p11', 'price' => 500, 'qty' => 1],
            ],
            'pay_method' => 'cod',
        ], $overrides);
    }

    private function expectedAmount(array $items): int
    {
        $base = array_sum(array_map(fn ($i) => $i['price'] * $i['qty'], $items));

        return (int) ceil($base * (1 + (float) Setting::upliftPct() / 100)) + (int) Setting::upliftShip();
    }

    /* ---------------- COD / UPI / Card orders ---------------- */

    public function test_cod_order_is_recorded_and_both_emails_are_sent(): void
    {
        Mail::fake();
        $this->seedProducts();

        $this->postJson('/api/orders', $this->codPayload())
            ->assertOk()
            ->assertJson(['success' => true]);

        $order = Order::where('customer_email', 'ananya@example.com')->firstOrFail();

        $this->assertSame('cod', $order->payment_method);
        $this->assertSame('pending', $order->status);
        $this->assertNotEmpty($order->order_reference);
        $this->assertSame($this->expectedAmount($this->codPayload()['items']), $order->amount);

        // Items snapshot carries catalogue names for the bill.
        $lines = $order->lines();
        $this->assertSame('Ruby Silk Saree', $lines[0]['name']);
        $this->assertSame('Chiffon Dream', $lines[1]['name']);

        Mail::assertSent(OrderBill::class, fn (OrderBill $m) => $m->hasTo('ananya@example.com'));
        Mail::assertSent(NewOrderNotification::class, fn (NewOrderNotification $m) => $m->hasTo(env('ADMIN_EMAIL', 'admin@sringaar.in')));
    }

    public function test_customer_bill_contains_items_totals_and_reference(): void
    {
        Mail::fake();
        $this->seedProducts();

        $this->postJson('/api/orders', $this->codPayload())->assertOk();

        $order = Order::where('customer_email', 'ananya@example.com')->firstOrFail();

        Mail::assertSent(OrderBill::class, function (OrderBill $m) use ($order) {
            $html = $m->render();

            return str_contains($html, 'Ruby Silk Saree')
                && str_contains($html, 'Chiffon Dream')
                && str_contains($html, $order->order_reference)
                && str_contains($html, 'Total paid')
                && str_contains($html, '₹' . number_format((float) $order->amount, 0));
        });
    }

    public function test_admin_notification_names_the_customer_and_their_order(): void
    {
        Mail::fake();
        $this->seedProducts();

        $this->postJson('/api/orders', $this->codPayload())->assertOk();

        $order = Order::where('customer_email', 'ananya@example.com')->firstOrFail();

        Mail::assertSent(NewOrderNotification::class, function (NewOrderNotification $m) use ($order) {
            $html = $m->render(); // runs build(), which sets the subject
            $subject = (string) $m->subject;

            return str_contains($subject, $order->order_reference)
                && str_contains($subject, 'Ananya Sharma')
                && str_contains($html, 'ananya@example.com')
                && str_contains($html, '9876543210')
                && str_contains($html, '12 MG Road, Bengaluru 560001')
                && str_contains($html, 'Ruby Silk Saree');
        });
    }

    public function test_order_requires_a_valid_email(): void
    {
        Mail::fake();
        $this->seedProducts();

        $this->postJson('/api/orders', $this->codPayload(['email' => 'not-an-email']))
            ->assertStatus(422)
            ->assertJsonValidationErrors('email');

        $this->postJson('/api/orders', $this->codPayload(['email' => '']))
            ->assertStatus(422)
            ->assertJsonValidationErrors('email');

        $this->assertDatabaseCount('orders', 0);
        Mail::assertNothingSent();
    }

    /* ---------------- Razorpay payments ---------------- */

    public function test_successful_razorpay_capture_sends_both_emails(): void
    {
        Mail::fake();
        $this->seedProducts();

        Setting::set('razorpay_key_id', 'rzp_test_abc123');
        Setting::set('razorpay_secret', 'test_secret');

        $items = [
            ['id' => 'p10', 'price' => 1000, 'qty' => 1],
            ['id' => 'p11', 'price' => 500, 'qty' => 2],
        ];
        $signature = hash_hmac('sha256', 'order_test123|pay_test123', 'test_secret');

        $this->postJson('/api/razorpay/capture', [
            'razorpay_payment_id'  => 'pay_test123',
            'razorpay_order_id'    => 'order_test123',
            'razorpay_signature'   => $signature,
            'name'                 => 'Meera Iyer',
            'phone'                => '9123456780',
            'email'                => 'meera@example.com',
            'address'              => '42 Park Street, Kolkata 700016',
            'items'                => $items,
            'pay_method'           => 'razorpay',
        ])->assertOk()->assertJson(['success' => true]);

        $order = Order::where('customer_email', 'meera@example.com')->firstOrFail();
        $this->assertSame('paid', $order->status);
        $this->assertSame('pay_test123', $order->razorpay_payment_id);
        $this->assertSame($this->expectedAmount($items), $order->amount);

        Mail::assertSent(OrderBill::class, fn (OrderBill $m) => $m->hasTo('meera@example.com'));
        Mail::assertSent(NewOrderNotification::class, fn (NewOrderNotification $m) => $m->hasTo(env('ADMIN_EMAIL', 'admin@sringaar.in')));
    }

    public function test_invalid_signature_neither_records_nor_emails(): void
    {
        Mail::fake();
        $this->seedProducts();

        Setting::set('razorpay_key_id', 'rzp_test_abc123');
        Setting::set('razorpay_secret', 'test_secret');

        $this->postJson('/api/razorpay/capture', [
            'razorpay_payment_id' => 'pay_bad',
            'razorpay_order_id'   => 'order_bad',
            'razorpay_signature'  => 'forged-signature',
            'name'                => 'Fake Buyer',
            'phone'               => '0000000000',
            'email'               => 'fake@example.com',
            'address'             => 'Nowhere',
            'items'               => [['id' => 'p10', 'price' => 1000, 'qty' => 1]],
            'pay_method'          => 'razorpay',
        ])->assertStatus(400);

        $this->assertDatabaseCount('orders', 0);
        Mail::assertNothingSent();
    }
}
