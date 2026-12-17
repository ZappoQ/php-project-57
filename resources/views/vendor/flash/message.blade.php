@if (session()->has('flash_notification.message'))
    <div class="max-w-7xl mx-auto mt-4 px-4 sm:px-6 lg:px-8">
        @foreach (session('flash_notification') as $message)
            <div class="p-4 rounded-lg mb-2
                @if($message->level === 'success') bg-green-100 text-green-800 border border-green-300
                @elseif($message->level === 'error') bg-red-100 text-red-800 border border-red-300
                @else bg-yellow-100 text-yellow-800 border border-yellow-300
                @endif">
                {!! $message->message !!}
            </div>
        @endforeach
    </div>
@endif
