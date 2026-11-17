<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>" />
  <title>Register - OFFICE OF THE CITY MAYOR TRACKING SYSTEM</title>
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
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px 0;
    }

    .register-container {
      max-width: 450px;
      width: 100%;
      padding: 20px;
    }

    .register-card {
      background: white;
      border-radius: 10px;
      box-shadow: 0 5px 25px rgba(44, 128, 255, 0.1);
      border: none;
      overflow: hidden;
    }

    .register-header {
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

    .register-body {
      padding: 30px;
    }

    .form-control {
      border: 1px solid #e1e5eb;
      border-radius: 5px;
      padding: 12px 15px;
      margin-bottom: 15px;
    }

    .form-control:focus {
      border-color: var(--primary-blue);
      box-shadow: 0 0 0 0.2rem rgba(44, 128, 255, 0.25);
    }

    .form-control.is-invalid {
      border-color: #dc3545;
    }

    .form-control.is-valid {
      border-color: #28a745;
    }

    .invalid-feedback {
      display: none;
      color: #dc3545;
      font-size: 0.875em;
      margin-top: -10px;
      margin-bottom: 10px;
    }

    .form-control.is-invalid~.invalid-feedback {
      display: block;
    }

    .form-row {
      margin-left: -7.5px;
      margin-right: -7.5px;
    }

    .form-row .form-group {
      padding-left: 7.5px;
      padding-right: 7.5px;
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

    .btn-primary:disabled {
      background: #6c757d;
      cursor: not-allowed;
      transform: none;
      box-shadow: none;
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

    .login-link {
      text-align: center;
      margin-top: 20px;
      padding-top: 20px;
      border-top: 1px solid #e1e5eb;
    }

    .login-link p {
      margin-bottom: 15px;
      color: #6c757d;
    }

    .password-requirements {
      font-size: 0.8rem;
      color: #6c757d;
      margin-top: -10px;
      margin-bottom: 15px;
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
      .register-container {
        padding: 15px;
      }

      .register-header {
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

      .register-body {
        padding: 25px 20px;
      }

      .form-row {
        margin-left: 0;
        margin-right: 0;
      }

      .form-row .form-group {
        padding-left: 0;
        padding-right: 0;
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

  <div class="register-container">
    <div class="register-card">
      <div class="register-header">
        <div class="logo-container">
          <div class="logo">
            <img src="./images/logo.jpg" alt="Office Logo" />
          </div>
          <div class="office-title">
            <h1>OFFICE OF THE CITY MAYOR</h1>
            <h2>TRACKING SYSTEM</h2>
          </div>
        </div>
      </div>
      <div class="register-body">
        <form id="registerForm" action="/register" method="POST">
          <div class="form-row">
            <div class="form-group col-md-6">
              <input
                type="text"
                class="form-control"
                id="firstName"
                name="firstName"
                placeholder="First Name"
                required />
              <div class="invalid-feedback" id="firstNameError"></div>
            </div>
            <div class="form-group col-md-6">
              <input
                type="text"
                class="form-control"
                id="lastName"
                name="lastName"
                placeholder="Last Name"
                required />
              <div class="invalid-feedback" id="lastNameError"></div>
            </div>
          </div>

          <div class="form-group">
            <input
              type="text"
              class="form-control"
              id="username"
              name="username"
              placeholder="Username"
              required />
            <div class="invalid-feedback" id="usernameError"></div>
          </div>

          <div class="form-group">
            <input
              type="password"
              class="form-control"
              id="password"
              name="password"
              placeholder="Password"
              required />
            <div class="invalid-feedback" id="passwordError"></div>
            <div class="password-requirements">
              Password must be at least 8 characters long
            </div>
          </div>

          <div class="form-group">
            <input
              type="password"
              class="form-control"
              id="confirmPassword"
              name="confirmPassword"
              placeholder="Confirm Password"
              required />
            <div class="invalid-feedback" id="confirmPasswordError"></div>
          </div>

          <button
            type="submit"
            class="btn btn-primary btn-block"
            id="registerBtn">
            <span class="btn-text">Create Account</span>
            <div class="loading-spinner"></div>
          </button>
        </form>

        <div class="login-link">
          <p>Already have an account?</p>
          <a href="/" class="btn btn-outline-primary btn-block">
            Back to Login
          </a>
        </div>
      </div>
    </div>
  </div>

  <!-- jQuery and Bootstrap JS -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // Snackbar function
    function showSnackbar(type, title, message, duration = 5000) {
      const snackbarContainer = document.getElementById("snackbarContainer");

      const snackbar = document.createElement("div");
      snackbar.className = `snackbar ${type}`;

      const icon = type === "success" ? "check" : "exclamation";

      // Build snackbar elements safely so server-provided messages are treated as text.
      const iconContainer = document.createElement("div");
      iconContainer.className = "snackbar-icon";
      const iconElement = document.createElement("i");
      iconElement.className = `fas fa-${icon}`;
      iconContainer.appendChild(iconElement);

      const content = document.createElement("div");
      content.className = "snackbar-content";

      const titleElement = document.createElement("div");
      titleElement.className = "snackbar-title";
      titleElement.textContent = title;

      const messageElement = document.createElement("p");
      messageElement.className = "snackbar-message";
      messageElement.textContent = message;

      content.appendChild(titleElement);
      content.appendChild(messageElement);

      const closeButton = document.createElement("button");
      closeButton.className = "snackbar-close";
      closeButton.type = "button";
      closeButton.setAttribute("aria-label", "Close notification");
      closeButton.innerHTML = '<i class="fas fa-times"></i>';
      closeButton.addEventListener("click", function() {
        removeSnackbar(snackbar);
      });

      snackbar.appendChild(iconContainer);
      snackbar.appendChild(content);
      snackbar.appendChild(closeButton);
      snackbarContainer.appendChild(snackbar);

      // Show snackbar with animation
      setTimeout(() => {
        snackbar.classList.add("show");
      }, 10);

      // Auto remove after duration
      if (duration > 0) {
        setTimeout(() => {
          removeSnackbar(snackbar);
        }, duration);
      }

      return snackbar;
    }

    // Function to remove snackbar with animation
    function removeSnackbar(snackbar) {
      if (snackbar && snackbar.parentElement) {
        snackbar.classList.remove("show");
        setTimeout(() => {
          if (snackbar.parentElement) {
            snackbar.remove();
          }
        }, 300);
      }
    }

    // Clear all error states
    function clearErrors() {
      $('.form-control').removeClass('is-invalid');
      $('.invalid-feedback').text('');
    }

    // Display every server-side validation error in its own snackbar.
    function displayRegistrationErrors(errors) {
      Object.entries(errors).forEach(([field, message], index) => {
        const errorMessage = Array.isArray(message) ? message.join(' ') : String(message);

        // Slightly stagger notifications so each one is visible in sequence.
        setTimeout(() => {
          showSnackbar(
            'error',
            'Registration Error',
            errorMessage,
            7000
          );
        }, index * 250);
      });
    }

    // Form submission handler
    $('#registerForm').on('submit', function(e) {
      e.preventDefault();

      const form = $(this);
      const registerBtn = $('#registerBtn');

      // Clear previous errors
      clearErrors();

      // Basic required field check only
      let hasError = false;
      $('input[required]').each(function() {
        if (!$(this).val().trim()) {
          hasError = true;
        }
      });

      if (hasError) {
        const requiredErrors = {};
        $('input[required]').each(function() {
          if (!$(this).val().trim()) {
            requiredErrors[$(this).attr('id')] = 'This field is required';
          }
        });
        displayRegistrationErrors(requiredErrors);
        return;
      }

      // Show loading state
      registerBtn.addClass('btn-loading');
      registerBtn.prop('disabled', true);

      // AJAX submission
      $.ajax({
        url: form.attr('action'),
        type: 'POST',
        data: form.serialize(),
        dataType: 'json',
        headers: {
          'X-CSRF-Token': (document.querySelector('meta[name="csrf-token"]') || {}).content || ''
        },
        success: function(response) {
          if (response.success) {
            // Show brief success message
            showSnackbar('success', 'Success', 'Registration successful! Redirecting to login...', 1500);

            // Store success message in sessionStorage to display on login page
            sessionStorage.setItem('registrationSuccess', 'true');
            sessionStorage.setItem('successMessage', 'Registration successful! Please contact Admin to activate your account.');

            // Clear form
            form[0].reset();
            $('.form-control').removeClass('is-valid is-invalid');

            window.location.href = '/';
          } else {
            // Handle server-side errors
            if (response.errors && Object.keys(response.errors).length) {
              displayRegistrationErrors(response.errors);
            } else {
              showSnackbar('error', 'Registration Failed', response.message || 'Registration failed. Please try again.');
            }
          }
        },
        error: function(xhr, status, error) {
          let errorResponse = null;
          let errorMessage = 'An error occurred. Please try again.';

          // Try to parse JSON error response. Validation failures commonly use HTTP 422,
          // which jQuery sends to this error callback rather than the success callback.
          try {
            if (xhr.responseText) {
              errorResponse = JSON.parse(xhr.responseText);
              if (errorResponse.message) {
                errorMessage = errorResponse.message;
              }
            }
          } catch (e) {
            // If we can't parse JSON, use default message
          }

          // Show each validation error separately instead of the generic response message.
          if (errorResponse && errorResponse.errors && Object.keys(errorResponse.errors).length) {
            displayRegistrationErrors(errorResponse.errors);
          } else {
            showSnackbar('error', 'Registration Failed', errorMessage);
          }

          console.error('Registration error:', error);
        },
        complete: function() {
          // Remove loading state
          registerBtn.removeClass('btn-loading');
          registerBtn.prop('disabled', false);
        }
      });
    });

    // Prevent form submission on Enter key in input fields
    $('#registerForm input').on('keypress', function(e) {
      if (e.which === 13) {
        e.preventDefault();
      }
    });
  </script>
</body>

</html>