@extends('layouts.app')

@section('title', __('ui.certificate_edit'))
@section('topbar_title', __('ui.certificate_edit'))

@section('content')
    <div class="page-header">
        <h1 class="page-title">{{ __('ui.certificate_edit') }}</h1>
        <a href="{{ route('certificates.index') }}" class="btn btn-secondary"><x-icon name="arrow-left" /><span>{{ __('ui.back') }}</span></a>
    </div>

    <div class="card">
        <form method="POST" action="{{ route('certificates.update', $certificate) }}" enctype="multipart/form-data" data-loading-submit>
            @csrf
            @method('PUT')
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label" for="title_ar">{{ __('ui.cert_title_ar') }} *</label>
                    <input id="title_ar" name="title_ar" class="form-control" required value="{{ old('title_ar', $certificate->title_ar) }}">
                </div>
                <div class="form-group">
                    <label class="form-label" for="title_en">{{ __('ui.cert_title_en') }} *</label>
                    <input id="title_en" name="title_en" class="form-control" required value="{{ old('title_en', $certificate->title_en) }}">
                </div>
                <div class="form-group">
                    <label class="form-label" for="issuer_ar">{{ __('ui.issuer_ar') }} *</label>
                    <input id="issuer_ar" name="issuer_ar" class="form-control" required value="{{ old('issuer_ar', $certificate->issuer_ar) }}">
                </div>
                <div class="form-group">
                    <label class="form-label" for="issuer_en">{{ __('ui.issuer_en') }} *</label>
                    <input id="issuer_en" name="issuer_en" class="form-control" required value="{{ old('issuer_en', $certificate->issuer_en) }}">
                </div>
                <div class="form-group">
                    <label class="form-label" for="issued_at">{{ __('ui.issued_at') }}</label>
                    <input id="issued_at" type="date" name="issued_at" class="form-control" value="{{ old('issued_at', $certificate->issued_at?->format('Y-m-d')) }}">
                </div>
                <div class="form-group">
                    <label class="form-label" for="credential_id">{{ __('ui.credential_id') }}</label>
                    <input id="credential_id" name="credential_id" class="form-control" value="{{ old('credential_id', $certificate->credential_id) }}">
                </div>
                <div class="form-group">
                    <label class="form-label" for="credential_url">{{ __('ui.credential_url') }}</label>
                    <input id="credential_url" type="url" name="credential_url" class="form-control" value="{{ old('credential_url', $certificate->credential_url) }}">
                </div>
                <div class="form-group">
                    <label class="form-label" for="image">{{ __('ui.cert_image') }}</label>
                    <input id="image" type="file" name="image" accept=".jpg,.jpeg,.png,.webp" class="form-control" data-image-preview="certPreview">
                    <div id="certPreview" class="mt-2" style="max-width:220px;border-radius:10px;overflow:hidden;border:1px solid var(--border);">
                        @if($certificate->image_path)
                            <img src="{{ asset($certificate->image_path) }}" alt="{{ $certificate->localized('title') }}">
                        @endif
                    </div>
                    @if($certificate->image_path)
                        <label class="form-check mt-1">
                            <input type="checkbox" name="remove_image" value="1">
                            <span>{{ __('ui.remove_image') }}</span>
                        </label>
                    @endif
                </div>
                <div class="form-group">
                    <label class="form-label" for="description_ar">{{ __('ui.description_ar') }}</label>
                    <textarea id="description_ar" name="description_ar" class="form-control" style="min-height:80px;">{{ old('description_ar', $certificate->description_ar) }}</textarea>
                </div>
                <div class="form-group">
                    <label class="form-label" for="description_en">{{ __('ui.description_en') }}</label>
                    <textarea id="description_en" name="description_en" class="form-control" style="min-height:80px;">{{ old('description_en', $certificate->description_en) }}</textarea>
                </div>
                <div class="form-group full">
                    <label class="form-check">
                        <input type="hidden" name="is_published" value="0">
                        <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $certificate->is_published ?? true))>
                        <span>{{ __('ui.is_published') }}</span>
                    </label>
                </div>
            </div>
            <div class="flex-gap">
                <button type="submit" class="btn btn-primary" data-loading-text="{{ __('ui.loading') }}">{{ __('ui.save') }}</button>
                <a href="{{ route('certificates.index') }}" class="btn btn-secondary">{{ __('ui.cancel') }}</a>
            </div>
        </form>
    </div>
@endsection
