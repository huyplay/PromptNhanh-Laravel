<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Combo;
use App\Models\Plan;
use App\Models\Prompt;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $owner = User::factory()->create([
            'name' => 'PromptNhanh Team',
            'username' => 'promptnhanh',
            'email' => 'hello@promptnhanh.com',
            'role' => 'admin',
            'points' => 1000,
        ]);

        $categories = collect([
            ['name' => 'Marketing', 'icon' => 'megaphone', 'description' => 'Prompt cho ads, content, social'],
            ['name' => 'Lap trinh', 'icon' => 'code', 'description' => 'Prompt debug, review, architecture'],
            ['name' => 'Hoc tap', 'icon' => 'book-open', 'description' => 'Prompt note, summary, exam prep'],
            ['name' => 'Sang tao', 'icon' => 'sparkles', 'description' => 'Prompt video script, storytelling'],
        ])->map(function (array $item, int $index) {
            $item['slug'] = Str::slug($item['name']);
            $item['sort_order'] = $index + 1;
            return Category::create($item);
        });

        $plans = [
            [
                'name' => 'Free',
                'slug' => 'free',
                'price' => 0,
                'duration_days' => 3650,
                'daily_download_limit' => 3,
                'features' => ['Preview prompt', 'Tai combo mien phi'],
            ],
            [
                'name' => 'Starter',
                'slug' => 'starter',
                'price' => 49000,
                'duration_days' => 30,
                'daily_download_limit' => 15,
                'features' => ['Tat ca combo', 'Khong quang cao'],
            ],
            [
                'name' => 'Pro',
                'slug' => 'pro',
                'price' => 99000,
                'duration_days' => 30,
                'daily_download_limit' => 50,
                'features' => ['Uu tien combo moi', 'Creator badge'],
                'is_popular' => true,
            ],
            [
                'name' => 'Unlimited',
                'slug' => 'unlimited',
                'price' => 199000,
                'duration_days' => 30,
                'daily_download_limit' => 99999,
                'features' => ['Khong gioi han tai', 'Priority support'],
            ],
        ];

        foreach ($plans as $plan) {
            Plan::create($plan);
        }

        $tagNames = ['gemini', 'chatgpt', 'copywriting', 'code-review', 'tiktok'];
        foreach ($tagNames as $tagName) {
            Tag::create([
                'name' => strtoupper($tagName),
                'slug' => Str::slug($tagName),
                'color' => '#22d3ee',
            ]);
        }

        foreach ($categories as $index => $category) {
            for ($i = 1; $i <= 3; $i++) {
                $title = $category->name . ' Combo ' . $i;

                $combo = Combo::create([
                    'category_id' => $category->id,
                    'user_id' => $owner->id,
                    'title' => $title,
                    'slug' => Str::slug($title),
                    'description' => 'Bo prompt giup ban vao viec nhanh va cho output ro rang hon.',
                    'difficulty' => $i === 1 ? 'beginner' : ($i === 2 ? 'mid' : 'pro'),
                    'tags' => ['ai', 'productivity'],
                    'view_count' => random_int(100, 900),
                    'download_count' => random_int(20, 300),
                    'rating_avg' => number_format(mt_rand(42, 50) / 10, 2, '.', ''),
                    'status' => 'approved',
                    'is_featured' => $index < 2 && $i <= 2,
                    'price_type' => $i === 1 ? 'free' : 'premium',
                ]);

                Prompt::create([
                    'combo_id' => $combo->id,
                    'title' => 'Prompt khung',
                    'content' => 'Ban la chuyen gia {{vai_tro}}. Hay tao ke hoach cho muc tieu {{muc_tieu}} trong 7 ngay.',
                    'order_index' => 1,
                    'ai_target' => 'all',
                    'variables' => ['vai_tro', 'muc_tieu'],
                    'token_estimate' => 160,
                ]);

                Prompt::create([
                    'combo_id' => $combo->id,
                    'title' => 'Prompt mo rong',
                    'content' => 'Dua tren noi dung tren, toi uu output thanh checklist, co KPI va deadline tung buoc.',
                    'order_index' => 2,
                    'ai_target' => 'chatgpt',
                    'token_estimate' => 110,
                ]);

                Prompt::create([
                    'combo_id' => $combo->id,
                    'title' => 'Prompt nang cao',
                    'content' => 'Tu dong danh gia diem manh/diem yeu va de xuat phuong an toi uu tiep theo.',
                    'order_index' => 3,
                    'ai_target' => 'gemini',
                    'token_estimate' => 140,
                ]);
            }
        }

        User::factory(4)->create();
    }
}
