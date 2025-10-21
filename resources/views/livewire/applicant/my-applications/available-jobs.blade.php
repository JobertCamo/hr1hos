<?php

use App\Models\Job;
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new #[Layout('components.layouts.app')]
 class extends Component {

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
  <nav class="flex items-center text-gray-500 text-sm mb-6">
    <i class="bx bx-home text-slate-600 text-lg mr-1"></i>
    <a href="dashboard.php" class="hover:text-slate-600">Dashboard</a>
    <span class="mx-2">/</span>
    <span class="text-slate-700 font-medium">Available Jobs</span>
  </nav>

  <!-- Page Header -->
  <div class="flex items-center gap-3 mb-6">
    <i class="bx bx-briefcase text-slate-700 text-3xl"></i>
    <h1 class="text-2xl font-bold text-gray-800">Available Jobs</h1>
  </div>

  <!-- Search & Filter -->
  <div class="flex items-center justify-between mb-6">
    <input type="text" wire:model.live='q' placeholder="Search jobs..." class="w-1/3 px-4 py-2 border rounded-lg text-sm focus:outline-none focus:ring focus:ring-slate-300">
    <div class="space-x-2">
      <select wire:model.live='jobType' class="px-6 py-2 border rounded-lg text-sm focus:outline-none focus:ring focus:ring-slate-300">
        <option value="">Job Type</option>
        <option value="Full-Time">Full-Time</option>
        <option value="Part-Time">Part-Time</option>
        <option value="Contract">Contract</option>
      </select>
      <select wire:model.live='department' class="px-8 py-2 border rounded-lg text-sm focus:outline-none focus:ring focus:ring-slate-300">
        <option value="">Category</option>
        <option value="IT">IT</option>
        <option value="Medical">Medical</option>
        <option value="Housekeeping">Housekeeping</option>
        <option value="Nursing">Nursing</option>
        <option value="Pharmacy">Pharmacy</option>
        <option value="Administration">Administration</option>
        <option value="Radiology">Radiology</option>
    </select>
    </div>
  </div>

  <!-- Job Listings -->
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <!-- Job Card -->
    @forelse ($jobs as $job)
        <div class="bg-white rounded-xl shadow p-5 hover:shadow-lg transition">
          <div class="flex justify-between items-center">
            <h2 class="text-lg font-semibold text-gray-800 mb-2">{{ $job->jobTitle }}</h2>
            <h2 class="text-sm font-semibold text-gray-800 mb-2">{{ $job->jobType }}</h2>
          </div>
            <p class="text-sm text-gray-600 mb-3">{{ $job->department }}</p>
            <p class="text-sm text-gray-500 mb-4">{{ Str::limit($job->jobTitle, 75)  }} </p>
            <a href="/job-details/{{ $job->id }}" class="text-indigo-600 hover:underline text-sm font-medium">View Details</a>
        </div>
    @empty
        
    @endforelse
    {{-- <div class="bg-white rounded-xl shadow p-5 hover:shadow-lg transition">
      <h2 class="text-lg font-semibold text-gray-800 mb-2">Frontend Developer</h2>
      <p class="text-sm text-gray-600 mb-3">IT Department</p>
      <p class="text-sm text-gray-500 mb-4">We are looking for a skilled frontend developer with experience in React and Tailwind CSS.</p>
      <a href="job_details.php?id=1" class="text-indigo-600 hover:underline text-sm font-medium">View Details</a>
    </div>

    <div class="bg-white rounded-xl shadow p-5 hover:shadow-lg transition">
      <h2 class="text-lg font-semibold text-gray-800 mb-2">Backend Developer</h2>
      <p class="text-sm text-gray-600 mb-3">IT Department</p>
      <p class="text-sm text-gray-500 mb-4">Seeking an experienced backend developer with knowledge in PHP and Laravel framework.</p>
      <a href="job_details.php?id=2" class="text-indigo-600 hover:underline text-sm font-medium">View Details</a>
    </div>

    <div class="bg-white rounded-xl shadow p-5 hover:shadow-lg transition">
      <h2 class="text-lg font-semibold text-gray-800 mb-2">HR Specialist</h2>
      <p class="text-sm text-gray-600 mb-3">Human Resources</p>
      <p class="text-sm text-gray-500 mb-4">We are looking for a detail-oriented HR specialist to manage recruitment and employee relations.</p>
      <a href="job_details.php?id=3" class="text-indigo-600 hover:underline text-sm font-medium">View Details</a>
    </div>
  </div> --}}

  

</div>