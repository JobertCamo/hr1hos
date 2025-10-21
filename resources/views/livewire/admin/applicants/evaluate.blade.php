<?php

use App\Models\Application;
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\WithPagination;

new #[Layout('components.layouts.admin')]
 class extends Component {

  use WithPagination;

  public function applicants() {
    return Application::with(['user', 'job'])
    ->where('status', 'Interview')
    ->orderBy('interview', 'asc')
    ->paginate(5);
  }

  public function with() {
    return [
      'applicant' => $this->applicants(),
    ];
  }
    
}; ?>

<div class="p-6">

  <!-- Breadcrumb Navigation -->
  <nav class="flex items-center text-gray-500 text-sm mb-6">
    <i class="bx bx-home text-slate-600 text-lg mr-1"></i>
    <a href="../admin/dashboard.php" class="hover:text-slate-600">Dashboard</a>
    <span class="mx-2">›</span>
    <i class="bx bx-user-check text-slate-600 text-lg mr-1"></i>
    <span class="font-semibold text-gray-700">Applicant Evaluation</span>
  </nav>

  <!-- Page Header -->
  <div class="flex items-center gap-3 mb-6">
    <i class="bx bx-star text-slate-700 text-3xl"></i>
    <h1 class="text-2xl font-bold text-gray-800">Applicant Evaluation</h1>
  </div>

  <!-- Main Content Card -->
  <div class="bg-white p-6 rounded-xl shadow-md border border-gray-200">
    <p class="text-gray-600 mb-6">
      Evaluate applicants based on their qualifications, experience, and interview performance.
    </p>

    <!-- Sample Evaluation Table -->
    <div class="overflow-x-auto">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-slate-50">
          <tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Applicant Name</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Position</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Score</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
          <tr>
            <td class="px-6 py-4 whitespace-nowrap">John Doe</td>
            <td class="px-6 py-4 whitespace-nowrap">Nurse</td>
            <td class="px-6 py-4 whitespace-nowrap">85%</td>
            <td class="px-6 py-4 whitespace-nowrap">
              <span class="px-3 py-1 text-xs rounded-full bg-green-100 text-green-700">Passed</span>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-right">
              <button class="px-4 py-1 bg-blue-600 text-white text-sm rounded hover:bg-blue-700">View</button>
            </td>
          </tr>
          <tr>
            <td class="px-6 py-4 whitespace-nowrap">Jane Smith</td>
            <td class="px-6 py-4 whitespace-nowrap">Medical Technologist</td>
            <td class="px-6 py-4 whitespace-nowrap">72%</td>
            <td class="px-6 py-4 whitespace-nowrap">
              <span class="px-3 py-1 text-xs rounded-full bg-yellow-100 text-yellow-700">Pending</span>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-right">
              <button class="px-4 py-1 bg-gray-500 text-white text-sm rounded hover:bg-gray-600">View</button>
            </td>
          </tr>
          
        </tbody>
      </table>
    </div>

    <!-- Add New Evaluation Button -->
    <div class="mt-6">
      <button class="px-5 py-2 bg-slate-700 text-white rounded-lg hover:bg-slate-800 transition">
        + Add Evaluation
      </button>
    </div>

  </div>

</div>