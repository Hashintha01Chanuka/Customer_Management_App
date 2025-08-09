<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">My Projects</h2>
    </x-slot>

    <div class="p-4 space-y-4">
        @foreach($projects as $project)
            <div class="bg-white shadow rounded p-4">
                <h3 class="font-semibold">{{ $project->title }}</h3>
                <p class="text-gray-600">{{ $project->description }}</p>

                <div class="mt-2">
                    <p><strong>Status:</strong> {{ ucfirst($project->status) }}</p>
                    <p><strong>Assigned:</strong> {{ $project->assigned_date->format('d M Y') }} |
                       <strong>Deadline:</strong> {{ $project->deadline->format('d M Y') }}</p>
                </div>

                <div class="mt-3">
                    <div class="w-full bg-gray-200 rounded h-3">
                        <div class="bg-green-500 h-3 rounded" style="width: {{ $project->progress }}%"></div>
                    </div>
                    <p class="text-sm text-gray-500 mt-1">{{ $project->progress }}% complete</p>
                </div>
            </div>
        @endforeach
    </div>
</x-app-layout>
