<div class="cms-additional-row border rounded p-3 mb-3" data-additional-row>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <strong>{{ $kind === 'faq' ? 'FAQ Item' : 'Content Item' }}</strong>
        <button type="button" class="btn btn-sm btn-outline-danger" data-additional-remove>Remove</button>
    </div>
    <div class="form-group">
        <label for="additional-{{ $kind }}-title-{{ $rowIndex }}">{{ $kind === 'faq' ? 'Question' : 'Title' }}</label>
        <textarea id="additional-{{ $kind }}-title-{{ $rowIndex }}" name="items[{{ $rowIndex }}][title]" class="form-control" rows="2" data-additional-editor="title">{{ $row['title'] ?? '' }}</textarea>
    </div>
    <div class="form-group mb-0">
        <label for="additional-{{ $kind }}-description-{{ $rowIndex }}">{{ $kind === 'faq' ? 'Answer' : 'Description' }}</label>
        <textarea id="additional-{{ $kind }}-description-{{ $rowIndex }}" name="items[{{ $rowIndex }}][description]" class="form-control" rows="5" data-additional-editor="description">{{ $row['description'] ?? '' }}</textarea>
    </div>
</div>
