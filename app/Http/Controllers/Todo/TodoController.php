<?php

namespace App\Http\Controllers\Todo;

use Illuminate\Foundation\Http\FormRequest;
use App\Http\Requests\TodoRequest;
use App\Models\Todo;

class TodoController
{
    public function __invoke()
    {
        return response()->json(
            Todo::query()
                ->latest()
                ->get()
        );
    }

    public function store(TodoRequest $request)
    {
        $todo = Todo::query()
            ->create($request->validated());

        return response()->json($todo, 201);
    }

    public function destroy(Todo $todo)
    {
        $todo->delete();

        return response()->json(null, 204);
    }

    public function update(FormRequest $request, Todo $todo)
    {
        $validated = $request->validate([
            'completed' => 'boolean|required',
        ]);
        $todo->update($validated);

        return response()->json(null, 204);
    }

    public function destroyAllCompleted()
    {
        Todo::query()
            ->where('completed', 1)
            ->delete();

        return response()->json(null, 204);
    }
}
