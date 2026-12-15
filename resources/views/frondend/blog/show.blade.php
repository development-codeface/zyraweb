@extends('frondend.app')
@section('content')
    @include('frondend.blog.styles')
    <div class="top-space-15"></div>
    <section class="tj-blog-section blog-single-page section-gap" id="kpu-blog-detail">
        <div class="container">
            <div class="row row-gap-5">
                @if ($blogPost->sections->isNotEmpty())
                    <div class="col-lg-4 order-lg-1">
                        <div class="tj-main-sidebar tj-toc-sidebar-wrap">
                            <nav class="tj-sidebar-widget tj-toc-sidebar" aria-label="Table of contents">
                                <h4 class="widget-title">{{ $blogPost->sidebar_title ?: 'Table of Content' }}</h4>
                                <ul>
                                    @foreach ($blogPost->sections as $section)
                                        <li><a href="#{{ $section->anchor_id }}">{{ $section->toc_label ?: $section->heading }}</a></li>
                                    @endforeach
                                </ul>
                            </nav>
                        </div>
                    </div>
                @endif
                <div class="{{ $blogPost->sections->isNotEmpty() ? 'col-lg-8 order-lg-2' : 'col-lg-12' }}">
                    <article class="post-details-wrapper">
                        <h1 class="title">{{ $blogPost->heading ?: $blogPost->title }}</h1>
                        @if ($blogPost->content)<div class="article-intro-description">{!! $blogPost->content !!}</div>@endif
                        <div class="blog-meta article-details-meta">
                            @if ($blogPost->published_at)<span>Published on {{ $blogPost->published_at->format('F j, Y') }}</span>@endif
                            @if ($blogPost->last_updated_at)<span>Last Updated on {{ $blogPost->last_updated_at->format('F j, Y') }}</span>@endif
                            @if ($blogPost->read_time)<span>{{ $blogPost->read_time }}</span>@endif
                        </div>
                        @if ($blogPost->article_image || $blogPost->image)
                            <div class="blog-images"><img src="{{ asset($blogPost->article_image ?: $blogPost->image) }}" alt="{{ $blogPost->heading ?: $blogPost->title }}"></div>
                        @endif
                        <div class="blog-text">
                            @foreach ($blogPost->sections as $section)
                                <section id="{{ $section->anchor_id }}" class="kpu-blog-content-section">
                                    <h3>{{ $section->heading }}</h3>
                                    @if ($section->content){!! $section->content !!}@endif
                                    @if ($section->image)<div class="blog-images"><img src="{{ asset($section->image) }}" alt="{{ $section->heading }}" loading="lazy"></div>@endif
                                </section>
                            @endforeach
                        </div>
                    </article>
                </div>
            </div>
        </div>
    </section>
    @include('frondend.blog.toc-script')
@endsection
