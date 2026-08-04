<?php

namespace App\Livewire;

use App\Models\Order;
use Livewire\Component;
use Livewire\Attributes\On;
use App\Events\OrderUpdated;

class OrderStatus extends Component
{
    public Order $order;

    public function mount(): void
    {
        $this->order= Order::orderBy('id', 'desc')->first();
    }

    public function render(): \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
    {
        return view('livewire.order-status');
    }

    #[On('echo:my-channel-orders,OrderUpdated')]
    public function updateOrder(): void
    {
        $this->order= Order::orderBy('id', 'desc')->first();
    }

}
