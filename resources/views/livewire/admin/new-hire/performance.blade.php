<?php

use App\Models\Newhire;
use Livewire\Volt\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;

new #[Layout('components.layouts.admin')]
class extends Component {

    public $selectedNewhire = null;

    public function newHire() {
        return Newhire::with(['user'])
        ->latest()
        ->paginate(5);
    }

    public function viewPerformance($id)
    {
        $app = Newhire::with(['user', 'performance'])->find($id);
        $this->selectedNewhire = $app;
    }

    public function closeModal()
    {
        $this->selectedNewhire = null;
    }

    public function with() {
        return [
        'newhires' => $this->newHire(),
        ];
    }
    
}; ?>

<div class="p-6">

  <!-- Breadcrumb Navigation -->
  <nav class="flex items-center text-gray-500 text-sm mb-6">
    <i class="bx bx-home text-slate-600 text-lg mr-1"></i>
    <a href="../admin/dashboard.php" class="hover:text-slate-600">Dashboard</a>
    <span class="mx-2">›</span>
    <i class="bx bx-book text-slate-600 text-lg mr-1"></i>
    <span class="font-semibold text-gray-700">Performance</span>
  </nav>

  <!-- Page Header -->
  <div class="flex items-center gap-3 mb-6">
    <i class="bx bx-envelope text-slate-700 text-3xl"></i>
    <h1 class="text-2xl font-bold text-gray-800">Performance</h1>
  </div>

  <!-- Main Content Card -->
  <div class="bg-white p-6 rounded-xl shadow-md border border-gray-200">
    <p class="text-gray-600 mb-4">
      This section show list of new hire
    </p>

    <!-- Add New Offer Button -->
    

    <!-- Sample Offers Table -->
    <div class="overflow-x-auto">
      <table class="min-w-full table-auto border border-gray-200 rounded-lg">
        <thead class="bg-slate-100 text-gray-700">
          <tr>
            <th class="px-4 py-2 border-b">Name</th>
            <th class="px-4 py-2 border-b">Position</th>
            <th class="px-4 py-2 border-b">Hired Date</th>
            <th class="px-4 py-2 border-b">status</th>
            <th class="px-4 py-2 border-b">Actions</th>
          </tr>
        </thead>
        <tbody class="text-gray-600 text-center">
        @forelse ($newhires as $newhire)
          <tr class="hover:bg-gray-50">
            <td class="px-4 py-2 border-b">{{ $newhire->user->name }}</td>
            <td class="px-4 py-2 border-b">{{ $newhire->jobPosition }}</td>
            <td class="px-4 py-2 border-b">{{ $newhire->created_at->format('F j, Y') }}</td>
            <td class="px-4 py-2 border-b  font-semibold">{{ $newhire->status }}</td>
            <td class="px-4 py-2 border-b">
              @if ($newhire->performance)
                <button 
                    wire:click='viewPerformance({{ $newhire->id }})' 
                    class="px-2 py-1 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
                    View Evaluation
                </button>
            @else
                <span class="text-gray-400 italic text-sm">No Evaluation Yet</span>
            @endif
            </td>
          </tr>
        @empty
                
        @endforelse
        </tbody>
      </table>
    </div>


    @if ($selectedNewhire)
    <div class="fixed inset-0 flex items-center justify-center bg-black/40 z-50">
        <div class="bg-white shadow-md rounded-lg p-6 border border-gray-200 hover:shadow-lg transition relative min-w-[350px] md:min-w-[450px]">
            <button wire:click='closeModal' class="absolute top-0 right-3">&times;</button>
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-semibold text-gray-700">{{ $selectedNewhire->fullName }}</h2>
                <span class="text-sm text-gray-500">{{ $selectedNewhire->created_at->format('F j, Y') }}</span>
            </div>

            <!-- Job Performance -->
            <div class="mb-3">
                <h3 class="text-gray-600 font-semibold mb-2">Job Performance</h3>
                <ul class="space-y-1 text-sm text-gray-700">
                    <li class="flex justify-between"><span>Quality of Work</span><span class="font-medium">{{ $selectedNewhire->performance->work_quality }}</span></li>
                    <li class="flex justify-between"><span>Productivity</span><span class="font-medium">{{ $selectedNewhire->performance->productivity }}</span></li>
                    <li class="flex justify-between"><span>Technical Skills</span><span class="font-medium">{{ $selectedNewhire->performance->technical_skill }}</span></li>
                    <li class="flex justify-between"><span>Initiative</span><span class="font-medium">{{ $selectedNewhire->performance->initiative }}</span></li>
                    <li class="flex justify-between"><span>Problem Solving</span><span class="font-medium">{{ $selectedNewhire->performance->problem_solving }}</span></li>
                </ul>
            </div>

            <!-- Work Behavior & Attitude -->
            <div class="mb-3">
                <h3 class="text-gray-600 font-semibold mb-2">Work Behavior & Attitude</h3>
                <ul class="space-y-1 text-sm text-gray-700">
                    {{-- <li class="flex justify-between"><span>Punctuality</span><span class="font-medium">5</span></li> --}}
                    <li class="flex justify-between"><span>Dependability</span><span class="font-medium">{{ $selectedNewhire->performance->dependability }}</span></li>
                    <li class="flex justify-between"><span>Willingness to Learn</span><span class="font-medium">{{ $selectedNewhire->performance->willingness }}</span></li>
                    <li class="flex justify-between"><span>Teamwork</span><span class="font-medium">{{ $selectedNewhire->performance->teamwork }}</span></li>
                    <li class="flex justify-between"><span>Adaptability</span><span class="font-medium">{{ $selectedNewhire->performance->adaptability }}</span></li>
                </ul>
            </div>

            <!-- Communication Skills -->
            <div class="mb-3">
                <h3 class="text-gray-600 font-semibold mb-2">Communication Skills</h3>
                <ul class="space-y-1 text-sm text-gray-700">
                    <li class="flex justify-between"><span>Clarity</span><span class="font-medium">{{ $selectedNewhire->performance->clarity }}</span></li>
                    <li class="flex justify-between"><span>Listening Skills</span><span class="font-medium">{{ $selectedNewhire->performance->listening }}</span></li>
                    <li class="flex justify-between"><span>Responsiveness</span><span class="font-medium">{{ $selectedNewhire->performance->responsiveness }}</span></li>
                </ul>
            </div>

            <!-- Comments -->
            <div class="mt-3">
                <h3 class="text-gray-600 font-semibold mb-1">Comments</h3>
                <p class="text-gray-700 text-sm italic">
                    {{ $selectedNewhire->performance->description }}
                </p>
            </div>
        </div>
    </div>
    @endif
    

  </div>
</div>
