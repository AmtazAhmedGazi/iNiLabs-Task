<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    public function index() {
        return Todo::orderBy('id', 'desc')->get();
    }

    public function store(Request $request) {
        $request->validate([
            'task_name' => 'required|string|max:255',
            'task_description' => 'nullable|string',
            'status' => 'required|in:completed,not completed',
        ]);

        return Todo::create($request->only(['task_name', 'task_description', 'status']));
    }

    public function show($id) {
        return Todo::findOrFail($id);
    }

    public function update(Request $request, $id) {
        $todo = Todo::findOrFail($id);
        $todo->update($request->only(['task_name', 'task_description', 'status']));
        return $todo;
    }

    public function destroy($id) {
        return Todo::destroy($id);
    }
}
