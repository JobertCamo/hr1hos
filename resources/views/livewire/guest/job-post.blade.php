<?php

use App\Models\Job;
use Livewire\Volt\Component;

new class extends Component {

    public $q = null;
    public $department = null;
    public $jobType = null;
    public $sched = null;
    
    public function jobList() {
        return Job::query()->where('status', 'published')->when($this->q, fn($query) => $query->where('jobTitle', 'LIKE', '%' . $this->q . '%')->orwhere('location', 'LIKE', '%' . $this->q . '%'))
            ->when($this->jobType, fn($query) => $query->where('jobType', $this->jobType))
            ->when($this->department, fn($query) => $query->where('department', $this->department))
            ->latest()
            ->paginate(5);
    }

    public function with() {
        return [
            'jobs' => $this->jobList(),
        ];
    }
    
}; ?>

<div class="p-6">

  <!-- Breadcrumb -->
  

  <!-- Page Header -->
  <div class="flex items-center justify-center gap-3 mb-6 ">
    <i class="bx bx-briefcase text-slate-700 text-3xl"></i>
    <h1 class="text-2xl font-bold text-gray-800 text-center">Available Jobs</h1>
  </div>

  

  <!-- Job Listings -->
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <!-- Job Card -->
    @forelse ($jobs as $job)
        <div class="bg-white rounded-xl shadow p-5 hover:shadow-lg transition">
            <h2 class="text-lg font-semibold text-gray-800 mb-2">{{ $job->jobTitle }}</h2>
            <p class="text-sm text-gray-600 mb-3">{{ $job->department }}</p>
            <p class="text-sm text-gray-500 mb-4">{{ Str::limit($job->jobTitle, 75)  }} </p>
            <a href="/login" class="text-indigo-600 hover:underline text-sm font-medium">View Details</a>
        </div>
    @empty
        <div>No Available Job</div>
    @endforelse
  

</div>
