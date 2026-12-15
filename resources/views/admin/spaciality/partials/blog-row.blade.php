<div class="blog-row border p-3 mb-3" data-speciality-blog-row>
    <div class="form-group">
        <label class="required">Select Blog</label>
        <select name="selected_blog_ids[]" class="form-control @error('selected_blog_ids.' . $index) is-invalid @enderror" required>
            <option value="">Select Blog</option>
            @foreach ($availableBlogs as $post)
                <option value="{{ $post->id }}" @selected((string) $selectedId === (string) $post->id)>{{ $post->title }}</option>
            @endforeach
        </select>
        @error('selected_blog_ids.' . $index)<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <button type="button" class="btn btn-danger btn-sm" data-remove-speciality-blog>Remove Row</button>
</div>
