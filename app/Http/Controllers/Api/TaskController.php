<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TaskController extends Controller
{
    // Create Task
    public function store(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'title' => 'required|string|max:255',
                'description' => 'nullable|string|max:1000',
            ],
            [
                // Custom validation messages
                'title.required' => 'Task title is required',
                'title.string' => 'Task title must be a valid string',
                'title.max' => 'Task title cannot exceed 255 characters',

                'description.string' => 'Description must be a valid string',
                'description.max' => 'Description cannot exceed 1000 characters',
            ]
        );

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $task = Task::create([
            'title' => $request->title,
            'description' => $request->description,
            'user_id' => auth()->id(),
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Task created successfully',
            'data' => [
                'id' => $task->id,
                'title' => $task->title,
                'description' => $task->description,
                'created_at' => $task->created_at,
            ],
        ], 201);
    }

    // task list
    public function index()
    {
        $tasks = Task::where('user_id', auth()->id())
                    ->latest()
                    ->get();

        if ($tasks->isEmpty()) {
            return response()->json([
                'status' => false,
                'message' => 'No tasks found',
                'data' => []
            ], 200);
        }

        return response()->json([
            'status' => true,
            'message' => 'Task list fetched successfully',
            'data' => $tasks
        ], 200);
    }

    // task details
    public function show($id)
    {
        // Validate ID
        if (!is_numeric($id)) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid task id',
                'data' => []
            ], 400);
        }

        $task = Task::where('id', $id)
                    ->where('user_id', auth()->id())
                    ->first();

        // Task not found OR not belongs to auth user
        if (! $task) {
            return response()->json([
                'status' => false,
                'message' => 'Task not found or you are not authorized to view this task',
                'data' => []
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Task fetched successfully',
            'data' => $task
        ], 200);
    }

    // update task
    public function update(Request $request)
    {   
        $id = $request->id;
        // Validate ID
        if (!is_numeric($id)) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid task id',
                'data' => []
            ], 400);
        }

        // Validate request data
        $validator = Validator::make(
            $request->all(),
            [
                'title' => 'required|string|max:255',
                'description' => 'nullable|string|max:1000',
            ],
            [
                'title.required' => 'Task title is required',
                'title.string' => 'Task title must be a valid string',
                'title.max' => 'Task title cannot exceed 255 characters',

                'description.string' => 'Description must be a valid string',
                'description.max' => 'Description cannot exceed 1000 characters',
            ]
        );

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        // Check task belongs to authenticated user
        $task = Task::where('id', $id)
                    ->where('user_id', auth()->id())
                    ->first();

        if (! $task) {
            return response()->json([
                'status' => false,
                'message' => 'Task not found or you are not authorized to update this task',
                'data' => []
            ], 404);
        }

        // Update task
        $task->update([
            'title' => $request->title,
            'description' => $request->description,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Task updated successfully',
            'data' => $task
        ], 200);
    }


    public function destroy($id)
    {
        // Validate ID
        if (!is_numeric($id)) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid task id',
                'data' => []
            ], 400);
        }

        // Check task belongs to authenticated user
        $task = Task::where('id', $id)
                    ->where('user_id', auth()->id())
                    ->first();

        if (! $task) {
            return response()->json([
                'status' => false,
                'message' => 'Task not found or you are not authorized to delete this task',
                'data' => []
            ], 404);
        }

        // Delete task
        $task->delete();

        return response()->json([
            'status' => true,
            'message' => 'Task deleted successfully',
            'data' => []
        ], 200);
    }


}
