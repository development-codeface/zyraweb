<div class="home-media-row" data-media-tab data-index="{{ $index }}">
    <input type="hidden" name="tabs[{{ $index }}][id]" value="{{ $tab['id'] ?? '' }}">
    <div class="form-group flex-grow-1">
        <label for="home-tab-{{ $index }}">Tab Name <span class="text-danger">*</span></label>
        <input class="form-control" id="home-tab-{{ $index }}" name="tabs[{{ $index }}][name]" value="{{ $tab['name'] ?? '' }}" maxlength="255" required>
    </div>
    <button type="button" class="btn btn-danger" data-media-remove-tab>Remove Row</button>
</div>
