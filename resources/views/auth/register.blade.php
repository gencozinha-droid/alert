<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ALERT - Cadastro</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>*, body { font-family: 'Poppins', system-ui, sans-serif; }</style>
</head>
<body class="flex min-h-screen items-center justify-center bg-gradient-to-br from-indigo-500 to-purple-700 p-4">
    <div
        class="w-full max-w-lg rounded-2xl border border-white/20 bg-white/95 p-8 shadow-xl backdrop-blur"
        x-data="registerForm({ oldRole: @js(old('role', '')) })"
    >
        <div class="mb-8 text-center">
            <h1 class="mb-2 text-2xl font-bold text-gray-800">
                <i class="fas fa-shield-alt mr-2 text-indigo-600"></i>ALERT
            </h1>
            <p class="text-sm text-gray-600">Cadastro de Usuário</p>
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

        <x-alert variant="success" class="mb-4" x-show="feedback.type === 'success'" x-cloak>
            <i class="fas fa-check-circle mr-2"></i>
            <span x-text="feedback.message"></span>
        </x-alert>
        <x-alert variant="danger" class="mb-4" x-show="feedback.type === 'danger'" x-cloak>
            <i class="fas fa-exclamation-triangle mr-2"></i>
            <span x-text="feedback.message"></span>
        </x-alert>

        <form method="POST" action="{{ route('register') }}" class="space-y-4" @submit.prevent="submitRegister($event)">
            @csrf

            <x-input label="Nome Completo" name="name" :value="old('name')" required />

            <x-input label="E-mail" name="email" type="email" :value="old('email')" required />

            <div class="mb-4">
                <label class="mb-2 block text-sm font-medium text-gray-700">Tipo de Usuário <span class="text-red-500">*</span></label>
                <div class="space-y-2">
                    @foreach([
                        ['vereador', 'user-tie', 'Vereador', 'Acesso completo ao sistema'],
                        ['assessor', 'user-graduate', 'Assessor', 'Gestão de processos e relatórios'],
                        ['coordenador', 'user-cog', 'Coordenador', 'Coordenação de equipes'],
                    ] as [$role, $icon, $title, $desc])
                        <label
                            class="block cursor-pointer rounded-lg border-2 p-4 transition"
                            :class="selectedRole === '{{ $role }}'
                                ? 'border-indigo-500 bg-indigo-500 text-white'
                                : 'border-gray-200 hover:border-indigo-400 hover:bg-indigo-50'"
                            @click="selectRole('{{ $role }}')"
                        >
                            <input type="radio" name="role" value="{{ $role }}" class="sr-only" x-model="selectedRole">
                            <div class="text-center">
                                <div class="mb-2 text-2xl">
                                    <i class="fas fa-{{ $icon }}"></i>
                                </div>
                                <strong class="block">{{ $title }}</strong>
                                <span class="text-sm opacity-90">{{ $desc }}</span>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>

            <x-input label="Senha" name="password" type="password" required />
            <x-input label="Confirmar Senha" name="password_confirmation" type="password" required />

            <x-button
                type="submit"
                variant="primary"
                class="w-full bg-gradient-to-br from-indigo-500 to-purple-700 hover:from-indigo-600 hover:to-purple-800 focus:ring-indigo-500"
                x-bind:disabled="loading"
            >
                <i class="fas fa-user-plus" x-show="!loading"></i>
                <i class="fas fa-spinner fa-spin" x-show="loading" x-cloak></i>
                <span x-text="loading ? 'Cadastrando...' : 'Cadastrar'"></span>
            </x-button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-600">
            Já tem uma conta?
            <a href="{{ route('login') }}" class="font-medium text-indigo-700 hover:underline">Faça login</a>
        </p>
    </div>
</body>
</html>
