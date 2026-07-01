// JavaScript utilities

// CSRF Token Setup
function setupCSRFToken() {
  const token = document.querySelector('meta[name="csrf-token"]').content;
  fetch("setCSRFToken", {
    method: "POST",
    headers: {
      "X-CSRF-TOKEN": token,
      "Content-Type": "application/json",
    },
  });
}

// API Call Helper
async function apiCall(url, method = "GET", data = null) {
  const options = {
    method: method,
    headers: {
      "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
      "Content-Type": "application/json",
    },
  };

  if (data) {
    options.body = JSON.stringify(data);
  }

  try {
    const response = await fetch(url, options);
    return await response.json();
  } catch (error) {
    console.error("API Error:", error);
    throw error;
  }
}

// Show Success Alert
function showSuccess(title, message) {
  Swal.fire({
    icon: "success",
    title: title,
    text: message,
    timer: 3000,
  });
}

// Show Error Alert
function showError(title, message) {
  Swal.fire({
    icon: "error",
    title: title,
    text: message,
  });
}

// Show Warning Alert
function showWarning(title, message) {
  Swal.fire({
    icon: "warning",
    title: title,
    text: message,
  });
}

// Confirm Action
async function confirmAction(title, message) {
  const result = await Swal.fire({
    title: title,
    text: message,
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    confirmButtonText: "Yes",
  });
  return result.isConfirmed;
}

// Format Currency
function formatCurrency(value) {
  return new Intl.NumberFormat("id-ID", {
    style: "currency",
    currency: "IDR",
  }).format(value);
}

// Format Date
function formatDate(date) {
  return new Intl.DateTimeFormat("id-ID", {
    year: "numeric",
    month: "long",
    day: "numeric",
    hour: "2-digit",
    minute: "2-digit",
  }).format(new Date(date));
}

// Disable Form Submit Button
function disableSubmit(buttonSelector) {
  const button = document.querySelector(buttonSelector);
  if (button) {
    button.disabled = true;
    button.innerHTML =
      '<span class="spinner-border spinner-border-sm me-2"></span>Processing...';
  }
}

// Enable Form Submit Button
function enableSubmit(buttonSelector, text = "Submit") {
  const button = document.querySelector(buttonSelector);
  if (button) {
    button.disabled = false;
    button.innerHTML = text;
  }
}
