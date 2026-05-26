<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ALERT - Login</title>
    @vite(['resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body
    class="flex min-h-screen items-center justify-center bg-gradient-to-br from-indigo-500 to-purple-700 p-4"
    x-data="loginForm({ loginUrl: @js(route('login')) })"
>
    <div class="w-full max-w-md rounded-2xl border border-white/20 bg-white/95 p-8 shadow-xl backdrop-blur">
        <div class="mb-8 text-center">
            <h1 class="mb-2 text-2xl font-bold text-gray-800">
                <i class="fas fa-shield-alt mr-2 text-indigo-600"></i>ALERT
            </h1>
            <p class="text-sm text-gray-600">Sistema de Gestão Política</p>
        </div>

        @if ($errors->any())
            <x-alert variant="danger" class="mb-4">
                <ul class="list-inside list-disc text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </x-alert>
        @endif

        <x-alert variant="danger" class="mb-4" x-show="feedback.type === 'danger'" x-cloak>
            <i class="fas fa-exclamation-triangle mr-2"></i>
            <span x-text="feedback.message"></span>
        </x-alert>

        <form method="POST" action="{{ route('login') }}" class="space-y-4" @submit.prevent="submitLogin($event)">
            @csrf

            <div>
                <label for="email" class="sr-only">Email</label>
                <div class="flex overflow-hidden rounded-lg border-2 border-gray-200 focus-within:border-indigo-500 focus-within:ring-2 focus-within:ring-indigo-200">
                    <span class="flex items-center bg-transparent px-3 text-gray-500">
                        <i class="fas fa-envelope"></i>
                    </span>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Seu email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="email"
                        autofocus
                        class="w-full border-0 px-3 py-3 text-sm outline-none @error('email') ring-2 ring-red-400 @enderror"
                    >
                </div>
                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="sr-only">Senha</label>
                <div class="flex overflow-hidden rounded-lg border-2 border-gray-200 focus-within:border-indigo-500 focus-within:ring-2 focus-within:ring-indigo-200">
                    <span class="flex items-center bg-transparent px-3 text-gray-500">
                        <i class="fas fa-lock"></i>
                    </span>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Sua senha"
                        required
                        autocomplete="current-password"
                        class="w-full border-0 px-3 py-3 text-sm outline-none @error('password') ring-2 ring-red-400 @enderror"
                    >
                </div>
                @error('password')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <label class="flex items-center gap-2 text-sm text-gray-700">
                <input
                    type="checkbox"
                    id="remember"
                    name="remember"
                    class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                    {{ old('remember') ? 'checked' : '' }}
                >
                Lembrar-me
            </label>

            <x-button
                type="submit"
                variant="primary"
                class="w-full bg-gradient-to-br from-indigo-500 to-purple-700 hover:from-indigo-600 hover:to-purple-800 focus:ring-indigo-500"
                x-bind:disabled="loading"
            >
                <i class="fas fa-sign-in-alt" x-show="!loading"></i>
                <i class="fas fa-spinner fa-spin" x-show="loading" x-cloak></i>
                <span x-text="loading ? 'Entrando...' : 'Entrar'"></span>
            </x-button>
        </form>

        <div class="mt-6 text-center">
            <p class="mb-2">
                <a href="{{ route('register') }}" class="text-sm text-indigo-700 no-underline hover:underline">
                    <i class="fas fa-user-plus mr-1"></i>Não tem uma conta? Cadastre-se
                </a>
            </p>
            <small class="text-xs text-gray-500">
                © 2025 ALERT - Todos os direitos reservados
            </small>
        </div>
    </div>
</body>
</html>
