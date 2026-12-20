@if($isVisible('cc', true))
<div class="mb-3 flex-grow-1 col-lg-6">
    <label for="cc" class="form-label">{{ $fieldLabel('cc', 'Engine Capacity (CC)') }} @if($isRequired('cc', false))<span class="text-danger">*</span>@endif</label>
    <input type="number" class="form-control" name="cc" id="cc">
    <div class="invalid-feedback" id="cc_err"></div>
</div>
@endif

@if($isVisible('gvw', true))
<div class="mb-3 flex-grow-1 col-lg-6">
    <label for="gvw" class="form-label">{{ $fieldLabel('gvw', 'Gross Vehicle Weight (GVW)') }} @if($isRequired('gvw', false))<span class="text-danger">*</span>@endif</label>
    <input type="number" class="form-control" name="gvw" id="gvw">
    <div class="invalid-feedback" id="gvw_err"></div>
</div>
@endif
