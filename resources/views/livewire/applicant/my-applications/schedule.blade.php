<?php

use App\Models\Application;
use Livewire\Volt\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;

new #[Layout('components.layouts.app')]
 class extends Component {

  use WithPagination;

  public $selectedApplication = null;
  
  public function applications() {
    return Auth::user()->applications()->with('job')->whereIn('status', ['Interview'])->latest()->paginate(5);
  }

  public function viewApplication($id)
  {
      $app = Application::with(['user', 'job'])->find($id);
      $this->selectedApplication = $app;
      $this->del = true;
  }

  public function closeModal()
  {
      $this->selectedApplication = null;
  }

  public function with() {
    return [
      'applications' => $this->applications(),
    ];
  }
    
}; ?>

<div class="p-6">

  <!-- Breadcrumb Navigation -->
  <nav class="flex items-center text-gray-500 text-sm mb-6">
    <i class="bx bx-home text-slate-600 text-lg mr-1"></i>
    <a href="dashboard.php" class="hover:text-slate-600">Dashboard</a>
    <span class="mx-2">/</span>
    <span class="text-slate-700 font-medium">Applications for Interview</span>
  </nav>

  <!-- Page Header -->
  <div class="flex items-center gap-3 mb-6">
    <i class="bx bx-user-voice text-slate-700 text-3xl"></i>
    <h1 class="text-2xl font-bold text-gray-800">Applications for Interview</h1>
  </div>

  <!-- Applications Table -->
  <div class="bg-white rounded-xl shadow p-6 overflow-x-auto">
    <table class="min-w-full border border-gray-200 rounded-lg">
      <thead class="bg-gray-100">
        <tr>
          <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600 border-b">Job Title</th>
          <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600 border-b">Interview Date</th>
          <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600 border-b">Status</th>
          <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600 border-b">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-100 text-sm">

        @forelse ($applications as $application)
          
        
        <tr>
          <td class="px-6 py-4">{{ $application->job->jobTitle }}</td>
          <td class="px-6 py-4">Aug 25, 2025 - 10:00 AM</td>
          <td class="px-6 py-4">
            <span class="px-3 py-1 bg-yellow-100 text-yellow-600 rounded-full text-xs">Scheduled</span>
          </td>
          <td class="px-6 py-4">
            <button wire:click="viewApplication({{ $application->id }})" class="text-indigo-600 hover:underline">View Details</button>
          </td>
        </tr>
        @empty
          
        @endforelse
      </tbody>
    </table>
  </div>

{{--  --}}
  @if ($selectedApplication)
    <!-- Modal Background -->
    <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">

      <!-- Modal Box -->
      <div class="bg-white rounded-lg shadow-lg w-full max-w-lg p-6">
        
        <!-- Header -->
        <div class="flex justify-between items-center border-b pb-3">
          <h2 class="text-xl font-semibold text-gray-800">{{ $selectedApplication->job->jobTitle }}</h2>
          <button wire:click='closeModal' class="text-gray-500 hover:text-gray-800 text-2xl font-bold">&times;</button>
        </div>

        <!-- Body -->
        <div class="mt-4 space-y-3 text-gray-700">
          <p><span class="font-medium text-gray-900">Location:</span> {{ $selectedApplication->job->location }}</p>
          <p><span class="font-medium text-gray-900">Date & Time:</span> {{ $selectedApplication->interview->format('F j, Y - g:i A') }}</p>
          <p><span class="font-medium text-gray-900">Look for:</span> {{ $selectedApplication->interviewer }}</p>
          <p class="text-sm leading-relaxed">
            <span class="font-medium text-gray-900">Tip:</span> 
            Be confident, research the company and the role, dress professionally, and practice answering common interview questions. Arrive on time, listen carefully, and express genuine enthusiasm for the opportunity.
          </p>
        </div>

        <!-- Footer -->
        <div class="mt-6 flex justify-end gap-3 border-t pt-3">
          {{-- <button wire:click='delete({{ $selectedApplication->id }})' class="px-4 py-2 text-gray-600 hover:text-gray-800">Withdraw</button> --}}
          {{-- <button wire:click='delete({{ $selectedApplication->id }})' class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Withdraw Application</button> --}}
        </div>

      </div>
    </div>
    @endif
{{--  --}}

</div>