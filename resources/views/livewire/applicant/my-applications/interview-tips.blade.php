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
    <span>Interview Tips</span>
  </nav>

  <!-- Page Header -->
  <div class="flex items-center gap-3 mb-6">
    <i class="bx bx-chat text-slate-700 text-3xl"></i>
    <h1 class="text-2xl font-bold text-gray-800">Interview Tips</h1>
  </div>

  <!-- Tips Section -->
  <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    
    <!-- Preparation Tips -->
    <div class="p-6 bg-white rounded-lg shadow">
      <h2 class="text-lg font-semibold text-slate-700 mb-3">Preparation Tips</h2>
      <ul class="list-disc list-inside text-gray-600 space-y-2">
        <li>Research the company and the role you applied for.</li>
        <li>Prepare answers for common interview questions.</li>
        <li>Review your resume and experiences.</li>
        <li>Plan questions to ask the interviewer.</li>
      </ul>
    </div>

    <!-- On the Day -->
    <div class="p-6 bg-white rounded-lg shadow">
      <h2 class="text-lg font-semibold text-slate-700 mb-3">On the Day of Interview</h2>
      <ul class="list-disc list-inside text-gray-600 space-y-2">
        <li>Dress appropriately and professionally.</li>
        <li>Arrive early or join the virtual meeting on time.</li>
        <li>Bring copies of your resume and credentials.</li>
        <li>Be confident, calm, and maintain eye contact.</li>
      </ul>
    </div>

  </div>

</div>
