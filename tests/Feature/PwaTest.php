<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Tageskram lässt sich am Smartphone als App installieren (PWA).
 */
class PwaTest extends TestCase
{
    use RefreshDatabase;

    public function test_manifest_is_valid_and_points_to_existing_icons(): void
    {
        $manifest = json_decode((string) file_get_contents(public_path('manifest.webmanifest')), true, flags: JSON_THROW_ON_ERROR);

        $this->assertSame('Tageskram', $manifest['name']);
        $this->assertSame('/', $manifest['start_url']);
        $this->assertSame('standalone', $manifest['display']);

        $sizes = [];
        foreach ($manifest['icons'] as $icon) {
            $file = public_path(ltrim($icon['src'], '/'));
            $this->assertFileExists($file);
            [$width, $height] = getimagesize($file);
            $this->assertSame($icon['sizes'], "{$width}x{$height}");
            $sizes[] = $icon['sizes'].'/'.$icon['purpose'];
        }

        // Android verlangt 192 und 512 px, maskable für runde Launcher-Icons
        $this->assertContains('192x192/any', $sizes);
        $this->assertContains('512x512/any', $sizes);
        $this->assertContains('512x512/maskable', $sizes);

        foreach ($manifest['shortcuts'] as $shortcut) {
            $this->get($shortcut['url'])->assertOk();
        }
    }

    public function test_service_worker_and_offline_page_exist_without_caching_pages(): void
    {
        $this->assertFileExists(public_path('offline.html'));

        $sw = (string) file_get_contents(public_path('sw.js'));
        $this->assertStringContainsString("'/offline.html'", $sw);
        // Persönliche Seiten dürfen nicht im Cache landen: gespeichert wird nur in einem
        // Zweig, und der gilt ausschließlich für /build/ und /app-icons/.
        $this->assertSame(1, substr_count($sw, 'cache.put('));
        $this->assertLessThan(strpos($sw, 'cache.put('), strpos($sw, "url.pathname.startsWith('/build/') || url.pathname.startsWith('/app-icons/')"));
        $this->assertStringContainsString("request.mode === 'navigate'", $sw);
    }

    public function test_app_and_guest_layouts_link_manifest_and_apple_icon(): void
    {
        foreach ([route('dashboard'), route('account.edit')] as $url) {
            $this->get($url)
                ->assertOk()
                ->assertSee('<link rel="manifest" href="'.asset('manifest.webmanifest').'">', false)
                ->assertSee(asset('app-icons/apple-touch-icon.png'), false)
                ->assertSee('name="apple-mobile-web-app-capable" content="yes"', false);
        }

        auth()->logout();

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('<link rel="manifest"', false);
    }

    public function test_account_page_explains_installation(): void
    {
        $this->get(route('account.edit'))
            ->assertOk()
            ->assertSee('App installieren')
            ->assertSee('x-data="pwaInstall"', false)
            ->assertSee('Zum Home-Bildschirm');
    }
}
