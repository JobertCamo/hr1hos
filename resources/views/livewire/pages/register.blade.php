<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new #[Layout('components.layouts.guest')]
class extends Component {

    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Handle an incoming registration request.
     */
    public function register(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        event(new Registered($user = User::create($validated)));

        // Auth::login($user);

        $this->redirect(route('login', absolute: false), navigate: true);
    }
    
}; ?>

<div>
    <form class="space-y-3" wire:submit="register">
      <input type="text" wire:model="name" name="name" placeholder="Full Name" class="@error('name') border-red-500 placeholder-red-500 @enderror w-full p-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
      <x-input-error :messages="$errors->get('name')" class="" />
      <input type="email" wire:model="email" name="email" placeholder="Email Address" class="@error('email') border-red-500 placeholder-red-500 @enderror w-full p-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
      <x-input-error :messages="$errors->get('email')" class="" />
      <!-- Password with Eye Icon -->
      <div class="relative">
        <input type="password" wire:model="password" name="password" id="password" placeholder="Password" class="@error('password') border-red-500 placeholder-red-500 @enderror w-full p-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 pr-10">
        <i class="fa-solid fa-eye absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 cursor-pointer" onclick="togglePassword('password', this)"></i>
      </div>
      <x-input-error :messages="$errors->get('password')" class="" />
      <div class="relative">
        <input type="password" wire:model="password_confirmation" name="password" id="password" placeholder="Confirm Password" class="@error('password') border-red-500 placeholder-red-500 @enderror w-full p-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 pr-10">
        <i class="fa-solid fa-eye absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 cursor-pointer" onclick="togglePassword('password', this)"></i>
      </div>
      <x-input-error :messages="$errors->get('password_confirmation')" class="" />
        
      <button type="submit" class="w-full bg-blue-500 text-white p-3 rounded-lg hover:bg-blue-600 transition">Register</button>
    </form>
</div>
