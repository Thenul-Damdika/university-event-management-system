// ==========================================
// UNIVERSITY EVENT MANAGEMENT SYSTEM
// JavaScript Functions
// ==========================================

// Delete confirmation
function confirmDelete(eventName) {
  return confirm(
      'Are you sure you want to delete "' + eventName + '"?'
  );
}


// Logout confirmation
function confirmLogout() {
  return confirm("Are you sure you want to logout?");
}


// Required field validation
function validateForm() {

  const inputs = document.querySelectorAll(
      "input[required], select[required], textarea[required]"
  );

  for (let input of inputs) {

      if (input.value.trim() === "") {

          alert("Please fill in all required fields.");

          input.focus();

          return false;
      }
  }

  return true;
}


// Password confirmation
function validatePassword() {

  const password =
      document.getElementById("password");

  const confirmPassword =
      document.getElementById("confirm_password");

  if (!password || !confirmPassword) {
      return true;
  }

  if (password.value !== confirmPassword.value) {

      alert("Passwords do not match.");

      confirmPassword.focus();

      return false;
  }

  return true;
}


// Hide messages automatically
document.addEventListener("DOMContentLoaded", function () {

  const messages =
      document.querySelectorAll(".message");

  messages.forEach(function (message) {

      setTimeout(function () {

          message.style.opacity = "0";

          setTimeout(function () {
              message.style.display = "none";
          }, 500);

      }, 4000);

  });

});