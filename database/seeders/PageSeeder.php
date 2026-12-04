<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Page::create([
            'slug' => 'privacy-policy',
            'title' => 'Privacy Policy',
            'title_ar' => 'سياسة الخصوصية',
            'content' => 'This is the privacy policy content...',
            'content_ar' => 'This is the privacy policy content...',
        ]);
    
        Page::create([
            'slug' => 'terms-conditions',
            'title' => 'Terms & Conditions',
            'title_ar' => 'الشروط والأحكام',
            'content' => 'This is the terms and conditions content...',
            'content_ar' => 'This is the terms and conditions content...',
        ]);
    }
}
