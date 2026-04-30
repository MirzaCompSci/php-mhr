import Alpine from 'alpinejs';
import intersect from '@alpinejs/intersect';

Alpine.plugin(intersect);
window.Alpine = Alpine;
Alpine.start();

const FIELD_SELECTOR = 'input, textarea, select';
const SKIPPED_INPUT_TYPES = new Set(['hidden', 'submit', 'button', 'reset']);

function isValidatableField(field) {
	if (!(field instanceof HTMLElement)) {
		return false;
	}

	if (field instanceof HTMLInputElement && SKIPPED_INPUT_TYPES.has(field.type)) {
		return false;
	}

	return !field.matches('[disabled], [readonly], [data-skip-validation]');
}

function normalizeRequiredValue(field) {
	if (!('value' in field) || !field.required) {
		return;
	}

	if (field instanceof HTMLInputElement || field instanceof HTMLTextAreaElement) {
		if (field.type !== 'password') {
			field.value = field.value.trim();
		}
	}
}

function getOrCreateErrorElement(field) {
	let error = field.parentElement?.querySelector('[data-field-error]');

	if (!error) {
		error = document.createElement('p');
		error.setAttribute('data-field-error', 'true');
		error.className = 'mt-1.5 text-xs font-medium text-red-600';
		field.insertAdjacentElement('afterend', error);
	}

	return error;
}

function setFieldValidityState(field) {
	if (!isValidatableField(field)) {
		return true;
	}

	normalizeRequiredValue(field);

	const isValid = field.checkValidity();
	const error = getOrCreateErrorElement(field);

	if (isValid) {
		field.classList.remove('border-red-400', 'ring-2', 'ring-red-200', 'focus:border-red-500', 'focus:ring-red-200');
		error.textContent = '';
		error.classList.add('hidden');
	} else {
		field.classList.add('border-red-400', 'ring-2', 'ring-red-200', 'focus:border-red-500', 'focus:ring-red-200');
		error.textContent = field.validationMessage;
		error.classList.remove('hidden');
	}

	return isValid;
}

function updateSubmitButtonState(form) {
	const requiredFields = Array.from(form.querySelectorAll(`${FIELD_SELECTOR}[required]`)).filter(isValidatableField);

	if (requiredFields.length === 0) {
		return;
	}

	const canSubmit = requiredFields.every((field) => field.checkValidity());

	form.querySelectorAll('button[type="submit"], input[type="submit"]').forEach((button) => {
		button.disabled = !canSubmit;
		button.classList.toggle('opacity-60', !canSubmit);
		button.classList.toggle('cursor-not-allowed', !canSubmit);
	});
}

document.addEventListener('input', (event) => {
	const field = event.target;

	if (!(field instanceof HTMLInputElement || field instanceof HTMLTextAreaElement || field instanceof HTMLSelectElement)) {
		return;
	}

	const form = field.form;
	if (!form || form.matches('[data-skip-validation]')) {
		return;
	}

	setFieldValidityState(field);
	updateSubmitButtonState(form);
});

document.addEventListener('change', (event) => {
	const field = event.target;

	if (!(field instanceof HTMLInputElement || field instanceof HTMLTextAreaElement || field instanceof HTMLSelectElement)) {
		return;
	}

	const form = field.form;
	if (!form || form.matches('[data-skip-validation]')) {
		return;
	}

	setFieldValidityState(field);
	updateSubmitButtonState(form);
});

document.addEventListener('submit', (event) => {
	const form = event.target;

	if (!(form instanceof HTMLFormElement) || form.matches('[data-skip-validation]')) {
		return;
	}

	const fields = Array.from(form.querySelectorAll(FIELD_SELECTOR)).filter(isValidatableField);
	let firstInvalid = null;

	fields.forEach((field) => {
		const valid = setFieldValidityState(field);
		if (!valid && firstInvalid === null) {
			firstInvalid = field;
		}
	});

	if (firstInvalid) {
		event.preventDefault();
		firstInvalid.focus();
		form.reportValidity();
	}
});

document.addEventListener('DOMContentLoaded', () => {
	document.querySelectorAll('form').forEach((form) => {
		if (!(form instanceof HTMLFormElement) || form.matches('[data-skip-validation]')) {
			return;
		}

		updateSubmitButtonState(form);
	});
});

