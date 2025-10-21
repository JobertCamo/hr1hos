<?php

use Livewire\Volt\Component;

new class extends Component {

    public function with() {
        $totalInterview = Auth::user()->applications()->where('status','interview')->count();
        $pending = Auth::user()->applications()->where('status','pending')->count();
        
        return [
            'interview' => $totalInterview,
            'pendings' => $pending,
        ];
    }
    
}; ?>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
    <div class="bg-white rounded-xl shadow p-4">
    <h3 class="text-lg font-semibold text-gray-700">Applications Submitted</h3>
    <p class="text-3xl font-bold text-indigo-600 mt-2">{{ Auth::user()->applications()->count() }}</p>
    </div>

    <div class="bg-white rounded-xl shadow p-4">
    <h3 class="text-lg font-semibold text-gray-700">Interviews Scheduled</h3>
    <p class="text-3xl font-bold text-green-600 mt-2">{{ $interview }}</p>
    </div>

    <div class="bg-white rounded-xl shadow p-4">
    <h3 class="text-lg font-semibold text-gray-700">Pending Results</h3>
    <p class="text-3xl font-bold text-yellow-600 mt-2">{{ $pendings }}</p>
    </div>
</div>
