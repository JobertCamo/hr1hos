<?php

use App\Models\Job;
use App\Models\User;
use App\Models\Screening;
use App\Models\Application;
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new #[Layout('components.layouts.admin')]
 class extends Component {

    public Application $application;
    public $educationScore;
    public $experienceScore;
    public $skillScore;
    public $resumeScore;
    public $overallScore;
    public $remarks;

    public function mount(Application $application)
    {
        $this->application = $application->load(['user', 'job']);
    }

    public function submit() {
        $validated = $this->validate([
            'educationScore' => ['required'],
            'experienceScore' => ['required'],
            'skillScore' => ['required'],
            'resumeScore' => ['required'],
            'overallScore' => ['required'],
            'remarks' => ['required'],
        ]);

        $totalScore = $this->educationScore 
             + $this->experienceScore
             + $this->skillScore
             + $this->resumeScore
             + $this->overallScore;

        $percentage = ($totalScore / 25) * 100;

        Screening::create([
            'application_id' => $this->application->id,
            'educationScore' => $this->educationScore,
            'experienceScore' => $this->experienceScore,
            'skillScore' => $this->skillScore,
            'resumeScore' => $this->resumeScore,
            'overallScore' => $this->overallScore,
            'remarks' => $this->remarks,
            'totalScore' => $percentage,
        ]);

        $status = $percentage >= 75 ? 'Passed Screening' : 'Failed Screening';

        $this->application->update(
        [
            'status' => $status,
            'remarks' => $this->remarks,
        ]);

        
        $this->dispatch('job-created'); 
        

    }
    
}; ?>

<section class="max-w-4xl mx-auto bg-white shadow-lg rounded-xl p-8 mt-8">

  <x-notification on="job-created" >
    <div class="bg-green-300 absolute top-20 right-20 px-5 py-2 rounded-lg text-white text-lg z-50 text-center">Screening&nbsp;Done!</div>
  </x-notification>
  
  <!-- Header -->
  <div class="border-b pb-4 mb-6">
    <div class="flex justify-between items-center mb-2">
      <h2 class="text-2xl font-semibold text-gray-800">Applicant Screening Form</h2>
      <h2 class="text-2xl font-semibold text-red-800">Applying for {{ $application->job->jobTitle }}</h2>
    </div>
    <p class="text-sm text-gray-500">Please review the applicant’s information and complete the checklist below.</p>
  </div>

  <!-- Applicant Information -->
  <div class="mb-8">
    <h3 class="text-lg font-semibold text-gray-700 mb-3">Applicant Information</h3>
    <div class="grid grid-cols-2 gap-4 text-sm">
      <div>
        <p class="font-medium text-gray-600">Name:</p>
        <p class="text-gray-800">{{ $application->user->name }}</p>
      </div>
      <div>
        <p class="font-medium text-gray-600">Position Applied:</p>
        <p class="text-gray-800">{{ $application->job->jobTitle }}</p>
      </div>
      <div>
        <p class="font-medium text-gray-600">Education:</p>
        <p class="text-gray-800">{{ $application->education }}</p>
      </div>
      <div>
        <p class="font-medium text-gray-600">Expected Salary:</p>
        <p class="text-gray-800">{{ $application->expectedSalary }}</p>
      </div>
      <div>
        <p class="font-medium text-gray-600">Email:</p>
        <p class="text-gray-800">{{ $application->user->email }}</p>
      </div>
      <div>
        <p class="font-medium text-gray-600">Availability:</p>
        <p class="text-gray-800">{{ $application->availability }}</p>
      </div>
      <div class="col-span-2">
        <p class="font-medium text-gray-600">Address:</p>
        <p class="text-gray-800">{{ $application->user->address }}</p>
      </div>
      <div class="">
        <p class="font-medium text-gray-600">Nationality:</p>
        <p class="text-gray-800">{{ $application->user->nationality }}</p>
      </div>
      <div>
        <p class="font-medium text-gray-600">Contact:</p>
        <p class="text-gray-800">{{ $application->user->phone }}</p>
      </div>
      <div class="col-span-2">
        <p class="font-medium text-gray-600">Cover Letter:</p>
        <p class="text-gray-800">{{ $application->coverLetter }}</p>
      </div>
      <div class="col-span-2">
        <a href="{{ asset('storage/'. $application->resumePath) }}" target="_blank" class="text-blue-600 hover:underline">View resume to see full details</a>
      </div>
    </div>
  </div>

  <!-- Screening Checklist -->
  <div>
    <h3 class="text-lg font-semibold text-gray-700 mb-3">Screening Checklist</h3>

    <form wire:submit="submit" class="space-y-5 ">

        {{-- <div class="grid md:grid-cols-2 gap-5">
            @foreach ([
                'educationScore' => 'Education',
                'experienceScore' => 'Work Experience',
                'skillScore' => 'Technical Skills',
                'resumeScore' => 'Resume Quality',
                'overallScore' => 'Overall Impression'
            ] as $field => $label)
                <div class="flex flex-col">
                    <label class="font-medium text-sm text-gray-700 mb-1">{{ $label }}</label>
                    <select wire:model="{{ $field }}" class="border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-blue-500">
                        <option value="">Select Rating</option>
                        @for ($i = 1; $i <= 5; $i++)
                            <option value="{{ $i }}">{{ $i }}</option>
                        @endfor
                    </select>
                    <x-input-error :messages="$errors->get($field)" class="mt-2" />
                </div>
            @endforeach
        </div> --}}

        {{--  --}}
        <div class="grid md:grid-cols-2 gap-5">
          @foreach ([
              'educationScore' => 'Education',
              'experienceScore' => 'Work Experience',
              'skillScore' => 'Technical Skills',
              'resumeScore' => 'Resume Quality',
              'overallScore' => 'Overall Impression'
          ] as $field => $label)
              <div class="flex flex-col">
                  <label class="font-medium text-sm text-gray-700 mb-1">{{ $label }}</label>
                  <select wire:model="{{ $field }}" class="border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-blue-500">
                      <option value="">Select Rating</option>
                      <option value="1">1 – Excellent</option>
                      <option value="2">2 – Very Good</option>
                      <option value="3">3 – Good</option>
                      <option value="4">4 – Fair</option>
                      <option value="5">5 – Needs Improvement</option>
                  </select>
                  <x-input-error :messages="$errors->get($field)" class="mt-2" />
              </div>
          @endforeach
      </div>

        {{--  --}}
        
        <div class="flex flex-col">
            <label class="font-medium text-gray-700 mb-1">Remarks</label>
            <textarea wire:model="remarks" rows="3" class="border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-blue-500"></textarea>
            <x-input-error :messages="$errors->get('remarks')" class="mt-2" />
        </div>

        <div class="pt-4">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                Submit Screening
            </button>
        </div>

    </form>

    {{-- <form class="space-y-6">
      <!-- Education -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Education Level</label>
        <select class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
          <option>High School Graduate</option>
          <option>College Level</option>
          <option>Bachelor’s Degree</option>
          <option>Master’s Degree</option>
        </select>
      </div>

      <!-- Experience -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Relevant Work Experience</label>
        <select class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
          <option>None</option>
          <option>Less than 1 year</option>
          <option>1–3 years</option>
          <option>3+ years</option>
        </select>
      </div>

      <!-- Ratings -->
      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Communication Skills</label>
          <input type="number" min="1" max="5" placeholder="1–5" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Work Attitude / Professionalism</label>
          <input type="number" min="1" max="5" placeholder="1–5" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        </div>
      </div>

      <!-- Remarks -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Remarks</label>
        <textarea rows="3" class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="Write your observations here..."></textarea>
      </div>

      <!-- Result -->
      <div class="flex items-center gap-6">
        <label class="flex items-center space-x-2">
          <input type="radio" name="result" class="text-green-600 border-gray-300" />
          <span>Passed Screening</span>
        </label>
        <label class="flex items-center space-x-2">
          <input type="radio" name="result" class="text-red-600 border-gray-300" />
          <span>Rejected</span>
        </label>
      </div>

      <!-- Submit -->
      <div class="text-right">
        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg font-medium shadow">
          Submit Screening
        </button>
      </div>
    </form> --}}
  </div>
</section>