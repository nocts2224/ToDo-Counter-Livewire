<div class="flex items-center justify-center space-x-4">
    <button class="p-2 bg-gray-400 hover:bg-gray-500" wire:click="decrement">-</button>
    <p class="font-bold">{{ $count }}</p>
    <button class="p-2 bg-gray-400 hover:bg-gray-500" wire:click="increment">+</button>
</div>
