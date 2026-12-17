<details id="holderKyc" class="border-top pt-3">
    <summary class="fw-bold text-primary">Add KYC Details (Optional)</summary>
    <p class="small text-muted mt-2">Files will be saved when you submit the policy. Use JPG, PNG or GIF images. ID and address proofs also accept PDFs.</p>
    <h6 class="fw-bold">ID Proof</h6>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label" for="holderAadhaarMode">Aadhaar Card</label>
            <select id="holderAadhaarMode" class="form-select mb-2">
                <option value="single">Single File</option>
                <option value="both">Front &amp; Back Files</option>
            </select>
            <span class="small" id="holderFrontLabel" hidden>Front Side</span>
            <input type="file" aria-label="Aadhaar card or front side" class="form-control" data-kyc="aadhaar_card" accept=".jpg,.jpeg,.jfif,.png,.gif,.pdf">
            <div id="holderBack" hidden>
                <label for="holderBackFile" class="small">Back Side</label>
                <input type="file" id="holderBackFile" class="form-control" data-kyc="aadhaar_card" accept=".jpg,.jpeg,.jfif,.png,.gif,.pdf">
            </div>
        </div>
        @foreach (['pan_card'=>'PAN Card', 'driving_licence'=>'Driving Licence', 'cheque'=>'Cheque', 'addr_aadhaar'=>'Aadhaar Card', 'addr_driving_licence'=>'Driving Licence', 'photo'=>'Passport Size Photo', 'signature'=>'Signature'] as $key => $title)
            @if($key === 'addr_aadhaar' || $key === 'photo')
                <h6 class="fw-bold">{{ $key === 'photo' ? 'Photo & Signature' : 'Address Proof' }}</h6>
            @endif
            <div class="col-md-6 mb-3">
                <label class="form-label" for="holder_{{ $key }}">{{ $title }}</label>
                <input type="file" class="form-control" id="holder_{{ $key }}" data-kyc="{{ $key }}"
                       @if(in_array($key, ['photo','signature'])) accept=".jpg,.jpeg,.jfif,.png,.gif"
                       @else multiple accept=".jpg,.jpeg,.jfif,.png,.gif,.pdf" @endif>
            </div>
        @endforeach
    </div>
    <div id="holderExtraDocs"></div>
    <button type="button" class="btn btn-outline-primary btn-sm" id="holderAddDoc">+ Add More</button>
    <template id="holderDocRow">
        <div class="d-flex gap-2 mb-2">
            <input class="form-control" placeholder="Document name" aria-label="Document name" maxlength="120" required>
            <input type="file" class="form-control" data-kyc="other_kyc_files" aria-label="Additional document" accept=".jpg,.jpeg,.jfif,.png,.gif" required>
            <button type="button" class="btn btn-outline-danger btn-sm">Remove</button>
        </div>
    </template>
</details>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const section = document.getElementById('holderKyc');
    const modalForm = section.closest('form');
    const holder = document.getElementById('user_id');
    if (!holder) return;
    const pending = new Map();
    const extra = section.querySelector('#holderExtraDocs');
    const back = section.querySelector('#holderBack');
    const mode = section.querySelector('#holderAadhaarMode');
    mode.onchange = () => {
        back.hidden = section.querySelector('#holderFrontLabel').hidden = mode.value === 'single';
        if (back.hidden) back.querySelector('input').value = '';
    };
    section.querySelector('#holderAddDoc').onclick = () => {
        const row = section.querySelector('template').content.firstElementChild.cloneNode(true);
        row.querySelector('button').onclick = () => row.remove();
        extra.append(row);
    };
    section.addEventListener('invalid', () => section.open = true, true);
    const notice = document.createElement('div');
    notice.className = 'small text-primary mt-1';
    const remove = document.createElement('button');
    remove.type = 'button';
    remove.className = 'btn btn-link btn-sm text-danger';
    remove.textContent = 'Remove pending KYC';
    remove.onclick = () => {
        pending.delete(holder.value);
        refresh();
    };
    holder.parentElement.after(notice);
    function refresh() {
        const count = pending.get(holder.value)?.length;
        notice.textContent = count ? count + ' KYC file(s) ready. Submit the policy to save them.' : '';
        if (count) notice.append(remove);
    }
    $(holder).on('change', refresh);
    document.getElementById('modalPolicyHolder').addEventListener('hidden.bs.modal', () => {
        section.querySelectorAll('input[type=file]').forEach(input => input.value = '');
        extra.replaceChildren();
        mode.value = 'single';
        mode.onchange();
        section.open = false;
    });
    modalForm.addEventListener('submit', event => {
        for (const input of section.querySelectorAll('[data-kyc]')) {
            const allowed = input.accept.split(',');
            if (Array.from(input.files).some(file => !allowed.some(ext => file.name.toLowerCase().endsWith(ext)))) {
                event.preventDefault();
                event.stopImmediatePropagation();
                section.open = true;
                input.setCustomValidity('Choose a supported file: ' + input.accept);
                input.reportValidity();
                input.setCustomValidity('');
                return;
            }
        }
    }, true);
    modalForm.addEventListener('holder-saved', event => {
        const uploads = [];
        section.querySelectorAll('[data-kyc]').forEach(input => {
            for (const file of input.files) {
                const key = input.dataset.kyc;
                const label = key === 'other_kyc_files' ? input.previousElementSibling.value.trim() : null;
                uploads.push({key, file, label});
            }
        });
        if (uploads.length) pending.set(String(event.detail), uploads);
        queueMicrotask(refresh);
    });
    holder.form.addEventListener('formdata', ({formData}) => {
        const uploads = pending.get(formData.get('user_id'));
        if (!uploads) return;
        formData.append('kyc_holder_id', holder.value);
        for (const {key, file, label} of uploads) {
            formData.append(key + '[]', file);
            if (label !== null) formData.append('other_kyc_labels[]', label);
        }
    });
});
</script>
