<?php

use App\Models\Newhire;
use App\Models\Performance;
use Livewire\Volt\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;

new #[Layout('components.layouts.admin')] 
class extends Component {

    public Newhire $newhire;

    public $work_quality;
    public $productivity;
    public $technical_skill;
    public $initiative;
    public $problem_solving;
    public $dependability;
    public $willingness;
    public $teamwork;
    public $adaptability;
    public $clarity;
    public $listening;
    public $responsiveness;
    public $overall_comments;
    
    public function mount(Newhire $newhire)
    {
        $this->newhire = $newhire->load(['user', 'performance']);
    }

    public function submit() {

        if ($this->newhire->performance) {
            $this->dispatch('submit-err');
            return;
        }

        $this->validate([
            'work_quality' => ['required'],
            'productivity' => ['required'],
            'technical_skill' => ['required'],
            'initiative' => ['required'],
            'problem_solving' => ['required'],
            'dependability' => ['required'],
            'willingness' => ['required'],
            'teamwork' => ['required'],
            'adaptability' => ['required'],
            'clarity' => ['required'],
            'listening' => ['required'],
            'responsiveness' => ['required'],
            'overall_comments' => ['required'],
        ]);

        $per = Performance::create([
            'newhire_id' => $this->newhire->id,
            'work_quality' => $this->work_quality,
            'productivity' => $this->productivity,
            'technical_skill' => $this->technical_skill,
            'initiative' => $this->initiative,
            'problem_solving' => $this->problem_solving,
            'dependability' => $this->dependability,
            'willingness' => $this->willingness,
            'teamwork' => $this->teamwork,
            'adaptability' => $this->adaptability,
            'clarity' => $this->clarity,
            'listening' => $this->listening,
            'responsiveness' => $this->responsiveness,
            'overall_comments' => $this->overall_comments,
        ]);

        if($per){
            $this->dispatch('submit-eval');
        }
        
    }
    
}; ?>

<div class="max-w-3xl mx-auto bg-white shadow-md rounded-lg p-6 space-y-8">

    <x-notification on="submit-eval" >
        <div class="bg-green-300 absolute top-20 right-20 px-5 py-2 rounded-lg text-white text-md z-50  text-center">Evaluation&nbsp;Submitted!&nbsp;</div>
    </x-notification>
    <x-notification on="submit-err" >
        <div class="bg-red-300 absolute top-20 right-5 md:right-20 px-5 py-2 rounded-lg text-white text-md z-50  text-center">This&nbsp;employee&nbsp;is&nbsp;already&nbsp;evaluated.</div>
    </x-notification>
    
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Employee Evaluation Form</h1>
    <p class="font-semibold">{{ $newhire->fullName }} - <span>{{ $newhire->jobPosition }}</span></p>

    {{-- I. Job Performance --}}
    <form wire:submit='submit'>
        <section>
            <h2 class="text-lg font-semibold text-gray-700 mb-4">I. Job Performance </h2>
            <div class="space-y-3">
                @foreach (['work_quality', 'productivity', 'technical_skill', 'initiative', 'problem_solving'] as $item)
                    <div class="flex items-center justify-between border-b pb-2">
                        <span class="text-sm text-gray-700">{{ $item }}</span>
                        <select wire:model='{{ $item }}' name="job_performance[{{ $item }}]" class="@error( $item ) border-red-500 placeholder-red-500 @enderror border border-gray-300 rounded-md text-sm px-2 py-1">
                            <option value="">Rate (1–5) </option>
                            @for ($i = 1; $i <= 5; $i++)
                                <option value="{{ $i }}">{{ $i }}</option>
                            @endfor
                        </select>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- II. Work Behavior & Attitude --}}
        <section>
            <h2 class="text-lg font-semibold text-gray-700 mb-4">II. Work Behavior & Attitude</h2>
            <div class="space-y-3">
                @foreach (['dependability', 'willingness', 'teamwork', 'adaptability'] as $item)
                    <div class="flex items-center justify-between border-b pb-2">
                        <span class="text-sm text-gray-700">{{ $item }}</span>
                        <select wire:model='{{ $item }}' name="work_behavior[{{ $item }}]" class="@error( $item ) border-red-500 placeholder-red-500 @enderror border border-gray-300 rounded-md text-sm px-2 py-1">
                            <option value="">Rate (1–5)</option>
                            @for ($i = 1; $i <= 5; $i++)
                                <option value="{{ $i }}">{{ $i }}</option>
                            @endfor
                        </select>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- III. Communication Skills --}}
        <section>
            <h2 class="text-lg font-semibold text-gray-700 mb-4">III. Communication Skills</h2>
            <div class="space-y-3">
                @foreach (['clarity', 'listening', 'responsiveness'] as $item)
                    <div class="flex items-center justify-between border-b pb-2">
                        <span class="text-sm text-gray-700">{{ $item }}</span>
                        <select wire:model='{{ $item }}' name="communication_skills[{{ $item }}]" class="@error( $item ) border-red-500 placeholder-red-500 @enderror border border-gray-300 rounded-md text-sm px-2 py-1">
                            <option value="">Rate (1–5)</option>
                            @for ($i = 1; $i <= 5; $i++)
                                <option value="{{ $i }}">{{ $i }}</option>
                            @endfor
                        </select>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- IV. Overall Comments --}}
        <section>
            <h2 class="text-lg font-semibold text-gray-700 mb-4">IV. Overall Comments</h2>
            <textarea wire:model='overall_comments' name="comments" rows="4" class="@error('overall_comments') border-red-500 placeholder-red-500 @enderror w-full border border-gray-300 rounded-md text-sm p-2" placeholder="Write comments or recommendations for regularization or not..."></textarea>
        </section>

        {{-- Submit --}}
        <div class="flex justify-end">
            <button type="submit" class="bg-blue-600 text-white px-5 py-2 rounded-md hover:bg-blue-700 text-sm font-medium">
                Submit Evaluation
            </button>
        </div>
    </form>
</div>