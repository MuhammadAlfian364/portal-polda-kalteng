document.addEventListener("DOMContentLoaded", function () {
  // Theme Toggle
  const themeToggle = document.getElementById("themeToggle");
  const themeIcon = themeToggle.querySelector("i");
  const html = document.documentElement;

  // Check for saved theme in localStorage or system preference
  const savedTheme = localStorage.getItem("theme");
  const prefersDark = window.matchMedia("(prefers-color-scheme: dark)").matches;

  // Set initial theme
  const initialTheme = savedTheme || (prefersDark ? "dark" : "light");
  setTheme(initialTheme);

  // Toggle theme
  themeToggle.addEventListener("click", () => {
    const newTheme =
      html.getAttribute("data-theme") === "dark" ? "light" : "dark";
    setTheme(newTheme);
    localStorage.setItem("theme", newTheme);
  });

  function setTheme(theme) {
    if (theme === "dark") {
      html.setAttribute("data-theme", "dark");
      themeIcon.className = "bi bi-sun";
      themeToggle.style.borderColor = "#DFD0B8";
      themeToggle.style.color = "#DFD0B8";
    } else {
      html.setAttribute("data-theme", "light");
      themeIcon.className = "bi bi-moon";
      themeToggle.style.borderColor = "#DFD0B8";
      themeToggle.style.color = "#DFD0B8";
    }
  }

  // Sidebar Toggle for mobile
  const sidebarToggle = document.querySelector("#sidebarToggle");
  const sidebar = document.querySelector(".sidebar");

  if (sidebarToggle) {
    sidebarToggle.addEventListener("click", () => {
      sidebar.classList.toggle("show");
      // Add overlay for mobile
      if (window.innerWidth < 992) {
        if (sidebar.classList.contains("show")) {
          createOverlay();
        } else {
          removeOverlay();
        }
      }
    });
  }

  // Improved sidebar handling for better UX
  window.addEventListener("resize", () => {
    if (window.innerWidth >= 992 && sidebar.classList.contains("show")) {
      sidebar.classList.remove("show");
      removeOverlay();
    }
  });

  // Create overlay for mobile sidebar
  function createOverlay() {
    const overlay = document.createElement("div");
    overlay.className = "sidebar-overlay";
    overlay.style.cssText = `
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0, 0, 0, 0.5);
      z-index: 999;
      backdrop-filter: blur(2px);
    `;
    overlay.addEventListener("click", () => {
      sidebar.classList.remove("show");
      removeOverlay();
    });
    document.body.appendChild(overlay);
    document.body.style.overflow = "hidden";
  }

  function removeOverlay() {
    const overlay = document.querySelector(".sidebar-overlay");
    if (overlay) {
      overlay.remove();
      document.body.style.overflow = "";
    }
  }

  // Confirm Delete
  document
    .querySelectorAll('a[href*="hapus"], button[data-action="delete"]')
    .forEach((element) => {
      element.addEventListener("click", function (e) {
        const confirmMsg =
          this.getAttribute("data-confirm") || "Yakin ingin menghapus?";
        if (!confirm(confirmMsg)) {
          e.preventDefault();
        }
      });
    });

  // Flash Alert Auto Close
  setTimeout(() => {
    const alerts = document.querySelectorAll(".alert");
    alerts.forEach((alert) => {
      alert.style.transition = "opacity 0.5s ease";
      alert.style.opacity = "0";
      setTimeout(() => {
        if (alert.parentNode) {
          alert.remove();
        }
      }, 500);
    });
  }, 5000);

  // Form submission animation
  document.querySelectorAll("form").forEach((form) => {
    form.addEventListener("submit", function () {
      const submitBtn = this.querySelector('button[type="submit"]');
      if (submitBtn) {
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<span class="loading"></span> Memproses...';
        submitBtn.disabled = true;

        // Re-enable after 5 seconds in case of error
        setTimeout(() => {
          submitBtn.innerHTML = originalText;
          submitBtn.disabled = false;
        }, 5000);
      }
    });
  });

  // Responsive table enhancements
  const tables = document.querySelectorAll("table");
  tables.forEach((table) => {
    if (
      !table.classList.contains("table-responsive") &&
      window.innerWidth < 768
    ) {
      const wrapper = document.createElement("div");
      wrapper.className = "table-responsive";
      table.parentNode.insertBefore(wrapper, table);
      wrapper.appendChild(table);
    }
  });

  // Touch device optimizations
  if ("ontouchstart" in window) {
    document.body.classList.add("touch-device");

    // Add touch feedback for buttons
    document.querySelectorAll(".btn, .nav-link").forEach((element) => {
      element.addEventListener("touchstart", function () {
        this.classList.add("active");
      });

      element.addEventListener("touchend", function () {
        this.classList.remove("active");
      });
    });
  }

  // Keyboard navigation for accessibility
  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape" && sidebar && sidebar.classList.contains("show")) {
      sidebar.classList.remove("show");
      removeOverlay();
    }
  });

  // Auto-focus search inputs
  const searchInputs = document.querySelectorAll(
    'input[type="search"], input[placeholder*="cari"]'
  );
  searchInputs.forEach((input) => {
    input.addEventListener("focus", function () {
      this.select();
    });
  });
});
