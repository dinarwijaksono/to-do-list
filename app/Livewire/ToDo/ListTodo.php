<?php

namespace App\Livewire\ToDo;

use App\Models\ToDo;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class ListTodo extends Component
{
    public $listTodo;

    public function boot()
    {
        $this->listTodo = ToDo::where('user_id', auth()->user()->id)
            ->orderByDesc('created_at')
            ->get();
        Log::info('dapatkan todo berhasil', [
            'user_id' => auth()->user()->id
        ]);
    }

    public function getListeners()
    {
        return [
            'refresh' => 'render'
        ];
    }

    public function openModalCreateTodo()
    {
        $this->dispatch('do-open')->to(ModalCreateTodo::class);
    }

    public function render()
    {
        return view('livewire.to-do.list-todo');
    }
}
