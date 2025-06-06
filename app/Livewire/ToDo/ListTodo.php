<?php

namespace App\Livewire\ToDo;

use App\Livewire\Component\AlertSuccess;
use App\Livewire\TodoItem\ModalCreateTodoItem;
use App\Models\ToDo;
use App\Models\ToDoItem;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class ListTodo extends Component
{
    public $listTodo;
    public $listTodoItem;

    public function boot()
    {
        $this->listTodo = ToDo::where('user_id', auth()->user()->id)
            ->orderByDesc('created_at')
            ->get();

        $this->listTodoItem = ToDoItem::all();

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

    public function openModalCreateTodoItem(string $code)
    {
        $this->dispatch('do-open', $code)->to(ModalCreateTodoItem::class);
    }

    public function checkTogle(int $id)
    {
        $item = ToDoItem::where('id', $id)->first();

        ToDoItem::where('id', $id)
            ->update([
                'checked' => !$item->checked,
                'updated_at' => Carbon::now()
            ]);

        Log::info('checked item todo berhasil.', [
            'user_id' => auth()->user()->id,
            'todo_item_id' => $id
        ]);

        $this->dispatch('refresh')->self();
    }

    public function deleteTodo(string $code)
    {
        ToDo::where('code', $code)
            ->where('user_id', auth()->user()->id)
            ->delete();

        Log::info('hapus todo berhasil', [
            'user_id' => auth()->user()->id,
            'code_todo' => $code
        ]);

        $this->dispatch('do-open', 'Todo berhasil dihapus.')->to(AlertSuccess::class);
        $this->dispatch('refresh')->self();
    }

    public function deleteTodoItem(int $idItem)
    {
        ToDoItem::where('id', $idItem)
            ->delete();

        Log::info('hapus item todo berhasil', [
            'user_id' => auth()->user()->id,
            'to_do_item_id' => $idItem
        ]);

        $this->dispatch('do-open', 'Todo item berhasil dihapus.')->to(AlertSuccess::class);
        $this->dispatch('refresh')->self();
    }

    public function render()
    {
        return view('livewire.to-do.list-todo');
    }
}
