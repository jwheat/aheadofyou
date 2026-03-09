@extends('layouts.app')
@section('content')
<div class="max-w-2xl">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Edit Leaderboard</h1>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8">
        <form method="POST" action="{{ route('leaderboards.update', $leaderboard) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Name</label>
                <input type="text" name="name" id="name" value="{{ old('name', $leaderboard->name) }}" required
                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 px-3 py-2 border">
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                <textarea name="description" id="description" rows="3"
                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 px-3 py-2 border">{{ old('description', $leaderboard->description) }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="sort_direction" class="block text-sm font-medium text-gray-700 mb-1">Sort Order</label>
                    <select name="sort_direction" id="sort_direction"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 px-3 py-2 border">
                        <option value="desc" {{ old('sort_direction', $leaderboard->sort_direction) === 'desc' ? 'selected' : '' }}>Highest first</option>
                        <option value="asc" {{ old('sort_direction', $leaderboard->sort_direction) === 'asc' ? 'selected' : '' }}>Lowest first</option>
                    </select>
                </div>

                <div>
                    <label for="unit" class="block text-sm font-medium text-gray-700 mb-1">Unit</label>
                    <input type="text" name="unit" id="unit" value="{{ old('unit', $leaderboard->unit) }}"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 px-3 py-2 border">
                </div>
            </div>

            <div class="flex items-center">
                <input type="hidden" name="is_public" value="0">
                <input type="checkbox" name="is_public" id="is_public" value="1" {{ old('is_public', $leaderboard->is_public) ? 'checked' : '' }}
                    class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                <label for="is_public" class="ml-2 text-sm text-gray-700">Publicly visible</label>
            </div>

            <div class="flex items-center space-x-3 pt-2">
                <button type="submit"
                    class="bg-primary text-white px-6 py-2 rounded-lg text-sm font-medium hover:opacity-90 transition-opacity">
                    Update Leaderboard
                </button>
                <a href="{{ route('leaderboards.show', $leaderboard) }}" class="text-gray-500 hover:text-gray-700 text-sm">Cancel</a>
            </div>
        </form>

        <div class="mt-8 pt-6 border-t border-gray-200">
            <form method="POST" action="{{ route('leaderboards.destroy', $leaderboard) }}"
                  onsubmit="return confirm('Are you sure you want to delete this leaderboard? All entries will be permanently removed.')">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-red-600 hover:text-red-800 text-sm font-medium">Delete this leaderboard</button>
            </form>
        </div>
    </div>
</div>
@endsection
