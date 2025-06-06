<?php

namespace App\Livewire\TodoItem;

use App\Livewire\Component\AlertSuccess;
use App\Livewire\ToDo\ListTodo;
use App\Models\ToDo;
use App\Models\ToDoItem;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use Illuminate\Support\Str;

class ModalCreateTodoItem extends Component
{
    public $open = false;

    public $code;
    public $description;

    public $todo;

    public function boot()
    {
        $this->todo = ToDo::where('user_id', auth()->user()->id)
            ->where('code', $this->code)
            ->first();
    }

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
            'description' => 'required'
        ];
    }

    public function doOpen(string $code)
    {
        $this->open = true;
        $this->code = $code;
    }

    public function doClose()
    {
        $this->open = false;

        $this->description = '';
    }

    public function createTodoItem()
    {
        $this->validate();

        $todo = ToDo::where('code', $this->code)->first();

        ToDoItem::create([
            'to_do_id' => $todo->id,
            'description' => $this->description
        ]);

        Log::info('buat todo item berhasil', [
            'user_id' => auth()->user()->id,
        ]);

        $this->open = false;
        $this->description = '';

        $this->dispatch('refresh')->to(ListTodo::class);
        $this->dispatch('do-open', 'Todo item berhasil di buat.')->to(AlertSuccess::class);
    }

    public function render()
    {
        return view('livewire.todo-item.modal-create-todo-item');
    }
}
