@extends('frondend.app')
@section('content')
    @include('frondend.blog.styles')
    <div class="top-space-15"></div>
    @if ($banner)
        <section class="tj-page-header section-gap-x insurence-page" @if ($banner->image) data-bg-image="{{ asset($banner->image) }}" @endif>
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="h5-banner-content">
                            <h1 class="banner-title">{{ $banner->title }}</h1>
                            @if ($banner->description)<p class="desc">{{ $banner->description }}</p>@endif
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif
    <section class="tj-blog-section section-gap kpu-blogs">
        <div class="container">
            <div class="row row-gap-4">
                @foreach ($blogs as $item)
                    <div class="col-lg-4 col-sm-6">
                        <div class="blog-item wow fadeInUp kpu-blog-item" data-wow-delay=".2s">
                            @if ($item->category)
                                <div class="blog-meta"><span class="categories"><i class="tji-box"></i><span>{{ $item->category->name }}</span></span></div>
                            @endif
                            @if ($item->image)
                                <div class="blog-thumb">
                                    <a href="{{ $item->frontendUrl() }}"><img src="{{ asset($item->image) }}" alt="{{ $item->title }}" loading="lazy"></a>
                                </div>
                            @endif
                            <div class="blog-content">
                                @if ($item->published_at)<span class="date">{{ $item->published_at->format('d M Y') }}</span>@endif
                                <h4 class="title"><a href="{{ $item->frontendUrl() }}">{{ $item->title }}</a></h4>
                                
								<a class="tj-primary-btn" href="{{ $item->frontendUrl() }}">
                                    <span class="btn-text"><span>Read More</span></span>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            @if ($blogs->hasPages())
                <div class="tj-pagination d-flex justify-content-center mt-5">
                    {{ $blogs->onEachSide(1)->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </section>
@endsection
