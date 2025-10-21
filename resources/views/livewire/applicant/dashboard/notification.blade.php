<?php

use Livewire\Volt\Component;

new class extends Component {

    public $paginate = 3;

    public function more() {
        $this->paginate += 3;
    }

    public function with() {
        return [
            'notifs' => Auth::user()->notifications()->latest()->paginate($this->paginate),
        ];
    }
    
}; ?>

<div>
    <ul>
        @forelse ($notifs as $notif)
        <li class="px-3 py-2 hover:bg-gray-100 cursor-pointer text-sm">{{ $notif->description }}</li>
        @empty
            <div class="py-2 text-center">No Notification.</div>
        @endforelse
    </ul>
    <button wire:click='more' class="w-full text-center p-2 border-t text-sm text-gray-500 cursor-pointer hover:bg-gray-100">More</button>
</div>
