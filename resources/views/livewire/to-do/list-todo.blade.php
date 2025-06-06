<div>
    <div class="flex my-4 justify-end">
        <button type="button" wire:click="openModalCreateTodo" class=" btn btn-sm btn-secondary w-3/12 text-slate-50">
            Buat todo
        </button>
    </div>

    @foreach ($listTodo as $key)
        <section class="mb-8 bg-base-100 rounded shadow-2xl text-slate-400">
            <div class="flex items-center justify-between  p-4 border-b-1 border-neutral group h-14">
                <h2 class="font-bold">{{ $key->name }}</h2>

                <button type="button" wire:click="deleteTodo('{{ $key->code }}')"
                    class="hidden group-hover:block btn btn-error btn-sm text-slate-50">
                    Hapus
                </button>
            </div>

            <section>
                @foreach ($listTodoItem->where('to_do_id', $key->id) as $item)
                    <div class="items-center hover:bg-base-300 px-4 flex border-b border-neutral group">
                        <div wire:click="checkTogle('{{ $item->id }}')"
                            class="basis-1/12 h-10 flex justify-center items-center">
                            <input type="checkbox" class="checkbox checkbox-sm" @checked($item->checked) />
                        </div>

                        <div wire:click="checkTogle('{{ $item->id }}')"
                            class="basis-10/12 flex justify-start my-2 items-center">
                            <label @class([
                                'line-through' => $item->checked,
                            ])>{{ $item->description }}</label>
                        </div>

                        <div class="basis-1/12 flex justify-center items-center">
                            <button wire:click="deleteTodoItem('{{ $item->id }}')"
                                class="hidden group-hover:block btn btn-ghost">
                                <i class="fa-regular fa-trash-can"></i>
                            </button>
                        </div>
                    </div>
                @endforeach

                <div class="items-center py-2 px-4 text-center">
                    <button wire:click="openModalCreateTodoItem('{{ $key->code }}')"
                        class="btn btn-link no-underline p-0">
                        <i class="fa-solid fa-plus"></i> Add new task
                    </button>
                </div>
            </section>
        </section>
    @endforeach
</div>
