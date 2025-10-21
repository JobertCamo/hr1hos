<?php

use App\Models\User;
use App\Models\Offer;
use App\Models\Application;
use App\Models\Notification;
use Livewire\Volt\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;

new #[Layout('components.layouts.admin')]
 class extends Component {

  use WithPagination;

  public $selectedApplication = null;
  public $remarks;
  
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

  public function save($status, $appid, $userid) {
    
    $this->validate([
      'remarks' => ['required'],
    ]);
    
    
    $app = Application::with('job')->findOrFail($appid);
    // $user = User::findOrFail($appid);

    
    if($status === 'Job Offer') {
      Offer::create([
        'user_id' => $userid,
        'application_id' => $appid,
        'jobTitle' => $app->job->jobTitle,
        'salary' => '',
        'description' => '',
        'status' => 'pending',
      ]);
      $this->dispatch('done'); 
    }else{
      Notification::create([
        'user_id' => $userid,
        'title' => 'Not Selected',
        'description' => 'Thank you for applying. We encourage you to apply for other openings.'
      ]);
      $this->dispatch('rejected'); 
    }

    
    
    $app->update([
      'status' => $status,
      'remarks' => $this->remarks,
    ]);

    $this->closeModal();

  }

  public function with() {
    return [
      'applicants' => $this->applicants(),
    ];
  }
    
}; ?>

<div class="p-6">

  <x-notification on="done" >
    <div class="bg-green-300 absolute top-20 right-20 px-5 py-2 rounded-lg text-white text-md z-50  text-center">Done!</div>
  </x-notification>
  <x-notification on="rejected" >
    <div class="bg-red-300 absolute top-20 right-20 px-5 py-2 rounded-lg text-white text-md z-50  text-center">Applicant Rejected!</div>
  </x-notification>

  <!-- Breadcrumb Navigation -->
  <nav class="flex items-center text-gray-500 text-sm mb-6">
    <i class="bx bx-home text-slate-600 text-lg mr-1"></i>
    <a href="../admin/dashboard.php" class="hover:text-slate-600">Dashboard</a>
    <span class="mx-2">›</span>
    <i class="bx bx-briefcase-alt-2 text-slate-600 text-lg mr-1"></i>
    <span class="font-semibold text-gray-700">Evaluate Applicants</span>
  </nav>

  <!-- Page Header -->
  <div class="flex items-center gap-3 mb-6">
    <i class="bx bx-check-circle text-slate-700 text-3xl"></i>
    <h1 class="text-2xl font-bold text-gray-800">Evaluate Applicants</h1>
  </div>

  <!-- Main Content Card -->
  <div class="bg-white p-6 rounded-xl shadow-md border border-gray-200">
    <p class="text-gray-600 mb-4">
      Review and evaluate applicants after interviews.
    </p>

    <!-- Add New Evaluation Button -->
    {{-- <div class="mb-4 flex justify-end">
      <button class="px-5 py-2 bg-slate-700 text-white rounded-lg hover:bg-slate-800 transition">
        + Add Evaluation
      </button>
    </div> --}}

    <!-- Sample Evaluation Table -->
    <div class="overflow-x-auto">
      <table class="min-w-full table-auto border border-gray-200 rounded-lg">
        <thead class="bg-slate-100 text-gray-700">
          <tr>
            <th class="px-4 py-2 border-b">Applicant Name</th>
            <th class="px-4 py-2 border-b">Position</th>
            <th class="px-4 py-2 border-b">Interview Date</th>
            <th class="px-4 py-2 border-b">Score</th>
            <th class="px-4 py-2 border-b">Status</th>
            <th class="px-4 py-2 border-b">Actions</th>
          </tr>
        </thead>
        <tbody class="text-gray-600">
          @forelse ($applicants as $applicant)
          <tr class="hover:bg-gray-50">
            <td class="px-4 py-2 border-b">{{ $applicant->user->name }}</td>
            <td class="px-4 py-2 border-b">{{ $applicant->job->jobTitle }}</td>
            <td class="px-4 py-2 border-b">{{ $applicant->interview }}</td>
            <td class="px-4 py-2 border-b">{{ $applicant->job->jobTitle }}</td>
            <td class="px-4 py-2 border-b text-green-600 font-semibold">{{ $applicant->status }}</td>
            <td class="px-4 py-2 border-b">
              <button wire:click="viewApplication({{ $applicant->id }})" class="px-2 py-1 bg-blue-600 text-white rounded hover:bg-blue-700 transition">Evaluate</button>
              {{-- <button class="px-2 py-1 bg-red-600 text-white rounded hover:bg-red-700 transition">Delete</button> --}}
            </td>
          </tr>
          @empty
            
          @endforelse
        </tbody>
      </table>
    </div>

    @if ($selectedApplication)
    {{-- <div class="fixed inset-0 flex items-center justify-center bg-black/40 z-50">
      <div class="bg-white rounded-md p-6">
        <div class="flex items-center justify-between border-b pb-3 mb-4">
            <h2 class="text-lg font-semibold text-gray-800">
                Evaluate while in interview
            </h2>
            <button wire:click="closeModal" class="text-gray-400 hover:text-gray-600">
                ✕
            </button>
        </div>
        <form wire:submit='save({{ $selectedApplication->id }})' class="space-y-5">
          <h2>name: {{ $selectedApplication->user->name }}</h2>
          <div>Job Position: {{ $selectedApplication->job->jobTitle }}</div>
          <div class="flex flex-col">
            <label class="font-medium text-gray-700 mb-1">Remarks</label>
            <textarea wire:model="remarks" rows="3" class="border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-blue-500"></textarea>
            <x-input-error :messages="$errors->get('remarks')" class="mt-2" />
        </div>
       
        <div class="space-y-2">
          <button 
              wire:click="save('Rejected', {{ $selectedApplication->id }}, {{ $selectedApplication->user->id }})"
              type="button"
              class="w-full px-4 py-2 rounded-lg text-sm text-white bg-red-600 hover:bg-red-700">
              Reject
          </button>
          <button 
              wire:click="save('Job Offer', {{ $selectedApplication->id }}, {{ $selectedApplication->user->id }} )"
              type="button"
              class="w-full px-4 py-2 rounded-lg text-sm text-white bg-blue-600 hover:bg-blue-700">
              Job Offer
          </button>
        </div>
        </form>
      </div>
    </div> --}}


    <div id="evaluationModal" class="fixed inset-0 flex items-center justify-center bg-black/40 z-50">

        <!-- Modal Box -->
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-md mx-4 p-6 relative">

          <!-- Close Button -->
          <a href="/rec_evaluate" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700 text-xl">
            &times;
          </a>

          <!-- Header -->
          <h2 class="text-xl font-bold text-gray-800 mb-4">Evaluate Applicant</h2>

          <!-- Applicant Details -->
          <div class="space-y-3 mb-5">
            <div>
              <p class="text-gray-600 text-sm">Applicant Name</p>
              <p class="text-gray-900 font-semibold" id="applicantName">John Doe</p>
            </div>
            <div>
              <p class="text-gray-600 text-sm">Job Position</p>
              <p class="text-gray-900 font-semibold" id="jobPosition">Frontend Developer</p>
            </div>
          </div>

          <form wire:submit='save({{ $selectedApplication->id }})'>
          <!-- Remarks -->
            <div class="mb-5">
              <label class="block text-gray-700 font-medium mb-2">Remarks</label>
              <textarea id="remarks" rows="3" placeholder="Write your evaluation here..." wire:model="remarks"
                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"></textarea>
                <x-input-error :messages="$errors->get('remarks')" class="mt-2" />
            </div>

            <!-- Action Buttons -->
            <div class="flex justify-between gap-5">
              <button 
                  wire:click="save('Rejected', {{ $selectedApplication->id }}, {{ $selectedApplication->user->id }})"
                  type="button"
                  class="w-full px-4 py-2 rounded-lg text-sm text-white bg-red-600 hover:bg-red-700">
                  Reject
              </button>

              <button 
                  wire:click="save('Job Offer', {{ $selectedApplication->id }}, {{ $selectedApplication->user->id }} )"
                  type="button"
                  class="w-full px-4 py-2 rounded-lg text-sm text-white bg-blue-600 hover:bg-blue-700">
                  Job Offer
              </button>
            </div>
          </form>
        </div>
    </div>
    
    
    @endif

  </div>
</div>
