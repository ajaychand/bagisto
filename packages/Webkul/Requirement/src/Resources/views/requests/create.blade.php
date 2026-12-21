<x-shop::layouts>
    <x-slot:title>
        {{ trans('requirement::app.requests.title') }}
    </x-slot>

    @push('styles')
        <style>
            .qr-wrap{width:min(720px,calc(100% - 32px));margin:32px auto;font-family:Inter,ui-sans-serif,system-ui,Arial,sans-serif;color:#17251e}
            .qr-card{background:#fff;border:1px solid #e8eee9;border-radius:20px;padding:26px;box-shadow:0 18px 48px rgba(24,67,47,.10)}
            .qr-card h1{font-size:24px;letter-spacing:-.6px;margin:0 0 6px}
            .qr-card p.intro{font-size:13px;color:#68776f;margin:0 0 22px}
            .qr-field{display:grid;gap:6px;margin-bottom:16px}
            .qr-field label{font-size:12px;font-weight:700}
            .qr-field input,.qr-field select,.qr-field textarea{border:1px solid #dce6de;border-radius:10px;padding:11px;font-size:13px;font-family:inherit;background:#fff}
            .qr-field textarea{min-height:96px;resize:vertical}
            .qr-error{font-size:11px;color:#b3261e}
            .qr-submit{border:0;background:#145b43;color:#fff;border-radius:11px;padding:13px 18px;font-weight:800;font-size:13px;cursor:pointer;width:100%}
            .qr-flash{background:#eaf7ed;color:#1b6849;border-radius:12px;padding:12px 14px;font-size:13px;margin-bottom:16px}
            .qr-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px}
            @media(max-width:620px){.qr-grid{grid-template-columns:1fr}}
        </style>
    @endpush

    <div class="qr-wrap">
        <div class="qr-card">
            <h1>{{ trans('requirement::app.requests.title') }}</h1>
            <p class="intro">{{ trans('requirement::app.requests.intro') }}</p>

            <form method="POST" action="{{ route('shop.requirements.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="qr-field">
                    <label for="title">{{ trans('requirement::app.requests.fields.title') }}</label>
                    <input id="title" name="title" value="{{ old('title') }}" maxlength="255" required>
                    @error('title') <span class="qr-error">{{ $message }}</span> @enderror
                </div>

                <div class="qr-grid">
                    <div class="qr-field">
                        <label for="category_id">{{ trans('requirement::app.requests.fields.category') }}</label>
                        <select id="category_id" name="category_id">
                            <option value="">{{ trans('requirement::app.requests.fields.category-placeholder') }}</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id') <span class="qr-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="qr-field">
                        <label for="locality">{{ trans('requirement::app.requests.fields.locality') }}</label>
                        <input id="locality" name="locality" value="{{ old('locality', 'Khatima') }}" maxlength="120" required>
                        @error('locality') <span class="qr-error">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="qr-field">
                    <label for="description">{{ trans('requirement::app.requests.fields.description') }}</label>
                    <textarea id="description" name="description" maxlength="2000">{{ old('description') }}</textarea>
                    @error('description') <span class="qr-error">{{ $message }}</span> @enderror
                </div>

                <div class="qr-grid">
                    <div class="qr-field">
                        <label for="quantity">{{ trans('requirement::app.requests.fields.quantity') }}</label>
                        <input id="quantity" name="quantity" value="{{ old('quantity') }}" maxlength="120">
                        @error('quantity') <span class="qr-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="qr-field">
                        <label for="needed_by">{{ trans('requirement::app.requests.fields.needed-by') }}</label>
                        <input id="needed_by" type="date" name="needed_by" value="{{ old('needed_by') }}" min="{{ now()->toDateString() }}">
                        @error('needed_by') <span class="qr-error">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="qr-field">
                    <label for="attachments">{{ trans('requirement::app.requests.fields.attachments') }}</label>
                    <input id="attachments" type="file" name="attachments[]" multiple accept=".jpg,.jpeg,.png,.webp,.pdf">
                    @error('attachments') <span class="qr-error">{{ $message }}</span> @enderror
                    @error('attachments.*') <span class="qr-error">{{ $message }}</span> @enderror
                </div>

                <button type="submit" class="qr-submit">{{ trans('requirement::app.requests.submit') }}</button>
            </form>
        </div>
    </div>
</x-shop::layouts>
