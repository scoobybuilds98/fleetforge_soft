// Frontend validation helpers

// Check if value is empty (after trimming)
function isEmpty(value) {
  return value.trim() === '';
}

// Check if value is alphanumeric (but not just numbers)
function isValidAlphaNum(value) {
  return /^[A-Za-z0-9\s\-]+$/.test(value) && !/^\d+$/.test(value);
}

// Check if value is a valid email
function isValidEmail(value) {
  return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value);
}

// Show inline validation error
function showError(field, message) {
  field.classList.add('is-invalid');

  let feedback = field.parentNode.querySelector('.invalid-feedback');
  if (!feedback) {
    feedback = document.createElement("div");
    feedback.className = "invalid-feedback";
    field.parentNode.appendChild(feedback);
  }

  feedback.textContent = message;
}

// Clear previous validation errors on form
function clearErrors(form) {
  form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
  form.querySelectorAll('.invalid-feedback').forEach(el => el.remove());
}
