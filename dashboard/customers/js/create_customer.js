document.getElementById('addCustomerForm').addEventListener('submit', async function (e) {
  e.preventDefault();

  // Clear old errors
  clearErrors(this);

  const form = this;
  let hasError = false;

  const companyName = form.querySelector('[name="company_name"]');
  const contactName = form.querySelector('[name="contact_name"]');
  const email = form.querySelector('[name="email"]');
  const phone = form.querySelector('[name="phone"]');

  // VALIDATION
  if (isEmpty(companyName.value)) {
    showError(companyName, "Company name is required.");
    hasError = true;
  } else if (!isValidAlphaNum(companyName.value)) {
    showError(companyName, "Company name must be alphanumeric.");
    hasError = true;
  }

  if (isEmpty(contactName.value)) {
    showError(contactName, "Contact name is required.");
    hasError = true;
  }

  if (!isValidEmail(email.value)) {
    showError(email, "Invalid email address.");
    hasError = true;
  }

  if (isEmpty(phone.value)) {
    showError(phone, "Phone number is required.");
    hasError = true;
  }

  if (hasError) return; // Stop submission

  // Build payload
  const formData = new FormData(form);
  const payload = {};
  formData.forEach((value, key) => payload[key] = value);

  try {
    const res = await fetch('/fleetforge/api/customers/create.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    });

    const data = await res.json();
    if (data.success) {
      alert('Customer created successfully!');
      window.location.href = '/fleetforge/dashboard/customers/customers.php?success=1';
    } else {
      alert('Error: ' + (data.error || 'Unknown error'));
    }
  } catch (err) {
    console.error(err);
    alert('Something went wrong. Please try again.');
  }
});
