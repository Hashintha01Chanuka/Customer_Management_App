<x-app-layout>
    <x-slot name="header">
        <div class="bg-gradient-to-r from-blue-600 to-purple-600 text-white p-6 rounded-lg shadow-lg">
            <h2 class="text-2xl font-bold">Ticket: {{ $ticket->subject }}</h2>
            <p class="text-blue-100 mt-1">Ticket Management System</p>
        </div>
    </x-slot>

    <div class="max-w-6xl mx-auto p-6 space-y-6">
        <!-- Ticket Information Card -->
        <div
            class="bg-white p-6 rounded-xl shadow-lg border border-gray-100 hover:shadow-xl transition-shadow duration-300">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                <div class="bg-gray-50 p-3 rounded-lg">
                    <label class="text-sm font-semibold text-gray-600 uppercase tracking-wide">User</label>
                    <p class="text-lg font-medium text-gray-900">{{ $ticket->user->name }}</p>
                </div>
                <div class="bg-gray-50 p-3 rounded-lg">
                    <label class="text-sm font-semibold text-gray-600 uppercase tracking-wide">Status</label>
                    <span
                        class="inline-block mt-1 px-3 py-1 rounded-full text-sm font-medium
                        @if ($ticket->status == 'Open') bg-yellow-100 text-yellow-800
                        @elseif($ticket->status == 'In Progress') bg-blue-100 text-blue-800
                        @elseif($ticket->status == 'Resolved') bg-green-100 text-green-800 @endif">
                        {{ $ticket->status }}
                    </span>
                </div>
                <div class="bg-gray-50 p-3 rounded-lg">
                    <label class="text-sm font-semibold text-gray-600 uppercase tracking-wide">Created</label>
                    <p class="text-lg font-medium text-gray-900">{{ $ticket->created_at->format('M d, Y') }}</p>
                </div>
            </div>

            <div class="border-t pt-4">
                <label class="text-sm font-semibold text-gray-600 uppercase tracking-wide">Message</label>
                <p class="mt-2 text-gray-800 leading-relaxed bg-gray-50 p-4 rounded-lg">{{ $ticket->message }}</p>
            </div>

            @if ($ticket->file_path)
                <div class="mt-4 pt-4 border-t">
                    <label class="text-sm font-semibold text-gray-600 uppercase tracking-wide">Attachment</label>
                    <div class="mt-2">
                        <a href="{{ Storage::url($ticket->file_path) }}"
                            class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200 shadow-md hover:shadow-lg"
                            target="_blank">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13">
                                </path>
                            </svg>
                            View Attachment
                        </a>
                    </div>
                </div>
            @endif
        </div>

        <!-- Replies Section -->
        <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
            <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 border-b">
                <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z">
                        </path>
                    </svg>
                    Replies ({{ $ticket->replies->count() }})
                </h3>
            </div>

            <div class="p-6 space-y-4 max-h-96 overflow-y-auto">
                @forelse($ticket->replies as $reply)
                    <div
                        class="bg-gray-50 rounded-lg p-4 border-l-4
                        @if($reply->user->email === 'admin@vampior.com') border-red-500 @else border-blue-500 @endif
                        hover:bg-gray-100 transition-colors duration-200">
                        <div class="flex items-center justify-between mb-2">
                            <div class="flex items-center gap-2">
                                <span class="font-medium text-gray-900">{{ $reply->user->name }}</span>
                                @if($reply->user->email === 'admin@vampior.com')
                                    <span class="px-2 py-1 bg-red-100 text-red-800 text-xs rounded-full font-medium">Admin</span>
                                @endif
                            </div>
                            <span class="text-sm text-gray-500">{{ $reply->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-gray-800 leading-relaxed">{{ $reply->message }}</p>
                    </div>
                @empty
                    <div class="text-center py-8 text-gray-500">
                        <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z">
                            </path>
                        </svg>
                        <p class="text-lg">No replies yet</p>
                        <p class="text-sm">Be the first to respond to this ticket</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Reply & Update Status Form (Combined) -->
        <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-100">
            <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"></path>
                </svg>
                Reply & Update Status
            </h3>

            <form action="{{ route('admin.tickets.reply', $ticket) }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Reply Message</label>
                    <textarea name="message" rows="4"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 transition-colors duration-200"
                        placeholder="Type your reply here..." required></textarea>
                </div>

                <div class="flex flex-col sm:flex-row gap-4 items-end">
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Update Status</label>
                        <select name="status"
                            class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 transition-colors duration-200">
                            <option value="Open" {{ $ticket->status == 'Open' ? 'selected' : '' }}>Open</option>
                            <option value="In Progress" {{ $ticket->status == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="Resolved" {{ $ticket->status == 'Resolved' ? 'selected' : '' }}>Resolved</option>
                        </select>
                    </div>

                    <button type="submit"
                        class="px-6 py-3 bg-gradient-to-r from-green-600 to-green-700 text-white rounded-lg font-medium shadow-lg hover:from-green-700 hover:to-green-800 transform hover:scale-105 transition-all duration-200 flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                        </svg>
                        Reply & Update
                    </button>
                </div>
            </form>
        </div>

        <!-- Back Button -->
        <div class="flex justify-center">
            <a href="{{ route('admin.tickets.index') }}"
                class="inline-flex items-center px-6 py-3 bg-gray-600 text-white rounded-lg font-medium shadow-lg hover:bg-gray-700 transition-colors duration-200">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back to All Tickets
            </a>
        </div>
    </div>
</x-app-layout>
