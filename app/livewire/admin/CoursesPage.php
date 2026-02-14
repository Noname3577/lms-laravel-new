<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CoursesPage extends Component
{
    public $search = '';
    public $courseId;
    public $title = '';
    public $slug = '';
    public $description = '';
    public $price = 0;
    public $is_published = false;
    public $showModal = false;

    public function openModal()
    {
        $this->resetForm();
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    public function editCourse($courseId)
    {
        $course = DB::table('courses')->where('id', $courseId)->first();

        if (!$course) {
            return;
        }

        $this->courseId = $course->id;
        $this->title = $course->title;
        $this->slug = $course->slug;
        $this->description = $course->description ?? '';
        $this->price = $course->price ?? 0;
        $this->is_published = (bool) $course->is_published;
        
        $this->showModal = true;
    }

    public function resetForm()
    {
        $this->courseId = null;
        $this->title = '';
        $this->slug = '';
        $this->description = '';
        $this->price = 0;
        $this->is_published = false;
    }

    public function saveCourse()
    {
        $this->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'price' => 'nullable|numeric|min:0',
            'is_published' => 'boolean',
        ]);

        $slug = $this->slug ?: Str::slug($this->title);
        $slugExists = DB::table('courses')
            ->where('slug', $slug)
            ->when($this->courseId, function ($query) {
                $query->where('id', '!=', $this->courseId);
            })
            ->exists();

        if ($slugExists) {
            $this->addError('slug', 'Slug ถูกใช้งานแล้ว');
            return;
        }

        $payload = [
            'title' => $this->title,
            'slug' => $slug,
            'description' => $this->description ?: null,
            'price' => $this->price ?: 0,
            'is_published' => $this->is_published,
            'updated_at' => now(),
        ];

        if ($this->courseId) {
            DB::table('courses')->where('id', $this->courseId)->update($payload);
            session()->flash('message', 'อัปเดตคอร์สสำเร็จ');
        } else {
            DB::table('courses')->insert(array_merge($payload, [
                'id' => Str::uuid()->toString(),
                'created_at' => now(),
            ]));
            session()->flash('message', 'เพิ่มคอร์สสำเร็จ');
        }

        $this->closeModal();
    }

    public function togglePublish($courseId)
    {
        $course = DB::table('courses')->where('id', $courseId)->first();
        
        DB::table('courses')
            ->where('id', $courseId)
            ->update([
                'is_published' => !$course->is_published,
                'updated_at' => now(),
            ]);

        session()->flash('message', $course->is_published ? 'ยกเลิกการเผยแพร่แล้ว' : 'เผยแพร่คอร์สแล้ว');
    }

    public function deleteCourse($courseId)
    {
        // ลบ sections และ lessons ที่เกี่ยวข้อง
        $sections = DB::table('sections')->where('course_id', $courseId)->pluck('id');
        DB::table('lessons')->whereIn('section_id', $sections)->delete();
        DB::table('sections')->where('course_id', $courseId)->delete();
        
        // ลบ enrollments
        DB::table('enrollments')->where('course_id', $courseId)->delete();
        
        // ลบ course
        DB::table('courses')->where('id', $courseId)->delete();

        session()->flash('message', 'ลบคอร์สสำเร็จ');
    }

    public function cloneCourse($courseId)
    {
        $course = DB::table('courses')->where('id', $courseId)->first();
        
        if ($course) {
            $newCourseId = Str::uuid()->toString();
            
            DB::table('courses')->insert([
                'id' => $newCourseId,
                'title' => $course->title . ' (Copy)',
                'slug' => $course->slug . '-copy-' . time(),
                'description' => $course->description,
                'thumbnail_url' => $course->thumbnail_url,
                'price' => $course->price,
                'original_price' => $course->original_price,
                'is_published' => false,
                'trailer_url' => $course->trailer_url,
                'features' => $course->features,
                'what_you_will_learn' => $course->what_you_will_learn,
                'requirements' => $course->requirements,
                'instructor_id' => $course->instructor_id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            session()->flash('message', 'คัดลอกคอร์สสำเร็จ');
        }
    }

    public function render()
    {
        $courses = DB::table('courses')
            ->when($this->search, function($query) {
                $query->where('title', 'like', '%' . $this->search . '%');
            })
            ->orderBy('created_at', 'desc')
            ->get();

        return view('livewire.admin.courses-page', [
            'courses' => $courses,
        ])->layout('layouts.admin', ['title' => 'จัดการคอร์ส - Admin']);
    }
}
