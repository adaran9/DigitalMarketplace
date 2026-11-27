@extends('frontend.dashboard.layouts.master')

@section('title', $product->exists ? __('Edit Product') : __('Upload Product'))

@section('content')
    <form method="POST" enctype="multipart/form-data" class="dash-form"
        action="{{ $product->exists ? route('author.products.update', $product) : route('author.products.store') }}">
        @csrf
        @if ($product->exists) @method('PUT') @endif

        <div class="row gy-4">
            <div class="col-xl-8">
                <div class="dash-card">
                    <h5 class="mb-4">{{ $product->exists ? __('Edit Product') : __('Upload Product') }}</h5>
                    @if ($product->exists && $product->status === 'approved')
                        <div class="alert alert-info font-14">{{ __('Saving changes sends the product back to review.') }}</div>
                    @endif

                    <div class="mb-3">
                        <label class="form-label" for="title">{{ __('Title') }} *</label>
                        <input id="title" name="title" class="common-input" value="{{ old('title', $product->title) }}" required maxlength="150">
                        @error('title')<small class="text-danger">{{ $message }}</small>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="short_description">{{ __('Short description') }}</label>
                        <input id="short_description" name="short_description" class="common-input" value="{{ old('short_description', $product->short_description) }}" maxlength="500">
                        @error('short_description')<small class="text-danger">{{ $message }}</small>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="description">{{ __('Description') }} *</label>
                        <textarea id="description" name="description" rows="7" class="common-input" required>{{ old('description', $product->description) }}</textarea>
                        @error('description')<small class="text-danger">{{ $message }}</small>@enderror
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="features_text">{{ __('Features (one per line)') }}</label>
                            <textarea id="features_text" name="features_text" rows="5" class="common-input">{{ old('features_text', implode("\n", $product->features ?? [])) }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="tags_text">{{ __('Tags (comma separated)') }}</label>
                            <textarea id="tags_text" name="tags_text" rows="5" class="common-input">{{ old('tags_text', implode(', ', $product->tags ?? [])) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="dash-card">
                    <div class="mb-3">
                        <label class="form-label" for="category_id">{{ __('Category') }} *</label>
                        <select id="category_id" name="category_id" class="common-input" required>
                            <option value="">{{ __('Choose...') }}</option>
                            @foreach ($categories as $root)
                                <optgroup label="{{ $root->name }}">
                                    <option value="{{ $root->id }}" @selected(old('category_id', $product->category_id) == $root->id)>{{ $root->name }} ({{ __('general') }})</option>
                                    @foreach ($root->children as $child)
                                        <option value="{{ $child->id }}" @selected(old('category_id', $product->category_id) == $child->id)>{{ $child->name }}</option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                        @error('category_id')<small class="text-danger">{{ $message }}</small>@enderror
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label" for="price">{{ __('Price') }} ($) *</label>
                            <input type="number" step="0.01" min="1" id="price" name="price" class="common-input" value="{{ old('price', $product->price) }}" required>
                            @error('price')<small class="text-danger">{{ $message }}</small>@enderror
                        </div>
                        <div class="col-6">
                            <label class="form-label" for="sale_price">{{ __('Sale price') }}</label>
                            <input type="number" step="0.01" min="0" id="sale_price" name="sale_price" class="common-input" value="{{ old('sale_price', $product->sale_price) }}">
                            @error('sale_price')<small class="text-danger">{{ $message }}</small>@enderror
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="preview_url">{{ __('Live preview URL') }}</label>
                        <input type="url" id="preview_url" name="preview_url" class="common-input" value="{{ old('preview_url', $product->preview_url) }}" placeholder="https://">
                        @error('preview_url')<small class="text-danger">{{ $message }}</small>@enderror
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label" for="file_type">{{ __('File type') }}</label>
                            <input id="file_type" name="file_type" class="common-input" value="{{ old('file_type', $product->file_type) }}" placeholder="HTML, Figma...">
                        </div>
                        <div class="col-6">
                            <label class="form-label" for="file_size">{{ __('File size') }}</label>
                            <input id="file_size" name="file_size" class="common-input" value="{{ old('file_size', $product->file_size) }}" placeholder="12 MB">
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label" for="thumbnail">{{ __('Thumbnail') }} {{ $product->exists ? '' : '*' }}</label>
                        <img src="{{ $product->exists ? $product->thumbnailUrl() : asset('assets/frontend/images/thumbs/product-details.png') }}" alt="" id="thumb-preview" class="w-100 rounded mb-2" style="aspect-ratio:16/9;object-fit:cover">
                        <input type="file" id="thumbnail" name="thumbnail" accept="image/*" class="form-control" @unless ($product->exists) required @endunless
                            onchange="if(this.files[0]) document.getElementById('thumb-preview').src = window.URL.createObjectURL(this.files[0])">
                        <small class="text-body">JPG, PNG, WEBP · max 2 MB · 16:9</small>
                        @error('thumbnail')<small class="text-danger d-block">{{ $message }}</small>@enderror
                    </div>
                    <button type="submit" class="btn btn-main w-100">{{ $product->exists ? __('Save & send for review') : __('Submit for review') }}</button>
                    <a href="{{ route('author.products.index') }}" class="btn btn-outline-light w-100 mt-2">{{ __('Cancel') }}</a>
                </div>
            </div>
        </div>
    </form>
@endsection
