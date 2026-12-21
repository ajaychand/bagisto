<x-shop::layouts>
    <x-slot:title>
        {{ $quoteRequest->title }}
    </x-slot>

    @push('styles')
        <style>
            .qr-wrap{width:min(720px,calc(100% - 32px));margin:32px auto;font-family:Inter,ui-sans-serif,system-ui,Arial,sans-serif;color:#17251e}
            .qr-card{background:#fff;border:1px solid #e8eee9;border-radius:20px;padding:26px;box-shadow:0 18px 48px rgba(24,67,47,.10)}
            .qr-card h1{font-size:24px;letter-spacing:-.6px;margin:0 0 8px}
            .qr-badge{display:inline-block;background:#eaf5e8;color:#1b6849;border-radius:100px;padding:5px 10px;font-size:11px;font-weight:700}
            .qr-success{background:#eaf7ed;color:#1b6849;border-radius:12px;padding:12px 14px;font-size:13px;margin-bottom:16px}
            .qr-meta{font-size:12px;color:#68776f;margin:10px 0 18px}
            .qr-body{font-size:14px;line-height:1.6;white-space:pre-line;margin-bottom:18px}
            .qr-files a{display:block;font-size:13px;color:#145b43;margin-bottom:6px}
            .qr-files h2{font-size:14px;margin:18px 0 8px}
        </style>
    @endpush

    <div class="qr-wrap">
        @if (session('success'))
            <div class="qr-success">{{ session('success') }}</div>
        @endif

        <div class="qr-card">
            <span class="qr-badge">{{ trans('requirement::app.requests.status.'.str_replace('_', '-', $quoteRequest->status)) }}</span>
            <h1>{{ $quoteRequest->title }}</h1>
            <div class="qr-meta">
                {{ trans('requirement::app.requests.created-at') }}: {{ $quoteRequest->created_at->format('d M Y') }}
                · {{ $quoteRequest->locality }}
                @if ($quoteRequest->needed_by) · {{ $quoteRequest->needed_by->format('d M Y') }} @endif
            </div>

            @if ($quoteRequest->quantity)
                <p><strong>{{ trans('requirement::app.requests.fields.quantity') }}:</strong> {{ $quoteRequest->quantity }}</p>
            @endif

            @if ($quoteRequest->description)
                <div class="qr-body">{{ $quoteRequest->description }}</div>
            @endif

            <div class="qr-files">
                <h2>{{ trans('requirement::app.requests.attachments') }}</h2>
                @forelse ($quoteRequest->attachments as $attachment)
                    <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($attachment->path) }}" target="_blank" rel="noopener">{{ $attachment->original_name }}</a>
                @empty
                    <p>{{ trans('requirement::app.requests.no-attachments') }}</p>
                @endforelse
            </div>
        </div>
    </div>
</x-shop::layouts>
