<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.guest')]
 class extends Component {
    
    public LoginForm $form;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();

        if(Auth::user()->role === 'hr'){
            // $this->redirectIntended(default: route('admin-dash', absolute: false), navigate: true);
            $this->redirect('/admin-dashboard');
        }else{
            $this->redirect('/applicant-dashboard');
            // $this->redirectIntended(default: route('dash', absolute: false), navigate: true);
        }
        
        // $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }
    
}; ?>

<div>
    <x-auth-session-status class="mb-4" :status="session('status')" />
    
    <form class="space-y-3" wire:submit="login">
        <input wire:model="form.email" id="email" name="email" placeholder="Email" class="@error('form.email') border-red-500 placeholder-red-500 @enderror w-full p-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
        <x-input-error :messages="$errors->get('form.email')" class="mt-2" />

        <!-- Password with Eye Icon -->
        <div class="relative">
            <input type="password" wire:model="form.password" name="password"id="password" placeholder="Password" class="@error('form.password') border-red-500 placeholder-red-500 @enderror w-full p-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 pr-10">
            <i class="fa-solid fa-eye absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 cursor-pointer" onclick="togglePassword('password', this)"></i>
        </div>
        <x-input-error :messages="$errors->get('form.password')" class="mt-2" />

        <button type="submit" class="w-full bg-blue-500 text-white p-3 rounded-lg hover:bg-blue-600 transition">Login</button>
    </form>
</div>
