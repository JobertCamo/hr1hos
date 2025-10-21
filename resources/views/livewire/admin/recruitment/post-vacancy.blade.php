<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new #[Layout('components.layouts.admin')]
 class extends Component {

    public $jobTitle = '';
    public $department = '';
    public $location = '';
    public $jobType = '';
    public $salaryRange = '';
    public $description = '';
    public $requirements = '';
    public $workSetup = '';

    public function submit() {
        $validate = $this->validate([
            'jobTitle' => ['required'],
            'department' => ['required'],
            'location' => ['required'],
            'jobType' => ['required'],
            'salaryRange' => ['required'],
            'description' => ['required'],
            'workSetup' => ['required'],
            'requirements' => ['required'],
        ]);

        $user = Auth::user();
        $user->jobs()->create($validate);

        $this->reset();
        
        $this->dispatch('job-created'); 
        
    }
    
}; ?>




<div class="bg-white shadow-lg rounded-2xl p-8 border border-gray-100">

    <x-notification on="job-created" >
        <div class="bg-green-300 absolute top-20 right-20 px-5 py-2 rounded-lg text-white text-lg z-50 w-[150px] text-center">Job Created!</div>
    </x-notification>
  
      <h1 class="text-2xl font-bold text-gray-800 mb-6">Post a New Job</h1>

      <form class="space-y-6" wire:submit='submit'>

        <!-- Job Title -->
        <div>
          <label for="title" class="block text-gray-700 font-medium mb-2">Job Title</label>
          <input wire:model='jobTitle' type="text" id="title" name="title" placeholder="e.g. Frontend Developer"
            class="@error('jobTitle') border-red-500 placeholder-red-500 @enderror w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none" >
            <x-input-error :messages="$errors->get('jobTitle')" class="" />
        </div>

        <!-- Department -->
        <div>
            <label for="type" class="block text-gray-700 font-medium mb-2">Job Type</label>
            <select id="type" name="type" wire:model='department'
              class="@error('department') border-red-500 placeholder-red-500 @enderror w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
              <option value="">Select Department</option>
              <option value="IT">IT</option>
              <option value="Medical">Medical</option>
              <option value="Housekeeping">Housekeeping</option>
              <option value="Nursing">Nursing</option>
              <option value="Pharmacy">Pharmacy</option>
              <option value="Administration">Administration</option>
              <option value="Radiology">Radiology</option>
            </select>
            <x-input-error :messages="$errors->get('department')" class="mt-2" />
          </div>

        <!-- Job Type and Work Setup -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div>
            <label for="type" class="block text-gray-700 font-medium mb-2">Job Type</label>
            <select id="type" name="type" wire:model='jobType'
              class="@error('jobType') border-red-500 placeholder-red-500 @enderror w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
              <option value="">Select Type</option>
              <option value="Full-Time">Full-Time</option>
              <option value="Part-Time">Part-Time</option>
              <option value="Contract">Contract</option>
            </select>
            <x-input-error :messages="$errors->get('jobType')" class="mt-2" />
          </div>

          <div>
            <label for="worksetup" class="block text-gray-700 font-medium mb-2">Work Setup</label>
            <select id="worksetup" name="worksetup" wire:model='workSetup'
              class="@error('workSetup') border-red-500 placeholder-red-500 @enderror w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
              <option value="">Select Setup</option>
              <option value="On-site">On-site</option>
              <option value="Hybrid">Hybrid</option>
              <option value="Remote">Remote</option>
            </select>
            <x-input-error :messages="$errors->get('worksetup')" class="mt-2" />
          </div>
        </div>

        <!-- Salary -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div>
            <label for="salary-min" class="block text-gray-700 font-medium mb-2">Location</label>
            <input wire:model='location' type="text" id="salary-min" name="salary_min" placeholder="e.g. Quezon City"
              class="@error('location') border-red-500 placeholder-red-500 @enderror w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
              <x-input-error :messages="$errors->get('location')" class="mt-2" />
          </div>

          <div>
            <label for="salary-max" class="block text-gray-700 font-medium mb-2">Salary Range</label>
            <input wire:model='salaryRange' type="text" id="salary-max" name="salary_max" placeholder="e.g. 70000"
              class="@error('salaryRange') border-red-500 placeholder-red-500 @enderror w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
              <x-input-error :messages="$errors->get('salaryRange')" class="mt-2" />
          </div>
        </div>

        <!-- Job Description -->
        <div>
          <label for="description" class="block text-gray-700 font-medium mb-2">Job Description</label>
          <textarea wire:model='description' id="description" name="description" rows="5"
            placeholder="Write a short summary of the job responsibilities..."
            class="@error('description') border-red-500 placeholder-red-500 @enderror w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none" ></textarea>
            <x-input-error :messages="$errors->get('description')" class="mt-2" />
        </div>

        <!-- Requirements -->
        <div>
          <label for="requirements" class="block text-gray-700 font-medium mb-2">Requirements</label>
          <textarea wire:model='requirements' id="requirements" name="requirements" rows="4"
            placeholder="List the skills or qualifications required... please separate using comma ','"
            class="@error('requirements') border-red-500 placeholder-red-500 @enderror w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none" ></textarea>
            <x-input-error :messages="$errors->get('requirements')" class="mt-2" />
        </div>

        <!-- Status -->
        {{-- <div>
          <label for="status" class="block text-gray-700 font-medium mb-2">Status</label>
          <select id="status" name="status"
            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
            <option>Open</option>
            <option>Closed</option>
          </select>
        </div> --}}

        <!-- Buttons -->
        <div class="flex justify-end gap-3 pt-4">
          {{-- <a href="index.html" class="px-4 py-2 rounded-lg bg-gray-200 hover:bg-gray-300 transition font-medium">
            Cancel
          </a> --}}
          <button type="submit"
            class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition">
            Post Job
          </button>
        </div>

      </form>
    </div>
