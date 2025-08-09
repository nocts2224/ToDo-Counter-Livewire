<?php

namespace App\Livewire;

use Livewire\Component;

class ToDo extends Component
{
    public $todo = '';
    public $todos = [];


    public function addTodo()
    {
        $this->validate([
            'todo' => 'required|min:3',
        ], [
            'todo.required' => 'Please enter a to-do item.',
            'todo.min' => 'The to-do must be at least 3 characters.',
        ]);


        if (collect($this->todos)->pluck('text')->contains($this->todo)) {
            return;
        }

        $this->todos[] = [
            'text' => $this->todo,
            'completed' => false,
        ];

        $this->todo = '';
    }


    public function finishTodo($index)
    {
        if (isset($this->todos[$index])) {
            $this->todos[$index]['completed'] = true;
        }
    }


    public function deleteTodo($index)
    {
        if (isset($this->todos[$index])) {
            unset($this->todos[$index]);
            $this->todos = array_values($this->todos);
        }
    }

    public function render()
    {
        return view('livewire.to-do');
    }
}
