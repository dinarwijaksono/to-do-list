<nav class="fixed flex justify-center navbar h-16 z-50 bg-base-100 shadow-2xl ">
    <section class="w-11/12">
        <div class="navbar">

            <div class="flex-1">
                <a href="/" class="btn btn-ghost text-xl">templateku</a>
            </div>

            <div class="flex-none justify-center itmes-center">
                <a class="btn btn-link no-underline">{{ auth()->user()->name }}</a>
            </div>

            <div class="flex-none justify-center itmes-center">
                <button type="button" wire:click="logout"
                    class="btn btn-link btn-sm text-red-500 text-bold no-underline">Logout</button>
            </div>

        </div>
    </section>
</nav>
