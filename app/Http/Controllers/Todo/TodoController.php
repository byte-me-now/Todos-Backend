<?php

namespace App\Http\Controllers\Todo;

use App\Models\Todo;
use Illuminate\Http\Request;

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

    public function store(Request $request)
    {
        // soon...
    }
}
