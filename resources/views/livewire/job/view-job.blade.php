<?php

use App\Models\Job;
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new #[Layout('components.layouts.app')]
  class extends Component {

    public $jobTitle;
    public $location;
    public $department;
    public $description;
    public $jobType;
    public $salaryRange;
    public $workSetup;
    public $requirements;
    public $created_at;
    public $id;

    public function mount(Job $job) {
        $this->jobTitle = $job->jobTitle;
        $this->location = $job->location;
        $this->description = $job->description;
        $this->jobType = $job->jobType;
        $this->salaryRange = $job->salaryRange;
        $this->workSetup = $job->workSetup;
        $this->requirements = $job->requirements;
        $this->department = $job->department;
        $this->created_at = $job->created_at;
        $this->id = $job->id;
    }
    
}; ?>

{{-- <div>
    <div class="flex items-center gap-3 mb-6">
        <i class="bx bx-file text-slate-700 text-3xl"></i>
        <h1 class="text-2xl font-bold text-gray-800">Job Details</h1>
    </div>

    <div class="bg-white rounded-xl shadow p-6 space-y-5">
        <div>
            <h2 class="text-2xl uppercase">{{ $jobTitle }}</h2>
            <span class="text-sm">Job Title</span>
        </div>
        <div>
            <h2 class="text-xl">{{ $location }}</h2>
            <span class="text-sm">Location</span>
        </div>
        <div>
            <h2 class="text-xl">{{ $jobType }}</h2>
            <span class="text-sm">Job Type</span>
        </div>
        <div>
            <h2 class="text-xl">{{ $salaryRange }}</h2>
            <span class="text-sm">Salary Range</span>
        </div>
        <div>
            <span class="text-2xl">Description</span>
            <h2 class="text-xl">{{ Str::limit($description, 500) }}</h2>
        </div>

        <div>
            <a href="/apply/{{ $id }}"><button  class="w-full bg-blue-500 text-white p-3 rounded-lg hover:bg-blue-600 transition">Apply Now</button></a>
        </div>
    </div>
</div> --}}

<div class="bg-white shadow-lg rounded-2xl p-8 border border-gray-100">
    <h1 class="text-3xl font-bold text-gray-800 mb-2">{{ $jobTitle }}</h1>
    <p class="text-gray-500 mb-4">{{ $department }} Department</p>

    <div class="flex flex-wrap gap-3 mb-6">
    <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full capitalize">{{ $jobType }}</span>
    <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full">{{ $workSetup }}</span>
    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full">{{ $salaryRange }}</span>
    </div>

    <div class="space-y-6 text-gray-700 leading-relaxed">
    <div>
        <h3 class="font-semibold text-lg text-gray-800">Job Description</h3>
        <p class="mt-2">
        {{ $description }}
        </p>
    </div>

    <div>
        <h3 class="font-semibold text-lg text-gray-800">Requirements</h3>
        <ul class="list-disc ml-6 mt-2 space-y-1">
        @foreach (explode(',', $requirements) as $requirement)
            <li> {{ $requirement }}</li>
        @endforeach
        </ul>
    </div>

    <div>
        <h3 class="font-semibold text-lg text-gray-800">Additional Details</h3>
        <p class="mt-2">Posted on {{ $created_at->format('F j, Y') }}</p>
    </div>

    @if (Auth::user()->role === 'applicant')
        
    <div class="pt-6">
        <a href="/apply/{{ $id }}" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg font-medium transition">
            Apply Now
        </a>
    </div>
    @endif
    </div>
</div>