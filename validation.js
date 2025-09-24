// Registration Form Validation
document.addEventListener("DOMContentLoaded", () => {
  const registerForm = document.getElementById("registerForm");
  if (registerForm) {
    registerForm.addEventListener("submit", (e) => {
      const password = document.getElementById("password").value;
      const confirmPassword = document.getElementById("confirm_password").value;

      if (password !== confirmPassword) {
        alert("Passwords do not match!");
        e.preventDefault();
      }
    });
  }

  // Login Form Validation
  const loginForm = document.getElementById("loginForm");
  if (loginForm) {
    loginForm.addEventListener("submit", (e) => {
      const username = document.getElementById("login_username").value.trim();
      const password = document.getElementById("login_password").value.trim();

      if (username === "" || password === "") {
        alert("All fields are required!");
        e.preventDefault();
      }
    });
  }
});
