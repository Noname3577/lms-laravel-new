<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Course;

class CourseDetailPage extends Component
{
    public $slug;
    public $course;
    public $relatedCourses = [];

    public function mount($slug)
    {
        $this->slug = $slug;
        
        $courseModel = Course::where('slug', $slug)
            ->with(['instructor', 'sections.lessons'])
            ->first();

        if (!$courseModel) {
            $this->course = null;
            return;
        }

        // Map to view structure
        $this->course = [
            'id' => $courseModel->id,
            'title' => $courseModel->title,
            'slug' => $courseModel->slug,
            'description' => $courseModel->description,
            'price' => $courseModel->price,
            'original_price' => $courseModel->original_price,
            'image' => $courseModel->image,
            'instructor' => [
                'name' => $courseModel->instructor ? $courseModel->instructor->name : 'Unknown Instructor',
                'avatar' => $courseModel->instructor ? $courseModel->instructor->image_url : 'https://ui-avatars.com/api/?name=Instructor',
                'title' => $courseModel->instructor ? $courseModel->instructor->title : 'Instructor',
            ],
            'stats' => [
                'students' => $courseModel->students ?? 0,
                'duration' => $courseModel->duration ?? 0,
                'lessons' => $courseModel->sections->sum(fn($s) => $s->lessons->count()),
                'level' => json_decode($courseModel->features, true)['level'] ?? 'All Levels',
            ],
            'is_vip' => $courseModel->is_vip,
            'rating' => 5.0, // Placeholder
            'reviews_count' => 0, // Placeholder
            'what_you_learn' => $courseModel->what_you_will_learn ?? [],
            'requirements' => $courseModel->requirements ?? [],
            'curriculum' => $courseModel->sections->map(function($section) {
                return [
                    'title' => $section->title,
                    'lessons' => $section->lessons->map(function($lesson) {
                        return [
                            'title' => $lesson->title,
                            'duration' => $lesson->duration_minutes . ':00',
                            'is_free' => $lesson->is_free_preview,
                        ];
                    })->toArray(),
                ];
            })->toArray(),
        ];

        // Related courses
        $this->relatedCourses = Course::where('id', '!=', $courseModel->id)
            ->inRandomOrder()
            ->take(3)
            ->get()
            ->map(function($c) {
                return [
                    'title' => $c->title,
                    'slug' => $c->slug,
                    'price' => $c->price,
                    'image' => $c->image,
                    'students' => $c->students ?? 0,
                    'rating' => 5.0,
                    'is_vip' => $c->is_vip,
                ];
            })->toArray();
    }

    public function render()
    {
        return view('livewire.course-detail-page')
            ->layout('layouts.app', ['title' => ($this->course['title'] ?? 'Course') . ' - MobilePro LMS']);
    }
}
