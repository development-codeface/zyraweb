<script type="application/json" id="cms-form-field-settings">{!! json_encode([
    'assetBase' => asset(''),
    'shortLimit' => \App\Support\CmsValidation::SHORT_TEXT_LIMIT,
    'longLimit' => \App\Support\CmsValidation::LONG_TEXT_LIMIT,
    'urlLimit' => \App\Support\CmsValidation::URL_LIMIT,
    'removedImages' => (array) old('_cms_remove_images', []),
], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
<script src="{{ asset('js/cms-form-fields.js') }}" defer></script>
