<?php

namespace Tests\Feature;

use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SettingsSchemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_arabic_intro_words_survive_rerunning_the_upgrade(): void
    {
        $this->assertTrue(Schema::hasColumn('settings', 'intro_sliding_words_ar'));
        $setting = Setting::firstOrFail();
        $words = ['التجارة', 'الشحن'];
        $setting->update(['intro_sliding_words_ar' => $words]);

        $migration = require database_path('migrations/2026_12_06_000000_add_arabic_intro_sliding_words_to_settings.php');
        $migration->up();
        $migration->down();

        $this->assertSame($words, $setting->fresh()->intro_sliding_words_ar);
    }
}
