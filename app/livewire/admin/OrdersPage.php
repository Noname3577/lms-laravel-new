<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;

class OrdersPage extends Component
{
    use WithPagination;

    public $search = '';

    public function render()
    {
        $orders = DB::table('orders')
            ->join('profiles', 'orders.user_id', '=', 'profiles.id')
            ->select('orders.*', 'profiles.email', 'profiles.first_name', 'profiles.last_name')
            ->where('orders.id', 'like', '%'.$this->search.'%')
            ->orWhere('profiles.email', 'like', '%'.$this->search.'%')
            ->orderBy('orders.created_at', 'desc')
            ->paginate(10);

        return view('livewire.admin.orders-page', [
            'orders' => $orders
        ])->layout('layouts.admin', ['title' => 'จัดการคำสั่งซื้อ']);
    }
}
