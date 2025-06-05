<!DOCTYPE html>
<html lang="en" data-theme="night">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>{{ env('APP_NAME') }}</title>

    <!-- our project just needs Font Awesome Solid + Brands -->
    <link href="/assets/fontawesome-free-6.7.2-web/css/fontawesome.css" rel="stylesheet" />
    <link href="/assets/fontawesome-free-6.7.2-web/css/brands.css" rel="stylesheet" />
    <link href="/assets/fontawesome-free-6.7.2-web/css/solid.css" rel="stylesheet" />
    <link href="/assets/fontawesome-free-6.7.2-web/css/sharp-thin.css" rel="stylesheet" />
    <link href="/assets/fontawesome-free-6.7.2-web/css/duotone-thin.css" rel="stylesheet" />
    <link href="/assets/fontawesome-free-6.7.2-web/css/sharp-duotone-thin.css" rel="stylesheet" />

    @vite('resources/css/app.css')

    @livewireStyles
</head>

<body class="bg-base-300">

    {{-- navbar --}}
    <nav class="fixed flex justify-center navbar h-16 z-50 bg-base-100 shadow-2xl ">
        <section class="w-11/12">
            <div class="navbar">

                <div class="flex-1">
                    <a href="/" class="btn btn-ghost text-xl">templateku</a>
                </div>

                <div class="flex-none justify-center itmes-center">
                    <a class="btn btn-link no-underline">Profile</a>
                </div>

            </div>
        </section>
    </nav>
    {{-- endnavbar --}}

    <div class="flex justify-center mx-2">
        <div class="w-11/12">

            <div class="flex justify-center gap-2">

                <main class="pt-18 basis-9/12 h-screen overflow-scroll ">

                    <div class="mx-2 pt-2 px-4">

                        <div class="flex my-4 justify-end">
                            <button class=" btn btn-sm btn-secondary w-3/12 text-slate-50">Buat to
                                do</button>
                        </div>

                        @for ($i = 0; $i < 10; $i++)
                            <section class="mb-8 bg-base-100 rounded shadow-2xl text-slate-400">
                                <div
                                    class="flex items-center justify-between  p-4 border-b-1 border-neutral group h-14">
                                    <h2 class="font-bold">To do list</h2>

                                    <button class="hidden group-hover:block btn btn-error btn-sm text-slate-50">
                                        Hapus
                                    </button>
                                </div>

                                <section>
                                    <div
                                        class="items-center hover:bg-base-300 py-1 px-4 flex border-b border-neutral group">
                                        <div class="basis-1/12 h-10 flex justify-center items-center">
                                            <input type="checkbox" id="checkbox3" class="checkbox checkbox-sm" />
                                        </div>

                                        <div class="basis-10/12 flex justify-start items-center">
                                            <label for="checkbox3">Desain a ad</label>
                                        </div>

                                        <div class="basis-1/12 flex justify-center items-center">
                                            <button class="hidden group-hover:block btn btn-ghost">
                                                <i class="fa-regular fa-trash-can"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <div
                                        class="items-center hover:bg-base-300 py-1 px-4 flex border-b border-neutral group">
                                        <div class="basis-1/12 h-10 flex justify-center items-center">
                                            <input type="checkbox" id="checkbox3" class="checkbox checkbox-sm" />
                                        </div>

                                        <div class="basis-10/12 flex justify-start items-center">
                                            <label for="checkbox3">Desain a ad</label>
                                        </div>

                                        <div class="basis-1/12 flex justify-center items-center">
                                            <button class="hidden group-hover:block btn btn-ghost">
                                                <i class="fa-regular fa-trash-can"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <div
                                        class="items-center hover:bg-base-300 py-1 px-4 flex border-b border-neutral group">
                                        <div class="basis-1/12 h-10 flex justify-center items-center">
                                            <input type="checkbox" id="checkbox3" class="checkbox checkbox-sm" />
                                        </div>

                                        <div class="basis-10/12 flex justify-start items-center">
                                            <label for="checkbox3">Desain a ad</label>
                                        </div>

                                        <div class="basis-1/12 flex justify-center items-center">
                                            <button class="hidden group-hover:block btn btn-ghost">
                                                <i class="fa-regular fa-trash-can"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <div class="items-center py-2 px-4 text-center">
                                        <button class="btn btn-link no-underline p-0">
                                            <i class="fa-solid fa-plus"></i> Add new task
                                        </button>
                                    </div>
                                </section>
                            </section>
                        @endfor

                        <div class="hidden top-0 right-0 bottom-0 left-0 bg-slate-300/20 z-50">
                            <div class="flex h-screen justify-center items-center">
                                <section class="w-7/12 mb-4 bg-base-100 rounded shadow-2xl text-slate-400">
                                    <div class="p-4 border-b-1 border-neutral">
                                        <h2 class="font-bold">Buat To Do</h2>
                                    </div>

                                    <section class="px-8 py-4">

                                        <div class="mb-4">
                                            <label for="username" class="mb-4">Nama</label>
                                            <input type="text" id="name"
                                                class="w-full input input-neutral bg-base-300" placeholder="Username"
                                                autocomplete="off">
                                            <p class="text-red-500 italic text-sm">Lorem ipsum, dolor sit amet
                                                consectetur
                                                adipisicing.
                                            </p>
                                        </div>


                                    </section>

                                    <div
                                        class="p-4 border-t-1 border-neutral flex items-center gap-2 justify-end overflow-scroll">

                                        <button class="btn btn-error btn-sm text-white w-2/12">Batal</button>

                                        <button class="btn btn-secondary btn-sm text-white w-2/12">Kirim</button>

                                    </div>
                                </section>
                            </div>
                        </div>


                    </div>
                </main>
            </div>

        </div>
    </div>


    @livewireScripts

</body>

</html>
