<x-shop::layouts>
    <x-slot:title>
        {{ trans('requirement::app.requests.index-title') }}
    </x-slot>

    @push('styles')
        <style>
            .qr-wrap{width:min(720px,calc(100% - 32px));margin:32px auto;font-family:Inter,ui-sans-serif,system-ui,Arial,sans-serif;color:#17251e}
            .qr-card{background:#fff;border:1px solid #e8eee9;border-radius:20px;padding:22px;box-shadow:0 18px 48px rgba(24,67,47,.10)}
            .qr-head{display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:14px}
            .qr-head h1{font-size:22px;letter-spacing:-.5px;margin:0}
            .qr-new{background:#145b43;color:#fff;border-radius:11px;padding:11px 14px;font-size:12px;font-weight:800;text-decoration:none}
            .qr-row{display:flex;justify-content:space-between;align-items:center;gap:12px;border-top:1px solid #e8eee9;padding:14px 0}
            .qr-row strong{font-size:14px}
            .qr-row small{display:block;font-size:11px;color:#68776f;margin-top:4px}
            .qr-row a{color:#145b43;font-size:12px;font-weight:800;text-decoration:none}
            .qr-badge{background:#eaf5e8;color:#1b6849;border-radius:100px;padding:4px 9px;font-size:10px;font-weight:700;white-space:nowrap}
        </style>
    @endpush

    <div class="qr-wrap">
        <div class="qr-card">
            <div class="qr-head">
                <h1>{{ trans('requirement::app.requests.index-title') }}</h1>
                <a class="qr-new" href="{{ route('shop.requirements.create') }}">{{ trans('requirement::app.requests.new') }}</a>
            </div>

            @forelse ($requests as $quoteRequest)
                <div class="qr-row">
                    <div>
                        <strong>{{ $quoteRequest->title }}</strong>
                        <small>{{ $quoteRequest->created_at->format('d M Y') }} · {{ $quoteRequest->locality }}</small>
                    </div>
                    <div style="display:flex;align-items:center;gap:10px">
                        <span class="qr-badge">{{ trans('requirement::app.requests.status.'.str_replace('_', '-', $quoteRequest->status)) }}</span>
                        <a href="{{ route('shop.requirements.show', $quoteRequest->uuid) }}">{{ trans('requirement::app.requests.view') }}</a>
                    </div>
                </div>
            @empty
                <p>{{ trans('requirement::app.requests.empty') }}</p>
            @endforelse
        </div>
    </div>
</x-shop::layouts>
