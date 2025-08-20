<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AccessibilityNavbarTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test if accessibility navbar is visible on dashboard
     */
    public function test_accessibility_navbar_is_visible_on_dashboard()
    {
        $user = \App\Models\User::factory()->create();
        
        $response = $this->actingAs($user)
                        ->get(route('dashboard'));
        
        $response->assertStatus(200);
        $response->assertSee('ACESSIBILIDADE:');
        $response->assertSee('A-');
        $response->assertSee('A');
        $response->assertSee('A+');
        $response->assertSee('fa-universal-access');
        $response->assertSee('fa-adjust');
    }

    /**
     * Test if social media links are configurable
     */
    public function test_social_media_links_are_configurable()
    {
        $user = \App\Models\User::factory()->create();
        
        // Test with default configuration
        $response = $this->actingAs($user)
                        ->get(route('dashboard'));
        
        $response->assertStatus(200);
        $response->assertSee('fa-facebook-f');
        $response->assertSee('fa-instagram');
        $response->assertSee('fa-whatsapp');
        $response->assertSee('fa-tiktok');
    }

    /**
     * Test if accessibility navbar has proper structure
     */
    public function test_accessibility_navbar_has_proper_structure()
    {
        $user = \App\Models\User::factory()->create();
        
        $response = $this->actingAs($user)
                        ->get(route('dashboard'));
        
        $response->assertStatus(200);
        
        // Check for accessibility controls
        $response->assertSee('accessibility-controls');
        $response->assertSee('font-controls');
        $response->assertSee('contrast-toggle');
        $response->assertSee('social-media');
        
        // Check for proper button IDs
        $response->assertSee('id="decreaseFont"');
        $response->assertSee('id="normalFont"');
        $response->assertSee('id="increaseFont"');
        $response->assertSee('id="contrastToggle"');
    }

    /**
     * Test if accessibility navbar is responsive
     */
    public function test_accessibility_navbar_is_responsive()
    {
        $user = \App\Models\User::factory()->create();
        
        $response = $this->actingAs($user)
                        ->get(route('dashboard'));
        
        $response->assertStatus(200);
        
        // Check for responsive CSS classes
        $response->assertSee('@media (max-width: 768px)');
        $response->assertSee('@media (max-width: 480px)');
    }

    /**
     * Test if accessibility navbar works with dark theme
     */
    public function test_accessibility_navbar_works_with_dark_theme()
    {
        $user = \App\Models\User::factory()->create();
        
        $response = $this->actingAs($user)
                        ->get(route('dashboard'));
        
        $response->assertStatus(200);
        
        // Check for dark theme support
        $response->assertSee('[data-bs-theme="dark"]');
    }

    /**
     * Test if social media configuration file exists
     */
    public function test_social_media_config_file_exists()
    {
        $this->assertFileExists(config_path('social-media.php'));
        
        $config = config('social-media');
        
        $this->assertIsArray($config);
        $this->assertArrayHasKey('facebook', $config);
        $this->assertArrayHasKey('instagram', $config);
        $this->assertArrayHasKey('whatsapp', $config);
        $this->assertArrayHasKey('tiktok', $config);
    }

    /**
     * Test if accessibility navbar component exists
     */
    public function test_accessibility_navbar_component_exists()
    {
        $this->assertFileExists(resource_path('views/components/accessibility-navbar.blade.php'));
    }

    /**
     * Test if accessibility navbar is included in main layout
     */
    public function test_accessibility_navbar_is_included_in_main_layout()
    {
        $layoutContent = file_get_contents(resource_path('views/layouts/app.blade.php'));
        
        $this->assertStringContainsString('@include(\'components.accessibility-navbar\')', $layoutContent);
    }
}
