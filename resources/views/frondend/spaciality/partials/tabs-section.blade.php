@php
    $tabs = $productSection ? $productSection->items->where('type', \App\Models\SpacialityProductSectionItem::TYPE_TAB)->values() : collect();
@endphp
@if ($productSection && ($productSection->title || $productSection->intro_text || $tabs->isNotEmpty()))
    <section class="tj-product-area section-gap kpu-scroll-target" id="who-we-are">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="sec-heading style-3 text-left">
                        <h2 class="sec-title title-anim">{{ $productSection->title }}</h2>
                        <p class="desc">{!! nl2br(e($productSection->intro_text ?? '')) !!}</p>
                    </div>
                    @if ($tabs->isNotEmpty())
                        <div class="tj-product-details-bottom ">
                            <div class="row">
                                <div class="col-xl-12">
                                    <div class="tj-product-details-tab-nav tj-tab">
                                        <nav>
                                            <div class="nav nav-tabs p-relative tj-product-tab" id="navPresentationTab" role="tablist">
                                                @foreach ($tabs as $tab)
                                                    <button class="nav-link description_tab {{ $loop->first ? 'active' : '' }}" id="speciality-tab-{{ $tab->id }}"
                                                        data-bs-toggle="tab" data-bs-target="#speciality-panel-{{ $tab->id }}" type="button"
                                                        role="tab" aria-controls="speciality-panel-{{ $tab->id }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                                                        tabindex="{{ $loop->first ? 0 : -1 }}">{{ $tab->label }}</button>
                                                @endforeach
                                            </div>
                                        </nav>
                                        <div class="tab-content" id="navPresentationTabContent">
                                            @foreach ($tabs as $tab)
                                                <div class="tab-pane fade {{ $loop->first ? 'active show' : '' }}" id="speciality-panel-{{ $tab->id }}"
                                                    role="tabpanel" aria-labelledby="speciality-tab-{{ $tab->id }}">
                                                    <div class="tj-product-details-description ">{!! $tab->value !!}</div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endif
