document.addEventListener("DOMContentLoaded", function () {
  // Theme Toggle Functionality
  const toggle = document.getElementById("themeToggle");
  if (toggle) {
    const icon = toggle.querySelector("i");
    const html = document.documentElement;

    // Check for saved theme in localStorage or system preference
    const savedTheme = localStorage.getItem("theme");
    const prefersDark = window.matchMedia(
      "(prefers-color-scheme: dark)"
    ).matches;

    // Set initial theme
    const initialTheme = savedTheme || (prefersDark ? "dark" : "light");
    setTheme(initialTheme);

    // Toggle theme
    toggle.addEventListener("click", () => {
      const newTheme =
        html.getAttribute("data-theme") === "dark" ? "light" : "dark";
      setTheme(newTheme);
      localStorage.setItem("theme", newTheme);
    });

    function setTheme(theme) {
      if (theme === "dark") {
        html.setAttribute("data-theme", "dark");
        icon.className = "bi bi-sun";
        toggle.style.borderColor = "#DFD0B8";
        toggle.style.color = "#DFD0B8";
      } else {
        html.setAttribute("data-theme", "light");
        icon.className = "bi bi-moon";
        toggle.style.borderColor = "#948979";
        toggle.style.color = "#948979";
      }
    }
  }

  // Navbar Scroll Effect
  const navbar = document.querySelector(".navbar");
  if (navbar) {
    window.addEventListener("scroll", () => {
      if (window.scrollY > 50) {
        navbar.classList.add("scrolled");
      } else {
        navbar.classList.remove("scrolled");
      }
    });
  }

  // Animate elements on scroll
  const animateOnScroll = () => {
    const elements = document.querySelectorAll(".animate-fade-in");
    elements.forEach((el) => {
      const rect = el.getBoundingClientRect();
      if (rect.top < window.innerHeight - 100) {
        el.style.opacity = 1;
        el.style.transform = "translateY(0)";
      }
    });
  };

  // Trigger on load and scroll
  animateOnScroll();
  window.addEventListener("scroll", animateOnScroll);

  // Form Validation and Loading
  const forms = document.querySelectorAll("form");
  forms.forEach((form) => {
    // Add form validation
    const inputs = form.querySelectorAll("input[required], textarea[required]");
    inputs.forEach((input) => {
      input.addEventListener("blur", validateField);
      input.addEventListener("input", clearValidation);
    });

    form.addEventListener("submit", function (e) {
      if (!validateForm(this)) {
        e.preventDefault();
        return;
      }

      const submitBtn = this.querySelector('button[type="submit"]');
      if (submitBtn) {
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<span class="loading"></span> Mengirim...';
        submitBtn.disabled = true;

        // Re-enable after 5 seconds if form doesn't submit
        setTimeout(() => {
          submitBtn.innerHTML = originalText;
          submitBtn.disabled = false;
        }, 5000);
      }
    });
  });

  // Form validation functions
  function validateField(e) {
    const field = e.target;
    const value = field.value.trim();
    const fieldName = field.getAttribute("name");
    const errorElement = field.nextElementSibling;

    if (field.hasAttribute("required") && !value) {
      showError(field, `${fieldName} harus diisi`);
      return false;
    }

    if (field.type === "email" && value) {
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (!emailRegex.test(value)) {
        showError(field, "Format email tidak valid");
        return false;
      }
    }

    clearError(field);
    return true;
  }

  function validateForm(form) {
    let isValid = true;
    const requiredFields = form.querySelectorAll("[required]");

    requiredFields.forEach((field) => {
      if (!validateField({ target: field })) {
        isValid = false;
      }
    });

    return isValid;
  }

  function showError(field, message) {
    field.classList.add("is-invalid");
    let errorElement = field.nextElementSibling;

    if (!errorElement || !errorElement.classList.contains("invalid-feedback")) {
      errorElement = document.createElement("div");
      errorElement.className = "invalid-feedback";
      field.parentNode.appendChild(errorElement);
    }

    errorElement.textContent = message;
    errorElement.style.display = "block";
  }

  function clearError(field) {
    field.classList.remove("is-invalid");
    const errorElement = field.nextElementSibling;
    if (errorElement && errorElement.classList.contains("invalid-feedback")) {
      errorElement.style.display = "none";
    }
  }

  function clearValidation(e) {
    const field = e.target;
    if (field.classList.contains("is-invalid")) {
      clearError(field);
    }
  }

  // Smooth Scroll for anchor links
  document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
    anchor.addEventListener("click", function (e) {
      e.preventDefault();
      const target = document.querySelector(this.getAttribute("href"));
      if (target) {
        window.scrollTo({
          top: target.offsetTop - 80,
          behavior: "smooth",
        });
      }
    });
  });

  // Mobile Navigation Enhancement
  const navbarToggler = document.querySelector(".navbar-toggler");
  const navbarCollapse = document.querySelector(".navbar-collapse");

  if (navbarToggler && navbarCollapse) {
    navbarToggler.addEventListener("click", () => {
      navbarCollapse.classList.toggle("show");
    });

    // Close navbar when clicking outside
    document.addEventListener("click", (e) => {
      if (
        !navbarToggler.contains(e.target) &&
        !navbarCollapse.contains(e.target)
      ) {
        navbarCollapse.classList.remove("show");
      }
    });
  }

  // Lazy loading for images
  const lazyImages = document.querySelectorAll('img[loading="lazy"]');
  if ("IntersectionObserver" in window) {
    const imageObserver = new IntersectionObserver((entries, observer) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          const img = entry.target;
          img.classList.add("loaded");
          observer.unobserve(img);
        }
      });
    });

    lazyImages.forEach((img) => imageObserver.observe(img));
  } else {
    // Fallback for browsers without IntersectionObserver
    lazyImages.forEach((img) => {
      img.classList.add("loaded");
    });
  }

  // Google Maps Error Handling
  window.gm_authFailure = function () {
    const mapElement = document.getElementById("map");
    if (mapElement) {
      mapElement.innerHTML = `
        <div style="padding: 20px; text-align: center; background: #f8f9fa; border-radius: 12px;">
          <i class="bi bi-map" style="font-size: 3rem; color: #6c757d;"></i>
          <h4>Peta tidak dapat dimuat</h4>
          <p>Terjadi kesalahan dalam memuat peta Google Maps.</p>
          <a href="https://www.google.com/maps/place/Polda+Kalimantan+Tengah/@-2.210955,113.903175,15z/data=!4m6!3m5!1s0x0:0x0!8m2!3d-2.210955!4d113.903175!16s%2Fg%2F11b8z7z1f1?entry=ttu" 
             target="_blank" 
             class="btn btn-primary mt-2">
            Lihat di Google Maps
          </a>
        </div>
      `;
    }
  };

  // Initialize Google Maps if available
  if (typeof google !== "undefined" && typeof initMap === "function") {
    // Add error handling for Google Maps
    try {
      initMap();
    } catch (error) {
      console.error("Google Maps initialization error:", error);
      if (typeof gm_authFailure === "function") {
        gm_authFailure();
      }
    }
  }

  // Performance optimization: Defer non-critical JavaScript
  setTimeout(() => {
    // Load additional non-critical functionality here
  }, 3000);

  // Add skip link for accessibility
  const skipLink = document.createElement("a");
  skipLink.href = "#main-content";
  skipLink.className = "skip-link";
  skipLink.textContent = "Skip to main content";
  document.body.insertBefore(skipLink, document.body.firstChild);

  // Add main content id if not exists
  const mainContent = document.querySelector("main");
  if (mainContent && !mainContent.id) {
    mainContent.id = "main-content";
  }
});
