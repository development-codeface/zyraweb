@php
    $uploadImage = $uploadImage ?? null;
    $uploadRequired = $uploadRequired ?? false;
@endphp
<div class="blog-upload" data-blog-upload>
    <button type="button" class="image-box" data-blog-upload-trigger aria-label="{{ $uploadLabel }}: choose image" aria-controls="{{ $uploadId }}">
        <img class="blog-upload-preview" @if ($uploadImage) src="{{ asset($uploadImage) }}" @else hidden @endif alt="{{ $uploadLabel }} preview">
        <span class="blog-upload-empty" @if ($uploadImage) hidden @endif>
            <span class="triangle-placeholder" aria-hidden="true"></span>
            <span>Click to upload image</span>
        </span>
    </button>
    <input type="file" name="{{ $uploadName }}" id="{{ $uploadId }}" class="blog-upload-input" accept="image/jpeg,image/png,image/webp" aria-label="{{ $uploadLabel }}" @required($uploadRequired)>
    <span class="blog-upload-name" aria-live="polite">{{ $uploadImage ? 'Click the image to replace it.' : 'JPG, PNG or WEBP. Maximum 2 MB.' }}</span>
    @if (isset($removeName))
        <input type="hidden" name="{{ $removeName }}" value="{{ old(str_replace(['][', '[', ']'], ['.', '.', ''], $removeName), 0) }}" data-image-remove-flag>
        <button type="button" class="btn btn-danger btn-sm" data-image-remove @if(!$uploadImage) hidden @endif aria-label="Remove {{ $uploadLabel }}">&times; Remove Image</button>
    @endif
</div>
