<?php

use App\Models\Application;
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\WithPagination;

new #[Layout('components.layouts.app')]
 class extends Component {

  use WithPagination;

  public $selectedApplication = null;
  public $del = null;

  public function applications() {
    return Auth::user()->applications()->with('job')->whereIn('status', ['Received', 'Failed Screening', 'Passed Screening'])->latest()->paginate(5);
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

  public function closeDel() {
    $this->del = null;
  }

  public function delete($id) {
    $app = Application::findOrFail($id);
    $app->delete();
    $this->closeModal();
    $this->dispatch('withdraw');
  }
  

  public function with() {
    return [
      'applications' => $this->applications(),
    ];
  }
    
}; ?>

<div class="p-6" >

  <x-notification on="withdraw" >
    <div class="bg-red-300 absolute top-20 right-20 px-5 py-2 rounded-lg text-white text-md z-50 w-[150px] text-center">Withdraw Successful!</div>
  </x-notification>
  
  <!-- Breadcrumb Navigation -->
  <nav class="flex items-center text-gray-500 text-sm mb-6">
    <i class="bx bx-home text-slate-600 text-lg mr-1"></i>
    <a href="dashboard.php" class="hover:text-slate-600">Dashboard</a>
    <span class="mx-2">/</span>
    <span class="text-slate-700 font-medium">Applications Submitted</span>
  </nav>

  <!-- Page Header -->
  <div class="flex items-center gap-3 mb-6">
    <i class="bx bx-file text-slate-700 text-3xl"></i>
    <h1 class="text-2xl font-bold text-gray-800">Applications Submitted</h1>
  </div>

  <!-- Applications Table -->
  <div class="bg-white rounded-xl shadow p-6 overflow-x-auto">
    <table class="min-w-full w-full border border-gray-200 rounded-lg" >
      <thead class="bg-gray-100">
        <tr>
          <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600 border-b">Job Title</th>
          <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600 border-b">Status</th>
          <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600 border-b">Date Applied</th>
          <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600 border-b">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-100 text-sm">

        @forelse ($applications as $application)
        <tr>
          <td class="px-6 py-4">{{ $application->job->jobTitle }}</td>
          <td class="px-6 py-4">
            <span class="px-3 py-1 bg-blue-100 text-blue-600 rounded-full text-xs 
            {{ $application->status === 'Hired' ? 'bg-green-100 text-green-700' :
              ($application->status === 'Rejected' ? 'bg-red-100 text-red-700' :
              ($application->status === 'Interview' ? 'bg-blue-100 text-blue-700' :
              'bg-yellow-100 text-yellow-700')) }}
              ">{{ $application->status }}</span>
          </td>
          <td class="px-6 py-4">{{ $application->created_at->format('F j, Y') }}</td>
          <td class="px-6 py-4 flex gap-3">
            <button wire:click="viewApplication({{ $application->id }})" class="text-indigo-600 hover:underline">View</button>
            {{-- <button wire:click="viewApplication({{ $application->id }})" class="text-red-600 hover:underline">Withdraw</button> --}}
          </td>
        </tr>
        @empty
          
        @endforelse
      </tbody>
    </table>

    {{--  --}}


    @if ($selectedApplication)
    <!-- Modal Background -->
    <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">

      <!-- Modal Box -->
      <div class="bg-white rounded-lg shadow-lg w-full max-w-lg p-6">
        
        <!-- Header -->
        <div class="flex justify-between items-center border-b pb-3">
          <h2 class="text-xl font-semibold text-gray-800">Frontend Developer</h2>
          <button wire:click='closeModal' class="text-gray-500 hover:text-gray-800 text-2xl font-bold">&times;</button>
        </div>

        <!-- Body -->
        <div class="mt-4 space-y-3 text-gray-700">
          <p><span class="font-medium text-gray-900">Location:</span> Makati City</p>
          <p><span class="font-medium text-gray-900">Job Type:</span> Full-time</p>
          <p><span class="font-medium text-gray-900">Salary:</span> TechCorp</p>
          <p class="text-sm leading-relaxed">
            <span class="font-medium text-gray-900">Description:</span> 
            We are looking for a skilled frontend developer with experience in TailwindCSS and Vue.js 
            to help build user-friendly interfaces and improve our existing web applications.
          </p>
        </div>

        <!-- Footer -->
        <div class="mt-6 flex justify-end gap-3 border-t pt-3">
          {{-- <button wire:click='delete({{ $selectedApplication->id }})' class="px-4 py-2 text-gray-600 hover:text-gray-800">Withdraw</button> --}}
          <button wire:click='delete({{ $selectedApplication->id }})' class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Withdraw Application</button>
        </div>

      </div>
    </div>
    @endif

    

    {{--  --}}
    {{-- @if ($del)
      <div tabindex="-1" class=" fixed inset-0 flex items-center justify-center bg-black/40 z-50">
          <div class="relative p-4 w-full max-w-md max-h-full">
              <div class="relative bg-white rounded-lg shadow-sm ">
                  <button wire:click='closeDel' type="button" class="absolute top-3 end-2.5 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white" data-modal-hide="popup-modal">
                      <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                          <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                      </svg>
                      <span class="sr-only">Close modal</span>
                  </button>
                  <div class="p-4 md:p-5 text-center">
                      <svg class="mx-auto mb-4 text-gray-400 w-12 h-12 " aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                          <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 11V6m0 8h.01M19 10a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                      </svg>
                      <h3 class="mb-5 text-lg font-normal text-gray-500 ">Are you sure you want to delete this product?</h3>
                      <button wire:click='delete({{ $selectedApplication->id }})' data-modal-hide="popup-modal" type="button" class="text-white bg-red-600 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 dark:focus:ring-red-800 font-medium rounded-lg text-sm inline-flex items-center px-5 py-2.5 text-center">
                          Yes, I'm sure {{ $selectedApplication->id }}
                      </button>
                      <button wire:click='closeDel' data-modal-hide="popup-modal" type="button" class="py-2.5 px-5 ms-3 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-blue-700 focus:z-10 focus:ring-4 focus:ring-gray-100">No, cancel</button>
                  </div>
              </div>
          </div>
      </div>
    @endif --}}
    {{--  --}}

   

  </div>

</div>
