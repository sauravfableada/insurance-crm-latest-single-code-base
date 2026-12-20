@php
    $make = old('vehicle_make', $policy->vehicle_make ?? '');
    $showMake = !isset($isVisible) || $isVisible('vehicle_make', true);
    $modelLabel = isset($fieldLabel) ? $fieldLabel('vehicle_model', 'Vehicle Model') : 'Vehicle Model';
@endphp
<div class="d-flex justify-content-between align-items-center mb-2">
    <label for="vehicle_model" class="form-label mb-0">
        {{ $modelLabel }}{{ $showMake ? '/Make' : '' }}
        @if($modelRequired)<span class="text-danger">*</span>@endif
    </label>
    @if($showMake)
        <button type="button" class="btn btn-dark-blue btn-sm px-2 py-0 text-nowrap" aria-controls="vehicle_make"
                style="font-size: .75rem; line-height: 1.75; border-radius: 6px;"
                aria-expanded="{{ filled($make) ? 'true' : 'false' }}"
                onclick="const make = document.getElementById('vehicle_make');
                    make.hidden = !make.hidden;
                    this.setAttribute('aria-expanded', String(!make.hidden));
                    this.textContent = make.hidden ? '+ Add Make' : 'Remove Make';
                    if (make.hidden) make.value = ''; else make.focus();">
            {{ filled($make) ? 'Remove Make' : '+ Add Make' }}
        </button>
    @endif
</div>
<input type="text" class="form-control" name="vehicle_model" id="vehicle_model"
       placeholder="Vehicle Model (e.g. Swift)" value="{{ old('vehicle_model', $vehicle['vehicle_model'] ?? $policy->vehicle_model ?? '') }}">
<div class="invalid-feedback" id="vehicle_model_err"></div>
@if($showMake)
    <input type="text" class="form-control mt-2" name="vehicle_make" id="vehicle_make"
           aria-label="Vehicle Make" placeholder="Vehicle Make (e.g. Maruti Suzuki)"
           maxlength="255" value="{{ $make }}" @if(blank($make)) hidden @endif>
@endif
