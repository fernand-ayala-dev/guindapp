<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public LoginForm $form;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div class=" flex items-center justify-center px-4">

    <div class="w-full max-w-md bg-red-950 rounded-2xl shadow-2xl p-8 border border-gray-700">

        <!-- Logo / Título -->
        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold text-white
        -400">
                GUINDAPP
            </h1>
            <p class="text-white mt-2">
                Inicia sesión para continuar
            </p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status
            class="mb-4 text-green-400"
            :status="session('status')"
        />

        <form wire:submit="login" class="space-y-5">

            <!-- Email -->
            <div>
                <x-input-label
                    for="email"
                    :value="__('Email')"
                    class="text-white mb-1"
                />

                <x-text-input
                    wire:model="form.email"
                    id="email"
                    class="block w-full bg-gray-700 border-gray-600 text-white placeholder-gray-400 rounded-lg focus:border-yellow-400 focus:ring-yellow-400"
                    type="email"
                    name="email"
                    required
                    autofocus
                    autocomplete="username"
                />

                <x-input-error
                    :messages="$errors->get('form.email')"
                    class="mt-2 text-red-400"
                />
            </div>

            <!-- Password -->
            <div>
                <x-input-label
                    for="password"
                    :value="__('Password')"
                    class="text-white mb-1"
                />

                <x-text-input
                    wire:model="form.password"
                    id="password"
                    class="block w-full bg-gray-700 border-gray-600 text-white placeholder-gray-400 rounded-lg focus:border-yellow-400 focus:ring-yellow-400"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                />

                <x-input-error
                    :messages="$errors->get('form.password')"
                    class="mt-2 text-red-400"
                />
            </div>

            <!-- Remember Me -->
            <div class="flex items-center">
                <input
                    wire:model="form.remember"
                    id="remember"
                    type="checkbox"
                    class="rounded border-gray-600 bg-gray-700 text-white focus:ring-yellow-400"
                    name="remember"
                >

                <label for="remember" class="ml-2 text-sm text-gray-300">
                    Recordarme
                </label>
            </div>

            <!-- Links -->
            <div class="flex justify-between items-center text-sm">

                @if (Route::has('password.request'))
                    <a
                        href="{{ route('password.request') }}"
                        wire:navigate
                        class="text-white hover:text-red-800 transition"
                    >
                        ¿Olvidaste tu contraseña?
                    </a>
                @endif

            </div>

            <!-- Button -->
            <button
                type="submit"
                class="w-full bg-yellow-50 hover:bg-red-500 text-gray-900 font-bold py-3 rounded-lg transition duration-300 shadow-lg hover:shadow-yellow-500/20"
            >
                Iniciar Sesión
            </button>

        </form>

    </div>

</div>
