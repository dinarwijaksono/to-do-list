<div role="alert" @class([
    'text-slate-300 alert alert-vertical bg-green-800/70 rounded sm:alert-horizontal mb-4',
    'hidden' => !$open,
])>
    <i class="fa-solid fa-circle-check fa-2xl"></i>

    <div>
        <h3 class="font-bold">Success</h3>
        <div class="text-xs">{{ $message }}</div>
    </div>
    <button wire:click="doClose" class="btn btn-sm bg-green-800/0 border-0">
        <i class="fa-solid fa-xmark fa-xl"></i>
    </button>
</div>
