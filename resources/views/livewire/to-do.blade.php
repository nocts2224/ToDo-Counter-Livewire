<div>
    <form wire:submit.prevent="addTodo" class="todo-form mb-4">
        <input
            type="text"
            wire:model.defer="todo"
            placeholder="Enter new to-do"
            aria-label="New to-do"
            class="p-2 w-3/5 border border-gray-300 rounded"
        >
        <button type="submit" class="ml-2 p-2 px-4 bg-blue-500 text-white rounded hover:bg-blue-600">
            Add
        </button>
        @error('todo')
            <div class="text-red-500 mt-1 text-sm">{{ $message }}</div>
        @enderror
    </form>

    {{--todo thisss--}}
    @if(count($todos))
        <ul class="list-none p-0">
            @foreach ($todos as $index => $item)
                @if (is_array($item) && isset($item['text']))
                    <li class="mb-2 flex items-center justify-between">
                        <span class="{{ $item['completed'] ? 'line-through text-gray-500' : '' }}">
                            {{ $item['text'] }}
                            @if ($item['completed']) ✅ @endif
                        </span>

                        <div class="flex space-x-2">
                            @unless($item['completed'])
                                <button
                                    wire:click="finishTodo({{ $index }})"
                                    class="text-green-600 hover:underline"
                                >
                                    Finish
                                </button>
                            @endunless

                            <button
                                wire:click="deleteTodo({{ $index }})"
                                class="text-red-600 hover:underline"
                            >
                                Delete
                            </button>
                        </div>
                    </li>
                @endif
            @endforeach
        </ul>
    @else
        <p class="text-gray-500">No To-Do's yet.</p>
    @endif
</div>
