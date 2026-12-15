@if ($blog->isNotEmpty())
    <section class="tj-blog-section section-gap kpu-blogs kpu-scroll-target" id="strategic-pillars">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="sec-heading style-3 text-left">
                        <h2 class="sec-title">{{ $blogSection->title }}</h2>
                    </div>
                    <div class="swiper speciality-blog-slider">
                        <div class="swiper-wrapper">
                            @foreach ($blog as $post)
                                <div class="swiper-slide">
                                    <div class="blog-item kpu-blog-item">
                                        @if ($post->category)<div class="blog-meta"><span class="categories"><i class="tji-box"></i><span>{{ $post->category->name }}</span></span></div>@endif
                                        @if ($post->image)<div class="blog-thumb"><a href="{{ $post->frontendUrl() }}"><img src="{{ asset($post->image) }}" alt="{{ $post->title }}" loading="lazy"></a></div>@endif
                                        <div class="blog-content">
                                            @if ($post->published_at)<span class="date">{{ $post->published_at->format('d M Y') }}</span>@endif
                                            <h4 class="title"><a href="{{ $post->frontendUrl() }}">{{ $post->title }}</a></h4>
                                            <a class="text-btn" href="{{ $post->frontendUrl() }}"><span class="btn-text"><span>Read More</span></span><span class="btn-icon"><i class="tji-arrow-right-long"></i></span></a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="swiper-pagination-area"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const slider = document.querySelector('#strategic-pillars .speciality-blog-slider');
            if (!slider || typeof Swiper === 'undefined') return;
            new Swiper(slider, {
                slidesPerView: 1, spaceBetween: 15, watchOverflow: true,
                loop: slider.querySelectorAll('.swiper-slide').length > 3,
                speed: 1500, autoplay: { delay: 2000, disableOnInteraction: true },
                pagination: { el: slider.querySelector('.swiper-pagination-area'), clickable: true },
                breakpoints: { 768: { slidesPerView: 2, spaceBetween: 20 }, 1200: { slidesPerView: 3, spaceBetween: 30 } }
            });
        });
    </script>
@endif
