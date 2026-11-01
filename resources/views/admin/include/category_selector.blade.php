@php
    $inputName = $input_name ?? 'marketing_category_id';
    $labelName = $label ?? 'Category';
    $colLabel = $col_label ?? 'col-sm-2';
    $colInput = $col_input ?? 'col-sm-6';
    $currentVal = $selected_id ?? '';
@endphp

<div class="form-group row">
    <label for="{{ $inputName }}" class="{{ $colLabel }} control-label">{{ $labelName }} <i class="text-danger">*</i></label>
    <div class="{{ $colInput }}">
        <select id="{{ $inputName }}" name="{{ $inputName }}" class="form-control select2" style="width: 100%;" required>
            <option value="">-- Search or Select Category --</option>
            @foreach($categories as $cat)
                @php
                    $hasChildren = isset($cat->children) && $cat->children->count() > 0;
                @endphp
                <option value="{{ $cat->id }}" 
                        data-parent-name="" 
                        data-cat-name="{{ $cat->category_name }}"
                        data-type="main"
                        {{ $cat->id == $currentVal ? 'selected' : '' }}>
                    📁 {{ $cat->category_name }} {{ $hasChildren ? '(Main Category)' : '' }}
                </option>
                @if($hasChildren)
                    @foreach($cat->children as $sub)
                        <option value="{{ $sub->id }}" 
                                data-parent-name="{{ $cat->category_name }}" 
                                data-cat-name="{{ $sub->category_name }}"
                                data-type="sub"
                                {{ $sub->id == $currentVal ? 'selected' : '' }}>
                            &nbsp;&nbsp;&nbsp;&nbsp;↳ {{ $cat->category_name }} &rsaquo; {{ $sub->category_name }}
                        </option>
                    @endforeach
                @endif
            @endforeach
        </select>
        <small class="form-text text-muted">
            Type to search any main category or subcategory (e.g. "Diwali" or "Festivals").
        </small>

        <!-- Live Selection Preview Pill -->
        <div id="preview_{{ $inputName }}" class="mt-2" style="{{ empty($currentVal) ? 'display: none;' : '' }}">
            <div class="d-flex align-items-center p-2 rounded" style="background: #f8f9fa; border: 1px solid #e9ecef;">
                <small class="text-muted mr-2 font-weight-bold">Selected:</small>
                <div id="preview_badge_{{ $inputName }}"></div>
            </div>
        </div>
    </div>
</div>

@section('extra_js')
@parent
<script>
$(document).ready(function() {
    var selectEle = $('#{{ $inputName }}');

    function updatePreview_{{ $inputName }}() {
        var opt = selectEle.find('option:selected');
        var val = selectEle.val();
        var preview = $('#preview_{{ $inputName }}');
        var badge = $('#preview_badge_{{ $inputName }}');

        if (!val || val === '') {
            preview.hide();
            badge.empty();
            return;
        }

        var type = opt.data('type');
        var parentName = opt.data('parent-name');
        var catName = opt.data('cat-name');

        preview.show();
        if (type === 'sub' && parentName) {
            badge.html(
                '<span class="badge badge-primary py-1 px-2 mr-1"><i class="ft-folder mr-1"></i> ' + parentName + '</span>' +
                '<i class="ft-chevron-right text-muted mx-1"></i>' +
                '<span class="badge badge-success py-1 px-2"><i class="ft-tag mr-1"></i> ' + catName + '</span>'
            );
        } else {
            badge.html(
                '<span class="badge badge-primary py-1 px-2"><i class="ft-folder mr-1"></i> ' + (catName || opt.text().trim()) + ' (Main Category)</span>'
            );
        }
    }

    selectEle.select2({
        dropdownAutoWidth: true,
        width: '100%',
        placeholder: '-- Search or Select Category --'
    });

    selectEle.on('change', function() {
        updatePreview_{{ $inputName }}();
    });

    // Initial check on load (edit mode)
    updatePreview_{{ $inputName }}();
});
</script>
@stop
