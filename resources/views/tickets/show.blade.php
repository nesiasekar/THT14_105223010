<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Laporan: #{{ $ticket->id }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <div>
                        <img src="{{ asset('storage/' . $ticket->image_path) }}" class="rounded-lg shadow-md w-full">
                    </div>
                    <div>
                        <h3 class="text-2xl font-bold mb-2">{{ $ticket->title }}</h3>
                        <p class="text-gray-600 mb-4">{{ $ticket->description }}</p>
                        <hr class="mb-4">
                        <p><strong>Lokasi:</strong> {{ $ticket->location }}</p>
                        <p><strong>Kategori:</strong> {{ $ticket->category->name }}</p>
                        <p><strong>Pelapor:</strong> {{ $ticket->user->name }}</p>
                        <p class="mt-4">
                            <strong>Status:</strong> 
                            <span class="px-2 py-1 rounded text-white text-sm uppercase {{ $ticket->status == 'pending' ? 'bg-red-500' : ($ticket->status == 'in_progress' ? 'bg-yellow-500' : 'bg-green-500') }}">
                                {{ $ticket->status }}
                            </span>
                        </p>
                    </div>
                </div>

                @if(Auth::user()->is_admin)
                <div class="bg-blue-50 p-4 rounded-lg mb-8 border border-blue-200">
                    <h4 class="font-bold text-blue-800 mb-2 italic underline">Panel Admin: Update Status</h4>
                    <form action="{{ route('tickets.status.update', $ticket) }}" method="POST" class="flex items-center gap-4">
                        @csrf
                        @method('PATCH')
                        <select name="status" class="rounded-md border-gray-300 shadow-sm">
                            <option value="pending" {{ $ticket->status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="in_progress" {{ $ticket->status == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="resolved" {{ $ticket->status == 'resolved' ? 'selected' : '' }}>Resolved</option>
                        </select>
                        <x-primary-button>Update Status</x-primary-button>
                    </form>
                </div>
                @endif

                <div class="mt-10">
                    <h4 class="text-lg font-bold mb-4 border-b pb-2">Diskusi / Komentar</h4>
                    
                    @foreach($ticket->comments as $comment)
                    <div class="mb-4 p-4 rounded-lg {{ $comment->user->is_admin ? 'bg-yellow-50 border-l-4 border-yellow-400' : 'bg-gray-50 border-l-4 border-gray-400' }}">
                        <p class="text-sm font-bold text-gray-700">{{ $comment->user->name }} 
                            <span class="text-xs font-normal text-gray-500">({{ $comment->created_at->diffForHumans() }})</span>
                        </p>
                        <p class="text-gray-800 mt-1">{{ $comment->message }}</p>
                    </div>
                    @endforeach

                    <form action="{{ route('comments.store', $ticket) }}" method="POST" class="mt-6">
                        @csrf
                        <textarea name="message" rows="3" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500" placeholder="Tulis tanggapan atau instruksi..."></textarea>
                        <div class="mt-2">
                            <x-primary-button>Kirim Komentar</x-primary-button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>