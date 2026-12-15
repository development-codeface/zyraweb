@php($prefix = 'sections[' . $index . '][variants][' . $type . '][items][' . $key . ']')
<div class="home-media-item" data-media-item data-index="{{ $key }}">
    <input type="hidden" name="{{ $prefix }}[id]" value="{{ $item['id'] ?? '' }}">
    @if ($type == 'blog')
        <div class="form-group"><label for="media-{{ $index }}-{{ $key }}-blog">Select Blog <span class="text-danger">*</span></label>
            <select class="form-control" id="media-{{ $index }}-{{ $key }}-blog" name="{{ $prefix }}[blog_id]" required>
                <option value="">Select a blog</option>
                @foreach ($mediaBlogs as $post)<option value="{{ $post->id }}" @selected(($item['blog_id'] ?? '') == $post->id)>{{ $post->title }}</option>@endforeach
            </select>
        </div>
    @elseif ($type == 'video')
        <div class="form-group" data-media-upload>
            <label for="media-{{ $index }}-{{ $key }}-video">Upload Video</label>
            <video controls preload="metadata" data-media-preview @if(empty($item['video'])) hidden @else src="{{ asset($item['video']) }}" @endif></video>
            <input class="form-control" type="file" accept="video/mp4,video/webm,video/quicktime" id="media-{{ $index }}-{{ $key }}-video" name="{{ $prefix }}[video]" data-media-file>
            <input type="hidden" name="{{ $prefix }}[remove_video]" value="0" data-media-remove-flag>
            <button type="button" class="btn btn-danger btn-sm" data-media-remove-file @if(empty($item['video'])) hidden @endif>Remove Video</button>
            <small class="form-text">MP4, WEBM or MOV. Maximum 100 MB, subject to the server upload limit. Choose the file again if validation fails.</small>
        </div>
    @else
        <div class="home-media-grid">
            <div class="form-group"><label for="media-{{ $index }}-{{ $key }}-title">News Title <span class="text-danger">*</span></label><input class="form-control" id="media-{{ $index }}-{{ $key }}-title" name="{{ $prefix }}[title]" value="{{ $item['title'] ?? '' }}" maxlength="255" required></div>
            <div class="form-group"><label for="media-{{ $index }}-{{ $key }}-url">News Link <span class="text-danger">*</span></label><input type="url" class="form-control" id="media-{{ $index }}-{{ $key }}-url" name="{{ $prefix }}[url]" value="{{ $item['url'] ?? '' }}" required></div>
            <div class="form-group"><label for="media-{{ $index }}-{{ $key }}-date">Published Date</label><input type="date" class="form-control" id="media-{{ $index }}-{{ $key }}-date" name="{{ $prefix }}[published_at]" value="{{ isset($item['published_at']) ? substr($item['published_at'], 0, 10) : '' }}"></div>
            <div class="form-group" data-media-upload>
                <label for="media-{{ $index }}-{{ $key }}-image">News Image</label>
                <label class="home-media-image-tile" for="media-{{ $index }}-{{ $key }}-image"><img alt="News image preview" data-media-preview @if(empty($item['image'])) hidden @else src="{{ asset($item['image']) }}" @endif><span data-media-placeholder @if(!empty($item['image'])) hidden @endif>+ Choose Image</span></label>
                <input type="file" class="form-control" accept="image/jpeg,image/png,image/webp" id="media-{{ $index }}-{{ $key }}-image" name="{{ $prefix }}[image]" data-media-file>
                <input type="hidden" name="{{ $prefix }}[remove_image]" value="{{ $item['remove_image'] ?? 0 }}" data-media-remove-flag>
                <button type="button" class="btn btn-danger btn-sm" data-media-remove-file @if(empty($item['image'])) hidden @endif>Remove Image</button>
                <small class="form-text">JPG, PNG or WEBP. Maximum 2 MB.</small>
            </div>
        </div>
    @endif
    <button type="button" class="btn btn-danger btn-sm" data-media-remove-item>Remove Row</button>
</div>
