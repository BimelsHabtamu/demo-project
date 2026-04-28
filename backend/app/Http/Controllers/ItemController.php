<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $query = Item::with(['category', 'user']);

        // Search
        if ($request->search) {
            $query->search($request->search);
        }

        // Filter by status
        if ($request->status) {
            $query->status($request->status);
        }

        // Filter by category
        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        // Sort
        $sortBy = $request->sort_by ?? 'created_at';
        $sortOrder = $request->sort_order ?? 'desc';
        $query->orderBy($sortBy, $sortOrder);

        // Paginate
        $perPage = $request->per_page ?? 15;
        return $query->paginate($perPage);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
            'value' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'category_id' => 'nullable|exists:categories,id',
        ]);

        $validated['user_id'] = $request->user()->id;

        $item = Item::create($validated);

        // Log activity
        ActivityLog::create([
            'user_id' => $request->user()->id,
            'action' => 'created',
            'model' => 'Item',
            'model_id' => $item->id,
            'new_values' => $item->toArray(),
            'ip_address' => $request->ip(),
        ]);

        return response()->json($item->load(['category', 'user']), 201);
    }

    public function show(Item $item)
    {
        return response()->json($item->load(['category', 'user', 'transactions']));
    }

    public function update(Request $request, Item $item)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'sometimes|required|in:active,inactive',
            'value' => 'sometimes|required|numeric|min:0',
            'quantity' => 'sometimes|required|integer|min:0',
            'category_id' => 'nullable|exists:categories,id',
        ]);

        $oldValues = $item->toArray();
        $item->update($validated);

        // Log activity
        ActivityLog::create([
            'user_id' => $request->user()->id,
            'action' => 'updated',
            'model' => 'Item',
            'model_id' => $item->id,
            'old_values' => $oldValues,
            'new_values' => $item->getChanges(),
            'ip_address' => $request->ip(),
        ]);

        return response()->json($item->load(['category', 'user']));
    }

    public function destroy(Request $request, Item $item)
    {
        // Log activity
        ActivityLog::create([
            'user_id' => $request->user()->id,
            'action' => 'deleted',
            'model' => 'Item',
            'model_id' => $item->id,
            'old_values' => $item->toArray(),
            'ip_address' => $request->ip(),
        ]);

        $item->delete();

        return response()->json(null, 204);
    }
}
