function initAiSelects(root) {
    $(root).find('select').each(function () {
        if ($(this).data('select2')) return;
        $(this).select2({ width: '100%', minimumResultsForSearch: 0, tags: this.id === 'aiAgentNames' });
    });
}

function syncAgentNames() {
    const select = document.getElementById('aiAgentNames');
    if (!select) return;
    const names = $('#agent_name').val().split(',').map(name => name.trim()).filter(Boolean);
    for (const name of names) {
        if (!Array.from(select.options).some(option => option.value === name)) select.add(new Option(name, name));
    }
    $(select).val(names).trigger('change.select2');
}
$('#aiAgentNames').on('change', function () {
    $('#agent_name').val(($(this).val() || []).join(', ')).trigger('input');
});

function syncVehicleMake() {
    const button = document.getElementById('aiToggleMake');
    if (!button) return;
    const wrap = document.getElementById('vehicle_make').closest('.ai-field-wrap');
    wrap.hidden = !document.getElementById('vehicle_make').value;
    button.textContent = wrap.hidden ? '+ Add Make' : 'Remove Make';
    button.setAttribute('aria-expanded', String(!wrap.hidden));
}

const policyFields = document.getElementById('aiPolicyFields');
const policySections = Array.from(policyFields.querySelectorAll(':scope > section'));
const stepTabs = document.getElementById('aiStepTabs');
let stepIndex = 0;
let stepped = false;
function showPolicySection(index) {
    stepIndex = index;
    stepTabs.hidden = !stepped;
    document.getElementById('aiStepActions').hidden = !stepped;
    document.getElementById('aiStepToggle').textContent = stepped ? 'Single Page' : 'Multi-Step';
    policySections.forEach((section, i) => {
        section.hidden = stepped && i !== index;
        section.querySelector('h2').hidden = stepped;
        stepTabs.children[i].classList.toggle('active', i === index);
        stepTabs.children[i].setAttribute('aria-pressed', String(i === index));
    });
    document.getElementById('aiPrevious').hidden = index === 0;
    document.getElementById('aiNext').hidden = index === policySections.length - 1;
}
policySections.forEach((section, index) => {
    const tab = document.createElement('button');
    tab.type = 'button';
    tab.className = 'btn btn-outline-dark-blue';
    tab.textContent = section.querySelector('h2').textContent;
    tab.onclick = () => showPolicySection(index);
    stepTabs.append(tab);
});
$('#aiStepToggle').on('click', () => {
    stepped = !stepped;
    showPolicySection(stepIndex);
});
$('#aiPrevious, #aiNext').on('click', function () {
    showPolicySection(stepIndex + (this.id === 'aiNext' ? 1 : -1));
    stepTabs.scrollIntoView({ block: 'center' });
});
const vehicleSection = document.getElementById('vehicle_section');
function syncPolicyCategory() {
    const motor = vehicleSection.style.display !== 'none';
    document.getElementById('aiPolicyVehicle').hidden = !motor;
    for (const [id, hidden] of Object.entries({sum_assured: motor, vehicle_idv: !motor, cng_lpg_unit: !motor})) {
        const col = policyFields.querySelector('#' + id)?.closest('.row > div');
        if (col) col.hidden = hidden;
    }
}
new MutationObserver(syncPolicyCategory).observe(vehicleSection, {attributes: true, attributeFilter: ['style']});

function mountPolicyFields(form, moveBefore, undo) {
    policyFields.hidden = false;
    showPolicySection(stepIndex);
    undo.push(() => policyFields.hidden = true);
    const labels = {
        staff_id: 'Sub Agent', user_id: 'Policy Holder / Client', imd_company_id: 'IMD',
        vehicle_model: 'Vehicle Model/Make', agent_name: 'Agent', vehicle_reg_no: 'Vehicle Registration Number',
        premium: 'Total Premium', net_premium: 'Net Premium Amount', tax_amount: 'Tax Amount',
        premium_own_damage: 'OD (Own Damage)', premium_liability: 'TP (Third Party)',
        vehicle_idv: 'Vehicle IDV', ncb: 'NCB', payment_mode: 'Payment Type',
    };
    policyFields.querySelectorAll('[data-fields]').forEach(row => {
        const end = document.createComment('fields');
        if (row.querySelector('#commissionable_premium')) row.prepend(end);
        else row.append(end);
        undo.push(() => end.remove());
        for (const id of row.dataset.fields.split(' ')) {
            const input = form.querySelector('#' + id);
            const wrap = input?.closest('.ai-field-wrap');
            if (!wrap) continue;
            const column = document.createElement('div');
            column.className = 'mb-3 flex-grow-1 col-lg-' + 12 / Number(row.dataset.columns || 2);
            end.before(column);
            undo.push(() => column.remove());
            const anchor = document.createComment(id);
            column.append(anchor);
            const source = wrap.parentElement;
            if (source.matches('.row > div')) {
                source.hidden = true;
                undo.push(() => source.hidden = false);
            } else {
                const heading = wrap.previousElementSibling;
                if (heading) {
                    heading.hidden = true;
                    undo.push(() => heading.hidden = false);
                }
            }
            moveBefore(wrap, anchor);
            const label = wrap.querySelector('.ai-field-label');
            if (!label) {
                const caption = document.createElement('label');
                caption.className = 'form-label';
                caption.htmlFor = id;
                caption.textContent = 'Remarks / Notes';
                column.prepend(caption);
                continue;
            }
            const quickAdd = label.querySelector('.ai-quick-add');
            if (quickAdd) {
                const control = document.createElement('div');
                control.className = 'd-flex align-items-center gap-2';
                input.before(control);
                const select2 = input.nextElementSibling;
                control.append(input);
                if (select2?.classList.contains('select2-container')) control.append(select2);
                control.append(quickAdd);
                undo.push(() => {
                    label.append(quickAdd);
                    control.replaceWith(...control.childNodes);
                });
            }
            const text = label.firstChild;
            if (text?.nodeType === Node.TEXT_NODE) {
                const original = text.data;
                text.data = labels[id] || original.replace(/[A-Z]+/g, word => word[0] + word.slice(1).toLowerCase());
                undo.push(() => text.data = original);
            }
        }
    });
    const model = policyFields.querySelector('#vehicle_model');
    const make = policyFields.querySelector('#vehicle_make');
    if (model && make) {
        model.placeholder = 'Vehicle Model (e.g. Swift)';
        make.placeholder = 'Vehicle Make (e.g. Maruti Suzuki)';
        undo.push(() => { model.removeAttribute('placeholder'); make.removeAttribute('placeholder'); });
        const makeWrap = make.closest('.ai-field-wrap');
        const makeCol = makeWrap.parentElement;
        const modelWrap = model.closest('.ai-field-wrap');
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'btn btn-sm btn-dark-blue ms-auto py-0 px-2';
        button.id = 'aiToggleMake';
        button.setAttribute('aria-controls', 'vehicle_make');
        modelWrap.querySelector('.ai-field-label').append(button);
        modelWrap.after(makeWrap);
        makeCol.hidden = true;
        button.onclick = () => {
            if (makeWrap.hidden) {
                makeWrap.hidden = false;
                button.textContent = 'Remove Make';
                button.setAttribute('aria-expanded', 'true');
                make.focus();
            } else {
                make.value = '';
                syncVehicleMake();
            }
        };
        syncVehicleMake();
        undo.push(() => {
            makeWrap.hidden = false;
            button.remove();
        });
    }
    syncAgentNames();
    syncPolicyCategory();
    calculateCommissionDistribution();
}

$('#company_id').on('change', function () {
    const rate = $(this).find(':selected').data('commission');
    if (Number(rate) > 0) $('#company_commission_percentage').val(rate).trigger('input');
});
$('#commission_percentage').on('input change', function () {
    $('#company_commission_percentage').val(this.value);
    calculateCommissionDistribution();
});
$('#company_commission_percentage').on('input change', function () {
    $('#commission_percentage').val(this.value);
});
let replacementUrl;
$('#policy_pdf').on('change', function () {
    if (replacementUrl) URL.revokeObjectURL(replacementUrl);
    const file = this.files[0];
    replacementUrl = file ? URL.createObjectURL(file.slice(0, file.size, 'application/pdf')) : null;
    $('#aiReplacement').prop('hidden', !file).find('a').attr('href', replacementUrl);
});
$('#aiReplacement button').on('click', () => $('#policy_pdf').val('').trigger('change'));
