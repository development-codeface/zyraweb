@if (isset($mediaTabs) && $mediaTabs->isNotEmpty())
    <link rel="stylesheet" href="{{ asset('assets/css/home-media.css') }}">
    <script src="{{ asset('assets/js/home-media.js') }}" defer></script>
    <section class="tj-blog-section section-gap kpu-blogs" id="home-media">
        <div class="container">
            <div class="home-media-tabs" role="tablist" aria-label="Home articles and media">
                @foreach ($mediaTabs as $tab)
                    <button type="button" class="{{ $loop->first ? 'active' : '' }}" id="home-media-tab-{{ $tab->id }}" role="tab" aria-selected="{{ $loop->first ? 'true' : 'false' }}" aria-controls="home-media-panel-{{ $tab->id }}" tabindex="{{ $loop->first ? 0 : -1 }}" data-home-media-tab>{{ $tab->name }}</button>
                @endforeach
            </div>
            @foreach ($mediaTabs as $tab)
                <div id="home-media-panel-{{ $tab->id }}" role="tabpanel" aria-labelledby="home-media-tab-{{ $tab->id }}" data-home-media-panel @if(!$loop->first) hidden @endif>
                    @foreach ($tab->sections as $section)
                        <div class="home-media-content-group">
                            <div class="sec-heading">
                                <span class="kpu-section-kicker">{{ $section->subtitle }}</span>
                                <h2 class="sec-title">{{ $section->title }}</h2>
                            </div>
                            <div class="row row-gap-4">
                                @foreach ($section->items as $entry)
                                    <div class="col-lg-4 col-sm-6">
                                        <div class="blog-item kpu-blog-item">
                                            @if ($section->type == 'blog' && $entry->blog)
                                                @php($post = $entry->blog)
                                                @if ($post->category)<div class="blog-meta"><span class="categories"><i class="tji-box"></i><span>{{ $post->category->name }}</span></span></div>@endif
                                                @if ($post->image)<div class="blog-thumb"><a href="{{ $post->frontendUrl() }}"><img src="{{ asset($post->image) }}" alt="{{ $post->title }}" loading="lazy"></a></div>@endif
                                                <div class="blog-content">
                                                    @if ($post->published_at)<span class="date">{{ $post->published_at->format('d M Y') }}</span>@endif
                                                    <h4 class="title"><a href="{{ $post->frontendUrl() }}">{{ $post->title }}</a></h4>
                                                    <a class="text-btn" href="{{ $post->frontendUrl() }}"><span class="btn-text"><span>Read More</span></span><span class="btn-icon"><i class="tji-arrow-right-long"></i></span></a>
                                                </div>
                                            @elseif ($section->type == 'video' && $entry->video)
                                                <div class="blog-thumb home-media-video"><video controls playsinline preload="metadata" aria-label="{{ $section->title }} – video {{ $loop->iteration }}" src="{{ asset($entry->video) }}"></video></div>
                                            @elseif ($section->type == 'news')
                                                @if ($entry->image)<div class="blog-thumb"><a href="{{ $entry->url }}" target="_blank" rel="noopener noreferrer"><img src="{{ asset($entry->image) }}" alt="{{ $entry->title }}" loading="lazy"></a></div>@endif
                                                <div class="blog-content">
                                                    @if ($entry->published_at)<span class="date">{{ $entry->published_at->format('d M Y') }}</span>@endif
                                                    <h4 class="title"><a href="{{ $entry->url }}" target="_blank" rel="noopener noreferrer">{{ $entry->title }}</a></h4>
                                                    <a class="text-btn" href="{{ $entry->url }}" target="_blank" rel="noopener noreferrer"><span class="btn-text"><span>Read More</span></span><span class="btn-icon"><i class="tji-arrow-right-long"></i></span></a>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>
    </section>
@endif
