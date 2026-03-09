@extends('layouts.app')
@section('content')
<div class="max-w-2xl">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Company Settings</h1>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8">
        <form method="POST" action="{{ route('settings.update') }}" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Company Name</label>
                <input type="text" name="name" id="name" value="{{ old('name', $company->name) }}" required
                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 px-3 py-2 border">
            </div>

            <div>
                <h3 class="text-sm font-semibold text-gray-700 mb-3">Theme Colors</h3>
                <p class="text-xs text-gray-500 mb-4">Customize the colors used across your leaderboards and public pages.</p>

                <div class="grid grid-cols-3 gap-4">
                    <div>
                        <label for="primary_color" class="block text-xs font-medium text-gray-600 mb-1">Primary</label>
                        <div class="flex items-center space-x-2">
                            <input type="color" name="primary_color" id="primary_color"
                                value="{{ old('primary_color', $company->primary_color) }}"
                                class="h-10 w-14 rounded border border-gray-300 cursor-pointer">
                            <input type="text" id="primary_color_hex" value="{{ old('primary_color', $company->primary_color) }}"
                                class="flex-1 rounded-lg border-gray-300 shadow-sm px-2 py-1 border text-xs font-mono" readonly>
                        </div>
                    </div>

                    <div>
                        <label for="secondary_color" class="block text-xs font-medium text-gray-600 mb-1">Secondary</label>
                        <div class="flex items-center space-x-2">
                            <input type="color" name="secondary_color" id="secondary_color"
                                value="{{ old('secondary_color', $company->secondary_color) }}"
                                class="h-10 w-14 rounded border border-gray-300 cursor-pointer">
                            <input type="text" id="secondary_color_hex" value="{{ old('secondary_color', $company->secondary_color) }}"
                                class="flex-1 rounded-lg border-gray-300 shadow-sm px-2 py-1 border text-xs font-mono" readonly>
                        </div>
                    </div>

                    <div>
                        <label for="accent_color" class="block text-xs font-medium text-gray-600 mb-1">Accent</label>
                        <div class="flex items-center space-x-2">
                            <input type="color" name="accent_color" id="accent_color"
                                value="{{ old('accent_color', $company->accent_color) }}"
                                class="h-10 w-14 rounded border border-gray-300 cursor-pointer">
                            <input type="text" id="accent_color_hex" value="{{ old('accent_color', $company->accent_color) }}"
                                class="flex-1 rounded-lg border-gray-300 shadow-sm px-2 py-1 border text-xs font-mono" readonly>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Live Preview -->
            <div>
                <h3 class="text-sm font-semibold text-gray-700 mb-3">Preview</h3>
                <div id="theme-preview" class="rounded-lg border border-gray-200 overflow-hidden">
                    <div class="bg-primary p-4">
                        <span class="text-white font-bold">Navigation Bar</span>
                    </div>
                    <div class="p-4 space-y-2">
                        <div class="flex space-x-2">
                            <span class="bg-primary text-white px-3 py-1 rounded text-sm">Primary Button</span>
                            <span class="bg-secondary text-white px-3 py-1 rounded text-sm">Secondary Button</span>
                            <span class="bg-accent text-white px-3 py-1 rounded text-sm">Accent Badge</span>
                        </div>
                    </div>
                </div>
            </div>

            <button type="submit"
                class="bg-primary text-white px-6 py-2 rounded-lg text-sm font-medium hover:opacity-90 transition-opacity">
                Save Settings
            </button>
        </form>
    </div>
</div>

<script>
    document.querySelectorAll('input[type="color"]').forEach(input => {
        const hexInput = document.getElementById(input.id + '_hex');
        input.addEventListener('input', (e) => {
            hexInput.value = e.target.value;
            document.documentElement.style.setProperty('--color-' + input.id.replace('_color', ''), e.target.value);
        });
    });
</script>
@endsection
