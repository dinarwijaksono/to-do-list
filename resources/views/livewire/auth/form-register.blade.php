<div class="w-4/12">
    <h1 class="bg-base-300 text-2xl font-bold text-center mb-6">Templateku</h1>

    <section class="bg-base-100 mb-4 rounded shadow-2xl text-slate-400 w-full border border-neutral p-8">

        <div class="flex justify-between">
            <h1 class="text-xl font-bold text-white">Register</h1>

            <p class="text-sm italic">Saya sudah punya akun <a href="/login"
                    class="btn m-0 p-0 no-underline btn-link">Login</a>
            </p>
        </div>

        @if (session()->has('registerSuccess'))
            <div role="alert"
                class="text-slate-300 alert alert-vertical bg-green-800/70 rounded sm:alert-horizontal mb-4">
                <i class="fa-solid fa-circle-check fa-2xl"></i>

                <div>
                    <h3 class="font-bold">Success</h3>
                    <div class="text-xs">{{ session()->get('registerSuccess') }}</div>
                </div>
            </div>
        @endif

        <div class="mb-4">
            <input type="text" wire:model="name" wire:keydown.enter="save"
                class="w-full input input-neutral bg-base-300" placeholder="Name">

            @error('name')
                <p class="text-red-500 italic text-sm">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <input type="text" wire:model="email" wire:keydown.enter="save"
                class="w-full input input-neutral bg-base-300" placeholder="Email">

            @error('email')
                <p class="text-red-500 italic text-sm">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <input type="password" wire:model="password" wire:keydown.enter="save"
                class="w-full input input-neutral bg-base-300" placeholder="Password">

            @error('password')
                <p class="text-red-500 italic text-sm">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <input type="password" wire:model="confirmPassword" wire:keydown.enter="save"
                class="w-full input input-neutral bg-base-300" placeholder="Password">

            @error('confirmPassword')
                <p class="text-red-500 italic text-sm">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4 flex justify-end">
            <button type="button" wire:click="save"
                class="btn btn-secondary w-4/12 text-white rounded-sm">Register</button>
        </div>

    </section>
</div>
