<?php

use App\Models\Job;
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\WithFileUploads;
use Illuminate\Validation\Rules\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

new #[Layout('components.layouts.app')]
 class extends Component {

    use WithFileUploads;
    
    public $jobTitle;
    public $id;

    public $email;
    public $address; 
    public $phone; 
    public $gender; 
    public $nationality; 
    public $resumePath; 
    public $coverLetter; 
    public $education; 
    public $expectedSalary; 
    public $availability; 

    public function mount(Job $job) {

        $this->jobTitle = $job->jobTitle;
        $this->id = $job->id;
        
        $user = Auth::user();
        $this->email = $user->email;
        $this->address = $user->address;
        $this->phone = $user->phone;
        $this->gender = $user->gender;
        $this->nationality = $user->nationality;
    }

    public function submit() {
        $validated = $this->validate([
            'email' => ['required','email'],
            'address' => ['required'],
            'phone' => ['required'],
            'gender' => ['required'],
            'nationality' => ['required'],
            'resumePath' => ['required', File::types(['pdf'])],
            'coverLetter' => ['required'],
            'education' => ['required'],
            'expectedSalary' => ['required'],
            'availability' => ['required'],
        ]);


        // Check if the user has already applied for this job
        $alreadyApplied = Auth::user()->applications()->where('job_id', $this->id)->exists();

        if ($alreadyApplied) {
            $this->dispatch('application-err');
            return; // stop further execution
        }
        

        Auth::user()->update(
            [
                'address' => $this->address,
                'phone' => $this->phone,
                'gender' => $this->gender,
                'nationality' => $this->nationality,
            ]
        );

        $path = $this->resumePath->store('resumes', 'public');

        Auth::user()->applications()->create([
            'job_id' => $this->id,
            'resumePath' => $path,
            'coverLetter' => $this->coverLetter,
            'education' => $this->education,
            'expectedSalary' => $this->expectedSalary,
            'availability' => $this->availability,
            'remarks' => '',
        ]);

        $this->dispatch('application-sent'); 
        sleep(1);
        $this->redirect('/applications');
        
    }
    
}; ?>

<div class="p-6">

    <x-notification on="application-sent" >
        <div class="bg-green-300 absolute top-20 right-20 px-5 py-2 rounded-lg text-white text-lg z-50  text-center">application&nbsp;sent!</div>
    </x-notification>
    <x-notification on="application-err" >
        <div class="bg-red-300 absolute top-20 right-20 px-5 py-2 rounded-lg text-white text-lg z-50  text-center">You&nbsp;have&nbsp;already&nbsp;applied&nbsp;for&nbsp;this&nbsp;job.</div>
    </x-notification>
    
  <!-- Page Header -->
  <div class="flex items-center gap-3 mb-6">
    <i class="bx bx-cog text-slate-700 text-3xl"></i>
    <h1 class="text-2xl font-bold text-gray-800">Send Application for {{ $jobTitle }}</h1>
  </div>

  <!-- Breadcrumb -->
  <nav class="flex items-center text-gray-500 text-sm mb-6">
    <i class="bx bx-home text-slate-600 text-lg mr-1"></i>
    <a href="../admin/dashboard.php" class="hover:text-slate-600">Dashboard</a>
    <span class="mx-2">›</span>
    <i class="bx bx-cog text-slate-600 text-lg mr-1"></i>
    <span class="font-semibold text-gray-700">Application</span>
  </nav>

  <!-- Settings Form -->
  <form class="bg-white p-6 rounded-xl shadow-md border border-gray-200 space-y-6" wire:submit='submit'>

    <!-- System Logo -->
    <div>
      
      <div class="mt-2">
        <div class="h-16 w-16 200 rounded border flex items-center justify-center text-gray-500"><img src="{{ asset('images/logo.svg') }}" alt=""></div>
      </div>
    </div>

    <!-- System Name -->
    <div>
      <label class="font-semibold text-gray-700">Applicant Name</label>
      <input type="text" value="{{ Auth::user()->name }}" readonly placeholder="Enter system name" class="w-full border px-3 py-2 rounded mt-2">
    </div>

    <!-- Sidebar Names -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <div class="md:col-span-2">
        <label class="font-semibold text-gray-700">Email</label>
        <input type="email" wire:model='email' readonly placeholder="Email" class="w-full border px-3 py-2 rounded mt-2">
      </div>
      <div class="mt-1">
        <label class="block text-gray-700 font-medium mb-1">Gender</label>
        <select wire:model='gender' name="department" class="@error('gender') border-red-500 placeholder-red-500 @enderror w-full border px-3 py-2 rounded focus:ring-2 focus:ring-indigo-500">
          <option value="">Select Gender</option>
          <option value="male">Male</option>
          <option value="female">Female</option>
        </select>
        <x-input-error :messages="$errors->get('gender')" class="mt-2" />
      </div>
      <div class="mt-1">
        <label class="block text-gray-700 font-medium mb-1">Educational Attainment</label>
        <select wire:model='education' name="education" class="@error('education') border-red-500 placeholder-red-500 @enderror w-full border px-3 py-2 rounded focus:ring-2 focus:ring-indigo-500">
          <option value="">Select</option>
          <option value="Highschool-Graduate">Highschool Graduate</option>
          <option value="College-Undergrad">College Undergrad</option>
          <option value="Bachelor">Bachelor</option>
          <option value="Master">Master</option>
          <option value="Doctorate">Doctorate</option>
          <option value="Vocational">Vocational</option>
          <option value="Other">Other</option>
        </select>
        <x-input-error :messages="$errors->get('education')" class="mt-2" />
      </div>
      <div>
        <label class="font-semibold text-gray-700">Phone</label>
        <input type="text" wire:model='phone' placeholder="Phone"  class="@error('phone') border-red-500 placeholder-red-500 @enderror w-full border px-3 py-2 rounded mt-2">
        <x-input-error :messages="$errors->get('phone')" class="mt-2" />
      </div>
      <div>
        <label class="font-semibold text-gray-700">Nationality</label>
        <input type="text" wire:model='nationality' placeholder="Nationality"  class="@error('nationality') border-red-500 placeholder-red-500 @enderror w-full border px-3 py-2 rounded mt-2">
        <x-input-error :messages="$errors->get('nationality')" class="mt-2" />
      </div>
      <div>
        <label class="font-semibold text-gray-700">Expected Salary</label>
        <input type="text" wire:model='expectedSalary' placeholder="Expected Salary"  class="@error('nationality') border-red-500 placeholder-red-500 @enderror w-full border px-3 py-2 rounded mt-2">
        <x-input-error :messages="$errors->get('expectedSalary')" class="mt-2" />
      </div>
      <div>
        <label class="font-semibold text-gray-700">Availability</label>
        <input type="text" wire:model='availability' placeholder="Availability"  class="@error('nationality') border-red-500 placeholder-red-500 @enderror w-full border px-3 py-2 rounded mt-2">
        <x-input-error :messages="$errors->get('availability')" class="mt-2" />
      </div>
      <div class="md:col-span-2">
        <label class="font-semibold text-gray-700 ">Address</label>
        <input type="text" wire:model='address' placeholder="Address" class="@error('address') border-red-500 placeholder-red-500 @enderror w-full border px-3 py-2 rounded mt-2">
        <x-input-error :messages="$errors->get('address')" class="mt-2" />
      </div>
      
      <div class="md:col-span-2">
        <label class="block text-gray-700 font-medium mb-1">Cover letter</label>
        <textarea wire:model='coverLetter' name="description" rows="4" placeholder="Enter job description"
                  class="@error('coverLetter') border-red-500 placeholder-red-500 @enderror w-full border px-3 py-2 rounded focus:ring-2 focus:ring-indigo-500"></textarea>
        <x-input-error :messages="$errors->get('coverLetter')" class="mt-2" />
      </div>
      
      <div>
        <label class="font-semibold text-gray-700">Resume</label>
        <input wire:model='resumePath' type="file" class="mt-2">
        <x-input-error :messages="$errors->get('resumePath')" class="mt-2" />
       </div>
    </div>

    <!-- Save Button -->
    <div>
      <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
       Submit
      </button>
    </div>

  </form>

</div>
