// Keep the original step indices because validation uses them.
const stepNav = document.getElementById('policyFormSteps');
const steps = Array.from(stepNav.closest('form').querySelectorAll('.step'));
const tabs = Array.from(stepNav.querySelectorAll('[data-step]'));
let currentStep = 0;
const layoutToggle = document.getElementById('policyLayoutToggle');
let singlePage = false;
try {
    singlePage = localStorage.getItem(layoutToggle.dataset.preference) === 'single';
} catch { /* Storage is optional. */ }

const headings = steps.map((step, index) => {
    const heading = document.createElement('h2');
    heading.className = 'h6 fw-semibold border-bottom pb-2 mb-3 mt-3';
    heading.textContent = tabs[index].textContent.trim();
    step.prepend(heading);
    return heading;
});

function applyLayout() {
    stepNav.parentElement.classList.toggle('d-none', singlePage);
    layoutToggle.querySelector('span').textContent = singlePage ? 'Multi-Step' : 'Single Page';
    layoutToggle.querySelector('i').className = singlePage ? 'fas fa-layer-group me-1' : 'fas fa-list me-1';
    headings.forEach(heading => heading.hidden = !singlePage);
    refreshSteps();
}

layoutToggle.addEventListener('click', () => {
    singlePage = !singlePage;
    applyLayout();
    try {
        localStorage.setItem(layoutToggle.dataset.preference, singlePage ? 'single' : 'steps');
    } catch { /* The current form still works without storage. */ }
});

function hasFields(step) {
    return Array.from(step.querySelectorAll('input:not([type=hidden]), select, textarea, output, #togglePolicyPdf'))
        .some(field => !field.closest('.d-none:not(.step)'));
}

function refreshSteps() {
    const available = steps.map(hasFields);
    if (!available[currentStep]) currentStep = available.indexOf(true);
    steps.forEach((step, index) => {
        step.classList.toggle('d-none', singlePage ? !available[index] : index !== currentStep);
        tabs[index].classList.toggle('d-none', !available[index]);
        tabs[index].classList.toggle('active', index === currentStep);
    });
    $('#prevBtn').toggleClass('d-none', singlePage || currentStep === 0);
    if (!$('#nextBtn').prop('disabled')) {
        $('#nextBtn').text(singlePage || available.lastIndexOf(true) === currentStep ? 'Submit' : 'Next');
    }
}

function goToStep(target) {
    if (target > currentStep && !validateStep(currentStep)) return;
    if (target >= steps.length) {
        submitForm();
        return;
    }
    currentStep = Math.max(0, target);
    refreshSteps();
}

tabs.forEach(tab => tab.addEventListener('click', () => goToStep(Number(tab.dataset.step))));
function moveStep(direction) {
    let target = currentStep + direction;
    while (steps[target] && !hasFields(steps[target])) target += direction;
    goToStep(target);
}
$('#nextBtn').on('click', () => {
    if (!singlePage) return moveStep(1);
    for (const [index, step] of steps.entries()) {
        if (!hasFields(step) || validateStep(index)) continue;
        currentStep = index;
        const invalid = step.querySelector('.select2-error, .is-invalid:not(.select2-hidden-accessible)');
        (invalid || step).scrollIntoView({ block: 'center' });
        (invalid?.querySelector('.select2-selection') || invalid)?.focus({ preventScroll: true });
        return;
    }
    submitForm();
});
$('#prevBtn').on('click', () => moveStep(-1));

// Vehicle fields can appear after a category change or PDF extraction.
const fieldObserver = new MutationObserver(refreshSteps);
stepNav.closest('form').querySelectorAll('.insurance-fields, .vehicle-only-field, .non-vehicle-field')
    .forEach(group => fieldObserver.observe(group, { attributes: true, attributeFilter: ['class'] }));
applyLayout();
