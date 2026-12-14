<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\CollectionBand;
use App\Models\HeroSlide;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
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

    /* ---------------- access control ---------------- */

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));
    }

    public function test_non_admin_gets_403(): void
    {
        $this->actingAs($this->customer())
            ->get('/admin')
            ->assertForbidden();
    }

    public function test_admin_sees_dashboard(): void
    {
        $this->actingAs($this->admin())
            ->get('/admin')
            ->assertOk()
            ->assertSee('Dashboard');
    }

    /* ---------------- products CRUD ---------------- */

    public function test_admin_can_create_a_product(): void
    {
        $category = Category::create(['name' => 'Kanjivaram', 'slug' => 'kanjivaram', 'status' => 1]);

        $this->actingAs($this->admin())->post('/admin/products', [
            'name'     => 'Ruby Silk Saree',
            'sku'      => 'p99',
            'category_id' => $category->id,
            'price'    => 4999,
            'quantity' => 5,
            'status'   => 1,
            'rating'   => 5,
            'reviews'  => 3,
        ])->assertRedirect();

        $this->assertDatabaseHas('products', ['sku' => 'p99', 'name' => 'Ruby Silk Saree', 'status' => 1]);
    }

    public function test_admin_can_update_a_product(): void
    {
        $product = Product::create(['name' => 'Old Name', 'sku' => 'p100', 'price' => 100, 'status' => 1]);

        $this->actingAs($this->admin())->put("/admin/products/{$product->id}", [
            'name'  => 'New Name',
            'sku'   => 'p100',
            'price' => 1200,
            'status' => 1,
        ])->assertRedirect();

        $this->assertDatabaseHas('products', ['id' => $product->id, 'name' => 'New Name', 'price' => 1200]);
    }

    public function test_admin_can_delete_a_product(): void
    {
        $product = Product::create(['name' => 'Doomed', 'sku' => 'p101', 'price' => 100]);

        $this->actingAs($this->admin())
            ->delete("/admin/products/{$product->id}")
            ->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_product_requires_name_sku_and_price(): void
    {
        $this->actingAs($this->admin())
            ->from('/admin/products/create')
            ->post('/admin/products', [])
            ->assertRedirect('/admin/products/create')
            ->assertSessionHasErrors(['name', 'sku', 'price']);
    }

    public function test_duplicate_sku_is_rejected(): void
    {
        Product::create(['name' => 'A', 'sku' => 'dupe', 'price' => 1]);

        $this->actingAs($this->admin())
            ->post('/admin/products', ['name' => 'B', 'sku' => 'dupe', 'price' => 2])
            ->assertSessionHasErrors('sku');
    }

    public function test_product_image_upload_is_saved(): void
    {
        $file = UploadedFile::fake()->image('saree.jpg', 600, 800);

        $this->actingAs($this->admin())->post('/admin/products', [
            'name'       => 'Upload Test',
            'sku'        => 'p102',
            'price'      => 999,
            'image_file' => $file,
        ])->assertRedirect();

        $product = Product::where('sku', 'p102')->firstOrFail();
        $this->assertStringStartsWith('/uploads/products/', $product->image);
        $this->assertFileExists(public_path(ltrim($product->image, '/')));
    }

    /* ---------------- product preview ---------------- */

    public function test_guest_cannot_use_product_preview(): void
    {
        $this->post('/admin/products/preview', ['name' => 'X'])->assertRedirect(route('login'));
    }

    public function test_non_admin_cannot_use_product_preview(): void
    {
        $this->actingAs($this->customer())
            ->post('/admin/products/preview', ['name' => 'X'])
            ->assertForbidden();
    }

    public function test_preview_renders_storefront_for_unsaved_product_without_saving_it(): void
    {
        $this->actingAs($this->admin())->post('/admin/products/preview', [
            'name'        => 'Unsaved Saree',
            'sku'         => 'unsaved-sku',
            'price'       => 2499,
            'description' => 'Woven preview magic',
            'rating'      => 4,
        ])->assertOk()
          ->assertSee('Unsaved Saree')
          ->assertSee('PREVIEW');

        $this->assertDatabaseMissing('products', ['sku' => 'unsaved-sku']);
    }

    public function test_preview_shows_edits_that_are_not_saved_yet(): void
    {
        $product = Product::create(['name' => 'Stored Name', 'sku' => 'pPrev', 'price' => 100, 'status' => 1]);

        // The edit form posts with _method=PUT, exactly like the browser does.
        $this->actingAs($this->admin())->post("/admin/products/{$product->id}/preview", [
            '_method' => 'PUT',
            'name'    => 'Edited Not Saved',
            'sku'     => 'pPrev',
            'price'   => 777,
        ])->assertOk()->assertSee('Edited Not Saved');

        $this->assertDatabaseHas('products', ['id' => $product->id, 'name' => 'Stored Name', 'price' => 100]);
    }

    public function test_preview_works_for_draft_products_hidden_from_the_shop(): void
    {
        $product = Product::create(['name' => 'Draft Saree', 'sku' => 'pDraftPrev', 'price' => 50, 'status' => 0]);

        $this->get('/product/pDraftPrev')->assertNotFound();

        $this->actingAs($this->admin())->post("/admin/products/{$product->id}/preview", [
            'name'  => 'Draft Saree',
            'sku'   => 'pDraftPrev',
            'price' => 50,
        ])->assertOk()->assertSee('Draft Saree');
    }

    public function test_preview_embeds_unsaved_image_uploads(): void
    {
        $file = UploadedFile::fake()->image('preview.jpg', 100, 100);

        $this->actingAs($this->admin())->post('/admin/products/preview', [
            'name'       => 'Upload Preview',
            'sku'        => 'pPrevUp',
            'price'      => 10,
            'image_file' => $file,
        ])->assertOk()->assertSee('data:image\/jpeg;base64,', false);

        $this->assertDatabaseMissing('products', ['sku' => 'pPrevUp']);
    }

    public function test_admin_product_list_links_to_live_product_pages(): void
    {
        Product::create(['name' => 'Live One', 'sku' => 'pLiveV', 'price' => 100, 'status' => 1]);
        Product::create(['name' => 'Draft One', 'sku' => 'pDraftV', 'price' => 100, 'status' => 0]);

        $this->actingAs($this->admin())->get('/admin/products')
            ->assertOk()
            ->assertSee('/product/pLiveV', false)
            ->assertDontSee('/product/pDraftV', false);
    }

    /* ---------------- categories / slides / bands CRUD ---------------- */

    public function test_admin_can_create_update_and_delete_a_category(): void
    {
        $this->actingAs($this->admin())->post('/admin/categories', [
            'name'   => 'Chiffon',
            'slug'   => 'chiffon',
            'status' => 1,
        ])->assertRedirect(route('admin.categories.index'));

        $category = Category::where('slug', 'chiffon')->firstOrFail();

        $this->actingAs($this->admin())->put("/admin/categories/{$category->id}", [
            'name'   => 'Chiffon Silk',
            'slug'   => 'chiffon',
            'status' => 1,
        ])->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('categories', ['id' => $category->id, 'name' => 'Chiffon Silk']);

        $this->actingAs($this->admin())->delete("/admin/categories/{$category->id}");
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_admin_can_create_a_hero_slide(): void
    {
        $this->actingAs($this->admin())->post('/admin/hero-slides', [
            'label'      => "Pure Silk\nKanjivaram",
            'image'      => 'https://example.com/hero.jpg',
            'sort_order' => 1,
            'is_active'  => 1,
        ])->assertRedirect(route('admin.hero-slides.index'));

        $this->assertDatabaseHas('hero_slides', ['label' => "Pure Silk\nKanjivaram", 'is_active' => true]);
    }

    public function test_hero_slide_requires_an_image(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/hero-slides', ['label' => 'No image', 'is_active' => 1])
            ->assertSessionHasErrors('image');
    }

    public function test_admin_can_create_a_collection_band(): void
    {
        $this->actingAs($this->admin())->post('/admin/collection-bands', [
            'eyebrow'     => 'FESTIVE 2026',
            'title'       => 'Festive of Lights',
            'description' => 'Rich silks and zari.',
            'image'       => 'https://example.com/band.jpg',
            'link_url'    => '/sarees',
            'is_active'   => 1,
        ])->assertRedirect(route('admin.collection-bands.index'));

        $this->assertDatabaseHas('collection_bands', ['title' => 'Festive of Lights']);
    }

    /* ---------------- site content editor ---------------- */

    public function test_admin_can_update_site_content_text(): void
    {
        $this->actingAs($this->admin())->post('/admin/content/home', [
            'home_eyebrow'     => 'HANDPICKED FOR YOU',
            'home_hero_title'  => 'Drape <em>Beauty</em>',
            'home_hero_text'   => 'A brand new hero line.',
            'home_hero_cta'    => 'SHOP NOW',
            'home_benefits'    => "Free Shipping | Across India",
            'home_marquee'     => 'Silk ✦ Zari ✦ Heritage ✦',
            'home_cat_title'   => 'Browse',
            'home_cat_sub'     => 'By weave',
            'home_feat_eyebrow' => 'FEATURED',
            'home_feat_title'  => 'Picks',
            'home_feat_text'   => 'Nice ones.',
            'home_feat_cta'    => 'VIEW ALL',
            'home_story_title' => 'Heritage',
            'home_story_text'  => 'A story.',
            'home_story_cta'   => 'OUR STORY',
            'home_story_image' => 'https://example.com/story.jpg',
        ])->assertRedirect(route('admin.content.edit', 'home'));

        $this->assertSame('HANDPICKED FOR YOU', Setting::text('home_eyebrow'));
        $this->assertSame('A brand new hero line.', Setting::text('home_hero_text'));
    }

    public function test_content_editor_shows_current_values(): void
    {
        Setting::set('shop_title', 'Saree Paradise');

        $this->actingAs($this->admin())
            ->get('/admin/content/shop')
            ->assertOk()
            ->assertSee('Saree Paradise');
    }

    public function test_unknown_content_section_404s(): void
    {
        $this->actingAs($this->admin())->get('/admin/content/nope')->assertNotFound();
    }

    public function test_content_image_upload_is_stored(): void
    {
        $file = UploadedFile::fake()->image('story.jpg', 800, 600);

        $this->actingAs($this->admin())->post('/admin/content/home', [
            'home_eyebrow'  => 'x',
            'home_hero_title' => 'y',
            'home_hero_text' => 'z',
            'home_hero_cta' => 'c',
            'home_benefits' => '',
            'home_marquee'  => '',
            'home_cat_title' => '',
            'home_cat_sub'  => '',
            'home_feat_eyebrow' => '',
            'home_feat_title' => '',
            'home_feat_text' => '',
            'home_feat_cta' => '',
            'home_story_title' => '',
            'home_story_text' => '',
            'home_story_cta' => '',
            'home_story_image_file' => $file,
        ])->assertRedirect(route('admin.content.edit', 'home'));

        $this->assertStringStartsWith('/uploads/content/', (string) Setting::get('home_story_image'));
    }

    /* ---------------- storefront reflects admin edits ---------------- */

    public function test_storefront_uses_edited_content(): void
    {
        Setting::set('shop_title', 'The Drape Vault');

        $this->get('/sarees')->assertOk()->assertSee('The Drape Vault');
    }

    public function test_draft_products_are_hidden_from_the_shop(): void
    {
        Product::create(['name' => 'Hidden Gem', 'sku' => 'pH', 'price' => 100, 'status' => 0]);
        Product::create(['name' => 'Visible Saree', 'sku' => 'pV', 'price' => 100, 'status' => 1]);

        $response = $this->get('/sarees');
        $response->assertOk()->assertSee('Visible Saree')->assertDontSee('Hidden Gem');

        $this->get('/api/products')->assertOk()->assertJsonMissing(['id' => 'pH']);
    }

    public function test_featured_products_show_on_home(): void
    {
        Product::create(['name' => 'Featured One', 'sku' => 'fF', 'price' => 100, 'status' => 1, 'is_featured' => true]);
        Product::create(['name' => 'Plain One', 'sku' => 'fP', 'price' => 100, 'status' => 1, 'is_featured' => false]);

        $html = $this->get('/')->assertOk()->assertSee('Featured One')->getContent();

        // The catalog JSON in the page lists every live product — strip it
        // so the assertion only inspects rendered markup.
        $visible = preg_replace('#<script\b[^>]*>.*?</script>#s', '', $html);

        $this->assertStringContainsString('Featured One', $visible);
        $this->assertStringNotContainsString('Plain One', $visible);
    }

    public function test_guest_cannot_reach_content_editor(): void
    {
        $this->get('/admin/content/home')->assertRedirect(route('login'));
    }
}
