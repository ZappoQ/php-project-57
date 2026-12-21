@if (session()->has('flash_notification'))
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
        @foreach (session('flash_notification') as $message)
            @php
                $level = is_array($message) ? ($message['level'] ?? 'info') : ($message->level ?? 'info');
                $text = is_array($message) ? ($message['message'] ?? '') : ($message->message ?? '');
                $classes = match ($level) {
                    'success' => 'bg-green-50 border-green-300 text-green-800',
                    'error', 'danger' => 'bg-red-50 border-red-300 text-red-800',
                    'warning' => 'bg-yellow-50 border-yellow-300 text-yellow-800',
                    default => 'bg-blue-50 border-blue-300 text-blue-800',
                };
            @endphp
            <div role="alert" class="px-4 py-3 rounded border text-sm {{ $classes }}">
                {!! $text !!}
            </div>
        @endforeach
    </div>
    @php
        session()->forget('flash_notification');
    @endphp
@endif
