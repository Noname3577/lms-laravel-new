<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // Clear existing data
        DB::table('articles')->delete();
        DB::table('courses')->delete();
        DB::table('categories')->delete();
        DB::table('instructors')->delete();
        
        // Get admin user
        $adminUser = DB::table('profiles')->where('email', 'admin@mobilepro.com')->first();
        
        // Create instructor record
        $instructorId = Str::uuid()->toString();
        DB::table('instructors')->insert([
            'id' => $instructorId,
            'name' => trim(($adminUser->first_name ?? '') . ' ' . ($adminUser->last_name ?? '')),
            'bio' => 'ผู้เชี่ยวชาญด้านการซ่อมมือถือมากกว่า 10 ปี',
            'title' => 'Senior Instructor',
            'image_url' => 'https://ui-avatars.com/api/?name=Admin&background=3b82f6&color=fff&size=200',
            'rating' => 5.0,
            'students_count' => 1250,
        ]);
        
        // Create Categories
        $catId1 = Str::uuid()->toString();
        $catId2 = Str::uuid()->toString();
        $catId3 = Str::uuid()->toString();
        $catId4 = Str::uuid()->toString();
        
        $categories = [
            ['id' => $catId1, 'name' => 'เทคนิคการซ่อม', 'slug' => 'repair-techniques', 'description' => 'เทคนิคการซ่อมมือถือ'],
            ['id' => $catId2, 'name' => 'ข่าวสารไอที', 'slug' => 'it-news', 'description' => 'ข่าวสารวงการไอที'],
            ['id' => $catId3, 'name' => 'รีวิวอุปกรณ์', 'slug' => 'reviews', 'description' => 'รีวิวเครื่องมือและอุปกรณ์'],
            ['id' => $catId4, 'name' => 'คู่มือการใช้งาน', 'slug' => 'manuals', 'description' => 'คู่มือการใช้งานต่างๆ'],
        ];

        foreach ($categories as $category) {
            DB::table('categories')->insert($category);
        }

        // Create Courses
        $courses = [
            [
                'id' => 'C' . date('ymd') . rand(1000, 9999),
                'title' => 'คอร์สซ่อม iPhone เบื้องต้น',
                'slug' => 'iphone-basic-repair',
                'description' => 'เรียนรู้การซ่อม iPhone ตั้งแต่พื้นฐานจนถึงขั้นสูง',
                'thumbnail_url' => 'https://images.unsplash.com/photo-1592286927505-1def25115558?w=800',
                'price' => 2990,
                'original_price' => 3990,
                'is_published' => true,
                'instructor_id' => $instructorId,
                'features' => json_encode([
                    'accessDuration' => ['type' => 'lifetime', 'value' => 0, 'unit' => 'days'],
                    'certificate' => true,
                    'level' => 'beginner',
                    'duration' => '12 ชั่วโมง',
                    'language' => 'ไทย',
                ]),
                'what_you_will_learn' => json_encode([
                    'การเปลี่ยนจอ iPhone',
                    'การเปลี่ยนแบตเตอรี่',
                    'การซ่อมปุ่ม Home',
                ]),
                'requirements' => json_encode([
                    'ไม่ต้องมีพื้นฐาน',
                    'อุปกรณ์ซ่อมพื้นฐาน',
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 'C' . date('ymd') . rand(1000, 9999),
                'title' => 'คอร์สซ่อม Samsung ขั้นสูง',
                'slug' => 'samsung-advanced-repair',
                'description' => 'เทคนิคการซ่อม Samsung ระดับมืออาชีพ',
                'thumbnail_url' => 'https://images.unsplash.com/photo-1610945415295-d9bbf067e59c?w=800',
                'price' => 3490,
                'original_price' => 4490,
                'is_published' => true,
                'instructor_id' => $instructorId,
                'features' => json_encode([
                    'accessDuration' => ['type' => 'lifetime', 'value' => 0, 'unit' => 'days'],
                    'certificate' => true,
                    'level' => 'advanced',
                    'duration' => '15 ชั่วโมง',
                    'language' => 'ไทย',
                ]),
                'what_you_will_learn' => json_encode([
                    'การซ่อมจอ AMOLED',
                    'การเปลี่ยน IC',
                ]),
                'requirements' => json_encode([
                    'มีพื้นฐานการซ่อม',
                    'อุปกรณ์ซ่อมขั้นสูง',
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($courses as $course) {
            DB::table('courses')->insert($course);
        }

        // Create Articles
        $articles = [
            [
                'id' => Str::uuid()->toString(),
                'title' => '5 เทคนิคการซ่อม iPhone ที่ต้องรู้',
                'slug' => '5-iphone-repair-tips',
                'excerpt' => 'เทคนิคพื้นฐานที่ช่างซ่อมทุกคนควรรู้',
                'content' => '<p>เนื้อหาบทความ...</p>',
                'featured_image' => 'https://images.unsplash.com/photo-1592286927505-1def25115558?w=800',
                'is_published' => true,
                'author_id' => $adminUser->id,
                'category_id' => $catId1,
                'published_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => Str::uuid()->toString(),
                'title' => 'วิธีเลือกอุปกรณ์ซ่อมมือถือ',
                'slug' => 'how-to-choose-repair-tools',
                'excerpt' => 'คู่มือการเลือกซื้ออุปกรณ์ซ่อมที่เหมาะสม',
                'content' => '<p>เนื้อหาบทความ...</p>',
                'featured_image' => 'https://images.unsplash.com/photo-1581092160562-40aa08e78837?w=800',
                'is_published' => true,
                'author_id' => $adminUser->id,
                'category_id' => $catId3,
                'published_at' => now()->subDays(1),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($articles as $article) {
            DB::table('articles')->insert($article);
        }

        $this->command->info('✅ Demo data seeded successfully!');
    }
}
