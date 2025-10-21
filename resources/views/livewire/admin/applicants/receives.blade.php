<?php

use App\Models\Application;
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\WithPagination;

new #[Layout('components.layouts.admin')]
 class extends Component {

  use WithPagination;
  
  public $q = null;
  public $selectedApplication = null;
  public $status = null;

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
    ->whereIn('status', ['Received'])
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

  <!-- Breadcrumb -->
  <nav class="flex items-center text-gray-500 text-sm mb-6">
    <i class="bx bx-home text-slate-600 text-lg mr-1"></i>
    <a href="../admin/dashboard.php" class="hover:text-slate-600">Dashboard</a>
    <span class="mx-2">›</span>
    <i class="bx bx-user-check text-slate-600 text-lg mr-1"></i>
    <span class="font-semibold text-gray-700">Receive Applications</span>
  </nav>

  <!-- Header -->
  <div class="flex items-center gap-3 mb-6">
    <i class="bx bx-folder-open text-slate-700 text-3xl"></i>
    <h1 class="text-2xl font-bold text-gray-800">Received Applications</h1>
  </div>

  <!-- Content Card -->
  <div class="bg-white p-6 rounded-xl shadow-md border border-gray-200">
    <div class="grid lg:flex lg:justify-between lg:items-center">
      <p class="text-gray-600 mb-6">
        Below is the list of received applications. You can review, verify, and update their status.
      </p>
      <input type="text" wire:model.live='q' placeholder="Search applicants..." class="w-full mb-6 md:w-1/3 px-4 py-2 border rounded-lg text-sm focus:outline-none focus:ring focus:ring-slate-300">
    </div>

    <!-- Sample Table -->
    <div class="overflow-x-auto">
      <table class="w-full text-left border border-gray-200 rounded-lg">
        <thead class="bg-gray-100 text-gray-700">
          <tr>
            <th class="px-4 py-2 border-b">Applicant Name</th>
            <th class="px-4 py-2 border-b">Position</th>
            <th class="px-4 py-2 border-b">Date Received</th>
            <th class="px-4 py-2 border-b">Status</th>
            <th class="px-4 py-2 border-b">Action</th>
          </tr>
        </thead>
        <tbody class="text-gray-600">
          @forelse ($applicants as $applicant)
          <tr class="hover:bg-gray-50">
            <td class="px-4 py-2 border-b">{{ $applicant->user->name }}</td>
            <td class="px-4 py-2 border-b">{{ $applicant->job->jobTitle }}</td>
            <td class="px-4 py-2 border-b">{{ $applicant->created_at->format('F j, Y, g:i A') }}</td>
            <td class="px-4 py-2 border-b">
              @if ($applicant->status === 'interview')
              <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-700"> {{ $applicant->status }}</span>
              
              @elseif ($applicant->status === 'interview')
              
              @else
                <span class="px-2 py-1 text-xs rounded bg-yellow-100 text-yellow-700">{{ $applicant->status }}</span>
              @endif
            </td>
            <td class="px-4 py-2 border-b">
              {{-- <button wire:click="viewApplication({{ $applicant->id }})" class="px-3 py-1 text-sm bg-blue-600 text-white rounded hover:bg-blue-700">View</button> --}}
              <a href="/screening/{{ $applicant->id }}" class="px-3 py-1 text-sm bg-blue-600 text-white rounded hover:bg-blue-700">View</a>
            </td>
          </tr>
          @empty
            
          @endforelse
          
        </tbody>
      </table>
    </div>

    

    
    <div class="mt-6">
      {{ $applicants->links() }}
    </div>
  </div>
</div>
