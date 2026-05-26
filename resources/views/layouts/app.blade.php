<!DOCTYPE html>
<html lang="pt-BR" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="csrf-param" content="_token">
    <title>@yield('title', 'ALERT - Sistema de Gestão Política')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body
    class="min-h-screen bg-gray-50 text-gray-900 dark:bg-gray-900 dark:text-gray-100"
    x-data="{ sidebarOpen: window.innerWidth >= 1024 }"
    @toggle-sidebar.window="sidebarOpen = !sidebarOpen"
>
    <x-sidebar />

    <div
        class="flex min-h-screen flex-col transition-[padding] duration-300 ease-in-out"
        :class="sidebarOpen ? 'pl-72' : 'pl-0'"
    >
        <x-navbar />

        <main id="mainContent" class="flex-1 p-4 lg:p-6">
            <div class="mx-auto max-w-7xl">
                @yield('content')
            </div>
        </main>

        <x-footer />
    </div>

    <x-confirm-dialog />
</body>
</html>
