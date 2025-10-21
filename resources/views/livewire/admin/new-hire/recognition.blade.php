<?php

use App\Models\Newhire;
use App\Models\Achievement;
use Livewire\Volt\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;

new #[Layout('components.layouts.admin')]
class extends Component {

    public $title;
    public $comments;
    
    public function newHire() {
        return Newhire::with(['user', 'achievements'])
        ->latest()
        ->paginate(5);
    }

    public function submit($id) {
        $this->validate([
            'title' => ['required'],
            'comments' => ['required'],
        ]);

        $newhire = Newhire::with('user', 'achievements')->findOrFail($id);

        Achievement::create([
            'newhire_id' => $newhire->id,
            'title' => $this->title,
            'comments' => $this->comments
        ]);
        
    }

    public function with() {
        return [
        'newhires' => $this->newHire(),
        ];
    }

}; ?>

<div class="max-w-6xl mx-auto py-8 space-y-6">
    <h1 class="text-3xl font-bold text-gray-800 text-center">Employees with Achievements</h1>

    <!-- Employee Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        <!-- Employee Card -->
        @forelse ($newhires as $newhire)
        <div class="bg-white shadow-lg rounded-xl p-6 border border-gray-200 hover:shadow-2xl transition">
            <div class="flex items-center space-x-4 mb-4">
                <img src="https://i.pravatar.cc/50?img=1" alt="John Doe" class="w-12 h-12 rounded-full border-2 border-blue-400">
                <div>
                    <h2 class="text-xl font-semibold text-gray-700">{{ $newhire->fullName }}</h2>
                    <p class="text-sm text-gray-500">{{ $newhire->jobPosition }}</p>
                </div>
            </div>

            <!-- Achievements -->
            <div class="mb-4">
                <h3 class="text-gray-600 font-semibold mb-2">Achievements</h3>
                <div class="flex flex-wrap gap-2">
                    @php
                        $colors = ['green', 'blue', 'yellow', 'red'];
                    @endphp
                    <div class="grid grid-cols-3">
                        @forelse ($newhire->achievements as $achievement)
                            @php
                                $color = $colors[array_rand($colors)];
                            @endphp
                            <span class="bg-{{ $color }}-100 text-{{ $color }}-800 text-xs font-semibold px-3 py-1 rounded-full">
                                {{ $achievement->title }}
                            </span>
                        @empty
                            <div class="text-gray-500 text-sm italic">No achievements yet</div>
                        @endforelse
                    </div>

                </div>
            </div>

            <!-- Comments -->
            <div wire:key="employee-{{ $newhire->id }}" class="flex flex-col justify-between" x-data="{achi: false}">
                <div>
                    {{-- <h3 class="text-gray-600 font-semibold mb-1">Comments</h3> --}}
                    <p class="text-gray-700 text-sm italic"></p>
                </div>
                <button @click="achi = true" class="mt-2 bg-blue-500 text-white px-4 py-1 rounded-lg hover:bg-blue-600 transition">
                    Add Achievement
                </button>
                <form wire:submit.prevent='submit({{ $newhire->id }})'>
                    <div x-show="achi" x-cloak id="achievement-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                        <div class="bg-white rounded-xl p-6 w-96 relative">
                            <h3 class="text-lg font-semibold text-gray-700 mb-4">Add Achievement {{ $newhire->id }}</h3>
                            <input wire:model='title' id="achievement-input" type="text" placeholder="Enter achievement" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                            <x-input-error :messages="$errors->get('title')" class="mt-2" />
                            <div class="flex flex-col">
                                <label class="font-medium text-gray-700">Comments</label>
                                <textarea wire:model="comments" rows="3" class="border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-blue-500"></textarea>
                                <x-input-error :messages="$errors->get('comments')" class="mt-2" />
                            </div>
                            <div class="flex justify-end gap-2 mt-3">
                                <div @click="achi = false" class="px-4 py-2 rounded-lg bg-gray-300 hover:bg-gray-400 transition cursor-pointer">Close</div>
                                <button type="submit" class="px-4 py-2 rounded-lg bg-blue-500 text-white hover:bg-blue-600 transition">Save</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        @empty
            
        @endforelse

        
        

    </div>
</div>

