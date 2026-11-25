<?php
// This file contains the top navigation and page header
// It expects $pageTitle to be set before including
?>

<style>
  /* Navbar Header Styles */
  .navbar-brand h3 {
    color: var(--primary-blue);
    font-weight: 600;
    font-size: 1.3rem;
  }

  .navbar-brand h3 i {
    color: var(--primary-blue);
  }

  /* Page Header Styles */
  .page-header {
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    margin-bottom: 20px;
  }

  .page-header h3 {
    color: var(--primary-blue);
    margin: 0;
    font-weight: 600;
  }

  /* Content Area Styles */
  .content-area {
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    min-height: 400px;
  }

  /* Mobile adjustments for navbar header */
  @media (max-width: 768px) {
    .navbar-brand h3 {
      font-size: 1.1rem;
    }
  }

  @media (max-width: 576px) {
    .navbar-brand h3 {
      font-size: 1rem;
      max-width: 200px;
      overflow: hidden;
      text-overflow: ellipsis;
      white-space: nowrap;
    }
  }

  /* Fixed Dropdown Styles */
  .navbar-nav .dropdown-menu {
    position: absolute !important;
    right: 0 !important;
    left: auto !important;
    top: 100% !important;
    margin-top: 5px !important;
    border: none;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
    border-radius: 8px;
    min-width: 200px;
    z-index: 1001 !important;
    opacity: 0;
    transform: translateY(-10px);
    visibility: hidden;
    transition: all 0.2s ease-out;
    display: block !important;
  }

  .navbar-nav .dropdown-menu.show {
    opacity: 1;
    transform: translateY(0);
    visibility: visible;
  }

  .dropdown-item {
    padding: 10px 15px;
    transition: all 0.2s ease;
    cursor: pointer;
  }

  .dropdown-item:hover {
    background: #f8f9fa;
    color: var(--primary-blue);
  }

  .dropdown-item i {
    width: 20px;
    margin-right: 8px;
    text-align: center;
  }

  .dropdown-divider {
    margin: 5px 0;
  }

  .nav-link.dropdown-toggle {
    display: flex;
    align-items: center;
    padding: 8px 15px;
    border-radius: 5px;
    transition: all 0.3s ease;
    color: #495057;
    text-decoration: none;
    cursor: pointer;
    background: none;
    border: none;
  }

  .nav-link.dropdown-toggle:hover {
    background: #f8f9fa;
    color: var(--primary-blue);
  }

  .nav-link.dropdown-toggle i {
    margin-right: 8px;
    font-size: 1.1rem;
    color: var(--primary-blue);
  }

  /* Ensure proper positioning on mobile */
  @media (max-width: 768px) {
    .navbar {
      padding: 0.5rem 1rem;
    }

    .navbar .container-fluid {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .navbar-nav .dropdown-menu {
      position: fixed !important;
      top: 70px !important;
      right: 15px !important;
      left: auto !important;
      width: calc(100vw - 30px) !important;
      max-width: 280px !important;
      margin-top: 0 !important;
      transform: translateY(-20px);
    }

    .navbar-nav .dropdown-menu.show {
      transform: translateY(0);
    }

    .nav-link.dropdown-toggle {
      padding: 8px 12px;
    }

    .nav-link.dropdown-toggle i {
      margin-right: 6px;
    }
  }

  @media (max-width: 576px) {
    .navbar-nav .dropdown-menu {
      position: fixed !important;
      top: 65px !important;
      right: 10px !important;
      left: auto !important;
      width: calc(100vw - 20px) !important;
      max-width: 260px !important;
    }

    .nav-link.dropdown-toggle .d-none.d-sm-inline {
      display: inline !important;
    }
  }
</style>

<!-- Top Navigation -->
<nav class="navbar navbar-expand-lg navbar-light">
  <div class="container-fluid">
    <!-- Mobile menu button -->
    <button class="navbar-toggler" type="button" id="mobileMenuBtn">
      <i class="fas fa-bars"></i>
    </button>

    <!-- Profile dropdown - visible on all screens -->
    <div class="ml-auto">
      <ul class="navbar-nav">
        <li class="nav-item dropdown">
          <a
            class="nav-link dropdown-toggle d-flex align-items-center"
            href="#"
            id="profileDropdown"
            role="button"
            data-toggle="dropdown"
            aria-haspopup="true"
            aria-expanded="false">
            <i class="fas fa-user-circle mr-2"></i>
            <span class="d-none d-sm-inline"><?= htmlspecialchars($_SESSION['user']['username'] ?? 'Guest') ?></span>
          </a>
          <div
            class="dropdown-menu"
            aria-labelledby="profileDropdown">
            <!-- <a class="dropdown-item" href="#">
              <i class="fas fa-user mr-2"></i> Profile
            </a>
            <a class="dropdown-item" href="#">
              <i class="fas fa-cog mr-2"></i> Settings
            </a> -->
            <!-- Disable for now -->
            <!-- <?php if ($_SESSION['user']['is_admin']): ?>
              <a class="dropdown-item" href="/admin-settings">
                <i class="fas fa-cog mr-2"></i> Admin Settings
              </a>
              <div class="dropdown-divider"></div>
            <?php endif ?> -->

            <!-- User Management - visible to admins only -->
            <?php if (!empty($_SESSION['user']['is_admin'])): ?>
              <a class="dropdown-item" href="/user-management">
                <i class="fas fa-users-cog mr-2"></i> User Management
              </a>
              <div class="dropdown-divider"></div>
            <?php endif ?>

            <a class="dropdown-item" href="#" id="logoutBtn">
              <i class="fas fa-sign-out-alt mr-2"></i> Logout
            </a>
          </div>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Page Header -->
<div class="page-header">
  <h3>
    <?php if (isset($pageIcon)): ?>
      <i class="fas fa-<?php echo $pageIcon; ?>"></i>
    <?php endif; ?>
    <?php echo htmlspecialchars($pageTitle ?? 'Dashboard'); ?>
  </h3>
</div>

<script>
  // Handle logout button click - SIMPLIFIED VERSION
  document.addEventListener('DOMContentLoaded', function() {
    const logoutBtn = document.getElementById('logoutBtn');

    if (logoutBtn) {
      logoutBtn.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();

        // Simple form submission method (most reliable)
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/session';
        form.style.display = 'none';

        // Add method spoofing for DELETE
        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'DELETE';
        form.appendChild(methodInput);

        // CSRF token (from meta tag)
        const csrfMeta = document.querySelector('meta[name="csrf-token"]');
        if (csrfMeta) {
          const csrfInput = document.createElement('input');
          csrfInput.type = 'hidden';
          csrfInput.name = '_token';
          csrfInput.value = csrfMeta.getAttribute('content');
          form.appendChild(csrfInput);
        }

        // Submit the form
        document.body.appendChild(form);
        form.submit();
      });
    }
  });

  // Improved dropdown handling
  $(document).ready(function() {
    // Initialize Bootstrap dropdowns
    $('.dropdown-toggle').dropdown({
      display: 'dynamic',
      boundary: 'viewport',
      reference: 'toggle',
      offset: [0, 5]
    });

    // Fix dropdown positioning on mobile
    function adjustDropdownPosition() {
      if ($(window).width() <= 768) {
        $('.navbar-nav .dropdown-menu').css({
          'position': 'fixed',
          'top': '70px',
          'right': '15px',
          'left': 'auto',
          'width': 'calc(100vw - 30px)',
          'max-width': '280px'
        });
      } else {
        $('.navbar-nav .dropdown-menu').css({
          'position': 'absolute',
          'top': '100%',
          'right': '0',
          'left': 'auto',
          'width': '',
          'max-width': ''
        });
      }
    }

    // Adjust on load and resize
    adjustDropdownPosition();
    $(window).on('resize', adjustDropdownPosition);

    // Prevent dropdown closing when clicking inside
    $(document).on('click', '.dropdown-menu', function(e) {
      e.stopPropagation();
    });

    // Handle mobile menu button
    $('#mobileMenuBtn').on('click', function() {
      $('.sidebar').toggleClass('mobile-open');
      $('.sidebar-overlay').toggleClass('active');
      $('body').toggleClass('no-scroll');
    });
  });
</script>