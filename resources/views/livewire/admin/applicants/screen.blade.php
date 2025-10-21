<?php

use App\Models\Application;
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\WithPagination;

new #[Layout('components.layouts.admin')]
 class extends Component {

  use WithPagination;
  
  public $q = null;
  public $status = null;
  public $selectedApplication = null;
  public $interviewSchedule = null;
  public $interviewer = null;
  
  public function resetFilters()
    {
        $this->reset('q'); // Reset specific properties
        $this->resetPage(); // Reset pagination
    }

    public function updated($property)
    {
        if (in_array($property, ['q'])) {
            $this->resetPage(); // Reset pagination to page 1
        }
    }
  
  public function applicants() {
    return Application::with(['user', 'job'])
    ->whereIn('status', ['Passed Screening', 'Failed Screening'])
    ->when($this->q, function ($query) {
        $query->where(function ($subQuery) {
            $subQuery
                ->orWhereHas('user', function ($q) {
                    $q->where('name', 'LIKE', '%' . $this->q . '%')
                      ->orWhere('email', 'LIKE', '%' . $this->q . '%');
                })
                ->orWhereHas('job', function ($q) {
                    $q->where('jobTitle', 'LIKE', '%' . $this->q . '%');
                });
        });
    })
    ->latest()
    ->paginate(5);
  }

  public function updateStatus($id) {
    
    $validated = $this->validate([
      'interviewSchedule' => ['required'],
      'interviewer' => ['required'],
    ]);

    $app = Application::findOrFail($id);

    $a = $app->update([
      'status' => 'Interview',
      'interview' => $this->interviewSchedule,
      'interviewer' => $this->interviewer,
    ]);

    if($a) {
      $this->dispatch('schedule-created');
      $this->selectedApplication = null;
    }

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

  public function with() {
    return [
      'applicants' => $this->applicants(),
    ];
  }
    
}; ?>

<div class="p-6">

  <x-notification on="schedule-created" >
    <div class="bg-green-300 absolute top-20 right-20 px-5 py-2 rounded-lg text-white text-md z-50  text-center">Schedule&nbsp;Created!&nbsp;</div>
  </x-notification>

  <!-- Breadcrumb Navigation -->
  <nav class="flex items-center text-gray-500 text-sm mb-6">
    <i class="bx bx-home text-slate-600 text-lg mr-1"></i>
    <a href="../admin/dashboard.php" class="hover:text-slate-600">Dashboard</a>
    <span class="mx-2">›</span>
    <i class="bx bx-user-check text-slate-600 text-lg mr-1"></i>
    <span class="font-semibold text-gray-700">Applicant Screening</span>
  </nav>

  <!-- Page Header -->
  <div class="flex items-center gap-3 mb-6">
    <i class="bx bx-search text-slate-700 text-3xl"></i>
    <h1 class="text-2xl font-bold text-gray-800">Applicant Screening</h1>
  </div>

  <!-- Main Content Card -->
  <div class="bg-white p-6 rounded-xl shadow-md border border-gray-200">
    <div class="grid lg:flex lg:justify-between lg:items-center">
      <p class="text-gray-600 mb-6">
        Review and screen applicants before moving them to the next recruitment stage.
      </p>
      <input type="text" wire:model.live='q' placeholder="Search applicants..." class="w-full mb-6 md:w-1/3 px-4 py-2 border rounded-lg text-sm focus:outline-none focus:ring focus:ring-slate-300">
    </div>

    <!-- Sample Data Table -->
    <div class="overflow-x-auto">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-slate-50">
          <tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Applicant Name</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Position</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
          @forelse ($applicants as $applicant)
            
          
          <tr>
            <td class="px-6 py-4 whitespace-nowrap">{{ $applicant->user->name }}</td>
            <td class="px-6 py-4 whitespace-nowrap">{{ $applicant->job->jobTitle }}</td>
            <td class="px-6 py-4 whitespace-nowrap">
              @if ($applicant->status === 'Passed Screening')
                <span class="px-3 py-1 text-xs rounded-full bg-green-100 text-green-700">{{ $applicant->status }}</span>
                @else
                <span class="px-3 py-1 text-xs rounded-full bg-red-100 text-red-700">{{ $applicant->status }}</span>
              @endif
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-right">
              <button wire:click="viewApplication({{ $applicant->id }})" class="px-4 py-1 bg-green-600 text-white text-sm rounded hover:bg-green-700">Schedule</button>
            </td>
          </tr>
          @empty
            
          @endforelse
        </tbody>
      </table>
    </div>


    @if ($selectedApplication)
    <!-- Modal Background -->
     {{-- <div class="fixed inset-0 flex items-center justify-center bg-black/40 z-50">
        <!-- Modal Container -->
        <div class="bg-white w-full max-w-2xl rounded-2xl shadow-xl p-6">
            <!-- Header -->
            <div class="flex items-center justify-between border-b pb-3 mb-4">
                <h2 class="text-xl font-semibold text-gray-800">
                    Schedule Interview
                </h2>
                <button wire:click="closeModal" class="text-gray-400 hover:text-gray-600">
                    ✕
                </button>
            </div>

            <!-- Applicant Info Section -->
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <p class="text-sm text-gray-500">Applicant Name</p>
                    <p class="font-medium text-gray-800">{{ $selectedApplication->user->name ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Email</p>
                    <p class="font-medium text-gray-800">{{ $selectedApplication->user->email ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Position</p>
                    <p class="font-medium text-gray-800">{{ $selectedApplication->job->jobTitle ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Department</p>
                    <p class="font-medium text-gray-800">{{ $selectedApplication->job->department ?? '-' }}</p>
                </div>
            </div>

            <!-- Divider -->
            <div class="border-t my-4"></div>

            <form wire:submit='updateStatus({{ $selectedApplication->id }})'>
            <!-- Status and Actions -->
            <div class="grid grid-cols-2 gap-4 items-center">
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Application Status</label>
                    {{$selectedApplication->status}}
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Interview Date</label>
                    <input type="datetime-local" wire:model="interviewSchedule"
                        class="w-full border-gray-300 rounded-lg text-sm p-2">
                    <x-input-error :messages="$errors->get('interviewSchedule')" class="mt-2" />
                </div>
                <div class="col-span-2">
                    <label class="block text-sm font-medium text-gray-600 mb-1">Interviewer</label>
                    <input type="text" wire:model="interviewer"
                        placeholder="Name of the interviewer"
                        class="w-full border-gray-300 rounded-lg text-sm p-2">
                    <x-input-error :messages="$errors->get('interviewSchedule')" class="mt-2" />
                </div>
            </div>


            
            
            <!-- Footer -->
              <div class="flex justify-between mt-6 gap-2">
                  <div>
                    <a class="px-4 py-2 rounded-lg text-sm text-gray-600 hover:bg-gray-100" href="{{ asset('storage/'. $selectedApplication->resumePath) }}" target="_blank" >View Resume</a>
                  </div>
                  <div>
                    <button wire:click="closeModal()"
                        class="px-4 py-2 rounded-lg text-sm text-gray-600 hover:bg-gray-100">
                        Cancel
                    </button>
                    <button 
                        class="px-4 py-2 rounded-lg text-sm text-white bg-blue-600 hover:bg-blue-700">
                        Save Changes
                    </button>
                  </div>
              </div>
            </form>
        </div>
    </div> --}}


    <div id="scheduleModal" class="fixed inset-0 flex items-center justify-center bg-black/40 z-50">
      <!-- Modal Card -->
      <div class="bg-white rounded-2xl shadow-xl w-full max-w-md mx-4 p-6 relative transform transition-all">
        
        <!-- Close Button -->
        <button wire:click="closeModal" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">
          ✕
        </button>

        <!-- Header -->
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Schedule Interview</h2>
        <p class="text-gray-600 text-sm mb-6">Please fill out the details below to set up an interview schedule.</p>

        <!-- Form -->
        <form id="scheduleForm" class="space-y-5" wire:submit='updateStatus({{ $selectedApplication->id }})'>
          
          <!-- Applicant Name -->
          <div>
            <label class="block text-gray-700 font-medium mb-1">Applicant</label>
            <input type="text" value="{{ $selectedApplication->user->name ?? '-' }}" placeholder="Enter applicant name" readonly
                  class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
          </div>

          <!-- Date -->
          <div>
            <label class="block text-gray-700 font-medium mb-1">Interview Date</label>
            <input type="datetime-local" wire:model="interviewSchedule"
                  class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
            <x-input-error :messages="$errors->get('interviewSchedule')" class="mt-2" />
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
              Schedule
            </button>
          </div>
        </form>

      </div>
    </div>
    
    
    @endif
    
    
  </div>

</div>
