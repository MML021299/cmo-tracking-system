<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>" />
  <title>Login - OFFICE OF THE CITY MAYOR TRACKING SYSTEM</title>
  <!-- Bootstrap 4 CSS -->
  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css" />
  <!-- Font Awesome -->
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
  <style>
    :root {
      --primary-blue: #2c80ff;
      --primary-dark-blue: #1e6fd9;
      --light-bg: #f8f9fa;
      --success-green: #28a745;
      --error-red: #dc3545;
    }

    body {
      background-color: var(--light-bg);
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .login-container {
      max-width: 400px;
      width: 100%;
      padding: 20px;
    }

    .login-card {
      background: white;
      border-radius: 10px;
      box-shadow: 0 5px 25px rgba(44, 128, 255, 0.1);
      border: none;
      overflow: hidden;
    }

    .login-header {
      background: linear-gradient(135deg,
          var(--primary-blue),
          var(--primary-dark-blue));
      color: white;
      padding: 25px 20px;
      text-align: center;
    }

    .logo-container {
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 15px;
    }

    .logo {
      width: 60px;
      height: 60px;
      background: rgba(255, 255, 255, 0.2);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-right: 15px;
      border: 2px solid rgba(255, 255, 255, 0.3);
    }

    .logo img {
      width: 40px;
      height: 40px;
      filter: brightness(0) invert(1);
    }

    .office-title {
      text-align: left;
    }

    .office-title h1 {
      font-size: 1.3rem;
      font-weight: 600;
      margin-bottom: 2px;
      line-height: 1.2;
    }

    .office-title h2 {
      font-size: 0.9rem;
      font-weight: 400;
      opacity: 0.9;
      margin: 0;
      line-height: 1.2;
    }

    .login-body {
      padding: 30px;
    }

    .form-control {
      border: 1px solid #e1e5eb;
      border-radius: 5px;
      padding: 12px 15px;
      margin-bottom: 20px;
    }

    .form-control:focus {
      border-color: var(--primary-blue);
      box-shadow: 0 0 0 0.2rem rgba(44, 128, 255, 0.25);
    }

    .password-wrapper {
      position: relative;
      margin-bottom: 20px;
    }

    .password-wrapper .form-control {
      margin-bottom: 0;
      padding-right: 45px;
    }

    .password-toggle {
      position: absolute;
      right: 12px;
      top: 50%;
      transform: translateY(-50%);
      background: none;
      border: none;
      color: #6c757d;
      cursor: pointer;
      padding: 4px;
      z-index: 2;
    }

    .password-toggle:hover {
      color: var(--primary-blue);
    }

    .password-toggle:focus {
      outline: none;
    }

    .btn-primary {
      background: var(--primary-blue);
      border: none;
      border-radius: 5px;
      padding: 12px;
      font-weight: 500;
      transition: all 0.3s ease;
    }

    .btn-primary:hover {
      background: var(--primary-dark-blue);
      transform: translateY(-1px);
      box-shadow: 0 5px 15px rgba(44, 128, 255, 0.3);
    }

    .btn-primary:active {
      transform: translateY(0);
    }

    .btn-outline-primary {
      border: 1px solid var(--primary-blue);
      color: var(--primary-blue);
      background: transparent;
      border-radius: 5px;
      padding: 12px;
      font-weight: 500;
      transition: all 0.3s ease;
    }

    .btn-outline-primary:hover {
      background: var(--primary-blue);
      color: white;
      transform: translateY(-1px);
    }

    .loading-spinner {
      display: none;
      width: 20px;
      height: 20px;
      border: 2px solid #ffffff;
      border-radius: 50%;
      border-top-color: transparent;
      animation: spin 1s ease-in-out infinite;
      margin: 0 auto;
    }

    @keyframes spin {
      to {
        transform: rotate(360deg);
      }
    }

    .btn-loading .loading-spinner {
      display: inline-block;
    }

    .btn-loading .btn-text {
      display: none;
    }

    .register-link {
      text-align: center;
      margin-top: 20px;
      padding-top: 20px;
      border-top: 1px solid #e1e5eb;
    }

    .register-link p {
      margin-bottom: 15px;
      color: #6c757d;
    }

    /* Snackbar Styles */
    .snackbar-container {
      position: fixed;
      top: 20px;
      right: 20px;
      z-index: 1050;
      max-width: 350px;
    }

    .snackbar {
      background: white;
      border-radius: 8px;
      padding: 16px;
      margin-bottom: 10px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
      border-left: 4px solid;
      display: flex;
      align-items: center;
      transform: translateX(400px);
      opacity: 0;
      transition: all 0.3s ease;
    }

    .snackbar.show {
      transform: translateX(0);
      opacity: 1;
    }

    .snackbar.success {
      border-left-color: var(--success-green);
    }

    .snackbar.error {
      border-left-color: var(--error-red);
    }

    .snackbar-icon {
      width: 24px;
      height: 24px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-right: 12px;
      flex-shrink: 0;
    }

    .snackbar.success .snackbar-icon {
      background: var(--success-green);
    }

    .snackbar.error .snackbar-icon {
      background: var(--error-red);
    }

    .snackbar-icon i {
      color: white;
      font-size: 12px;
    }

    .snackbar-content {
      flex: 1;
    }

    .snackbar-title {
      font-weight: 600;
      margin-bottom: 2px;
      font-size: 0.9rem;
    }

    .snackbar.success .snackbar-title {
      color: var(--success-green);
    }

    .snackbar.error .snackbar-title {
      color: var(--error-red);
    }

    .snackbar-message {
      color: #6c757d;
      font-size: 0.85rem;
      margin: 0;
    }

    .snackbar-close {
      background: none;
      border: none;
      color: #6c757d;
      cursor: pointer;
      padding: 4px;
      margin-left: 8px;
      border-radius: 4px;
      transition: all 0.2s ease;
    }

    .snackbar-close:hover {
      background: #f8f9fa;
      color: #495057;
    }

    /* Mobile Responsive */
    @media (max-width: 576px) {
      .login-container {
        padding: 15px;
      }

      .login-header {
        padding: 20px 15px;
      }

      .logo {
        width: 50px;
        height: 50px;
        margin-right: 12px;
      }

      .logo img {
        width: 30px;
        height: 30px;
      }

      .office-title h1 {
        font-size: 1.1rem;
      }

      .office-title h2 {
        font-size: 0.8rem;
      }

      .login-body {
        padding: 25px 20px;
      }

      .snackbar-container {
        top: 10px;
        right: 10px;
        left: 10px;
        max-width: none;
      }

      .snackbar {
        max-width: none;
      }
    }
  </style>
</head>

<body>
  <!-- Snackbar Container -->
  <div class="snackbar-container" id="snackbarContainer"></div>

  <div class="login-container">
    <div class="login-card">
      <div class="login-header">
        <div class="logo-container">
          <div class="logo">
            <!-- Replace this with your actual logo -->
            <img
              src="./images/logo.jpg"
              alt="Office Logo" />
          </div>
          <div class="office-title">
            <h1>OFFICE OF THE CITY MAYOR</h1>
            <h2>TRACKING SYSTEM</h2>
          </div>
        </div>
      </div>
      <div class="login-body">
        <form id="loginForm">
          <div class="form-group">
            <input
              type="text"
              class="form-control"
              id="username"
              placeholder="Username" />
          </div>
          <div class="form-group">
            <div class="password-wrapper">
              <input
                type="password"
                class="form-control"
                id="password"
                placeholder="Password" />
              <button
                type="button"
                class="password-toggle"
                id="passwordToggle"
                aria-label="Show password">
                <i class="fas fa-eye"></i>
              </button>
            </div>
          </div>
          <button
            type="submit"
            class="btn btn-primary btn-block"
            id="loginBtn">
            <span class="btn-text">Login</span>
            <div class="loading-spinner"></div>
          </button>
        </form>

        <div class="register-link">
          <p>Don't have an account?</p>
          <a href="/register" class="btn btn-outline-primary btn-block">
            Create New Account
          </a>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS and dependencies -->
  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // Password toggle functionality
    document.addEventListener('DOMContentLoaded', function() {
      const passwordToggle = document.getElementById('passwordToggle');
      const passwordInput = document.getElementById('password');

      passwordToggle.addEventListener('click', function() {
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);

        // Toggle eye icon
        const icon = this.querySelector('i');
        if (type === 'text') {
          icon.classList.remove('fa-eye');
          icon.classList.add('fa-eye-slash');
          this.setAttribute('aria-label', 'Hide password');
        } else {
          icon.classList.remove('fa-eye-slash');
          icon.classList.add('fa-eye');
          this.setAttribute('aria-label', 'Show password');
        }
      });
    });

    // Snackbar function
    function showSnackbar(type, title, message, duration = 5000) {
      const snackbarContainer = document.getElementById("snackbarContainer");

      const snackbar = document.createElement("div");
      snackbar.className = `snackbar ${type}`;

      const icon = type === "success" ? "check" : "exclamation";

      snackbar.innerHTML = `
                <div class="snackbar-icon">
                    <i class="fas fa-${icon}"></i>
                </div>
                <div class="snackbar-content">
                    <div class="snackbar-title">${title}</div>
                    <p class="snackbar-message">${message}</p>
                </div>
                <button class="snackbar-close" onclick="this.parentElement.remove()">
                    <i class="fas fa-times"></i>
                </button>
            `;

      snackbarContainer.appendChild(snackbar);

      // Show snackbar with animation
      setTimeout(() => {
        snackbar.classList.add("show");
      }, 10);

      // Auto remove after duration
      if (duration > 0) {
        setTimeout(() => {
          if (snackbar.parentElement) {
            snackbar.classList.remove("show");
            setTimeout(() => {
              if (snackbar.parentElement) {
                snackbar.remove();
              }
            }, 300);
          }
        }, duration);
      }

      return snackbar;
    }

    // Actual API call function
    async function attemptLogin(username, password) {
      try {
        const csrfMeta = document.querySelector('meta[name="csrf-token"]');
        const csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : '';

        const response = await fetch('/session', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-Token': csrfToken,
          },
          body: JSON.stringify({
            username: username,
            password: password
          })
        });

        const data = await response.json();

        if (response.ok && data.success === true) {
          return {
            success: true,
            message: "Login successful!"
          };
        } else {
          // Handle API errors
          const errorMessage = data.error || data.message || "Invalid username or password";
          return {
            success: false,
            message: errorMessage
          };
        }
      } catch (error) {
        console.error('Login error:', error);
        return {
          success: false,
          message: "Network error. Please check your connection and try again."
        };
      }
    }

    document
      .getElementById("loginForm")
      .addEventListener("submit", async function(e) {
        e.preventDefault();

        const username = document.getElementById("username").value;
        const password = document.getElementById("password").value;
        const loginBtn = document.getElementById("loginBtn");

        // Simple validation
        if (!username || !password) {
          showSnackbar(
            "error",
            "Error",
            "Please enter both username and password"
          );
          return;
        }

        // Show loading state
        loginBtn.classList.add("btn-loading");
        loginBtn.disabled = true;

        try {
          // Attempt login via API
          const result = await attemptLogin(username, password);

          if (result.success) {
            // Show success snackbar
            showSnackbar("success", "Success", result.message, 2000);

            // Store login state (if needed)
            localStorage.setItem('isLoggedIn', 'true');
            localStorage.setItem('username', username);

            // Redirect after showing success message
            setTimeout(() => {
              window.location.href = "/dashboard";
            }, 2000);
          } else {
            // Show error snackbar
            showSnackbar("error", "Login Failed", result.message, 5000);

            // Reset loading state
            loginBtn.classList.remove("btn-loading");
            loginBtn.disabled = false;
          }
        } catch (error) {
          // Show error snackbar for unexpected errors
          showSnackbar(
            "error",
            "Error",
            "An unexpected error occurred. Please try again.",
            5000
          );

          // Reset loading state
          loginBtn.classList.remove("btn-loading");
          loginBtn.disabled = false;
        }
      });

    // Demo credentials helper (optional - remove in production)
    function fillDemoCredentials() {
      document.getElementById("username").value = "admin";
      document.getElementById("password").value = "password123";
    }

    // Uncomment the line below to auto-fill demo credentials for testing
    // document.addEventListener('DOMContentLoaded', fillDemoCredentials);

    // Check for registration success message
    document.addEventListener('DOMContentLoaded', function() {
      // Check if we have a success message from registration
      const registrationSuccess = sessionStorage.getItem('registrationSuccess');
      const successMessage = sessionStorage.getItem('successMessage');

      if (registrationSuccess === 'true' && successMessage) {
        // Show success snackbar on login page
        showSnackbar("success", "Success", successMessage, 5000);

        // Clear the stored message so it doesn't show again on refresh
        sessionStorage.removeItem('registrationSuccess');
        sessionStorage.removeItem('successMessage');
      }
    });
  </script>
</body>

</html>