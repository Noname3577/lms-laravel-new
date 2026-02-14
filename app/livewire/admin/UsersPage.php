<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;

class UsersPage extends Component
{
    use WithPagination;

    public $search = '';

    public function render()
    {
        $users = DB::table('profiles')
            ->where('email', 'like', '%'.$this->search.'%')
            ->orWhere('username', 'like', '%'.$this->search.'%')
            ->orWhere('first_name', 'like', '%'.$this->search.'%')
            ->orWhere('last_name', 'like', '%'.$this->search.'%')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.admin.users-page', [
            'users' => $users
        ])->layout('layouts.admin', ['title' => 'จัดการผู้ใช้']);
    }
}
