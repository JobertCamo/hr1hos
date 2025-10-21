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
    <span class="text-slate-700 font-medium">Applications Under Review</span>
  </nav>

  <!-- Page Header -->
  <div class="flex items-center gap-3 mb-6">
    <i class="bx bx-search-alt text-slate-700 text-3xl"></i>
    <h1 class="text-2xl font-bold text-gray-800">Applications Under Review</h1>
  </div>

  <!-- Applications Table -->
  <div class="bg-white rounded-xl shadow p-6 overflow-x-auto">
    <table class="min-w-full border border-gray-200 rounded-lg">
      <thead class="bg-gray-100">
        <tr>
          <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600 border-b">Job Title</th>
          <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600 border-b">Reviewer</th>
          <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600 border-b">Status</th>
          <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600 border-b">Date Submitted</th>
          <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600 border-b">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-100 text-sm">
        <tr>
          <td class="px-6 py-4">UI/UX Designer</td>
          <td class="px-6 py-4">HR - Anna Lopez</td>
          <td class="px-6 py-4">
            <span class="px-3 py-1 bg-yellow-100 text-yellow-600 rounded-full text-xs">Review in Progress</span>
          </td>
          <td class="px-6 py-4">Aug 18, 2025</td>
          <td class="px-6 py-4">
            <a href="view_application.php?id=3" class="text-indigo-600 hover:underline">View</a>
          </td>
        </tr>
        <tr>
          <td class="px-6 py-4">Full Stack Developer</td>
          <td class="px-6 py-4">HR - Mark Rivera</td>
          <td class="px-6 py-4">
            <span class="px-3 py-1 bg-blue-100 text-blue-600 rounded-full text-xs">Pending Review</span>
          </td>
          <td class="px-6 py-4">Aug 14, 2025</td>
          <td class="px-6 py-4">
            <a href="view_application.php?id=4" class="text-indigo-600 hover:underline">View</a>
          </td>
        </tr>
      </tbody>
    </table>
  </div>

  
  </div>

</div>
