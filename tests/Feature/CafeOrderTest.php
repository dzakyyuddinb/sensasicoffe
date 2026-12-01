<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Order;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CafeOrderTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Pastikan tes berjalan offline tanpa memanggil Midtrans API sungguhan
        config([
            'midtrans.server_key' => '',
            'midtrans.client_key' => '',
            'midtrans.is_production' => false,
            'midtrans.accounts.food.server_key' => '',
            'midtrans.accounts.food.client_key' => '',
            'midtrans.accounts.drink.server_key' => '',
            'midtrans.accounts.drink.client_key' => '',
        ]);

        // Seed basic category & menu
        $this->foodCat = Category::create([
            'name' => 'Makanan Utama',
            'type' => 'food',
            'icon' => '🍛',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $this->drinkCat = Category::create([
            'name' => 'Kopi',
            'type' => 'drink',
            'icon' => '☕',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $this->foodMenu = Menu::create([
            'category_id' => $this->foodCat->id,
            'name' => 'Nasi Goreng Spesial',
            'price' => 25000,
            'description' => 'Nasi goreng dengan telur dan ayam',
            'is_available' => true,
            'stock' => 20,
            'stock_unit' => 'porsi',
            'sort_order' => 1,
        ]);

        $this->drinkMenu = Menu::create([
            'category_id' => $this->drinkCat->id,
            'name' => 'Kopi Susu Gula Aren',
            'price' => 18000,
            'description' => 'Espresso dengan susu dan aren',
            'is_available' => true,
            'stock' => 20,
            'stock_unit' => 'gelas',
            'sort_order' => 1,
        ]);

        $this->admin = User::create([
            'name' => 'Admin Sensasi Coffe',
            'email' => 'admin@cafeorder.com',
            'password' => bcrypt('admin123!'),
            'role' => 'admin',
            'is_active' => true,
            'approval_status' => 'approved',
            'approved_at' => now(),
        ]);

        $this->kasir = User::create([
            'name' => 'Kasir 1',
            'email' => 'kasir@cafeorder.com',
            'password' => bcrypt('kasir123!'),
            'role' => 'kasir',
            'is_active' => true,
            'approval_status' => 'approved',
            'approved_at' => now(),
        ]);
    }

    public function test_home_page_renders_with_makanan_and_minuman_links(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Makanan');
        $response->assertSee('Minuman');
        $response->assertSee(route('customer.menu', 'food'), false);
        $response->assertSee(route('customer.menu', 'drink'), false);
        $response->assertDontSee('Pilih Makanan');
        $response->assertDontSee('Pilih Minuman');
        $response->assertDontSee('Diantar ke Meja');
        $response->assertDontSee('cart-total-nav');
    }

    public function test_menu_pages_render_available_items(): void
    {
        $foodResponse = $this->get('/menu/food');
        $foodResponse->assertStatus(200);
        $foodResponse->assertSee('Nasi Goreng Spesial');
        $foodResponse->assertSee('Rp 25.000');

        $drinkResponse = $this->get('/menu/drink');
        $drinkResponse->assertStatus(200);
        $drinkResponse->assertSee('Kopi Susu Gula Aren');
        $drinkResponse->assertSee('Rp 18.000');
    }

    public function test_customer_can_add_item_to_cart(): void
    {
        $response = $this->postJson('/cart/add', [
            'menu_id' => $this->foodMenu->id,
            'quantity' => 2,
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'cart_count' => 2,
        ]);

        $cartPage = $this->get('/cart');
        $cartPage->assertStatus(200);
        $cartPage->assertSee('Nasi Goreng Spesial');
    }

    public function test_customer_can_checkout_cash_order_and_enters_cashier_queue(): void
    {
        $this->postJson('/cart/add', [
            'menu_id' => $this->foodMenu->id,
            'quantity' => 1,
        ]);

        $checkoutResponse = $this->post('/checkout', [
            'customer_name' => 'Budi Santoso',
            'customer_phone' => '081234567890',
            'table_number' => '5',
            'payment_method' => 'cash',
            'notes' => 'Tolong pedas sedang',
        ]);

        $order = Order::first();
        $this->assertNotNull($order);
        $this->assertEquals('Budi Santoso', $order->customer_name);
        $this->assertEquals('5', $order->table_number);
        $this->assertEquals('cash', $order->payment_method);
        $this->assertEquals('pending', $order->status);
        $this->assertNotNull($order->queued_at);
        $this->assertNotEmpty($order->receipt_token);

        // Cash orders redirect to order success page
        $checkoutResponse->assertRedirect(route('customer.order.success', $order->order_code));

        // Kasir sees cash order immediately via search
        $this->actingAs($this->kasir, 'web')
            ->get('/admin/orders?search=' . $order->order_code)
            ->assertStatus(200)
            ->assertSee($order->order_code);
    }

    public function test_admin_can_login_and_view_dashboard(): void
    {
        $this->withoutExceptionHandling();

        $loginResponse = $this->post('/admin/login', [
            'email' => 'admin@cafeorder.com',
            'password' => 'admin123!',
        ]);

        $loginResponse->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($this->admin);

        $dashboardResponse = $this->actingAs($this->admin, 'web')->get('/admin/dashboard');
        $dashboardResponse->assertStatus(200);
        $dashboardResponse->assertSee('Pesanan Hari Ini');
        $dashboardResponse->assertSee('Pendapatan Hari Ini');
        $dashboardResponse->assertSee('Permintaan Akun Kasir');
    }

    public function test_customer_can_view_order_status_tracking(): void
    {
        $order = Order::create([
            'order_code' => 'ORD-20261029-TEST',
            'customer_name' => 'Siti Rahma',
            'customer_phone' => '089876543210',
            'table_number' => 'Meja 12',
            'status' => 'preparing',
            'payment_method' => 'qris',
            'payment_status' => 'paid',
            'queued_at' => now(),
            'subtotal' => 25000,
            'tax' => 2500,
            'total_amount' => 27500,
        ]);

        $order->items()->create([
            'menu_id' => $this->foodMenu->id,
            'menu_name' => $this->foodMenu->name,
            'price' => 25000,
            'quantity' => 1,
            'subtotal' => 25000,
        ]);

        // Access orders list with search
        $listResponse = $this->get('/orders?search=Meja+12');
        $listResponse->assertStatus(200);
        $listResponse->assertSee('ORD-20261029-TEST');
        $listResponse->assertSee('Siti Rahma');

        // Access specific order tracking page
        $trackResponse = $this->get('/orders/ORD-20261029-TEST');
        $trackResponse->assertStatus(200);
        $trackResponse->assertSee('ORD-20261029-TEST');
        $trackResponse->assertSee('PROGRES HIDANGAN');
        $trackResponse->assertSee('Sedang Disiapkan');

        // Check JSON polling API
        $apiResponse = $this->getJson('/api/orders/ORD-20261029-TEST/status');
        $apiResponse->assertStatus(200);
        $apiResponse->assertJson([
            'order_code' => 'ORD-20261029-TEST',
            'status' => 'preparing',
            'step_index' => 2,
            'is_paid' => true,
        ]);
    }

    public function test_checkout_splits_food_and_drink_and_deducts_stock(): void
    {
        $this->post('/cart/add', ['menu_id' => $this->foodMenu->id, 'quantity' => 2])->assertOk();
        $this->post('/cart/add', ['menu_id' => $this->drinkMenu->id, 'quantity' => 3])->assertOk();

        $this->get('/checkout')->assertOk();

        $this->post('/checkout', [
            'customer_name' => 'Budi', 'table_number' => '5', 'payment_method' => 'cash',
        ])->assertRedirect(route('customer.orders.index'));

        $this->assertSame(2, Order::count());
        $this->assertSame(1, Order::where('order_type', 'food')->count());
        $this->assertSame(1, Order::where('order_type', 'drink')->count());
        $this->assertSame(18, $this->foodMenu->fresh()->stock);
        $this->assertSame(17, $this->drinkMenu->fresh()->stock);
        $this->get(route('customer.orders.index'))->assertOk();
    }

    public function test_cart_rejects_quantity_over_stock(): void
    {
        $this->postJson('/cart/add', ['menu_id' => $this->foodMenu->id, 'quantity' => 21])
            ->assertStatus(422)->assertJson(['success' => false]);
    }

    public function test_cancelled_order_restores_stock(): void
    {
        $this->post('/cart/add', ['menu_id' => $this->foodMenu->id, 'quantity' => 4]);
        $this->post('/checkout', ['customer_name' => 'Ani', 'table_number' => '2', 'payment_method' => 'cash']);
        $this->assertSame(16, $this->foodMenu->fresh()->stock);

        Order::first()->update(['status' => 'cancelled']);
        $this->assertSame(20, $this->foodMenu->fresh()->stock);
    }

    public function test_qris_order_only_enters_cashier_after_paid_and_expires_after_15_minutes(): void
    {
        $this->post('/cart/add', ['menu_id' => $this->foodMenu->id, 'quantity' => 2])->assertOk();

        $this->post('/checkout', [
            'customer_name' => 'Dewi',
            'table_number' => '7',
            'payment_method' => 'qris',
        ])->assertRedirect();

        $order = Order::first();
        $this->assertNull($order->queued_at);
        $this->assertSame('unpaid', $order->payment_status);
        $this->assertSame(18, $this->foodMenu->fresh()->stock);

        // Unpaid QRIS order is NOT visible to cashier
        $this->actingAs($this->kasir, 'web')
            ->get('/admin/orders')
            ->assertOk()
            ->assertDontSee($order->order_code);

        // Paid QRIS enters cashier queue
        $order->markPaidOnline('TX-123', ['status' => 'settlement']);
        $this->assertNotNull($order->fresh()->queued_at);
        $this->actingAs($this->kasir, 'web')
            ->get('/admin/orders')
            ->assertOk()
            ->assertSee($order->order_code);

        // Virtual Account / bank_transfer is no longer offered or accepted
        $this->post('/cart/add', ['menu_id' => $this->drinkMenu->id, 'quantity' => 3])->assertOk();
        $this->get('/checkout')
            ->assertOk()
            ->assertDontSee('Transfer Bank')
            ->assertDontSee('Virtual account');

        $this->post('/checkout', [
            'customer_name' => 'Roni',
            'table_number' => '8',
            'payment_method' => 'bank_transfer',
        ])->assertSessionHasErrors('payment_method');

        // Another unpaid QRIS order past 15 mins expires and restores stock
        $this->post('/checkout', [
            'customer_name' => 'Roni',
            'table_number' => '8',
            'payment_method' => 'qris',
        ]);
        $expiredOrder = Order::where('customer_name', 'Roni')->first();
        $this->assertSame(17, $this->drinkMenu->fresh()->stock);

        Order::where('id', $expiredOrder->id)->update(['created_at' => now()->subMinutes(16)]);
        Order::expireUnpaid();

        $expiredOrder->refresh();
        $this->assertSame('cancelled', $expiredOrder->status);
        $this->assertSame('failed', $expiredOrder->payment_status);
        $this->assertSame(20, $this->drinkMenu->fresh()->stock);

        // Viewing a cancelled/expired order tracking page must return 200 (not 500)
        $this->get(route('customer.orders.show', $expiredOrder->order_code))
            ->assertOk()
            ->assertSee('Pesanan Telah Dibatalkan');
    }

    public function test_qr_table_scan_autofills_and_locks_table_number(): void
    {
        // Table outside 1..15 returns 404
        $this->get('/meja/99')->assertStatus(404);

        // Scan table 5
        $this->get('/meja/5')->assertRedirect(route('customer.dashboard'));
        $this->assertEquals('5', session('table_number'));

        $this->get('/')->assertSee('Meja 5');

        $this->post('/cart/add', ['menu_id' => $this->foodMenu->id, 'quantity' => 1])->assertOk();

        // Checkout page shows locked table 5 without email field or reset link
        $this->get('/checkout')
            ->assertOk()
            ->assertSee('terkunci dari QR meja')
            ->assertDontSee('Bukan meja ini?')
            ->assertDontSee('customer_email');

        // Even if someone tampers with POST table_number, session table 5 wins
        $this->post('/checkout', [
            'customer_name' => 'Lina',
            'table_number' => '12',
            'payment_method' => 'cash',
        ]);
        $this->assertSame('5', Order::first()->table_number);

        // Reset lets customer fill manually
        $this->get('/meja/reset')->assertRedirect(route('customer.checkout'));
        $this->assertNull(session('table_number'));
    }

    public function test_receipt_requires_paid_order_and_cashier_can_accept_cash(): void
    {
        $this->post('/cart/add', ['menu_id' => $this->foodMenu->id, 'quantity' => 1])->assertOk();
        $this->post('/checkout', [
            'customer_name' => 'Tono',
            'table_number' => '3',
            'payment_method' => 'cash',
        ]);

        $order = Order::first();

        // Unpaid order cannot open receipt
        $this->get($order->receipt_url)
            ->assertRedirect(route('customer.orders.show', $order->order_code));

        // Kasir marks cash paid (even while status is still pending)
        $this->actingAs($this->kasir, 'web')
            ->patch(route('admin.orders.cash-paid', $order))
            ->assertRedirect();

        $order->refresh();
        $this->assertTrue($order->isPaid());

        // Now receipt renders on web with share and download PNG controls
        $this->get($order->receipt_url)
            ->assertOk()
            ->assertSee($order->order_code)
            ->assertSee('Unduh PNG')
            ->assertSee('Bagikan')
            ->assertSee('LUNAS');
    }

    public function test_optional_ppn_disabled_shows_waived_strikethrough_and_charges_zero(): void
    {
        // Admin disables PPN via settings
        $this->actingAs($this->admin, 'web')
            ->put(route('admin.settings.update'), ['tax_rate' => 10]) // checkbox omitted = disabled
            ->assertRedirect();

        $this->assertFalse(Setting::taxEnabled());

        $this->post('/cart/add', ['menu_id' => $this->foodMenu->id, 'quantity' => 1])->assertOk();

        // Cart and checkout still show PPN row with strikethrough + Gratis
        $this->get('/cart')
            ->assertOk()
            ->assertSee('<s style="opacity:.7">Rp 2.500</s>', false)
            ->assertSee('Gratis');

        $this->get('/checkout')
            ->assertOk()
            ->assertSee('<s style="opacity:.7">Rp 2.500</s>', false)
            ->assertSee('Gratis');

        $this->post('/checkout', [
            'customer_name' => 'Sari',
            'table_number' => '4',
            'payment_method' => 'cash',
        ]);

        $order = Order::first();
        $this->assertFalse($order->tax_enabled);
        $this->assertEquals(0, (float) $order->tax);
        $this->assertEquals(25000, (float) $order->total_amount);

        // Receipt also shows waived PPN with strikethrough + Gratis once paid by Kasir
        $this->actingAs($this->kasir, 'web')->patch(route('admin.orders.cash-paid', $order));
        $this->get($order->receipt_url)
            ->assertOk()
            ->assertSee('<s style="opacity:.7">Rp 2.500</s>', false)
            ->assertSee('Gratis');

        // Admin tables & settings pages load cleanly
        $this->actingAs($this->admin, 'web')->get(route('admin.settings'))->assertOk()->assertSee('Pengaturan');
        $this->actingAs($this->admin, 'web')->get(route('admin.tables'))->assertOk()->assertSee('Meja 15');
    }

    public function test_kasir_can_jump_order_status_directly_from_pending_to_served(): void
    {
        $this->post('/cart/add', ['menu_id' => $this->foodMenu->id, 'quantity' => 1])->assertOk();
        $this->post('/checkout', [
            'customer_name' => 'Rika',
            'table_number' => '6',
            'payment_method' => 'cash',
        ]);

        $order = Order::first();
        $this->assertSame('pending', $order->status);

        // Detail page renders all 4 horizontal action buttons at once
        $this->actingAs($this->kasir, 'web')
            ->get(route('admin.orders.show', $order))
            ->assertOk()
            ->assertSee('Konfirmasi')
            ->assertSee('Disiapkan')
            ->assertSee('Dihidangkan')
            ->assertSee('Selesai');

        // Jump straight from pending to served
        $this->actingAs($this->kasir, 'web')
            ->patch(route('admin.orders.update-status', $order), ['status' => 'served'])
            ->assertRedirect();

        $order->refresh();
        $this->assertSame('served', $order->status);
        $this->assertNotNull($order->confirmed_at);
        $this->assertSame($this->kasir->id, $order->confirmed_by);
        $this->assertNotNull($order->served_at);
    }

    public function test_strict_role_separation_between_admin_and_kasir(): void
    {
        $this->post('/cart/add', ['menu_id' => $this->foodMenu->id, 'quantity' => 1]);
        $this->post('/checkout', ['customer_name' => 'Dina', 'table_number' => '3', 'payment_method' => 'cash']);
        $order = Order::first();

        // Admin CANNOT access cashier order routes (403)
        $this->actingAs($this->admin, 'web')->get(route('admin.orders.index'))->assertStatus(403);
        $this->actingAs($this->admin, 'web')->get(route('admin.orders.show', $order))->assertStatus(403);
        $this->actingAs($this->admin, 'web')->patch(route('admin.orders.update-status', $order), ['status' => 'confirmed'])->assertStatus(403);
        $this->actingAs($this->admin, 'web')->patch(route('admin.orders.cash-paid', $order))->assertStatus(403);
        $this->actingAs($this->admin, 'web')->getJson(route('admin.poll.orders'))->assertStatus(403);

        // Admin CAN access admin management routes
        $this->actingAs($this->admin, 'web')->get(route('admin.menus.index'))->assertOk();
        $this->actingAs($this->admin, 'web')->get(route('admin.categories.index'))->assertOk();
        $this->actingAs($this->admin, 'web')->get(route('admin.cashiers.index'))->assertOk();
        $this->actingAs($this->admin, 'web')->get(route('admin.settings'))->assertOk();
        $this->actingAs($this->admin, 'web')->get(route('admin.tables'))->assertOk();

        // Kasir CANNOT access admin routes (menus/stock/categories/cashiers/settings/tables)
        $this->actingAs($this->kasir, 'web')->get(route('admin.menus.index'))->assertStatus(403);
        $this->actingAs($this->kasir, 'web')->patch(route('admin.menus.toggle', $this->foodMenu))->assertStatus(403);
        $this->actingAs($this->kasir, 'web')->get(route('admin.categories.index'))->assertStatus(403);
        $this->actingAs($this->kasir, 'web')->get(route('admin.cashiers.index'))->assertStatus(403);
        $this->actingAs($this->kasir, 'web')->get(route('admin.settings'))->assertStatus(403);
        $this->actingAs($this->kasir, 'web')->get(route('admin.tables'))->assertStatus(403);

        // Kasir CAN access cashier dashboard, orders, and own account
        $this->actingAs($this->kasir, 'web')->get(route('admin.dashboard'))->assertOk()->assertSee('Dashboard Kasir');
        $this->actingAs($this->kasir, 'web')->get(route('admin.orders.index'))->assertOk();
        $this->actingAs($this->kasir, 'web')->get(route('admin.account'))->assertOk();
    }

    public function test_cashier_registration_and_admin_approval_workflow(): void
    {
        // Login page no longer shows default credentials
        $this->get(route('admin.login'))
            ->assertOk()
            ->assertDontSee('admin123!')
            ->assertDontSee('kasir123!')
            ->assertSee('Daftar sebagai Kasir');

        // Kasir registers with their own password
        $this->post(route('admin.register.post'), [
            'name' => 'Kasir Baru',
            'email' => 'kasirbaru@sensasicoffe.com',
            'password' => 'passwordkasir99',
            'password_confirmation' => 'passwordkasir99',
        ])->assertRedirect(route('admin.login'));

        $newKasir = User::where('email', 'kasirbaru@sensasicoffe.com')->first();
        $this->assertNotNull($newKasir);
        $this->assertSame('kasir', $newKasir->role);
        $this->assertSame('pending', $newKasir->approval_status);
        $this->assertFalse($newKasir->is_active);

        // Cannot login while pending
        $this->post(route('admin.login.post'), [
            'email' => 'kasirbaru@sensasicoffe.com',
            'password' => 'passwordkasir99',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        // Admin approves kasir (without touching kasir's password)
        $this->actingAs($this->admin, 'web')
            ->patch(route('admin.cashiers.approve', $newKasir))
            ->assertRedirect();

        $newKasir->refresh();
        $this->assertSame('approved', $newKasir->approval_status);
        $this->assertTrue($newKasir->is_active);
        $this->assertSame($this->admin->id, $newKasir->approved_by);

        // Logout admin, then new kasir logs in with the password they chose
        $this->post(route('admin.logout'));
        $this->post(route('admin.login.post'), [
            'email' => 'kasirbaru@sensasicoffe.com',
            'password' => 'passwordkasir99',
        ])->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($newKasir);

        // Admin can deactivate and delete kasir
        $this->actingAs($this->admin, 'web')
            ->patch(route('admin.cashiers.toggle', $newKasir))
            ->assertRedirect();
        $this->assertFalse($newKasir->fresh()->is_active);

        $this->actingAs($this->admin, 'web')
            ->delete(route('admin.cashiers.destroy', $newKasir))
            ->assertRedirect();
        $this->assertNull(User::find($newKasir->id));
    }

    public function test_cli_command_creates_admin_and_staff_can_change_own_password(): void
    {
        $this->artisan('admin:create', [
            '--name' => 'Owner Kafe',
            '--email' => 'owner@sensasicoffe.com',
            '--password' => 'OwnerPass123!',
        ])->assertExitCode(0);

        $owner = User::where('email', 'owner@sensasicoffe.com')->first();
        $this->assertNotNull($owner);
        $this->assertSame('admin', $owner->role);
        $this->assertTrue($owner->isApproved());
        $this->assertTrue($owner->is_active);

        // Owner can change own password from Account page
        $this->actingAs($owner, 'web')
            ->put(route('admin.account.password'), [
                'current_password' => 'OwnerPass123!',
                'password' => 'NewOwnerPass456!',
                'password_confirmation' => 'NewOwnerPass456!',
            ])->assertRedirect();

        $this->post(route('admin.logout'));
        $this->post(route('admin.login.post'), [
            'email' => 'owner@sensasicoffe.com',
            'password' => 'NewOwnerPass456!',
            'login_as' => 'admin',
        ])->assertRedirect(route('admin.dashboard'));
    }

    public function test_login_tabs_validate_selected_role(): void
    {
        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee('id="tab-kasir"', false)
            ->assertSee('id="tab-admin"', false)
            ->assertSee('Masuk sebagai Kasir');

        // Admin cannot login on Kasir tab
        $this->post(route('admin.login.post'), [
            'email' => 'admin@cafeorder.com',
            'password' => 'admin123!',
            'login_as' => 'kasir',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        // Kasir cannot login on Admin tab
        $this->post(route('admin.login.post'), [
            'email' => 'kasir@cafeorder.com',
            'password' => 'kasir123!',
            'login_as' => 'admin',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        // Kasir logs in on Kasir tab
        $this->post(route('admin.login.post'), [
            'email' => 'kasir@cafeorder.com',
            'password' => 'kasir123!',
            'login_as' => 'kasir',
        ])->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($this->kasir);
    }

    public function test_storage_fallback_serves_public_files_and_blocks_traversal(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');
        \Illuminate\Support\Facades\Storage::disk('public')->put('menus/sample.txt', 'hello');

        $this->get('/media/menus/sample.txt')->assertOk();
        $this->get('/media/../.env')->assertStatus(404);
        $this->get('/media/menus/missing.jpg')->assertStatus(404);
    }

    public function test_kasir_can_lookup_order_by_scanned_qr_code(): void
    {
        // Buat pesanan tunai (langsung masuk antrean kasir)
        $this->post('/cart/add', ['menu_id' => $this->foodMenu->id, 'quantity' => 1])->assertOk();
        $this->post('/checkout', [
            'customer_name' => 'Fajar',
            'table_number' => '9',
            'payment_method' => 'cash',
        ]);
        $cashOrder = Order::where('customer_name', 'Fajar')->firstOrFail();

        // Buat pesanan QRIS yang belum dibayar (tidak boleh ditemukan di lookup kasir)
        $this->post('/cart/add', ['menu_id' => $this->drinkMenu->id, 'quantity' => 1])->assertOk();
        $this->post('/checkout', [
            'customer_name' => 'Gita',
            'table_number' => '10',
            'payment_method' => 'qris',
        ]);
        $unpaidQris = Order::where('customer_name', 'Gita')->firstOrFail();

        // Kasir scan QR -> redirect langsung ke detail pesanan
        $this->actingAs($this->kasir, 'web')
            ->get(route('admin.orders.lookup', ['code' => $cashOrder->order_code]))
            ->assertRedirect(route('admin.orders.show', $cashOrder));

        // Kasir scan via AJAX (termasuk huruf kecil / format URL) -> JSON redirect_url
        $this->actingAs($this->kasir, 'web')
            ->getJson(route('admin.orders.lookup', ['code' => 'https://sensasicoffe.wasmer.app/orders/' . strtolower($cashOrder->order_code)]))
            ->assertOk()
            ->assertJson([
                'found' => true,
                'order_code' => $cashOrder->order_code,
                'redirect_url' => route('admin.orders.show', $cashOrder),
            ]);

        // Saran live 3 karakter terakhir menampilkan pesanan pending yang butuh konfirmasi
        $last3 = substr($cashOrder->order_code, -3);
        $this->actingAs($this->kasir, 'web')
            ->getJson(route('admin.orders.lookup', ['suggest' => 1, 'q' => $last3]))
            ->assertOk()
            ->assertJsonFragment([
                'order_code' => $cashOrder->order_code,
                'redirect_url' => route('admin.orders.show', $cashOrder),
            ]);

        // Submit langsung 3 karakter terakhir juga langsung menemukan pesanan
        $this->actingAs($this->kasir, 'web')
            ->getJson(route('admin.orders.lookup', ['code' => $last3]))
            ->assertOk()
            ->assertJson([
                'found' => true,
                'order_code' => $cashOrder->order_code,
            ]);

        // Pesanan QRIS yang belum bayar -> 404
        $this->actingAs($this->kasir, 'web')
            ->getJson(route('admin.orders.lookup', ['code' => $unpaidQris->order_code]))
            ->assertStatus(404)
            ->assertJson(['found' => false]);

        // Admin tetap diblokir 403 dari endpoint scan kasir
        $this->actingAs($this->admin, 'web')
            ->getJson(route('admin.orders.lookup', ['code' => $cashOrder->order_code]))
            ->assertStatus(403);
    }

    public function test_forgot_and_reset_password_via_email_workflow(): void
    {
        \Illuminate\Support\Facades\Notification::fake();

        $this->get(route('password.request'))->assertOk()->assertSee('Lupa Password');

        $this->post(route('password.email'), [
            'email' => $this->kasir->email,
        ])->assertRedirect();

        $capturedToken = null;
        \Illuminate\Support\Facades\Notification::assertSentTo(
            $this->kasir,
            \App\Notifications\ResetPasswordNotification::class,
            function ($notification) use (&$capturedToken) {
                $capturedToken = $notification->token;
                $rendered = (string) $notification->toMail($this->kasir)->render();
                return !empty($capturedToken) && str_contains($rendered, 'Atur Ulang Password');
            }
        );

        $this->assertNotNull($capturedToken);

        $this->get(route('password.reset', ['token' => $capturedToken, 'email' => $this->kasir->email]))
            ->assertOk()
            ->assertSee('Atur Ulang Password');

        $this->post(route('password.update'), [
            'token' => $capturedToken,
            'email' => $this->kasir->email,
            'password' => 'KasirBaru2026!',
            'password_confirmation' => 'KasirBaru2026!',
        ])->assertRedirect(route('admin.login'));

        // Login memakai password baru
        $this->post(route('admin.login.post'), [
            'email' => $this->kasir->email,
            'password' => 'KasirBaru2026!',
            'login_as' => 'kasir',
        ])->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($this->kasir);
    }

    public function test_kasir_can_manage_fcm_token_and_service_worker_renders(): void
    {
        $this->get('/firebase-messaging-sw.js')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/javascript; charset=utf-8');

        $token = 'fcm-test-token-device-abc123456';

        // Kasir bisa simpan token FCM
        $this->actingAs($this->kasir, 'web')
            ->postJson(route('admin.fcm.store'), ['token' => $token])
            ->assertOk()
            ->assertJson(['saved' => true]);

        $this->assertDatabaseHas('fcm_tokens', [
            'user_id' => $this->kasir->id,
            'token' => $token,
        ]);

        // Admin diblokir 403 dari endpoint FCM kasir
        $this->actingAs($this->admin, 'web')
            ->postJson(route('admin.fcm.store'), ['token' => 'admin-token'])
            ->assertStatus(403);
        $this->actingAs($this->admin, 'web')
            ->postJson(route('admin.fcm.test'))
            ->assertStatus(403);

        // Halaman Akun Kasir menampilkan status Notifikasi Push HP (FCM), Admin tidak
        $this->actingAs($this->kasir, 'web')
            ->get(route('admin.account'))
            ->assertOk()
            ->assertSee('Notifikasi Push HP (FCM)')
            ->assertSee('1 perangkat');
        $this->actingAs($this->admin, 'web')
            ->get(route('admin.account'))
            ->assertOk()
            ->assertDontSee('Notifikasi Push HP (FCM)');

        // Kasir bisa hapus token FCM
        $this->actingAs($this->kasir, 'web')
            ->deleteJson(route('admin.fcm.destroy'), ['token' => $token])
            ->assertOk()
            ->assertJson(['deleted' => true]);

        $this->assertDatabaseMissing('fcm_tokens', ['token' => $token]);

        // Tes push tanpa perangkat terdaftar mengembalikan 422 dengan pesan jelas
        $this->actingAs($this->kasir, 'web')
            ->postJson(route('admin.fcm.test'))
            ->assertStatus(422)
            ->assertJson(['ok' => false]);
    }

    public function test_midtrans_webhook_verifies_signature_and_marks_qris_order_paid(): void
    {
        $serverKey = 'SB-Mid-server-test-key-12345';
        $signatureSecretKey = 'SB-Mid-server-separate-sig-secret-999';
        config([
            'midtrans.server_key' => $serverKey,
            'midtrans.signature_key' => $signatureSecretKey,
            'midtrans.accounts.food.server_key' => $serverKey,
            'midtrans.accounts.food.signature_key' => $signatureSecretKey,
        ]);

        // 1. Ping test notification dari Midtrans Dashboard -> 200 OK
        $testOrderId = 'payment_notif_test_12345';
        $testSig = hash('sha512', $testOrderId . '200' . '10000.00' . $signatureSecretKey);
        $this->postJson(route('midtrans.notification'), [
            'order_id' => $testOrderId,
            'status_code' => '200',
            'gross_amount' => '10000.00',
            'signature_key' => $testSig,
            'transaction_status' => 'settlement',
        ])->assertOk();

        // 2. Buat pesanan QRIS (belum lunas, belum masuk kasir)
        $this->post('/cart/add', ['menu_id' => $this->foodMenu->id, 'quantity' => 1])->assertOk();
        $this->post('/checkout', [
            'customer_name' => 'Rina',
            'table_number' => '4',
            'payment_method' => 'qris',
        ])->assertRedirect();

        $order = Order::where('customer_name', 'Rina')->firstOrFail();
        $this->assertFalse($order->isPaid());
        $this->assertNull($order->queued_at);

        $gross = number_format((float) $order->total_amount, 2, '.', '');

        // 3. Signature salah -> 403
        $this->postJson(route('midtrans.notification'), [
            'order_id' => $order->order_code,
            'status_code' => '200',
            'gross_amount' => $gross,
            'signature_key' => 'invalid-signature',
            'transaction_status' => 'settlement',
            'transaction_id' => 'tx-bad',
        ])->assertStatus(403);
        $this->assertFalse($order->fresh()->isPaid());

        // 4. Signature valid memakai Signature Secret Key terpisah + settlement -> lunas & masuk antrean kasir
        $validSig = hash('sha512', $order->order_code . '200' . $gross . $signatureSecretKey);
        $this->postJson(route('midtrans.notification'), [
            'order_id' => $order->order_code,
            'status_code' => '200',
            'gross_amount' => $gross,
            'signature_key' => $validSig,
            'transaction_status' => 'settlement',
            'transaction_id' => 'tx-ok-999',
        ])->assertOk();

        $order->refresh();
        $this->assertTrue($order->isPaid());
        $this->assertNotNull($order->queued_at);
        $this->assertSame('tx-ok-999', $order->midtrans_transaction_id);

        // 5. Pesanan QRIS yang sudah punya snap token langsung diarahkan ke halaman Snap Checkout Midtrans
        $unpaid = Order::create([
            'order_code' => 'ORD-20261201-SNAP',
            'order_type' => 'food',
            'customer_name' => 'Bayu',
            'table_number' => '2',
            'status' => 'pending',
            'payment_method' => 'qris',
            'payment_status' => 'unpaid',
            'midtrans_snap_token' => 'snap-token-xyz-123',
            'subtotal' => 25000,
            'tax' => 2500,
            'total_amount' => 27500,
        ]);
        $this->get(route('customer.payment.page', $unpaid->order_code))
            ->assertRedirect('https://app.sandbox.midtrans.com/snap/v4/redirection/snap-token-xyz-123');
    }
}
