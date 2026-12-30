@extends('layouts.app')

@section('title', __('ui.certificates_title'))
@section('topbar_title', __('ui.certificates_title'))

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ __('ui.certificates_title') }}</h1>
            <p class="page-subtitle">{{ __('ui.certificates_subtitle') }}</p>
        </div>
    </div>

    @if($certificates->count() > 0)
        <div class="grid-3 mb-4">
            @foreach($certificates as $cert)
                <article class="card card-hover" style="display:flex;flex-direction:column;">
                    <div class="cert-card-img"
                         @if($cert->image_path) data-lightbox-src="{{ asset($cert->image_path) }}" data-lightbox-caption="{{ $cert->localized('title') }}" style="cursor:pointer;" @endif>
                        @if($cert->image_path)
                            <img src="{{ asset($cert->image_path) }}" alt="{{ $cert->localized('title') }}" loading="lazy">
                        @else
                            <x-icon name="award" />
                        @endif
                    </div>
                    <h2 class="project-title">
                        {{ $cert->localized('title') }}
                        @if(! ($cert->is_published ?? true))
                            <span class="badge badge-danger">{{ __('ui.unpublished') }}</span>
                        @endif
                    </h2>
                    <div class="text-sage" style="font-size:0.86rem;font-weight:700;margin-top:4px;">{{ $cert->localized('issuer') }}</div>
                    @if($cert->localized('description'))
                        <p class="text-secondary mt-2" style="font-size:0.84rem;">{{ Str::limit($cert->localized('description'), 100) }}</p>
                    @endif
                    <div class="text-muted mt-1" style="font-size:0.8rem;flex:1;">
                        @if($cert->issued_at)
                            <span>{{ $cert->issued_at->format('Y-m-d') }}</span>
                        @endif
                        @if($cert->credential_id)
                            <span> · ID: {{ $cert->credential_id }}</span>
                        @endif
                    </div>

                    <div class="flex-gap mt-3" style="justify-content:space-between;border-top:1px solid var(--border-subtle);padding-top:12px;">
                        @if($cert->credential_url)
                            <a href="{{ $cert->credential_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-secondary btn-sm">
                                <x-icon name="external" /><span>{{ __('ui.verify_certificate') }}</span>
                            </a>
                        @else
                            <span></span>
                        @endif
                        <div class="flex-gap">
                            <form method="POST" action="{{ route('certificates.toggle-publish', $cert) }}" class="inline-form">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-secondary btn-sm btn-icon" title="{{ ($cert->is_published ?? true) ? __('ui.unpublish') : __('ui.publish') }}">
                                    <x-icon :name="($cert->is_published ?? true) ? 'eye' : 'eye-off'" />
                                </button>
                            </form>
                            <a href="{{ route('certificates.edit', $cert) }}" class="btn btn-secondary btn-sm btn-icon" title="{{ __('ui.edit') }}"><x-icon name="edit" /></a>
                            <form method="POST" action="{{ route('certificates.destroy', $cert) }}" class="inline-form" data-confirm="{{ __('ui.confirm_delete') }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm btn-icon" title="{{ __('ui.delete') }}"><x-icon name="trash" /></button>
                            </form>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @else
        <div class="card empty-state mb-4">
            <x-icon name="award" />
            <p>{{ __('ui.no_data') }}</p>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h2 class="card-title"><x-icon name="plus" />{{ __('ui.certificate_add') }}</h2>
        </div>
        <form method="POST" action="{{ route('certificates.store') }}" enctype="multipart/form-data" data-loading-submit>
            @csrf
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label" for="title_ar">{{ __('ui.cert_title_ar') }} *</label>
                    <input id="title_ar" name="title_ar" class="form-control" required value="{{ old('title_ar') }}">
                </div>
                <div class="form-group">
                    <label class="form-label" for="title_en">{{ __('ui.cert_title_en') }} *</label>
                    <input id="title_en" name="title_en" class="form-control" required value="{{ old('title_en') }}">
                </div>
                <div class="form-group">
                    <label class="form-label" for="issuer_ar">{{ __('ui.issuer_ar') }} *</label>
                    <input id="issuer_ar" name="issuer_ar" class="form-control" required value="{{ old('issuer_ar') }}">
                </div>
                <div class="form-group">
                    <label class="form-label" for="issuer_en">{{ __('ui.issuer_en') }} *</label>
                    <input id="issuer_en" name="issuer_en" class="form-control" required value="{{ old('issuer_en') }}">
                </div>
                <div class="form-group">
                    <label class="form-label" for="issued_at">{{ __('ui.issued_at') }}</label>
                    <input id="issued_at" type="date" name="issued_at" class="form-control" value="{{ old('issued_at') }}">
                </div>
                <div class="form-group">
                    <label class="form-label" for="credential_id">{{ __('ui.credential_id') }}</label>
                    <input id="credential_id" name="credential_id" class="form-control" value="{{ old('credential_id') }}">
                </div>
                <div class="form-group">
                    <label class="form-label" for="credential_url">{{ __('ui.credential_url') }}</label>
                    <input id="credential_url" type="url" name="credential_url" class="form-control" placeholder="https://..." value="{{ old('credential_url') }}">
                </div>
                <div class="form-group">
                    <label class="form-label" for="image">{{ __('ui.cert_image') }}</label>
                    <input id="image" type="file" name="image" accept=".jpg,.jpeg,.png,.webp" class="form-control">
                    <span class="form-hint">{{ __('ui.avatar_hint') }}</span>
                </div>
                <div class="form-group">
                    <label class="form-label" for="description_ar">{{ __('ui.description_ar') }}</label>
                    <textarea id="description_ar" name="description_ar" class="form-control" style="min-height:80px;">{{ old('description_ar') }}</textarea>
                </div>
                <div class="form-group">
                    <label class="form-label" for="description_en">{{ __('ui.description_en') }}</label>
                    <textarea id="description_en" name="description_en" class="form-control" style="min-height:80px;">{{ old('description_en') }}</textarea>
                </div>
                <div class="form-group full">
                    <label class="form-check">
                        <input type="hidden" name="is_published" value="0">
                        <input type="checkbox" name="is_published" value="1" checked>
                        <span>{{ __('ui.is_published') }}</span>
                    </label>
                </div>
            </div>
            <button type="submit" class="btn btn-primary" data-loading-text="{{ __('ui.loading') }}">{{ __('ui.certificate_add') }}</button>
        </form>
    </div>
@endsection
