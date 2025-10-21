<?php

use App\Models\Newhire;
use Livewire\Volt\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;

new #[Layout('components.layouts.admin')]
 class extends Component {

    public $selectedApplication = null;
    
    public function newHire() {
        return Newhire::with(['user'])
        ->latest()
        ->paginate(5);
    }

    public function viewApplication($id)
    {
        $app = Offer::with(['user', 'application'])->find($id);
        $this->selectedApplication = $app;
        //   $this->status = $app->status;
    }

    public function closeModal()
    {
        $this->selectedApplication = null;
    }

    public function with() {
        return [
        'newhires' => $this->newHire(),
        ];
    }
    
}; ?>

<div class="p-6">

  <!-- Breadcrumb Navigation -->
  <nav class="flex items-center text-gray-500 text-sm mb-6">
    <i class="bx bx-home text-slate-600 text-lg mr-1"></i>
    <a href="../admin/dashboard.php" class="hover:text-slate-600">Dashboard</a>
    <span class="mx-2">›</span>
    <i class="bx bx-book text-slate-600 text-lg mr-1"></i>
    <span class="font-semibold text-gray-700">New Hire</span>
  </nav>

  <!-- Page Header -->
  <div class="flex items-center gap-3 mb-6">
    <i class="bx bx-envelope text-slate-700 text-3xl"></i>
    <h1 class="text-2xl font-bold text-gray-800">New Hire List</h1>
  </div>

  <!-- Main Content Card -->
  <div class="bg-white p-6 rounded-xl shadow-md border border-gray-200">
    <p class="text-gray-600 mb-4">
      This section show list of new hire. Evaluate after 6 months for regularization.
    </p>

    <!-- Add New Offer Button -->
    

    <!-- Sample Offers Table -->
    <div class="overflow-x-auto">
      <table class="min-w-full table-auto border border-gray-200 rounded-lg">
        <thead class="bg-slate-100 text-gray-700">
          <tr>
            <th class="px-4 py-2 border-b">Name</th>
            <th class="px-4 py-2 border-b">Position</th>
            <th class="px-4 py-2 border-b">Offer Date</th>
            <th class="px-4 py-2 border-b">Hired Date</th>
            <th class="px-4 py-2 border-b">status</th>
            <th class="px-4 py-2 border-b">Actions</th>
          </tr>
        </thead>
        <tbody class="text-gray-600 text-center">
        @forelse ($newhires as $newhire)
          <tr class="hover:bg-gray-50">
            <td class="px-4 py-2 border-b">{{ $newhire->user->name }}</td>
            <td class="px-4 py-2 border-b">{{ $newhire->jobPosition }}</td>
            <td class="px-4 py-2 border-b">{{ $newhire->created_at->format('F j, Y') }}</td>
            <td class="px-4 py-2 border-b  font-semibold">{{ $newhire->created_at->diffForHumans() }}</td>
            <td class="px-4 py-2 border-b  font-semibold">{{ $newhire->status }}</td>
            <td class="px-4 py-2 border-b">
              <a href="/new-hire/evaluation/{{ $newhire->id }}" class="px-2 py-1 bg-blue-600 text-white rounded hover:bg-blue-700 transition">Evaluate</a>
              {{-- <button class="px-2 py-1 bg-red-600 text-white rounded hover:bg-red-700 transition">Reject</button> --}}
            </td>
          </tr>
        @empty
                
        @endforelse
        </tbody>
      </table>
    </div>


    @if ($selectedApplication)
    <div class="fixed inset-0 flex items-center justify-center bg-black/40 z-50">
      <div class="bg-white rounded-md p-6 w-[350px] relative">
            <div class="">
                <h3 class="text-lg font-semibold text-gray-700 mb-3">Applicant Information</h3>
                <button wire:click="closeModal" class="absolute right-3 top-2 text-gray-400 hover:text-gray-600">
                    ✕
                </button>
                <div class="grid grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="font-medium text-gray-600">Name:</p>
                    <p class="text-gray-800">{{ $selectedApplication->user->name }}</p>
                </div>
                <div>
                    <p class="font-medium text-gray-600">Position Applied:</p>
                    <p class="text-gray-800">{{ $selectedApplication->jobTitle }}</p>
                </div>
                <div>
                    <p class="font-medium text-gray-600">Education:</p>
                    <p class="text-gray-800">{{ $selectedApplication->application->education }}</p>
                </div>
                <div>
                    <p class="font-medium text-gray-600">Expected Salary:</p>
                    <p class="text-gray-800">{{ $selectedApplication->application->expectedSalary }}</p>
                </div>
                <div>
                    <p class="font-medium text-gray-600">Email:</p>
                    <p class="text-gray-800">{{ $selectedApplication->user->email }}</p>
                </div>
                <div>
                    <p class="font-medium text-gray-600">Availability:</p>
                    <p class="text-gray-800">{{ $selectedApplication->application->availability }}</p>
                </div>
                <div class="col-span-2">
                    <p class="font-medium text-gray-600">Address:</p>
                    <p class="text-gray-800">{{ $selectedApplication->user->address }}</p>
                </div>
                <div class="">
                    <p class="font-medium text-gray-600">Nationality:</p>
                    <p class="text-gray-800">{{ $selectedApplication->user->nationality }}</p>
                </div>
                <div>
                    <p class="font-medium text-gray-600">Contact:</p>
                    <p class="text-gray-800">{{ $selectedApplication->user->phone }}</p>
                </div>
                <div class="col-span-2">
                    <p class="font-medium text-gray-600">Cover Letter:</p>
                    <p class="text-gray-800">{{ $selectedApplication->application->coverLetter }}</p>
                </div>
                <div class="col-span-2">
                    <a href="{{ asset('storage/'. $selectedApplication->application->resumePath) }}" target="_blank" class="text-blue-600 hover:underline">View resume to see full details</a>
                </div>
                
            </div>
            <div class="flex justify-end mt-6 gap-2">
                  <div>
                    <button 
                        wire:click="save('rejected', {{ $selectedApplication->id }})"
                        class="px-4 py-2 rounded-lg text-sm text-gray-600 hover:bg-gray-100">
                        Reject
                    </button>
                    <button 
                        wire:click="save('hire', {{ $selectedApplication->id }})"
                        class="px-4 py-2 rounded-lg text-sm text-white bg-blue-600 hover:bg-blue-700">
                        Hire
                    </button>
                  </div>
            </div>
        </div>
    </div>
    @endif
    

  </div>
</div>
