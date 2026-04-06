// Mobile sidebar functionality
const sidebar = document.getElementById("sidebar");
const sidebarOverlay = document.getElementById("sidebarOverlay");
const mobileMenuBtn = document.getElementById("mobileMenuBtn");
const sidebarClose = document.getElementById("sidebarClose");
const sidebarToggle = document.getElementById("sidebarToggle");

// Toggle sidebar collapse/expand
function toggleSidebar() {
  sidebar.classList.toggle("collapsed");

  // Update toggle button icon rotation
  const icon = sidebarToggle.querySelector("i");
  if (sidebar.classList.contains("collapsed")) {
    icon.style.transform = "rotate(180deg)";
  } else {
    icon.style.transform = "rotate(0deg)";
  }
}

function openSidebar() {
  sidebar.classList.add("mobile-open");
  sidebarOverlay.classList.add("active");
  document.body.style.overflow = "hidden";
}

function closeSidebar() {
  sidebar.classList.remove("mobile-open");
  sidebarOverlay.classList.remove("active");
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
  link.addEventListener("click", function () {
    if (window.innerWidth <= 576) {
      closeSidebar();
    }
  });
});

// Close sidebar when window is resized to desktop size
window.addEventListener("resize", function () {
  if (window.innerWidth > 576) {
    closeSidebar();
  }

  // Ensure sidebar is expanded by default on desktop
  if (window.innerWidth > 768 && sidebar.classList.contains("collapsed")) {
    sidebar.classList.remove("collapsed");
    if (sidebarToggle) {
      sidebarToggle.querySelector("i").className = "fas fa-chevron-left";
    }
  }
});

// Prevent sidebar overlay from interfering with dropdown
if (sidebarOverlay) {
  sidebarOverlay.addEventListener("click", function (e) {
    if (e.target === sidebarOverlay) {
      closeSidebar();
    }
  });
}