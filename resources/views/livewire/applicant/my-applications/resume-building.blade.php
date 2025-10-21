<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new #[Layout('components.layouts.app')]
 class extends Component {
    //
}; ?>

<div class="p-6">

  <!-- Breadcrumb Navigation -->
  <nav class="flex items-center text-gray-500 text-sm mb-6">
    <i class="bx bx-home text-slate-600 text-lg mr-1"></i>
    <a href="dashboard.php" class="hover:text-slate-600">Dashboard</a>
    <span class="mx-2">/</span>
    <span>Resume Building</span>
  </nav>

  <!-- Page Header -->
  <div class="flex items-center gap-3 mb-6">
    <i class="bx bx-file text-slate-700 text-3xl"></i>
    <h1 class="text-2xl font-bold text-gray-800">Resume Building</h1>
  </div>

  <!-- Resume Tips Section -->
  <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

    <!-- Writing Tips -->
    <div class="p-6 bg-white rounded-lg shadow">
      <h2 class="text-lg font-semibold text-slate-700 mb-3">Writing Tips</h2>
      <ul class="list-disc list-inside text-gray-600 space-y-2">
        <li>Keep your resume concise and relevant to the job.</li>
        <li>Highlight skills and achievements rather than duties.</li>
        <li>Use action verbs like "Led," "Developed," or "Achieved."</li>
        <li>Customize your resume for each application.</li>
      </ul>
    </div>

    <!-- Layout & Design -->
    <div class="p-6 bg-white rounded-lg shadow">
      <h2 class="text-lg font-semibold text-slate-700 mb-3">Layout & Design</h2>
      <ul class="list-disc list-inside text-gray-600 space-y-2">
        <li>Use a clean and professional format.</li>
        <li>Stick to 1-2 font styles and avoid bright colors.</li>
        <li>Ensure proper spacing and alignment for readability.</li>
        <li>Include clear sections: Contact Info, Skills, Experience, Education.</li>
      </ul>
    </div>

  </div>

</div>
