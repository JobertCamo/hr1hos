<?php

use App\Models\Job;
use App\Models\Application;
use Livewire\Volt\Component;

new class extends Component {

  public function with() {

    $totalApplicants = Application::distinct('user_id')->count('user_id');
    $totalJob = Job::count();
    $totalinterview = Application::where('status','interview')->count();
    $totalpending = Application::where('status','pending')->count();
    
    return [
      'totalApplicant' => $totalApplicants,
      'totalJob' => $totalJob,
      'totalinterview' => $totalinterview,
      'totalpending' => $totalpending,
    ];
  }
    
}; ?>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
    <a href="receive" class="bg-white hover:bg-black/5 rounded-xl shadow p-4">
      <h2 class="text-lg font-semibold text-gray-700">Total Applicants</h2>
      <p class="text-3xl font-bold text-blue-600 mt-2">{{ $totalApplicant }}</p>
    </a>
    <a href="/job-opening" class="bg-white hover:bg-black/5 rounded-xl shadow p-4">
      <h2 class="text-lg font-semibold text-gray-700">Job Openings</h2>
      <p class="text-3xl font-bold text-green-600 mt-2">{{ $totalJob }}</p>
    </a>
    <a href="/schedule" class="bg-white hover:bg-black/5 rounded-xl shadow p-4">
      <h2 class="text-lg font-semibold text-gray-700">Interviews Scheduled</h2>
      <p class="text-3xl font-bold text-yellow-600 mt-2">{{ $totalinterview }}</p>
    </a>
    <a href="/screen" class="bg-white hover:bg-black/5 rounded-xl shadow p-4">
      <h2 class="text-lg font-semibold text-gray-700">Pending Approvals</h2>
      <p class="text-3xl font-bold text-red-600 mt-2">{{ $totalpending }}</p>
    </a>
  </div>
