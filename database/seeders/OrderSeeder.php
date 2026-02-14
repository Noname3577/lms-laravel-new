<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        // Get demo user
        $demoUser = DB::table('profiles')->where('email', 'demo@mobilepro.com')->first();
        
        if (!$demoUser) {
            $this->command->error('Demo user not found. Please run AdminUserSeeder first.');
            return;
        }

        // Get some courses
        $courses = DB::table('courses')->take(2)->get();

        if ($courses->isEmpty()) {
            $this->command->error('No courses found. Please run DemoDataSeeder first.');
            return;
        }

        // Create a paid order
        $orderId1 = 'ORD-' . strtoupper(Str::random(10));
        DB::table('orders')->insert([
            'id' => $orderId1,
            'user_id' => $demoUser->id,
            'status' => 'paid',
            'total_amount' => 2990.00,
            'subtotal' => 2990.00,
            'discount_amount' => 0,
            'created_at' => now()->subDays(2),
            'updated_at' => now()->subDays(2),
        ]);

        DB::table('order_items')->insert([
            'id' => Str::uuid()->toString(),
            'order_id' => $orderId1,
            'course_id' => $courses[0]->id,
            'price' => 2990.00,
            'title' => $courses[0]->title,
        ]);

        // Create a pending order
        $orderId2 = 'ORD-' . strtoupper(Str::random(10));
        DB::table('orders')->insert([
            'id' => $orderId2,
            'user_id' => $demoUser->id,
            'status' => 'pending',
            'total_amount' => 3490.00,
            'subtotal' => 3490.00,
            'discount_amount' => 0,
            'created_at' => now()->subHours(5),
            'updated_at' => now()->subHours(5),
        ]);

        if (isset($courses[1])) {
            DB::table('order_items')->insert([
                'id' => Str::uuid()->toString(),
                'order_id' => $orderId2,
                'course_id' => $courses[1]->id,
                'price' => 3490.00,
                'title' => $courses[1]->title,
            ]);
        }

        $this->command->info('✅ สร้างข้อมูลตัวอย่าง Order สำเร็จ!');
    }
}
