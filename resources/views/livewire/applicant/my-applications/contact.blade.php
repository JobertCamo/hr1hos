<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new #[Layout('components.layouts.app')]
 class extends Component {
    //
}; ?>

<div class="p-6">

  <!-- Breadcrumb -->
  <nav class="flex items-center text-gray-500 text-sm mb-6">
    <i class="bx bx-home text-slate-600 text-lg mr-1"></i>
    <a href="dashboard.php" class="hover:text-slate-600">Dashboard</a>
    <span class="mx-2">/</span>
    <span>Contact HR</span>
  </nav>

  <!-- Page Header -->
  <div class="flex items-center gap-3 mb-6">
    <i class="bx bx-envelope text-slate-700 text-3xl"></i>
    <h1 class="text-2xl font-bold text-gray-800">Contact Human Resources</h1>
  </div>

  <!-- Grid Layout -->
  <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    
    <!-- Left Side: Info Card -->
    <div class="md:col-span-1 bg-gradient-to-br from-blue-500 to-blue-700 text-white p-6 rounded-xl shadow-lg space-y-4">
      <h2 class="text-lg font-semibold">HR Contact Info</h2>
      <p class="text-sm">For inquiries or support, reach out to our HR team directly or use the form to send a message.</p>
      <ul class="space-y-2">
        <li class="flex items-center gap-2"><i class="bx bx-phone text-lg"></i> +63 912 345 6789</li>
        <li class="flex items-center gap-2"><i class="bx bx-envelope text-lg"></i> hr@company.com</li>
        <li class="flex items-center gap-2"><i class="bx bx-map text-lg"></i> 123 Business St, Quezon City</li>
      </ul>
    </div>

    <!-- Right Side: Contact Form -->
    <div class="md:col-span-2 bg-white p-6 rounded-xl shadow-md">
      <form action="send_message.php" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4">

        <div>
          <label for="name" class="block text-gray-700 font-medium">Your Name</label>
          <input type="text" name="name" id="name" class="w-full border rounded-lg px-4 py-2 mt-1 focus:ring-2 focus:ring-blue-400" required>
        </div>

        <div>
          <label for="email" class="block text-gray-700 font-medium">Your Email</label>
          <input type="email" name="email" id="email" class="w-full border rounded-lg px-4 py-2 mt-1 focus:ring-2 focus:ring-blue-400" required>
        </div>

        <div class="md:col-span-2">
          <label for="subject" class="block text-gray-700 font-medium">Subject</label>
          <input type="text" name="subject" id="subject" class="w-full border rounded-lg px-4 py-2 mt-1 focus:ring-2 focus:ring-blue-400" required>
        </div>

        <div class="md:col-span-2">
          <label for="message" class="block text-gray-700 font-medium">Message</label>
          <textarea name="message" id="message" rows="4" class="w-full border rounded-lg px-4 py-2 mt-1 focus:ring-2 focus:ring-blue-400" required></textarea>
        </div>

        <div class="md:col-span-2">
          <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition">
            Send Message
          </button>
        </div>

      </form>
    </div>

  </div>

</div>
