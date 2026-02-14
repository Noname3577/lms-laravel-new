<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Course;

class HomePage extends Component
{
    public $search = '';
    public $filter = 'all';

    public function render()
    {
        $stats = [
            ['value' => '500+', 'label' => 'บทเรียน', 'icon' => 'play-circle'],
            ['value' => '10,000+', 'label' => 'นักเรียน', 'icon' => 'user'],
            ['value' => '100+', 'label' => 'ชั่วโมง', 'icon' => 'clock'],
            ['value' => '95%', 'label' => 'พึงพอใจ', 'icon' => 'check-circle'],
        ];

        $features = [
            [
                'icon' => 'book-open',
                'title' => 'คอร์สเรียนคุณภาพ',
                'description' => 'เรียนรู้การซ่อมมือถือทุกยี่ห้อ ตั้งแต่พื้นฐานจนถึงขั้นสูง',
            ],
            [
                'icon' => 'shopping-bag',
                'title' => 'บทความคุณภาพ',
                'description' => 'อ่านอัปเดตเทคนิค และความรู้ใหม่ๆ ในวงการช่างมือถือ',
            ],
            [
                'icon' => 'mail',
                'title' => 'Chat สนับสนุน 24/7',
                'description' => 'ถามตอบปัญหาการซ่อมกับทีมงานผู้เชี่ยวชาญตลอดเวลา',
            ],
            [
                'icon' => 'crown',
                'title' => 'ใบ Certificate',
                'description' => 'รับใบรับรองเมื่อเรียนจบคอร์ส เพิ่มความน่าเชื่อถือ',
            ],
        ];

        $query = Course::with(['instructor', 'sections.lessons'])
            ->where('is_published', true);

        if ($this->search) {
            $query->where('title', 'like', '%' . $this->search . '%');
        }

        if ($this->filter === 'free') {
            $query->where('price', 0);
        } elseif ($this->filter === 'paid') {
            $query->where('price', '>', 0);
        }

        $courses = $query->take(6)->get();

        return view('livewire.home-page', [
            'stats' => $stats,
            'features' => $features,
            'courses' => $courses,
        ])->layout('layouts.app');
    }
}
