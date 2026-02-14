<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Course;

class CoursesPage extends Component
{
    public $search = '';
    public $filter = 'all'; // all, free, paid, vip

    public function render()
    {
        $query = Course::query()
            ->where('is_published', true)
            ->with(['instructor', 'sections.lessons']);

        if ($this->search) {
            $query->where(function($q) {
                $q->where('title', 'like', '%' . $this->search . '%')
                  ->orWhere('description', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->filter === 'free') {
            $query->where('price', 0);
        } elseif ($this->filter === 'paid') {
            $query->where('price', '>', 0);
        }
        
        // Note: VIP filter logic to be implemented based on requirements

        $courses = $query->latest()->get();

        return view('livewire.courses-page', [
            'courses' => $courses
        ])->layout('layouts.app', ['title' => 'คอร์สเรียนทั้งหมด - MobilePro LMS']);
    }
}
