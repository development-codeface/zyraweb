@once
    <link rel="stylesheet" href="{{ asset('css/blog.css') }}">
    @if ($richText ?? false)
        <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js" defer></script>
    @endif
    <script src="{{ asset('js/blog.js') }}" defer></script>
@endonce
