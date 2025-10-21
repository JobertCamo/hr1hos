<?php

use App\Models\Job;
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\WithPagination;

new #[Layout('components.layouts.admin')]
 class extends Component {

    use WithPagination;
    
    public $selectedJob = null;
    
    public function jobs() {
        return Job::latest()->paginate(5);
    }

    public function viewJob($id)
    {
        $job = Job::findOrFail($id);
        $this->selectedJob = $job;
    }

    public function closeModal()
    {
        $this->selectedJob = null;
    }

    public function publish(Job $job)
    {
        $job->update([
            'status' => 'published'
        ]);
    }
    public function unpublish(Job $job)
    {
        $job->update([
            'status' => 'private'
        ]);
    }

    public function delete(Job $job)
    {
        $job->delete();
        $this->resetPage();
        $this->dispatch('delete-notif');

    }

    public function with() {
        return [
        'jobs' => $this->jobs(),
        ];
    }
    
}; ?>

<div class="p-6">
    <script type="text/javascript" src="https://unpkg.com/trix@2.0.8/dist/trix.umd.min.js"></script>

    <x-notification on="job-created" >
        <div class="bg-green-300 absolute top-20 right-20 px-5 py-2 rounded-lg text-white text-lg z-50 w-[150px] text-center">Job Created!</div>
    </x-notification>
    
    
  <!-- Breadcrumb Navigation -->
  <nav class="flex items-center text-gray-500 text-sm mb-6">
    <i class="bx bx-home text-slate-600 text-lg mr-1"></i>
    <a href="../admin/dashboard.php" class="hover:text-slate-600">Dashboard</a>
    <span class="mx-2">›</span>
    <i class="bx bx-briefcase-alt-2 text-slate-600 text-lg mr-1"></i>
    <span class="font-semibold text-gray-700">Post List</span>
  </nav>

  <!-- Page Header -->
  <div class="flex justify-between items-center gap-3 mb-6">
    <div class="flex items-center gap-3 mb-6">
        <i class="bx bx-briefcase-alt-2 text-slate-700 text-3xl"></i>
        <h1 class="text-2xl font-bold text-gray-800">Manage Job Listing</h1>
    </div>
    <a href="/post_vacancy" class="bg-blue-400 text-white py-1 px-3 rounded-lg">Post Job</a>
  </div>

  <div>
    
  </div>

  <!-- Main Content Card -->
  <div class="max-w-7xl mx-auto grid md:grid-cols-3 gap-6 px-4">
        <!-- Job Cards -->
        @forelse ($jobs as $job)
        <div class="bg-white p-6 rounded-2xl shadow-md relative">
            <div class="flex justify-between items-center">
                <h3 class="text-xl font-semibold mb-2">{{ $job->jobTitle }}</h3>
                <p class="text-xs text-gray-500 mb-2">{{ $job->status }}</p>
            </div>
          <p class="text-gray-500 mb-2">Type: {{ $job->jobType }}</p>
          <p class="text-gray-500 mb-4">{{ Str::limit($job->description, 100) }}</p>
            <div class="flex justify-between items-center" x-data="{del: false, pub: false}">
                <button wire:click="viewJob({{ $job->id }})" class="text-indigo-500 font-medium hover:underline">View Details →</button>
                <button @click="pub = true"><i class='bx  bx-edit text-xl'></i> </button>
                <div x-show="pub" x-cloak @click.away="pub = false" class="grid absolute -bottom-5 right-11 bg-white shadow-xl px-3 border-[1px] border-gray-500 rounded-md">
                    <button class="hover:text-green-700" wire:click='publish({{ $job->id }})'>Publish</button>
                    <button class="hover:text-gray-600" wire:click='unpublish({{ $job->id }})'>Unpublish</button>
                    <button class="hover:text-red-500" wire:click='delete({{ $job->id }})'>Delete</button>
                </div>
            </div>
        </div>
        @empty
            
        @endforelse

        {{--  --}}
        @if ($selectedJob)
            <!-- Modal Background -->
            <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">

                <!-- Modal Box -->
                <div class="bg-white rounded-lg shadow-lg w-full max-w-lg p-6">
                    
                    <!-- Header -->
                    <div class="flex justify-between items-center border-b pb-3">
                    <h2 class="text-xl font-semibold text-gray-800">{{ $selectedJob->jobTitle }}</h2>
                    <button wire:click='closeModal' class="text-gray-500 hover:text-gray-800 text-2xl font-bold">&times;</button>
                    </div>

                    <!-- Body -->
                    <div class="mt-4 space-y-3 text-gray-700">
                    <p><span class="font-medium text-gray-900">Location:</span> {{ $selectedJob->location }}</p>
                    <p><span class="font-medium text-gray-900">Date & Time Posted:</span> {{ $selectedJob->created_at }}</p>
                    <p><span class="font-medium text-gray-900">Department:</span> {{ $selectedJob->department }}</p>
                    <p><span class="font-medium text-gray-900">Salary:</span> {{ $selectedJob->salaryRange }}</p>
                    <p class="text-sm leading-relaxed">
                        <span class="font-medium text-gray-900">Description:</span> 
                        {{ $job->description }}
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

</div>
