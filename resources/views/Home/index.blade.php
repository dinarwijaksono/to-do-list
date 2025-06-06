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

    @livewire('component.navbar')

    <div class="flex justify-center mx-2">
        <div class="w-11/12">

            <div class="flex justify-center gap-2">

                <main class="pt-18 basis-9/12 h-screen overflow-scroll ">

                    <div class="mx-2 pt-2 px-4">

                        @livewire('component.alert-success')

                        @livewire('to-do.list-todo')

                        @livewire('to-do.modal-create-todo')

                        @livewire('todo-item.modal-create-todo-item')

                    </div>
                </main>
            </div>

        </div>
    </div>


    @livewireScripts

</body>

</html>
