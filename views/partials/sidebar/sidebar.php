<?php
// /views/partials/sidebar/sidebar.php
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>" />
  <title><?php echo $pageTitle ?? 'Dashboard'; ?> - OFFICE OF THE CITY MAYOR TRACKING SYSTEM</title>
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
      --sidebar-width: 250px;
    }

    body {
      background-color: #f8f9fa;
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
      overflow-x: hidden;
    }

    /* Sidebar Styles */
    .sidebar {
      position: fixed;
      top: 0;
      left: 0;
      height: 100vh;
      width: var(--sidebar-width);
      background: linear-gradient(180deg,
          var(--primary-blue),
          var(--primary-dark-blue));
      color: white;
      z-index: 1000;
      transition: all 0.3s ease;
      transform: translateX(0);
    }

    .sidebar-header {
      padding: 20px 15px;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
      min-height: 100px;
      position: relative;
    }

    .sidebar-close {
      position: absolute;
      top: 15px;
      right: 15px;
      background: rgba(255, 255, 255, 0.2);
      border: none;
      color: white;
      width: 30px;
      height: 30px;
      border-radius: 50%;
      display: none;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .sidebar-close:hover {
      background: rgba(255, 255, 255, 0.3);
    }

    .logo-container {
      display: flex;
      align-items: center;
    }

    .logo {
      width: 50px;
      height: 50px;
      background: rgba(255, 255, 255, 0.2);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-right: 12px;
      border: 2px solid rgba(255, 255, 255, 0.3);
      flex-shrink: 0;
    }

    .logo img {
      width: 30px;
      height: 30px;
      filter: brightness(0) invert(1);
    }

    .office-title {
      text-align: left;
    }

    .office-title h1 {
      font-size: 1rem;
      font-weight: 600;
      margin-bottom: 2px;
      line-height: 1.2;
    }

    .office-title h2 {
      font-size: 0.75rem;
      font-weight: 400;
      opacity: 0.9;
      margin: 0;
      line-height: 1.2;
    }

    .sidebar-menu {
      padding: 20px 0;
    }

    .sidebar-menu .nav-link {
      color: rgba(255, 255, 255, 0.8);
      padding: 12px 20px;
      border-left: 3px solid transparent;
      transition: all 0.3s;
      display: flex;
      align-items: center;
      font-size: 0.9rem;
    }

    .sidebar-menu .nav-link:hover,
    .sidebar-menu .nav-link.active {
      color: white;
      background: rgba(255, 255, 255, 0.1);
      border-left-color: white;
    }

    .sidebar-menu .nav-link i {
      margin-right: 10px;
      width: 20px;
      text-align: center;
      flex-shrink: 0;
      font-size: 1rem;
    }

    /* Sidebar Dropdown Styles - UPDATED */
    .sidebar-dropdown {
      position: relative;
    }

    .sidebar-dropdown .nav-link {
      display: flex;
      align-items: center;
    }

    /* Remove arrow icons */
    .sidebar-dropdown .dropdown-arrow {
      display: none;
      /* Hide all arrow icons */
    }

    /* Main dropdown menu */
    .dropdown-menu-sidebar {
      position: absolute;
      top: 0;
      left: 100%;
      min-width: 200px;
      background: linear-gradient(180deg,
          var(--primary-dark-blue),
          #1a5cb8);
      border-radius: 0 5px 5px 0;
      padding: 10px 0;
      opacity: 0;
      visibility: hidden;
      transform: translateX(-10px);
      transition: all 0.3s ease;
      z-index: 1001;
      box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.2);
    }

    /* Show main dropdown when hovering over Legislation */
    .sidebar-dropdown:hover>.dropdown-menu-sidebar {
      opacity: 1;
      visibility: visible;
      transform: translateX(0);
    }

    /* Individual dropdown items */
    .dropdown-menu-sidebar .dropdown-item {
      color: rgba(255, 255, 255, 0.8);
      padding: 10px 20px;
      font-size: 0.85rem;
      transition: all 0.2s ease;
      display: flex;
      align-items: center;
      text-decoration: none;
      position: relative;
    }

    .dropdown-menu-sidebar .dropdown-item:hover,
    .dropdown-menu-sidebar .dropdown-item.active {
      color: white;
      background: rgba(255, 255, 255, 0.1);
    }

    .dropdown-menu-sidebar .dropdown-item i {
      margin-right: 10px;
      width: 20px;
      text-align: center;
    }

    /* Nested dropdown for Ordinance - UPDATED */
    .dropdown-menu-sidebar .sidebar-dropdown {
      position: relative;
    }

    /* Ordinance submenu - initially hidden */
    .dropdown-menu-sidebar .dropdown-menu-sidebar {
      position: absolute;
      top: -10px;
      left: 100%;
      opacity: 0;
      visibility: hidden;
      transform: translateX(-10px);
      transition: all 0.3s ease;
    }

    /* Show Ordinance submenu ONLY when hovering over the Ordinance item */
    .dropdown-menu-sidebar .sidebar-dropdown:hover>.dropdown-menu-sidebar {
      opacity: 1;
      visibility: visible;
      transform: translateX(0);
    }

    /* Sidebar Overlay for Mobile */
    .sidebar-overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.5);
      z-index: 999;
      opacity: 0;
      visibility: hidden;
      transition: all 0.3s ease;
    }

    .sidebar-overlay.active {
      opacity: 1;
      visibility: visible;
    }

    /* Main Content Styles */
    .main-content {
      margin-left: var(--sidebar-width);
      padding: 20px;
      transition: all 0.3s ease;
      min-height: 100vh;
    }

    .navbar {
      background: white;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
      margin-bottom: 20px;
      min-height: 60px;
      position: relative;
      z-index: 998;
    }

    /* Fix navbar for mobile */
    .navbar-toggler {
      border: none;
      background: transparent;
      font-size: 1.2rem;
      color: var(--primary-blue);
      padding: 8px 12px;
      border-radius: 5px;
      transition: all 0.3s ease;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .navbar-toggler:hover {
      background: #f8f9fa;
    }

    .navbar-toggler:focus {
      outline: none;
      box-shadow: none;
    }

    .dropdown-menu {
      position: absolute;
      right: 15px;
      left: auto;
      top: 100%;
      margin-top: 5px;
      border: none;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
      border-radius: 8px;
      min-width: 200px;
      z-index: 1001;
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

    /* Ensure proper positioning of dropdown on mobile */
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
        position: absolute !important;
        right: 0 !important;
        left: auto !important;
        top: 100% !important;
        margin-top: 5px !important;
        min-width: 200px !important;
        z-index: 1001 !important;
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
        top: 70px !important;
        right: 15px !important;
        left: auto !important;
        width: calc(100vw - 30px) !important;
        max-width: 280px !important;
        margin-top: 0 !important;
      }

      .nav-link.dropdown-toggle .d-none.d-sm-inline {
        display: inline !important;
      }
    }

    /* Mobile Responsive */
    @media (max-width: 768px) {
      .sidebar {
        width: 70px;
        overflow: hidden;
      }

      .sidebar:hover {
        width: var(--sidebar-width);
      }

      .office-title,
      .sidebar-menu .nav-link span {
        display: none;
      }

      .sidebar:hover .office-title,
      .sidebar:hover .sidebar-menu .nav-link span {
        display: block;
      }

      .main-content {
        margin-left: 70px;
      }

      .sidebar-menu .nav-link {
        text-align: center;
        border-left: none;
        border-bottom: 3px solid transparent;
        padding: 15px 10px;
        justify-content: center;
        font-size: 0.8rem;
      }

      .sidebar-menu .nav-link i {
        margin-right: 0;
        font-size: 1.1rem;
      }

      .sidebar:hover .sidebar-menu .nav-link {
        text-align: left;
        border-left: 3px solid transparent;
        border-bottom: none;
        padding: 12px 20px;
        justify-content: flex-start;
        font-size: 0.9rem;
      }

      .sidebar:hover .sidebar-menu .nav-link i {
        margin-right: 10px;
        font-size: 1rem;
      }

      /* Adjust dropdown positioning on hover */
      .sidebar:hover .dropdown-menu-sidebar {
        left: 100%;
        top: 0;
      }

      /* Mobile: Show nested dropdown when parent is clicked/tapped */
      .sidebar.mobile-open .dropdown-menu-sidebar {
        position: relative !important;
        left: 0 !important;
        top: 0 !important;
        width: 100% !important;
        background: rgba(255, 255, 255, 0.1) !important;
        box-shadow: none !important;
        border-radius: 0 !important;
        padding-left: 20px !important;
      }

      .sidebar:not(.mobile-open) .dropdown-menu-sidebar {
        display: none !important;
      }
    }

    @media (max-width: 576px) {
      .main-content {
        padding: 15px;
        margin-left: 0 !important;
      }

      .sidebar {
        transform: translateX(-100%);
        width: 280px;
        z-index: 1000;
      }

      .sidebar.mobile-open {
        transform: translateX(0);
      }

      .sidebar-close {
        display: flex;
      }

      .office-title {
        display: block !important;
      }

      .sidebar-menu .nav-link span {
        display: inline-block !important;
      }

      .sidebar-menu .nav-link {
        text-align: left;
        padding: 12px 20px;
        justify-content: flex-start;
        font-size: 0.9rem;
      }

      .sidebar-menu .nav-link i {
        margin-right: 10px;
        font-size: 1rem;
      }

      .navbar {
        margin-bottom: 15px;
        padding: 0 15px;
      }

      .navbar .container-fluid {
        min-height: 60px;
      }

      .nav-link.dropdown-toggle {
        padding: 8px 12px;
        font-size: 0.9rem;
      }

      .nav-link.dropdown-toggle i {
        font-size: 1rem;
        margin-right: 6px;
      }

      .nav-link.dropdown-toggle .d-none.d-sm-inline {
        display: none !important;
      }
    }

    /* Fix for dropdown animations */
    .dropdown-menu {
      display: none;
      animation: fadeInDown 0.2s ease-out;
    }

    .dropdown-menu.show {
      display: block;
    }

    /* Ensure proper dropdown positioning */
    .navbar-nav .dropdown-menu {
      position: absolute;
    }

    /* Sidebar Toggle Styles */
    .sidebar-toggle {
      position: fixed;
      top: 70px;
      left: var(--sidebar-width);
      z-index: 1001;
      background: var(--primary-blue);
      color: white;
      border: none;
      width: 24px;
      height: 24px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
      transform: translateX(-50%);
    }

    .sidebar-toggle:hover {
      background: var(--primary-dark-blue);
      transform: translateX(-50%) scale(1.1);
    }

    .sidebar-toggle i {
      font-size: 12px;
      transition: transform 0.3s ease;
    }

    /* When sidebar is collapsed */
    .sidebar.collapsed~.main-content {
      margin-left: 0;
    }

    .sidebar.collapsed {
      transform: translateX(-100%);
    }

    .sidebar.collapsed~.sidebar-toggle {
      left: 0;
      transform: translateX(0);
    }

    .sidebar.collapsed~.sidebar-toggle i {
      transform: rotate(180deg);
    }

    .sidebar.collapsed~.sidebar-toggle:hover {
      transform: translateX(0) scale(1.1);
    }

    /* Mobile adjustments for sidebar toggle */
    @media (max-width: 576px) {
      .sidebar-toggle {
        display: none;
        /* Hide toggle button on mobile */
      }

      .sidebar:not(.mobile-open) {
        transform: translateX(-100%);
      }

      .sidebar:not(.mobile-open)~.main-content {
        margin-left: 0 !important;
      }
    }

    /* Ensure smooth transitions */
    .sidebar,
    .main-content,
    .sidebar-toggle {
      transition: all 0.3s ease;
    }
  </style>

  <!-- Global CSRF-aware AJAX setup -->
  <script>
    (function() {
      var token = document.querySelector('meta[name="csrf-token"]');
      if (!token) return;
      var csrfToken = token.getAttribute('content');

      if (window.jQuery) {
        jQuery.ajaxSetup({
          headers: {
            'X-CSRF-Token': csrfToken
          }
        });
      }

      window.getCsrfToken = function() {
        return csrfToken;
      };
    })();
  </script>
</head>

<body>
  <!-- Sidebar Overlay -->
  <div class="sidebar-overlay" id="sidebarOverlay"></div>

  <!-- Sidebar -->
  <div class="sidebar" id="sidebar">
    <div class="sidebar-header">
      <button class="sidebar-close" id="sidebarClose">
        <i class="fas fa-times"></i>
      </button>
      <div class="logo-container">
        <div class="logo">
          <!-- Replace this with your actual logo -->
          <img src="/images/logo.jpg" alt="Office Logo" />
        </div>
        <div class="office-title">
          <h1>OFFICE OF THE CITY MAYOR</h1>
          <h2>TRACKING SYSTEM</h2>
        </div>
      </div>
    </div>
    <nav class="sidebar-menu">
      <ul class="nav flex-column">
        <li class="nav-item">
          <a class="nav-link <?php echo ($currentPage == 'dashboard') ? 'active' : ''; ?>" href="/dashboard">
            <i class="fas fa-tachometer-alt"></i>
            <span>DASHBOARD</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php echo ($currentPage == 'incoming-communication') ? 'active' : ''; ?>" href="/communication">
            <i class="fas fa-envelope"></i>
            <span>INCOMING COMMUNICATION</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php echo ($currentPage == 'executive-orders') ? 'active' : ''; ?>" href="/executive-orders">
            <i class="fas fa-file-contract"></i>
            <span>EXECUTIVE ORDERS</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php echo ($currentPage == 'office-orders') ? 'active' : ''; ?>" href="/office-orders">
            <i class="fas fa-file-signature"></i>
            <span>OFFICE ORDERS</span>
          </a>
        </li>
        <!-- Legislation Dropdown -->
        <li class="nav-item sidebar-dropdown">
          <a class="nav-link <?php
                              // Check if current page is any of the legislations pages
                              $legislationPages = [
                                'resolutions',
                                'general',
                                'appropriation',
                                'tax',
                                'incoming-received-documents',
                                'endorsement-to-sp',
                                'agreements'
                              ];
                              echo (in_array($currentPage, $legislationPages)) ? 'active' : '';
                              ?>">
            <i class="fas fa-gavel"></i>
            <span>LEGISLATIONS</span>
          </a>
          <!-- First Level Dropdown -->
          <div class="dropdown-menu-sidebar">
            <a class="dropdown-item <?php echo ($currentPage == 'resolutions') ? 'active' : ''; ?>" href="/resolutions">
              <i class="fas fa-file-alt"></i> Resolutions
            </a>
            <!-- Ordinance with nested dropdown -->
            <div class="sidebar-dropdown">
              <a class="dropdown-item <?php
                                      $ordinancePages = [
                                        'general',
                                        'appropriation',
                                        'tax'
                                      ];
                                      echo (in_array($currentPage, $ordinancePages)) ? 'active' : '';
                                      ?>">
                <i class="fas fa-file-invoice"></i> Ordinance
              </a>
              <!-- Second Level Dropdown for Ordinance - Initially hidden -->
              <div class="dropdown-menu-sidebar">
                <a class="dropdown-item <?php echo ($currentPage == 'general') ? 'active' : ''; ?>" href="/general">
                  <i class="fas fa-file"></i> General
                </a>
                <a class="dropdown-item <?php echo ($currentPage == 'appropriation') ? 'active' : ''; ?>" href="/appropriation">
                  <i class="fas fa-money-bill-wave"></i> Appropriation
                </a>
                <a class="dropdown-item <?php echo ($currentPage == 'tax') ? 'active' : ''; ?>" href="/tax">
                  <i class="fas fa-percentage"></i> Tax
                </a>
              </div>
            </div>
            <!-- Disable for now -->
            <a class="dropdown-item <?php echo ($currentPage == 'incoming-received-documents') ? 'active' : ''; ?>" href="/incoming-received-documents">
              <i class="fas fa-file-import"></i> Incoming Received Documents
            </a>
            <a class="dropdown-item <?php echo ($currentPage == 'endorsement-to-sp') ? 'active' : ''; ?>" href="/endorsement-to-sp">
              <i class="fas fa-share-square"></i> Endorsement to SP
            </a>
            <a class="dropdown-item <?php echo ($currentPage == 'agreements') ? 'active' : ''; ?>" href="/agreements">
              <i class="fas fa-handshake"></i> Agreements
            </a>
          </div>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php echo ($currentPage == 'outgoing-documents') ? 'active' : ''; ?>" href="/outgoing-documents">
            <i class="fas fa-paper-plane"></i>
            <span>OUTGOING DOCUMENTS</span>
          </a>
        </li>
      </ul>
    </nav>
  </div>

  <!-- Sidebar Toggle Button (MOVED OUTSIDE SIDEBAR) -->
  <button class="sidebar-toggle" id="sidebarToggle">
    <i class="fas fa-chevron-left"></i>
  </button>

  <!-- Main Content -->
  <div class="main-content">

    <script>
      document.addEventListener('DOMContentLoaded', function() {
        // Mobile sidebar functionality
        const sidebar = document.getElementById("sidebar");
        const sidebarOverlay = document.getElementById("sidebarOverlay");
        const mobileMenuBtn = document.getElementById("mobileMenuBtn");
        const sidebarClose = document.getElementById("sidebarClose");
        const sidebarToggle = document.getElementById("sidebarToggle");

        // Check if elements exist
        if (!sidebar) return;

        // Toggle sidebar collapse/expand
        function toggleSidebar() {
          sidebar.classList.toggle("collapsed");

          // Update toggle button icon rotation
          if (sidebarToggle) {
            const icon = sidebarToggle.querySelector("i");
            if (sidebar.classList.contains("collapsed")) {
              icon.style.transform = "rotate(180deg)";
            } else {
              icon.style.transform = "rotate(0deg)";
            }
          }
        }

        function openSidebar() {
          sidebar.classList.add("mobile-open");
          if (sidebarOverlay) {
            sidebarOverlay.classList.add("active");
          }
          document.body.style.overflow = "hidden";
        }

        function closeSidebar() {
          sidebar.classList.remove("mobile-open");
          if (sidebarOverlay) {
            sidebarOverlay.classList.remove("active");
          }
          document.body.style.overflow = "";
        }

        // Event listeners for sidebar
        if (mobileMenuBtn) {
          mobileMenuBtn.addEventListener("click", openSidebar);
        }
        if (sidebarClose) {
          sidebarClose.addEventListener("click", closeSidebar);
        }
        if (sidebarOverlay) {
          sidebarOverlay.addEventListener("click", closeSidebar);
        }
        if (sidebarToggle) {
          sidebarToggle.addEventListener("click", toggleSidebar);
        }

        // Close sidebar when clicking on a link (for mobile)
        document.querySelectorAll(".sidebar-menu .nav-link").forEach((link) => {
          link.addEventListener("click", function() {
            if (window.innerWidth <= 576) {
              closeSidebar();
            }
          });
        });

        // Close sidebar when clicking on dropdown items (for mobile)
        document.querySelectorAll(".dropdown-menu-sidebar .dropdown-item").forEach((link) => {
          link.addEventListener("click", function(e) {
            if (window.innerWidth <= 576) {
              closeSidebar();
            }
          });
        });

        // Mobile touch support for nested dropdowns
        document.querySelectorAll('.dropdown-menu-sidebar .sidebar-dropdown > .dropdown-item').forEach((item) => {
          item.addEventListener('click', function(e) {
            if (window.innerWidth <= 768 && sidebar.classList.contains('mobile-open')) {
              e.preventDefault();
              e.stopPropagation();

              // Toggle the nested dropdown
              const nestedDropdown = this.parentElement.querySelector('.dropdown-menu-sidebar');
              if (nestedDropdown) {
                const isVisible = nestedDropdown.style.display === 'block';
                document.querySelectorAll('.dropdown-menu-sidebar .dropdown-menu-sidebar').forEach((dropdown) => {
                  dropdown.style.display = 'none';
                });

                if (!isVisible) {
                  nestedDropdown.style.display = 'block';
                }
              }
            }
          });
        });

        // Close sidebar when window is resized to desktop size
        window.addEventListener("resize", function() {
          if (window.innerWidth > 576) {
            closeSidebar();
          }

          // Ensure sidebar is expanded by default on desktop
          if (window.innerWidth > 768 && sidebar.classList.contains("collapsed")) {
            sidebar.classList.remove("collapsed");
            if (sidebarToggle) {
              const icon = sidebarToggle.querySelector("i");
              icon.style.transform = "rotate(0deg)";
            }
          }
        });
      });
    </script>