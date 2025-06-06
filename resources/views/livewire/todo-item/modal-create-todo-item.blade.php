<div @class([
    'fixed top-0 right-0 bottom-0 left-0 bg-slate-300/20 z-50',
    'hidden' => !$open,
])>
    <div class="flex h-screen justify-center items-center">
        <section class="w-7/12 mb-4 bg-base-100 rounded shadow-2xl text-slate-400">
            <div class="p-4 border-b-1 border-neutral">
                <h2 class="font-bold">Tambah todo item</h2>
            </div>

            <section class="px-8 py-4">

                <div class="mb-4">
                    <label for="description" class="mb-4">Deskirpsi</label>
                    <input type="text" wire:model="description" id="name"
                        class="w-full input input-neutral bg-base-300" placeholder="description" autocomplete="off">

                    @error('description')
                        <p class="text-red-500 italic text-sm">{{ $message }}</p>
                    @enderror
                </div>

            </section>

            <div class="p-4 border-t-1 border-neutral flex items-center gap-2 justify-end overflow-scroll">

                <button type="button" wire:click="doClose"
                    class="btn btn-error btn-sm text-white w-2/12">Batal</button>

                <button type="button" wire:click="createTodoItem"
                    class="btn btn-secondary btn-sm text-white w-2/12">Simpan</button>

            </div>
        </section>
    </div>
</div>
