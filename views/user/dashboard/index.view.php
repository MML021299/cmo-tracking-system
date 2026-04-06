<?php
$currentPage = 'dashboard';
$pageTitle = 'Dashboard';
$pageIcon = 'tachometer-alt';

require base_path('views/partials/sidebar/sidebar.php');
require base_path('views/partials/navbar/navbar.php');
require base_path('views/partials/head.php');
?>

<style>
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

  .content-area {
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    min-height: 400px;
  }
</style>

<body>
  <!-- Content Area -->
  <div class="content-area">
    <div class="text-center py-5">
      <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
      <h4 class="text-muted">Welcome to Dashboard</h4>
      <p class="text-muted">
        This is a blank dashboard page. Content will be added later.
      </p>
    </div>
  </div>
  </div> <!-- Close .main-content div from sidebar.php -->

  <!-- Bootstrap JS and dependencies -->
  <!-- <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.min.js"></script> -->

  <!-- Sidebar JavaScript -->
  <script src="sidebar.js"></script>

  <script>
    // Function to set active state based on current page (for reference)
    function setActiveSidebarItem() {
      // Get current page filename
      const currentPage = window.location.pathname.split("/").pop();

      // Remove active class from all sidebar items
      document.querySelectorAll(".sidebar-menu .nav-link").forEach((link) => {
        link.classList.remove("active");
      });

      // Add active class to the current page's sidebar item
      const sidebarLinks = document.querySelectorAll(
        ".sidebar-menu .nav-link"
      );
      sidebarLinks.forEach((link) => {
        const href = link.getAttribute("href");
        if (href === currentPage) {
          link.classList.add("active");
        }
      });

      // Special case for dashboard since it's the default
      if (currentPage === "dashboard.php" || currentPage === "") {
        const dashboardLink = document.querySelector(
          '.sidebar-menu .nav-link[href="dashboard.php"]'
        );
        if (dashboardLink) {
          dashboardLink.classList.add("active");
        }
      }
    }

    // Set active sidebar item on page load (PHP handles this, but keeping as backup)
    document.addEventListener("DOMContentLoaded", function() {
      // PHP already handles active state, but we can keep this as backup
      // setActiveSidebarItem();
    });
  </script>
</body>

</html>