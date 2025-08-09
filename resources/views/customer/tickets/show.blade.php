<x-app-layout>
    <x-slot name="header">
        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white p-4 rounded-lg shadow-lg">
            <h2 class="text-xl font-bold">Ticket: {{ $ticket->subject }}</h2>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto p-6 space-y-6">
        <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-100">
            <p class="mb-4"><strong class="text-gray-700">Status:</strong>
                <span
                    class="inline-block ml-2 px-3 py-1 rounded-full text-sm font-medium
                    @if ($ticket->status == 'open') bg-yellow-100 text-yellow-800
                    @elseif($ticket->status == 'in progress') bg-blue-100 text-blue-800
                    @elseif($ticket->status == 'resolved') bg-green-100 text-green-800 @endif">
                    {{ ucfirst($ticket->status) }}
                </span>
            </p>
            <div class="bg-gray-50 p-4 rounded-lg border-l-4 border-blue-500">
                <p class="text-gray-800 leading-relaxed">{{ $ticket->message }}</p>
            </div>
            @if ($ticket->attachment)
                <div class="mt-4 pt-4 border-t border-gray-200">
                    <a href="{{ Storage::url($ticket->attachment) }}"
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
            @endif
        </div>

        <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
            <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 border-b">
                <h3 class="font-semibold text-gray-800">Replies</h3>
            </div>
            <div class="p-6 space-y-4">
                @forelse($ticket->replies as $reply)
                    <div
                        class="bg-gray-50 rounded-lg p-4 border-l-4 border-blue-500 hover:bg-gray-100 transition-colors duration-200">
                        <p class="text-sm font-medium text-gray-900 mb-2">{{ $reply->user->name }}
                            <span class="text-gray-500 font-normal">({{ $reply->created_at->diffForHumans() }})</span>
                        </p>
                        <p class="text-gray-800 leading-relaxed">{{ $reply->message }}</p>
                    </div>
                @empty
                    <div class="text-center py-8">
                        <p class="text-gray-500 text-sm">No replies yet.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-100">
            <form action="{{ route('tickets.reply', $ticket) }}" method="POST" class="space-y-4">
                @csrf
                <textarea name="message" rows="4"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 transition-colors duration-200"
                    placeholder="Reply here..."></textarea>
                <button type="submit"
                    class="px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-lg font-medium shadow-lg hover:from-blue-700 hover:to-blue-800 transform hover:scale-105 transition-all duration-200">
                    Send Reply
                </button>
            </form>
        </div>
    </div>
</x-app-layout>
