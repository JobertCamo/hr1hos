<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\WithPagination;

new #[Layout('components.layouts.admin')] 
class extends Component {



    public function mount() {
        
    }
    
}; ?>

<div class="p-6 bg-white rounded-md space-y-10">

  <!-- Breadcrumb -->
  {{-- <nav class="flex items-center text-gray-500 text-sm mb-6">
    <i class="bx bx-home text-slate-600 text-lg mr-1"></i>
    <a href="dashboard.php" class="hover:text-slate-600">Dashboard</a>
    <span class="mx-2">/</span>
    <span>Profile</span>
  </nav>

  <!-- Page Header -->
  <div class="flex items-center gap-3 mb-6">
    <i class="bx bx-user-circle text-slate-700 text-3xl"></i>
    <h1 class="text-2xl font-bold text-gray-800">My Profile</h1>
  </div>

  <!-- Profile Card -->
  <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

    <!-- Profile Picture -->
    <div class="bg-white rounded-lg shadow-md p-6 flex flex-col items-center">
      <img src="../../assets/img/default-avatar.png" class="w-32 h-32 rounded-full border-4 border-blue-500 shadow-md" alt="Profile Picture">
      <h2 class="mt-4 text-lg font-semibold text-gray-800">John Doe</h2>
      <p class="text-gray-500">Applicant</p>
      <label for="file-upload" class="cursor-pointer mt-4 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
        Change Photo
      </label>
      <input wire:model='file' id="file-upload" type="file" name="profile_picture" class="hidden">
    </div>

    <!-- Personal Info -->
    <div class="bg-white rounded-lg shadow-md p-6 md:col-span-2">
      <h2 class="text-xl font-semibold text-gray-700 mb-4">Personal Information</h2>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="block text-gray-600">Full Name</label>
          <input type="text" value="John Doe" class="w-full border rounded-lg px-4 py-2 mt-1 focus:ring-2 focus:ring-blue-400">
        </div>
        <div>
          <label class="block text-gray-600">Email</label>
          <input type="email" value="johndoe@example.com" class="w-full border rounded-lg px-4 py-2 mt-1 focus:ring-2 focus:ring-blue-400">
        </div>
        <div>
          <label class="block text-gray-600">Phone Number</label>
          <input type="text" value="+63 912 345 6789" class="w-full border rounded-lg px-4 py-2 mt-1 focus:ring-2 focus:ring-blue-400">
        </div>
        <div>
          <label class="block text-gray-600">Address</label>
          <input type="text" value="Quezon City, PH" class="w-full border rounded-lg px-4 py-2 mt-1 focus:ring-2 focus:ring-blue-400">
        </div>
      </div>
      <button class="mt-6 px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
        Save Changes
      </button>
    </div> --}}

  {{-- </div> --}}

  <livewire:profile.update-profile-information-form/>
  <livewire:profile.update-password-form/>

</div>
