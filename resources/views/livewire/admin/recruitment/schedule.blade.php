<?php

use App\Models\Application;
use Livewire\Volt\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;

new #[Layout('components.layouts.admin')]
 class extends Component {

  use WithPagination;

  public $selectedApplication = null;
  public $interview = null;
  public $interviewer = null;
  
  public function applicants() {
    return Application::with(['user', 'job'])
    ->where('status', 'Interview')
    ->orderBy('interview', 'asc')
    ->paginate(5);
  }


  public function viewApplication($id)
  {
      $app = Application::with(['user', 'job'])->find($id);
      $this->selectedApplication = $app;
      $this->status = $app->status;
  }

  public function closeModal()
  {
      $this->selectedApplication = null;
  }

  public function save($id) {
    $validate = $this->validate([
      'interview' => ['required'],
      'interviewer' => ['required'],
    ]);

    $app = Application::find($id)->first();

    $a = $app->update([
      'interview' => $this->interview,
      'interviewer' => $this->interviewer,
    ]);

    if($a) {
      $this->dispatch('schedule-edited');
      $this->selectedApplication = null;
    }
    
  }

  public function delete($id) {
    $app = Application::findOrFail($id);
    $a = $app->update([
      'status' => 'Passed Screening'
    ]);
    $this->dispatch('delete');
    
  }
  

  public function with() {
    return [
      'applicants' => $this->applicants(),
    ];
  }
    
}; ?>

<div class="p-6" x-data="{open: false}">

  <x-notification on="schedule-edited" >
    <div class="bg-green-300 absolute top-20 right-20 px-5 py-2 rounded-lg text-white text-md z-50 w-[160px] text-center">Schedule Edited!</div>
  </x-notification>
  <x-notification on="delete" >
    <div class="bg-red-300 absolute top-20 right-20 px-5 py-2 rounded-lg text-white text-md z-50 w-[160px] text-center">Deleted!</div>
  </x-notification>

  <!-- Breadcrumb Navigation -->
  <nav class="flex items-center text-gray-500 text-sm mb-6">
    <i class="bx bx-home text-slate-600 text-lg mr-1"></i>
    <a href="../admin/dashboard.php" class="hover:text-slate-600">Dashboard</a>
    <span class="mx-2">›</span>
    <i class="bx bx-briefcase-alt-2 text-slate-600 text-lg mr-1"></i>
    <span class="font-semibold text-gray-700">Schedule Interviews</span>
  </nav>

  <!-- Page Header -->
  <div class="flex items-center gap-3 mb-6">
    <i class="bx bx-calendar-check text-slate-700 text-3xl"></i>
    <h1 class="text-2xl font-bold text-gray-800">Schedule Interviews</h1>
  </div>

  <!-- Main Content Card -->
  {{-- <div class="bg-white p-6 rounded-xl shadow-md border border-gray-200">
    <p class="text-gray-600 mb-4">
      Manage and schedule interviews for applicants here.
    </p>

    <!-- Sample Interview Schedule Table -->
    <div class="overflow-x-auto">
      <table class="min-w-full table-auto border border-gray-200 rounded-lg">
        <thead class="bg-slate-100 text-gray-700">
          <tr>
            <th class="px-4 py-2 border-b">Applicant Name</th>
            <th class="px-4 py-2 border-b">Position</th>
            <th class="px-4 py-2 border-b">Date</th>
            <th class="px-4 py-2 border-b">Time</th>
            <th class="px-4 py-2 border-b">Interviewer</th>
            <th class="px-4 py-2 border-b">Status</th>
            <th class="px-4 py-2 border-b">Actions</th>
          </tr>
        </thead>
        <tbody class="text-gray-600">
          @forelse ($applicants as $applicant)
          <tr class="hover:bg-gray-50">
            <td class="px-4 py-2 border-b">{{ $applicant->user->name }}</td>
            <td class="px-4 py-2 border-b">{{ $applicant->job->jobTitle }}</td>
            <td class="px-4 py-2 border-b">{{ $applicant->interview->format('F j, Y') }}</td>
            <td class="px-4 py-2 border-b">{{ $applicant->interview->format('g:i A') }}</td>
            <td class="px-4 py-2 border-b">{{ $applicant->interviewer }}</td>
            <td class="px-4 py-2 border-b text-green-600 font-semibold">{{ $applicant->status }}</td>
            <td class="px-4 py-2 border-b">
              <button wire:click="viewApplication({{ $applicant->id }})" class="px-2 py-1 bg-blue-600 text-white rounded hover:bg-blue-700 transition">Edit</button>
              <button wire:click='delete({{ $applicant->id }})' class="px-2 py-1 bg-red-600 text-white rounded hover:bg-red-700 transition">Delete</button>
            </td>
          </tr>
          <div x-cloak x-show="open" class="fixed inset-0 flex items-center justify-center bg-black/40 z-50">
            <div class="bg-white p-6 rounded-md space-y-5">
              <div class="font-bold">Confirm Deletion of {{ $applicant->user->name }} {{ $applicant->id }}</div>
              <div class="flex justify-between">
                <button @click="open = false" class="px-4 py-2 rounded-lg text-sm text-gray-600 hover:bg-gray-100">Cancel</button>
                <button @click="open = false" class="px-4 py-2 rounded-lg text-sm text-white bg-red-600 hover:bg-red-700" wire:click='delete({{ $applicant->id }})'>Delete</button>
              </div>
            </div>
          </div>
          @empty
            
          @endforelse
        </tbody>
      </table>
    </div> --}}

    {{--  --}}
    <div class="grid md:grid-cols-2">
      @forelse ($applicants as $applicant)
        
      
      <div class=" bg-gray-100 flex items-center justify-center ">
          <div class="bg-white shadow-lg rounded-2xl p-6 w-full max-w-md border border-gray-200">
            <h2 class="text-2xl font-semibold text-gray-800 mb-4 flex items-center gap-2">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2v-7H3v7a2 2 0 002 2z" />
              </svg>
              Interview Schedule
            </h2>

            <div class="space-y-3">
              <div class="flex justify-between text-gray-600">
                <span class="font-medium text-gray-700">Applicant:</span>
                <span>{{ $applicant->user->name }}</span>
              </div>

              <div class="flex justify-between text-gray-600">
                <span class="font-medium text-gray-700">Position:</span>
                <span>{{ $applicant->job->jobTitle }}</span>
              </div>

              <div class="flex justify-between text-gray-600">
                <span class="font-medium text-gray-700">Date:</span>
                <span>{{ $applicant->interview->format('F j, Y') }}</span>
              </div>

              <div class="flex justify-between text-gray-600">
                <span class="font-medium text-gray-700">Time:</span>
                <span>{{ $applicant->interview->format('g:i A') }}</span>
              </div>

              {{-- <div class="flex justify-between text-gray-600">
                <span class="font-medium text-gray-700">Mode:</span>
                <span>Online (Zoom)</span>
              </div> --}}

              <div class="flex justify-between text-gray-600">
                <span class="font-medium text-gray-700">Interviewer:</span>
                <span>{{ $applicant->interviewer }}</span>
              </div>
            </div>

            <div class="flex justify-between items-center gap-3 mt-6">
              <button wire:click='delete({{ $applicant->id }})' class="w-full bg-red-600 hover:bg-red-700 text-white font-medium py-2 rounded-xl transition">
                Cancel
              </button>
              <button wire:click="viewApplication({{ $applicant->id }})" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 rounded-xl transition">
                View Details
              </button>
            </div>
          </div>
        </div>
    </div>

    <div x-cloak x-show="open" class="fixed inset-0 flex items-center justify-center bg-black/40 z-50">
      <div class="bg-white p-6 rounded-md space-y-5">
        <div class="font-bold">Confirm Deletion of {{ $applicant->user->name }} {{ $applicant->id }}</div>
        <div class="flex justify-between">
          <button @click="open = false" class="px-4 py-2 rounded-lg text-sm text-gray-600 hover:bg-gray-100">Cancel</button>
          <button @click="open = false" class="px-4 py-2 rounded-lg text-sm text-white bg-red-600 hover:bg-red-700" wire:click='delete({{ $applicant->id }})'>Delete</button>
        </div>
      </div>
    </div>
    
    @empty
        
    @endforelse
    {{--  --}}
    

    @if ($selectedApplication)


    <div id="scheduleModal" class="fixed inset-0 flex items-center justify-center bg-black/40 z-50">
      <!-- Modal Card -->
      <div class="bg-white rounded-2xl shadow-xl w-full max-w-md mx-4 p-6 relative transform transition-all">
        
        <!-- Close Button -->
        <a wire:click="closeModal" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">
          ✕
        </a>

        <!-- Header -->
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Schedule Interview</h2>
        <p class="text-gray-600 text-sm mb-6">Please fill out the details below to set up an interview schedule.</p>

        <!-- Form -->
        <form id="scheduleForm" class="space-y-5" wire:submit='save({{ $selectedApplication->id }})'>
          
          <!-- Applicant Name -->
          <div>
            <label class="block text-gray-700 font-medium mb-1">Applicant</label>
            <input type="text" value="{{ $selectedApplication->user->name ?? '-' }}" placeholder="Enter applicant name" readonly
                  class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
          </div>

          <!-- Date -->
          <div>
            <label class="block text-gray-700 font-medium mb-1">Interview Date</label>
            <input type="datetime-local" wire:model="interview"
                  class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
            <x-input-error :messages="$errors->get('interview')" class="mt-2" />
          </div>

          <div>
            <label class="block text-gray-700 font-medium mb-1">Interviewer Name</label>
            <input type="text" wire:model="interviewer" 
                  class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
            <x-input-error :messages="$errors->get('interviewer')" class="mt-2" />
          </div>

          <!-- Buttons -->
          <div class="flex justify-end gap-3 pt-3">
            <button type="button" wire:click="closeModal"
                    class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
              Cancel
            </button>
            <button type="submit" 
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
              Save Changes
            </button>
          </div>
        </form>

      </div>
    </div>
    
    
    @endif
    
  </div>
</div>
