@if (isset($countups) && $countups->isNotEmpty())
    <div class="row">
        <div class="col-12">
            <div class="countup-wrap">
                @foreach ($countups as $item)
                    @php
                        $rawValue = trim((string) ($item->value ?? ''));
                        preg_match('/^-?\d+(?:\.\d+)?/', $rawValue, $numberMatch);
                        $numericValue = $numberMatch[0] ?? null;
                        $suffix = $numericValue !== null ? trim(substr($rawValue, strlen($numericValue))) : '';
                    @endphp
                    <div class="countup-item">
                        <div class="inline-content">
                            @if ($numericValue !== null)
                                <span class="odometer countup-number" data-count="{{ $numericValue }}">0</span>
                                @if ($suffix !== '')
                                    <span class="count-plus">{{ $suffix }}</span>
                                @endif
                            @else
                                <span class="count-plus">{{ $rawValue }}</span>
                            @endif
                        </div>
                        <span class="count-text">{{ $item->label }}</span>
                        @unless ($loop->last)
                            <span class="count-separator" data-bg-image="assets/images/shape/separator.svg"></span>
                        @endunless
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endif