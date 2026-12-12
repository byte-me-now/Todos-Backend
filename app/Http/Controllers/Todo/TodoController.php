<?php

namespace App\Http\Controllers\Todo;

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
}
