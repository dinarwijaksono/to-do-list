<?php

namespace App\Livewire\ToDo;

use App\Livewire\Component\AlertSuccess;
use App\Models\ToDo;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use Illuminate\Support\Str;

class ModalCreateTodo extends Component
{
    public $open = false;

    public $name;

    public function getListeners()
    {
        return [
            'do-open' => 'doOpen',
            'do-close' => 'doClose'
        ];
    }

    public function getRules()
    {
        return [
            'name' => 'required'
        ];
    }

    public function doOpen()
    {
        $this->open = true;
    }

    public function doClose()
    {
        $this->open = false;

        $this->name = '';
    }

    public function createTodo()
    {
        $this->validate();

        $code = Str::random(10);

        ToDo::create([
            'user_id' => auth()->user()->id,
            'code' => $code,
            'name' => $this->name,
        ]);

        Log::info('buat dodo berhasil', [
            'user_id' => auth()->user()->id,
            'code_todo' => $code
        ]);

        $this->open = false;
        $this->name = '';

        $this->dispatch('refresh')->to(ListTodo::class);
        $this->dispatch('do-open', 'Todo berhasil di buat.')->to(AlertSuccess::class);
    }

    public function render()
    {
        return view('livewire.to-do.modal-create-todo');
    }
}
