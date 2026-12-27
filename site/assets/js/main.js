// =========================================================
// Agni Systems PLC Static Demo JavaScript
// Small vanilla JS helpers only. No build tools required.
//
// Handover map:
// - Header/navbar helpers keep the sticky header and active menu state working.
// - Reveal helpers control scroll entrance animations.
// - Form helpers validate Contact and Billing demo forms.
// - Lottie helpers load JSON animations from data-lottie-logo attributes.
// - Slider helpers control the homepage hero and partner logo behavior.
// =========================================================

(function () {
  "use strict";

  // Unavailable destinations are deliberately inert in the portfolio demo.
  document.querySelectorAll('a[href="#"]').forEach((link) => {
    link.removeAttribute("href");
    link.removeAttribute("target");
    link.setAttribute("aria-disabled", "true");
    link.title = "Unavailable in demo";
  });

  const navbar = document.querySelector(".site-navbar");
  const topbar = document.querySelector(".topbar");
  const yearTarget = document.querySelector("[data-current-year]");
  const finderForms = document.querySelectorAll("[data-package-finder]");
  const reducedMotionQuery = window.matchMedia("(prefers-reduced-motion: reduce)");

  const cityAreas = {
    Dhaka: ["Gulshan", "Uttara", "Dhanmondi", "Mirpur", "Banani"],
    Narayanganj: ["Fatullah", "Chashara", "Siddhirganj"],
    Gazipur: ["Tongi", "Joydebpur", "Kaliakair"],
    Manikganj: ["Saturia", "Singair", "Manikganj Sadar"],
    Rajshahi: ["Boalia", "Motihar", "Rajpara"],
    Jessore: ["Jessore Sadar", "Chanchra", "New Market"],
    Khulna: ["Sonadanga", "Khalishpur", "Daulatpur"],
    Kushtia: ["Kushtia Sadar", "Kumarkhali", "Bheramara"],
    Bogura: ["Bogura Sadar", "Sherpur", "Shajahanpur"],
    Sirajganj: ["Sirajganj Sadar", "Ullapara", "Kazipur"],
    Barisal: ["Barisal Sadar", "Nathullabad", "Rupatali"],
    Rangpur: ["Rangpur Sadar", "Mithapukur", "Mahiganj"],
    Sylhet: ["Zindabazar", "Amberkhana", "Uposhohor"],
    Mymensingh: ["Mymensingh Sadar", "Charpara", "Town Hall"],
    Chittagong: ["Agrabad", "Nasirabad", "Halishahar"],
    "Cox's Bazar": ["Cox's Bazar Sadar", "Kolatoli", "Teknaf"],
    Thakurgaon: ["Thakurgaon Sadar", "Pirganj", "Ranisankail"]
  };

  // Header/Navbar Helpers
  function updateStickyHeaderMetrics() {
    const topbarHeight = topbar ? Math.ceil(topbar.getBoundingClientRect().height) : 0;
    const navbarHeight = navbar ? Math.ceil(navbar.getBoundingClientRect().height) : 0;

    if (topbarHeight) {
      document.documentElement.style.setProperty("--agni-topbar-height", `${topbarHeight}px`);
    }

    if (topbarHeight || navbarHeight) {
      document.documentElement.style.setProperty("--agni-sticky-header-height", `${topbarHeight + navbarHeight}px`);
    }
  }

  function setNavbarState() {
    const isScrolled = window.scrollY > 12;
    if (topbar) topbar.classList.toggle("topbar-scrolled", isScrolled);
    if (navbar) navbar.classList.toggle("navbar-scrolled", isScrolled);
    updateStickyHeaderMetrics();
  }

  function setActiveNavLink() {
    const currentFile = window.location.pathname.split("/").pop() || "index.html";
    document.querySelectorAll(".navbar .nav-link, .footer a").forEach((link) => {
      const href = link.getAttribute("href");
      if (!href || href.startsWith("#")) return;
      const hrefFile = href.split("#")[0];
      const hrefHash = href.includes("#") ? href.slice(href.indexOf("#")) : "";
      const currentHash = window.location.hash;
      if (hrefFile === currentFile && (!hrefHash || hrefHash === currentHash)) {
        link.classList.add("active");
        if (link.classList.contains("nav-link")) {
          link.setAttribute("aria-current", "page");
        }
      }
    });
  }

  // Reveal Animation Helpers
  function getRevealEffect(item) {
    if (item.dataset.animate) return item.dataset.animate;
    if (item.classList.contains("homepage-section-reveal")) return "section-up";
    if (item.classList.contains("partner-logo")) return "zoom-in";
    if (item.closest(".hero-section") || item.closest(".page-hero")) {
      return item.querySelector(".hero-visual, .image-panel, .phone-mockup") ? "fade-right" : "fade-left";
    }
    if (item.querySelector(".image-panel, .phone-mockup")) return "fade-right";
    if (item.querySelector(".solution-card, .service-tile, .package-card, .quick-action, .term-card")) return "fade-up";
    if (item.classList.contains("partner-row") || item.querySelector(".partner-logo")) return "zoom-in";
    if (item.classList.contains("text-lg-end")) return "fade-right";
    return "fade-up";
  }

  function getStaggerDelay(item) {
    const parent = item.parentElement;
    if (!parent) return 0;

    if (parent.classList.contains("partner-row")) {
      return Math.min(Array.from(parent.children).indexOf(item), 6) * 70;
    }

    const siblings = Array.from(parent.children).filter((child) => {
      return child.matches(".reveal, [data-animate]") || child.querySelector(".reveal, [data-animate]");
    });
    const index = Math.max(siblings.indexOf(item), 0);
    return Math.min(index, 4) * 90;
  }

  function isElementNearViewport(item) {
    const rect = item.getBoundingClientRect();
    const viewportHeight = window.innerHeight || document.documentElement.clientHeight;
    return rect.top < viewportHeight - 20 && rect.bottom > 0;
  }

  function revealItem(item) {
    item.classList.add("is-visible", "in-view");
    item.style.visibility = "visible";

    const delay = Number.parseInt(item.style.getPropertyValue("--agni-reveal-delay"), 10) || 0;
    window.setTimeout(() => {
      item.style.removeProperty("--agni-reveal-delay");
    }, delay + 700);
  }

  function setupRevealAnimations() {
    const homepageSections = document.body.classList.contains("home-page")
      ? Array.from(document.querySelectorAll("main > section:not(.agni-hero-slider)"))
      : [];
    homepageSections.forEach((section) => section.classList.add("homepage-section-reveal"));

    const items = Array.from(new Set([
      ...homepageSections,
      ...document.querySelectorAll(".reveal, [data-animate]"),
    ]));
    if (!items.length) return;

    try {
      const initiallyVisibleItems = new Set(items.filter(isElementNearViewport));

      items.forEach((item) => {
        const effect = getRevealEffect(item);
        const delay = item.dataset.animateDelay ? Number(item.dataset.animateDelay) * 80 : getStaggerDelay(item);

        item.dataset.animate = effect;
        item.classList.remove("wow", "animated", "fadeIn", "fadeInRight", "fadeInLeft", "fadeInUp", "zoomIn", "slideInRight", "slideInLeft");
        item.style.removeProperty("animation-delay");
        item.style.removeProperty("animation-name");
        item.style.removeProperty("visibility");

        if (initiallyVisibleItems.has(item)) {
          item.classList.add("is-visible", "in-view");
          item.style.visibility = "visible";
          item.style.removeProperty("--agni-reveal-delay");
        } else if (delay > 0) {
          item.style.setProperty("--agni-reveal-delay", `${Math.min(delay, 320)}ms`);
        } else {
          item.style.removeProperty("--agni-reveal-delay");
        }
      });

      document.body.classList.add("js-enabled");
      void document.body.offsetHeight;

      if (reducedMotionQuery.matches || !("IntersectionObserver" in window)) {
        items.forEach(revealItem);
        return;
      }

      const observer = new IntersectionObserver(
        (entries) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              revealItem(entry.target);
              observer.unobserve(entry.target);
            }
          });
        },
        { rootMargin: "0px 0px -8% 0px", threshold: 0.08 }
      );

      items.forEach((item) => {
        if (!initiallyVisibleItems.has(item)) {
          observer.observe(item);
        }
      });
    } catch (error) {
      document.body.classList.remove("js-enabled");
      items.forEach(revealItem);
    }
  }

    // Package Finder Demo
  function setupPackageFinder(form) {
    const citySelect = form.querySelector("[data-city-select]");
    const areaSelect = form.querySelector("[data-area-select]");
    const speedRange = form.querySelector("[data-speed-range]");
    const speedOutput = form.querySelector("[data-speed-output]");
    const result = form.querySelector("[data-finder-result]");

    function populateAreas() {
      if (!citySelect || !areaSelect) return;
      const city = citySelect.value;
      const areas = cityAreas[city] || ["Select a city first"];

      areaSelect.innerHTML = "";
      areas.forEach((area) => {
        const option = document.createElement("option");
        option.value = area;
        option.textContent = area;
        areaSelect.appendChild(option);
      });
    }

    function updateSpeedText() {
      if (speedRange && speedOutput) {
        speedOutput.textContent = `${speedRange.value} Mbps`;
      }
    }

    citySelect?.addEventListener("change", populateAreas);
    speedRange?.addEventListener("input", updateSpeedText);

    form.addEventListener("submit", (event) => {
      event.preventDefault();
      if (!result) return;

      const city = citySelect?.value || "your city";
      const area = areaSelect?.value || "selected area";
      const service = form.querySelector("[data-service-select]")?.value || "internet";
      const speed = speedRange?.value || "25";

      result.textContent = `Demo result: ${service} options around ${speed} Mbps can be reviewed for ${area}, ${city}. Availability is not checked in this preview.`;
      result.classList.add("show");
    });

    populateAreas();
    updateSpeedText();
  }

  // Shared Textarea Helper
  function setupAutoGrowTextareas() {
    document.querySelectorAll("[data-autogrow-textarea]").forEach((textarea) => {
      const grow = () => {
        textarea.style.height = "auto";
        textarea.style.height = `${textarea.scrollHeight}px`;
      };

      textarea.addEventListener("input", grow);
      window.addEventListener("resize", grow);
      grow();
    });
  }

  // Contact Form Validation
  function setupContactForms() {
    document.querySelectorAll("[data-contact-form]").forEach((form) => {
      const nameField = form.querySelector("#full-name");
      const phoneField = form.querySelector("#phone");
      const emailField = form.querySelector("#email");
      const serviceField = form.querySelector("#service");
      const message = form.querySelector("[data-form-message]");

      function getFeedback(field) {
        if (!field) return null;
        let feedback = field.parentElement?.querySelector(".invalid-feedback");
        if (!feedback) {
          feedback = document.createElement("div");
          feedback.className = "invalid-feedback";
          field.insertAdjacentElement("afterend", feedback);
        }
        return feedback;
      }

      function setFieldError(field, text) {
        const feedback = getFeedback(field);
        field?.classList.add("is-invalid");
        field?.setAttribute("aria-invalid", "true");
        if (feedback) feedback.textContent = text;
      }

      function clearFieldError(field) {
        const feedback = getFeedback(field);
        field?.classList.remove("is-invalid");
        field?.removeAttribute("aria-invalid");
        if (feedback) feedback.textContent = "";
      }

      function normalizePhoneValue(value) {
        const compact = value.trim().replace(/[\s().-]/g, "");
        if (!compact) return "";
        if (/^00\d{8,15}$/.test(compact)) return `+${compact.slice(2)}`;
        if (/^01\d{9}$/.test(compact)) return `+88${compact}`;
        if (/^8801\d{9}$/.test(compact)) return `+${compact}`;
        if (/^1\d{9}$/.test(compact)) return `+880${compact}`;
        return compact;
      }

      function isValidPhone(value) {
        const normalized = normalizePhoneValue(value);
        if (!normalized) return false;
        if (normalized.startsWith("+")) {
          return /^\+\d{8,15}$/.test(normalized);
        }
        return /^\d{8,15}$/.test(normalized);
      }

      function isValidEmail(value) {
        if (!value.trim()) return true;
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value.trim());
      }

      function validateForm() {
        let isValid = true;

        if (!nameField?.value.trim()) {
          setFieldError(nameField, "Name is required.");
          isValid = false;
        } else {
          clearFieldError(nameField);
        }

        if (!phoneField?.value.trim()) {
          setFieldError(phoneField, "Number is required.");
          isValid = false;
        } else if (!isValidPhone(phoneField.value)) {
          setFieldError(phoneField, "Enter a valid phone number. Bangladesh numbers can use 01XXXXXXXXX or +8801XXXXXXXXX.");
          isValid = false;
        } else {
          phoneField.value = normalizePhoneValue(phoneField.value);
          clearFieldError(phoneField);
        }

        if (!serviceField?.value) {
          setFieldError(serviceField, "Please choose a service type.");
          isValid = false;
        } else {
          clearFieldError(serviceField);
        }

        if (emailField?.value.trim() && !isValidEmail(emailField.value)) {
          setFieldError(emailField, "Enter a valid email address or leave this field empty.");
          isValid = false;
        } else {
          clearFieldError(emailField);
        }

        return isValid;
      }

      [nameField, phoneField, emailField].forEach((field) => {
        field?.addEventListener("input", () => clearFieldError(field));
      });

      phoneField?.addEventListener("blur", () => {
        if (phoneField.value.trim() && isValidPhone(phoneField.value)) {
          phoneField.value = normalizePhoneValue(phoneField.value);
          clearFieldError(phoneField);
        }
      });

      serviceField?.addEventListener("change", () => clearFieldError(serviceField));

      form.addEventListener("submit", (event) => {
        event.preventDefault();
        if (!message) return;

        if (!validateForm()) {
          message.textContent = "Please correct the highlighted fields and submit again.";
          message.classList.add("show", "is-error");
          return;
        }

        message.textContent = "Portfolio demo. No request was sent or saved.";
        message.classList.add("show");
        message.classList.remove("is-error");
      });
    });
  }

  // Billing Form Validation
  function setupBillingForms() {
    document.querySelectorAll("[data-billing-form]").forEach((form) => {
      const nameField = form.querySelector("#billingName");
      const customerIdField = form.querySelector("#customerId");
      const methodField = form.querySelector("#method");
      const transactionField = form.querySelector("#transactionId");
      const amountField = form.querySelector("#paymentAmount");
      const message = form.querySelector("[data-form-message]");

      function getFeedback(field) {
        if (!field) return null;
        let feedback = field.parentElement?.querySelector(".invalid-feedback");
        if (!feedback) {
          feedback = document.createElement("div");
          feedback.className = "invalid-feedback";
          field.insertAdjacentElement("afterend", feedback);
        }
        return feedback;
      }

      function setFieldError(field, text) {
        const feedback = getFeedback(field);
        field?.classList.add("is-invalid");
        field?.setAttribute("aria-invalid", "true");
        if (feedback) feedback.textContent = text;
      }

      function clearFieldError(field) {
        const feedback = getFeedback(field);
        field?.classList.remove("is-invalid");
        field?.removeAttribute("aria-invalid");
        if (feedback) feedback.textContent = "";
      }

      function hasValue(field) {
        return Boolean(field?.value.trim());
      }

      function sanitizeAmountValue(value) {
        return value.replace(/\D/g, "");
      }

      function validateForm() {
        let isValid = true;

        if (!hasValue(nameField)) {
          setFieldError(nameField, "Name is required.");
          isValid = false;
        } else {
          clearFieldError(nameField);
        }

        if (!hasValue(customerIdField)) {
          setFieldError(customerIdField, "Customer ID is required.");
          isValid = false;
        } else {
          clearFieldError(customerIdField);
        }

        if (!methodField?.value) {
          setFieldError(methodField, "Please choose a payment method.");
          isValid = false;
        } else {
          clearFieldError(methodField);
        }

        if (!hasValue(transactionField)) {
          setFieldError(transactionField, "Transaction ID is required.");
          isValid = false;
        } else {
          clearFieldError(transactionField);
        }

        if (!hasValue(amountField)) {
          setFieldError(amountField, "Amount is required.");
          isValid = false;
        } else if (!/^\d+$/.test(amountField.value.trim())) {
          setFieldError(amountField, "Use numbers only.");
          isValid = false;
        } else if (Number(amountField.value) <= 0) {
          setFieldError(amountField, "Enter a valid paid amount.");
          isValid = false;
        } else {
          clearFieldError(amountField);
        }

        return isValid;
      }

      [nameField, customerIdField, transactionField].forEach((field) => {
        field?.addEventListener("input", () => clearFieldError(field));
      });

      amountField?.addEventListener("beforeinput", (event) => {
        if (event.data && /\D/.test(event.data)) {
          event.preventDefault();
        }
      });

      amountField?.addEventListener("input", () => {
        const cleanedValue = sanitizeAmountValue(amountField.value);
        if (amountField.value !== cleanedValue) {
          amountField.value = cleanedValue;
        }
        clearFieldError(amountField);
      });

      methodField?.addEventListener("change", () => clearFieldError(methodField));

      form.addEventListener("submit", (event) => {
        event.preventDefault();
        if (!message) return;

        if (!validateForm()) {
          message.textContent = "Please correct the highlighted fields and submit again.";
          message.classList.add("show", "is-error");
          return;
        }

        message.textContent = "Portfolio demo. No payment was made and no details were sent or saved.";
        message.classList.add("show");
        message.classList.remove("is-error");
      });
    });
  }

  // Generic Demo Form Message
  function setupDemoForms() {
    document.querySelectorAll("[data-demo-form]").forEach((form) => {
      if (form.matches("[data-contact-form], [data-billing-form]")) return;
      form.addEventListener("submit", (event) => {
        event.preventDefault();
        const message = form.querySelector("[data-form-message]");
        if (message) {
          message.textContent = "Portfolio demo. No request was sent or saved.";
          message.classList.add("show");
        }
      });
    });
  }

  // Home Internet Registration Flow
  function setupHomeRegistrationFlow() {
    const root = document.querySelector("[data-home-registration-page]");
    const form = document.querySelector("[data-home-registration-form]");
    if (!root || !form) return;

    const stepSections = Array.from(form.querySelectorAll("[data-home-reg-step]"));
    const stepMarkers = Array.from(form.querySelectorAll("[data-home-step-marker]"));
    const nextButtons = Array.from(form.querySelectorAll("[data-home-next-step]"));
    const prevButtons = Array.from(form.querySelectorAll("[data-home-prev-step]"));
    const feedback = form.querySelector("[data-home-reg-feedback]");

    const packageSelectStep = form.querySelector('[data-home-package-select="step"]');
    const packageSelects = [packageSelectStep].filter(Boolean);
    const selectedPackageField = form.querySelector("[data-home-selected-package]");
    const sidePackageDisplay = form.querySelector("[data-home-package-side-display]");
    const stepPackagePreview = form.querySelector("[data-home-step-package-preview]");

    const summaryPackage = form.querySelector("[data-home-summary-package]");
    const summaryGroup = form.querySelector("[data-home-summary-group]");
    const summarySpeed = form.querySelector("[data-home-summary-speed]");
    const summaryPrice = form.querySelector("[data-home-summary-price]");

    const confirmPackage = form.querySelector("[data-home-confirm-package]");
    const confirmLocation = form.querySelector("[data-home-confirm-location]");
    const confirmArea = form.querySelector("[data-home-confirm-area]");
    const confirmMobile = form.querySelector("[data-home-confirm-mobile]");

    const cityField = form.querySelector("[data-home-location-city]");
    const areaField = form.querySelector("[data-home-location-area]");
    const areaHelper = form.querySelector("[data-home-area-helper]");
    const flatField = form.querySelector("#homeRegFlat");
    const roadField = form.querySelector("#homeRegRoad");

    const nameField = form.querySelector("#homeRegName");
    const emailField = form.querySelector("#homeRegEmail");
    const mobileField = form.querySelector("#homeRegMobile");

    const packageOptionMap = Object.create(null);
    packageSelectStep?.querySelectorAll("option").forEach((option) => {
      packageOptionMap[option.value] = {
        name: option.dataset.packageName || option.textContent.trim(),
        group: option.dataset.packageGroup || "",
        speed: option.dataset.packageSpeed || "",
        price: option.dataset.packagePrice || "",
        optionText: option.textContent.trim(),
      };
    });

    let locationAreas = {};
    try {
      const locationDataRaw = document.getElementById("homeRegLocationData")?.textContent || "{}";
      const parsedData = JSON.parse(locationDataRaw);
      if (parsedData && typeof parsedData === "object") {
        locationAreas = parsedData;
      }
    } catch (error) {
      locationAreas = {};
    }

    let legacyPackageMap = {};
    try {
      const legacyMapRaw = document.getElementById("homeRegLegacyPackageMap")?.textContent || "{}";
      const parsedLegacyMap = JSON.parse(legacyMapRaw);
      if (parsedLegacyMap && typeof parsedLegacyMap === "object") {
        legacyPackageMap = parsedLegacyMap;
      }
    } catch (error) {
      legacyPackageMap = {};
    }

    function clearFeedback() {
      if (!feedback) return;
      feedback.textContent = "";
      feedback.classList.remove("is-success");
      feedback.classList.add("is-hidden");
    }

    function setFeedback(message, success = false) {
      if (!feedback) return;
      feedback.textContent = message;
      feedback.classList.toggle("is-success", success);
      feedback.classList.remove("is-hidden");
    }

    function setFieldInvalid(field, message) {
      if (!field) return;
      field.classList.add("is-invalid");
      field.setCustomValidity(message || "Invalid field.");
    }

    function clearFieldInvalid(field) {
      if (!field) return;
      field.classList.remove("is-invalid");
      field.setCustomValidity("");
    }

    function clearValidationState() {
      [cityField, areaField, flatField, roadField, nameField, emailField, mobileField].forEach(clearFieldInvalid);
      packageSelects.forEach(clearFieldInvalid);
    }

    function showStep(step) {
      stepSections.forEach((section) => {
        section.classList.toggle("is-active", section.dataset.homeRegStep === String(step));
      });

      stepMarkers.forEach((marker) => {
        marker.classList.toggle("is-active", marker.dataset.homeStepMarker === String(step));
      });
    }

    function normalizePhoneValue(value) {
      const compact = String(value || "").trim().replace(/[^\d+]/g, "");
      if (!compact) return "";
      if (/^\+8801\d{9}$/.test(compact)) return compact;
      if (/^8801\d{9}$/.test(compact)) return `+${compact}`;
      if (/^01\d{9}$/.test(compact)) return `+88${compact}`;
      if (/^1\d{9}$/.test(compact)) return `+880${compact}`;
      return compact;
    }

    function isValidBangladeshPhone(value) {
      const normalized = normalizePhoneValue(value);
      return /^\+8801\d{9}$/.test(normalized) || /^01\d{9}$/.test(normalized);
    }

    function isValidEmail(value) {
      return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(String(value || "").trim());
    }

    function updatePackageSummary(packageId) {
      const details = packageOptionMap[packageId] || null;
      if (!details) return;

      if (selectedPackageField) selectedPackageField.value = details.name;
      if (sidePackageDisplay) sidePackageDisplay.textContent = details.optionText || details.name;
      if (stepPackagePreview) stepPackagePreview.textContent = details.optionText || details.name;
      if (summaryPackage) summaryPackage.textContent = details.name;
      if (summaryGroup) summaryGroup.textContent = details.group || "-";
      if (summarySpeed) {
        const speedValue = String(details.speed || "").trim();
        summarySpeed.textContent = speedValue && speedValue !== "-" ? `${speedValue} এমবিপিএস` : "-";
      }
      if (summaryPrice) summaryPrice.textContent = details.price || "-";
    }

    function syncPackageSelection(packageId) {
      if (!packageId || !packageOptionMap[packageId]) return;

      if (packageSelectStep && packageSelectStep.value !== packageId) {
        packageSelectStep.value = packageId;
      }

      updatePackageSummary(packageId);
      clearFeedback();
    }

    function populateAreaOptions(districtKey, preferredAreaId = "") {
      if (!areaField) return;
      const areas = Array.isArray(locationAreas[districtKey]) ? locationAreas[districtKey] : [];
      const hasDistrict = Boolean(districtKey);
      const placeholderText = hasDistrict ? "এলাকা নির্বাচন করুন" : "প্রথমে জেলা নির্বাচন করুন";

      areaField.innerHTML = "";
      areaField.disabled = !hasDistrict;

      const placeholder = document.createElement("option");
      placeholder.value = "";
      placeholder.textContent = placeholderText;
      placeholder.selected = true;
      areaField.appendChild(placeholder);

      areas.forEach((areaItem) => {
        const option = document.createElement("option");
        const value = String(areaItem.id || "");
        option.value = value;
        option.textContent = areaItem.label_bn || areaItem.name_bn || "";
        option.dataset.locationName = areaItem.name_bn || "";
        option.dataset.thanaName = areaItem.thana_bn || "";
        areaField.appendChild(option);
      });

      if (preferredAreaId && areas.some((item) => String(item.id) === String(preferredAreaId))) {
        areaField.value = String(preferredAreaId);
      } else {
        areaField.value = "";
      }

      if (areaHelper) {
        areaHelper.textContent = hasDistrict
          ? "জেলা অনুযায়ী বাস্তব সেবা-এলাকা তালিকা থেকে একটি এলাকা নির্বাচন করুন।"
          : "প্রথমে জেলা নির্বাচন করলে সংশ্লিষ্ট বাস্তব সেবা-এলাকা তালিকা এখানে দেখা যাবে।";
      }
    }

    function updateConfirmationSummary() {
      if (confirmPackage && summaryPackage) {
        confirmPackage.textContent = summaryPackage.textContent || "--";
      }

      if (confirmLocation && cityField) {
        const cityLabel = cityField.options[cityField.selectedIndex]?.textContent || "--";
        confirmLocation.textContent = cityLabel;
      }

      if (confirmArea && areaField) {
        const areaLabel = areaField.options[areaField.selectedIndex]?.textContent || "--";
        confirmArea.textContent = areaLabel;
      }

      if (confirmMobile && mobileField) {
        confirmMobile.textContent = mobileField.value.trim() || "--";
      }
    }

    function validateStepOne() {
      clearFieldInvalid(cityField);
      clearFieldInvalid(areaField);
      clearFieldInvalid(flatField);
      clearFieldInvalid(roadField);
      packageSelects.forEach(clearFieldInvalid);

      const selectedPackage = packageSelectStep?.value || "";
      if (!selectedPackage || !packageOptionMap[selectedPackage]) {
        packageSelects.forEach((select) => setFieldInvalid(select, "একটি প্যাকেজ নির্বাচন করুন।"));
        packageSelectStep?.reportValidity();
        return false;
      }

      if (!cityField?.value) {
        setFieldInvalid(cityField, "লোকেশন নির্বাচন করুন।");
        cityField.reportValidity();
        return false;
      }

      if (!areaField?.value) {
        setFieldInvalid(areaField, "এলাকা নির্বাচন করুন।");
        areaField.reportValidity();
        return false;
      }

      if (!flatField?.value.trim()) {
        setFieldInvalid(flatField, "ফ্ল্যাট / অ্যাপার্টমেন্ট নং লিখুন।");
        flatField?.reportValidity();
        return false;
      }

      if (!roadField?.value.trim()) {
        setFieldInvalid(roadField, "রোড নং লিখুন।");
        roadField?.reportValidity();
        return false;
      }

      return true;
    }

    function validateStepTwo() {
      [nameField, emailField, mobileField].forEach(clearFieldInvalid);

      if (!nameField?.value.trim()) {
        setFieldInvalid(nameField, "পূর্ণ নাম প্রদান করুন।");
        nameField?.reportValidity();
        return false;
      }

      if (!mobileField?.value.trim()) {
        setFieldInvalid(mobileField, "মোবাইল নম্বর প্রদান করুন।");
        mobileField?.reportValidity();
        return false;
      }

      if (!isValidBangladeshPhone(mobileField.value)) {
        setFieldInvalid(mobileField, "সঠিক মোবাইল নম্বর দিন (উদাহরণ: 01XXXXXXXXX)।");
        mobileField?.reportValidity();
        return false;
      }

      mobileField.value = normalizePhoneValue(mobileField.value);

      const emailValue = emailField?.value.trim() || "";
      if (emailValue && !isValidEmail(emailValue)) {
        setFieldInvalid(emailField, "সঠিক ইমেইল ঠিকানা দিন।");
        emailField?.reportValidity();
        return false;
      }

      return true;
    }

    packageSelectStep?.addEventListener("change", () => {
      clearFieldInvalid(packageSelectStep);
      syncPackageSelection(packageSelectStep.value);
    });

    cityField?.addEventListener("change", () => {
      clearFieldInvalid(cityField);
      populateAreaOptions(cityField.value);
      clearFieldInvalid(areaField);
      clearFeedback();
    });

    areaField?.addEventListener("change", () => {
      clearFieldInvalid(areaField);
      clearFeedback();
    });

    flatField?.addEventListener("input", () => clearFieldInvalid(flatField));
    roadField?.addEventListener("input", () => clearFieldInvalid(roadField));
    nameField?.addEventListener("input", () => clearFieldInvalid(nameField));
    emailField?.addEventListener("input", () => clearFieldInvalid(emailField));
    mobileField?.addEventListener("input", () => clearFieldInvalid(mobileField));
    mobileField?.addEventListener("blur", () => {
      if (mobileField.value.trim() && isValidBangladeshPhone(mobileField.value)) {
        mobileField.value = normalizePhoneValue(mobileField.value);
      }
    });

    nextButtons.forEach((button) => {
      button.addEventListener("click", () => {
        const step = Number(button.dataset.homeNextStep || 0);
        if (step === 1) {
          if (!validateStepOne()) return;
          showStep(2);
          clearFeedback();
        } else if (step === 2) {
          if (!validateStepOne() || !validateStepTwo()) return;
          updateConfirmationSummary();
          showStep(3);
          clearFeedback();
        }
      });
    });

    prevButtons.forEach((button) => {
      button.addEventListener("click", () => {
        const step = Number(button.dataset.homePrevStep || 1);
        showStep(step);
        clearFeedback();
      });
    });

    form.addEventListener("submit", (event) => {
      event.preventDefault();
      clearValidationState();

      if (!validateStepOne() || !validateStepTwo()) {
        setFeedback("অনুগ্রহ করে প্রয়োজনীয় তথ্যগুলো সঠিকভাবে পূরণ করুন।");
        return;
      }

      updateConfirmationSummary();
      showStep(3);
      setFeedback("ডেমো শেষ। কোনো আবেদন পাঠানো বা তথ্য সংরক্ষণ করা হয়নি।", true);
    });

    populateAreaOptions(cityField?.value || "");

    const packageParamRaw = new URLSearchParams(window.location.search).get("pkg") || "";
    const packageParamMapped = Object.prototype.hasOwnProperty.call(legacyPackageMap, packageParamRaw)
      ? legacyPackageMap[packageParamRaw]
      : packageParamRaw;
    const initialPackageId = packageParamMapped && packageOptionMap[packageParamMapped]
      ? packageParamMapped
      : packageSelectStep?.value;

    if (initialPackageId) {
      syncPackageSelection(initialPackageId);
    }

    showStep(1);
  }
// VPS Page Helpers
  function setupVpsPage() {
    const calculator = document.querySelector("[data-vps-calculator]");
    const vpsForm = document.querySelector("[data-vps-custom-form]");
    const requestIndicator = document.querySelector("[data-vps-request-indicator]");
    const requestText = document.querySelector("[data-vps-request-text]");
    const selectedPackageField = document.querySelector("#vpsSelectedPackage");
    const packageButtons = Array.from(document.querySelectorAll("[data-vps-package-select]"));
    const totalTarget = document.querySelector("[data-vps-total]");
    const copyButton = document.querySelector("[data-vps-copy-to-form]");

    if (!calculator && !vpsForm && !packageButtons.length) return;

    const rangeFields = calculator
      ? Array.from(calculator.querySelectorAll('input[type="range"][data-vps-field]'))
      : [];
    const numberFields = calculator
      ? Array.from(calculator.querySelectorAll('input[type="number"][data-vps-number-field]'))
      : [];
    const ipToggle = calculator?.querySelector('input[type="checkbox"][data-vps-field="ips"]');
    const resetButton = calculator?.querySelector("[data-vps-reset]");
    const formMessage = vpsForm?.querySelector("[data-form-message]");
    const formFieldMap = {
      vcpu: document.querySelector('[data-vps-form-field="vcpu"]'),
      ram: document.querySelector('[data-vps-form-field="ram"]'),
      storage: document.querySelector('[data-vps-form-field="storage"]'),
      ip: document.querySelector('[data-vps-form-field="ip"]'),
    };
    const defaults = {
      vcpu: 1,
      ram: 2,
      ssd: 50,
      sata: 0,
      sas: 0,
      ips: 0,
    };

    function formatBdt(value) {
      return `BDT ${Math.round(value).toLocaleString("en-US")}`;
    }

    function showRequestIndicator(text) {
      if (!requestIndicator || !requestText || !text) return;
      requestText.textContent = text;
      requestIndicator.classList.remove("is-hidden");
    }

    function clearFormMessage() {
      if (!formMessage) return;
      formMessage.classList.remove("show", "is-error");
      formMessage.textContent = "";
    }

    function updateRangeVisual(input) {
      const min = Number(input.min || 0);
      const max = Number(input.max || 100);
      const value = Number(input.value || min);
      const progress = max > min ? ((value - min) / (max - min)) * 100 : 0;
      input.style.setProperty("--vps-range-progress", `${progress}%`);
    }

    function getFieldInput(name) {
      if (!calculator) return null;
      return calculator.querySelector(`[data-vps-field="${name}"]`);
    }

    function getFieldNumberInput(name) {
      if (!calculator) return null;
      return calculator.querySelector(`[data-vps-number-field="${name}"]`);
    }

    function sanitizeIntegerCharacters(value) {
      return String(value ?? "").replace(/[^\d]/g, "");
    }

    function normalizeNumberValue(rawValue, rangeInput, fallbackValue) {
      const min = Number(rangeInput.min || 0);
      const max = Number(rangeInput.max || min);
      const rawStep = Number(rangeInput.step || 1);
      const step = Number.isFinite(rawStep) && rawStep > 0 ? rawStep : 1;

      const cleanedValue = sanitizeIntegerCharacters(rawValue);
      const parsedValue = Number.parseInt(cleanedValue, 10);

      let nextValue = Number.isFinite(parsedValue) ? parsedValue : fallbackValue;
      if (!Number.isFinite(nextValue)) nextValue = min;

      nextValue = Math.min(max, Math.max(min, nextValue));

      const snappedValue = min + Math.round((nextValue - min) / step) * step;
      const boundedValue = Math.min(max, Math.max(min, snappedValue));

      return Math.round(boundedValue);
    }

    function setFieldFromManualInput(fieldName, rawValue) {
      const rangeInput = getFieldInput(fieldName);
      const numberInput = getFieldNumberInput(fieldName);
      if (!rangeInput || !numberInput) return;

      const fallbackValue = Number(
        rangeInput.value || defaults[fieldName] || rangeInput.min || 0
      );
      const normalized = normalizeNumberValue(rawValue, rangeInput, fallbackValue);

      rangeInput.value = String(normalized);
      numberInput.value = String(normalized);
      updateRangeVisual(rangeInput);
      updateCalculator();
      clearFormMessage();
    }

    function getFieldValue(name) {
      if (name === "ips") {
        return ipToggle?.checked ? 1 : 0;
      }

      const input = getFieldInput(name);
      return input ? Number(input.value || 0) : 0;
    }

    function getFieldUnitPrice(name) {
      const input = name === "ips" ? ipToggle : getFieldInput(name);
      return input ? Number(input.dataset.vpsUnitPrice || 0) : 0;
    }

    function updateOutput(name, value) {
      const target = calculator?.querySelector(`[data-vps-output="${name}"]`);
      if (!target) return;

      const labelMap = {
        vcpu: `${value} ${value === 1 ? "Core" : "Cores"}`,
        ram: `${value} GB`,
        ssd: `${value} GB`,
        sata: `${value} GB`,
        sas: `${value} GB`,
      };

      target.textContent = labelMap[name] || String(value);

      const numberInput = getFieldNumberInput(name);
      if (numberInput) {
        numberInput.value = String(value);
      }
    }

    function updateSummaryRow(name, quantity, cost) {
      const row = document.querySelector(`[data-vps-summary-row="${name}"]`);
      const label = document.querySelector(`[data-vps-summary-label="${name}"]`);
      const value = document.querySelector(`[data-vps-summary-value="${name}"]`);

      if (!row || !label || !value) return;

      const labelMap = {
        vcpu: `${quantity} ${quantity === 1 ? "Core" : "Cores"} vCPU`,
        ram: `${quantity} GB RAM`,
        ssd: `${quantity} GB SSD Storage`,
        sata: `${quantity} GB SATA Storage`,
        sas: `${quantity} GB SAS Storage`,
        ips: "1 Dedicated IP",
      };

      const isHidden = quantity <= 0;
      row.classList.toggle("is-hidden", isHidden);
      if (isHidden) return;

      label.textContent = labelMap[name] || name;
      value.textContent = formatBdt(cost);
    }

    function updateCalculator() {
      if (!calculator || !totalTarget) return;

      const values = {
        vcpu: getFieldValue("vcpu"),
        ram: getFieldValue("ram"),
        ssd: getFieldValue("ssd"),
        sata: getFieldValue("sata"),
        sas: getFieldValue("sas"),
        ips: getFieldValue("ips"),
      };

      const costs = {
        vcpu: values.vcpu * getFieldUnitPrice("vcpu"),
        ram: values.ram * getFieldUnitPrice("ram"),
        ssd: values.ssd * getFieldUnitPrice("ssd"),
        sata: values.sata * getFieldUnitPrice("sata"),
        sas: values.sas * getFieldUnitPrice("sas"),
        ips: values.ips * getFieldUnitPrice("ips"),
      };

      updateOutput("vcpu", values.vcpu);
      updateOutput("ram", values.ram);
      updateOutput("ssd", values.ssd);
      updateOutput("sata", values.sata);
      updateOutput("sas", values.sas);

      updateSummaryRow("vcpu", values.vcpu, costs.vcpu);
      updateSummaryRow("ram", values.ram, costs.ram);
      updateSummaryRow("ssd", values.ssd, costs.ssd);
      updateSummaryRow("sata", values.sata, costs.sata);
      updateSummaryRow("sas", values.sas, costs.sas);
      updateSummaryRow("ips", values.ips, costs.ips);

      const total = Object.values(costs).reduce((sum, amount) => sum + amount, 0);
      totalTarget.textContent = formatBdt(total);
    }

    function applyCalculatorToForm() {
      if (!vpsForm) return;

      const totalStorage = getFieldValue("ssd") + getFieldValue("sata") + getFieldValue("sas");

      if (formFieldMap.vcpu) formFieldMap.vcpu.value = `${getFieldValue("vcpu")}`;
      if (formFieldMap.ram) formFieldMap.ram.value = `${getFieldValue("ram")}`;
      if (formFieldMap.storage) formFieldMap.storage.value = `${totalStorage}`;
      if (formFieldMap.ip) formFieldMap.ip.value = getFieldValue("ips") ? "1 Dedicated IP requested" : "";

      if (selectedPackageField) {
        selectedPackageField.value = "Custom configuration from calculator";
      }

      showRequestIndicator("Calculator values copied into the VPS custom requirement form.");
      clearFormMessage();

      const target = document.getElementById("vps-custom-form");
      target?.scrollIntoView({
        behavior: reducedMotionQuery.matches ? "auto" : "smooth",
        block: "start"
      });
    }

    rangeFields.forEach((input) => {
      updateRangeVisual(input);
      input.addEventListener("input", () => {
        updateRangeVisual(input);
        updateCalculator();
        clearFormMessage();
      });
    });

    const blockedNumberKeys = new Set(["e", "E", "+", "-", ".", ","]);
    numberFields.forEach((input) => {
      const fieldName = input.dataset.vpsNumberField;
      if (!fieldName) return;

      const rangeInput = getFieldInput(fieldName);
      if (!rangeInput) return;

      input.min = rangeInput.min || input.min;
      input.max = rangeInput.max || input.max;
      input.step = rangeInput.step || input.step || "1";

      input.addEventListener("keydown", (event) => {
        if (blockedNumberKeys.has(event.key)) {
          event.preventDefault();
        }
      });

      input.addEventListener("input", () => {
        const cleanedValue = sanitizeIntegerCharacters(input.value);
        if (cleanedValue !== input.value) {
          input.value = cleanedValue;
        }

        if (!cleanedValue.length) return;
        setFieldFromManualInput(fieldName, cleanedValue);
      });

      input.addEventListener("change", () => {
        if (!input.value.length) {
          const fallbackValue = defaults[fieldName] ?? Number(rangeInput.min || 0);
          setFieldFromManualInput(fieldName, fallbackValue);
          return;
        }

        setFieldFromManualInput(fieldName, input.value);
      });

      input.addEventListener("blur", () => {
        if (!input.value.length) {
          const fallbackValue = defaults[fieldName] ?? Number(rangeInput.min || 0);
          setFieldFromManualInput(fieldName, fallbackValue);
        }
      });
    });

    ipToggle?.addEventListener("change", () => {
      updateCalculator();
      clearFormMessage();
    });

    resetButton?.addEventListener("click", () => {
      rangeFields.forEach((input) => {
        const fieldName = input.dataset.vpsField;
        if (fieldName && Object.prototype.hasOwnProperty.call(defaults, fieldName)) {
          input.value = String(defaults[fieldName]);
          updateRangeVisual(input);
        }
      });

      if (ipToggle) {
        ipToggle.checked = Boolean(defaults.ips);
      }

      updateCalculator();
      showRequestIndicator("Calculator reset to the default VPS resource values.");
      clearFormMessage();
    });

    packageButtons.forEach((button) => {
      button.addEventListener("click", () => {
        const packageName = button.dataset.vpsPackageSelect || "Selected package";
        if (selectedPackageField) {
          selectedPackageField.value = packageName;
        }
        showRequestIndicator(`${packageName} selected. Submit the package directly or refine the fields below.`);
        clearFormMessage();
      });
    });

    copyButton?.addEventListener("click", applyCalculatorToForm);

    vpsForm?.addEventListener("submit", (event) => {
      event.preventDefault();
      if (!formMessage) return;

      if (!vpsForm.checkValidity()) {
        vpsForm.reportValidity();
        formMessage.textContent = "Please complete the required VPS request fields before sending.";
        formMessage.classList.add("show", "is-error");
        return;
      }

      formMessage.textContent = "Portfolio demo. No VPS order was placed or saved.";
      formMessage.classList.add("show");
      formMessage.classList.remove("is-error");
    });

    updateCalculator();
  }

  // Investor Document Center Search
  function setupInvestorDocumentCenter() {
    document.querySelectorAll("[data-investor-documents]").forEach((center) => {
      const searchInput = center.querySelector("[data-investor-search]");
      const groups = Array.from(center.querySelectorAll("[data-investor-group]"));
      const cards = Array.from(center.querySelectorAll("[data-investor-card]"));
      const emptyState = center.querySelector("[data-investor-empty]");

      if (!cards.length) return;

      function normalize(value) {
        return String(value || "").trim().toLowerCase();
      }

      function applyFilters() {
        const query = normalize(searchInput?.value);
        let visibleCount = 0;

        cards.forEach((card) => {
          const searchableText = normalize([
            card.dataset.investorTitle,
            card.dataset.investorCategory
          ].join(" "));
          const isVisible = !query || searchableText.includes(query);

          card.hidden = !isVisible;
          if (isVisible) visibleCount += 1;
        });

        groups.forEach((group) => {
          const hasVisibleCards = Array.from(group.querySelectorAll("[data-investor-card]")).some((card) => !card.hidden);
          group.hidden = !hasVisibleCards;
        });

        if (emptyState) {
          emptyState.hidden = visibleCount > 0;
        }
      }

      searchInput?.addEventListener("input", applyFilters);
      applyFilters();
    });
  }

  // Financial History Archive Filters
  function setupFinancialArchiveFilters() {
    document.querySelectorAll("[data-financial-archive]").forEach((archive) => {
      const searchInput = archive.querySelector("[data-financial-archive-search]");
      const categoryFilter = archive.querySelector("[data-financial-category-filter]");
      const yearChips = Array.from(archive.querySelectorAll("[data-financial-year-chip]"));
      const sections = Array.from(archive.querySelectorAll("[data-financial-year-section]"));
      const items = Array.from(archive.querySelectorAll("[data-financial-archive-item]"));
      const emptyState = archive.querySelector("[data-financial-empty]");
      let selectedYear = "all";

      if (!items.length) return;

      function normalize(value) {
        return String(value || "").trim().toLowerCase();
      }

      function setActiveYear(nextYear) {
        selectedYear = nextYear || "all";
        yearChips.forEach((chip) => {
          const isActive = chip.dataset.financialYearChip === selectedYear;
          chip.classList.toggle("is-active", isActive);
          chip.setAttribute("aria-pressed", isActive ? "true" : "false");
        });
      }

      function applyFilters() {
        const query = normalize(searchInput?.value);
        const selectedCategory = categoryFilter?.value || "all";
        let visibleCount = 0;

        items.forEach((item) => {
          const itemYear = item.dataset.financialYear || "";
          const itemCategory = item.dataset.financialCategory || "";
          const searchableText = normalize([
            item.dataset.financialTitle,
            item.dataset.financialYear,
            item.dataset.financialDate
          ].join(" "));
          const matchesSearch = !query || searchableText.includes(query);
          const matchesYear = selectedYear === "all" || itemYear === selectedYear;
          const matchesCategory = selectedCategory === "all" || itemCategory === selectedCategory;
          const isVisible = matchesSearch && matchesYear && matchesCategory;

          item.hidden = !isVisible;
          if (isVisible) visibleCount += 1;
        });

        sections.forEach((section) => {
          const hasVisibleItems = Array.from(section.querySelectorAll("[data-financial-archive-item]")).some((item) => !item.hidden);
          section.hidden = !hasVisibleItems;
        });

        if (emptyState) {
          emptyState.hidden = visibleCount > 0;
        }
      }

      yearChips.forEach((chip) => {
        chip.setAttribute("aria-pressed", chip.classList.contains("is-active") ? "true" : "false");
        chip.addEventListener("click", () => {
          setActiveYear(chip.dataset.financialYearChip || "all");
          applyFilters();
        });
      });

      searchInput?.addEventListener("input", applyFilters);
      categoryFilter?.addEventListener("change", applyFilters);
      setActiveYear(selectedYear);
      applyFilters();
    });
  }

  // Smooth Anchor Links
  function setupSmoothScrollLinks() {
    document.querySelectorAll('a[href^="#"]:not([href="#"])').forEach((link) => {
      link.addEventListener("click", (event) => {
        let targetId = link.hash.slice(1);
        try {
          targetId = decodeURIComponent(targetId);
        } catch (error) {
          targetId = link.hash.slice(1);
        }
        const target = document.getElementById(targetId);
        if (!target) return;

        event.preventDefault();
        target.scrollIntoView({
          behavior: reducedMotionQuery.matches ? "auto" : "smooth",
          block: "start"
        });
        history.pushState(null, "", link.hash);

        const openNavbar = document.querySelector(".navbar-collapse.show");
        if (openNavbar && window.bootstrap) {
          window.bootstrap.Collapse.getOrCreateInstance(openNavbar).hide();
        }
      });
    });
  }

  // Floating Support Actions And Back-To-Top
  function setupBackToTop() {
    if (document.querySelector(".floating-actions")) return;

    const actions = document.createElement("div");
    actions.className = "floating-actions";
    actions.setAttribute("aria-label", "Quick contact actions");

    const contact = document.createElement("a");
    contact.className = "floating-action chat-action";
    contact.href = "contact.html#contact-form";
    contact.setAttribute("aria-label", "Preview the support form");
    contact.innerHTML = '<i class="bi bi-chat-dots" aria-hidden="true"></i><span class="floating-action-label">Form</span>';
    actions.appendChild(contact);

    const button = document.createElement("button");
    button.type = "button";
    button.className = "floating-action back-to-top";
    button.setAttribute("aria-label", "Back to top");
    button.setAttribute("title", "Back to top");
    button.innerHTML = '<i class="bi bi-arrow-up-short" aria-hidden="true"></i><span class="floating-action-label">Top</span>';
    actions.appendChild(button);
    document.body.appendChild(actions);

    function toggleButton() {
      const scrollable = document.documentElement.scrollHeight - window.innerHeight;
      const progress = scrollable > 0 ? Math.min(100, Math.max(0, (window.scrollY / scrollable) * 100)) : 0;

      button.style.setProperty("--scroll-progress", `${progress}%`);
      button.classList.toggle("is-visible", window.scrollY > 460);
    }

    button.addEventListener("click", () => {
      window.scrollTo({
        top: 0,
        behavior: reducedMotionQuery.matches ? "auto" : "smooth"
      });
    });

    toggleButton();
    window.addEventListener("scroll", toggleButton, { passive: true });
    window.addEventListener("resize", toggleButton);
  }

  // Partner Logo Slider/Marquee Support
  function setupPartnerSliders() {
    document.querySelectorAll("[data-partner-slider]").forEach((slider) => {
      const track = slider.querySelector("[data-partner-track]");
      const items = track ? Array.from(track.children) : [];
      const desktopQuery = window.matchMedia("(min-width: 992px)");
      let index = 0;
      let timer;

      if (!track || items.length < 2) return;

      function visibleCount() {
        return Math.min(4, Math.max(1, Math.floor(slider.clientWidth / 190)));
      }

      function applySlide() {
        if (!desktopQuery.matches) {
          track.style.transform = "";
          return;
        }

        const maxIndex = Math.max(0, items.length - visibleCount());
        index = index > maxIndex ? 0 : index;
        const step = items[0].getBoundingClientRect().width + 16;
        track.style.transform = `translateX(-${index * step}px)`;
      }

      function start() {
        window.clearInterval(timer);
        if (!desktopQuery.matches) {
          applySlide();
          return;
        }

        timer = window.setInterval(() => {
          index += 1;
          applySlide();
        }, 2600);
      }

      slider.addEventListener("mouseenter", () => window.clearInterval(timer));
      slider.addEventListener("mouseleave", start);
      window.addEventListener("resize", applySlide);

      if (desktopQuery.addEventListener) {
        desktopQuery.addEventListener("change", start);
      } else {
        desktopQuery.addListener(start);
      }

      applySlide();
      start();
    });
  }

  // Hero Media Fallbacks
  function setupHeroVideoFallbacks() {
    document.querySelectorAll(".agni-slide-video").forEach((video) => {
      const panel = video.closest(".agni-slide-media");
      if (!panel) return;

      video.addEventListener("error", () => {
        panel.classList.add("video-failed");
      });

      video.querySelectorAll("source").forEach((source) => {
        source.addEventListener("error", () => {
          panel.classList.add("video-failed");
        });
      });
    });
  }

  // Lottie / JSON Animation Loader
  function setupLottieLogos() {
    if (!window.lottie) return;

    document.querySelectorAll("[data-lottie-logo]").forEach((target) => {
      if (target.dataset.lottieReady === "true") return;

      const logo = target.dataset.lottieLogo;
      if (!logo) return;

      const animation = window.lottie.loadAnimation({
        container: target,
        renderer: "svg",
        loop: true,
        autoplay: !reducedMotionQuery.matches,
        animationData: JSON.parse(logo),
        rendererSettings: {
          runExpressions: false,
          progressiveLoad: false,
          preserveAspectRatio: "xMidYMid meet"
        }
      });

      const speed = Number.parseFloat(target.dataset.lottieSpeed || "1");
      if (Number.isFinite(speed) && speed > 0) {
        animation.setSpeed(speed);
      }

      animation.addEventListener("DOMLoaded", () => {
        if (reducedMotionQuery.matches) animation.goToAndStop(12, true);
      });

      target.dataset.lottieReady = "true";
    });
  }

  // Homepage Hero Slider
  function setupHeroSliders() {
    document.querySelectorAll("[data-hero-slider]").forEach((slider) => {
      const slides = Array.from(slider.querySelectorAll("[data-slide]"));
      const dots = Array.from(slider.querySelectorAll("[data-slide-dot]"));
      const prevButton = slider.querySelector("[data-slide-prev]");
      const nextButton = slider.querySelector("[data-slide-next]");
      let activeIndex = 0;
      let timer;

      if (!slides.length) return;

      function restartSlideEntrance(slide) {
        if (!slide) return;
        slide.classList.remove("is-entering");
        void slide.offsetWidth;
        slide.classList.add("is-entering");
      }

      function setSlide(nextIndex) {
        activeIndex = ((nextIndex % slides.length) + slides.length) % slides.length;
        slides.forEach((slide, index) => {
          const isActive = index === activeIndex;
          slide.classList.toggle("is-active", isActive);
          slide.classList.remove("is-entering");
          slide.setAttribute("aria-hidden", String(!isActive));
        });
        restartSlideEntrance(slides[activeIndex]);
        dots.forEach((dot, index) => {
          dot.classList.toggle("is-active", index === activeIndex);
          dot.setAttribute("aria-selected", String(index === activeIndex));
        });
      }

      function start() {
        window.clearInterval(timer);
        if (slides.length < 2 || reducedMotionQuery.matches) return;
        timer = window.setInterval(() => setSlide(activeIndex + 1), 4500);
      }

      function releaseButtonState(button) {
        window.setTimeout(() => button?.blur(), 140);
      }

      dots.forEach((dot) => {
        dot.addEventListener("click", () => {
          const nextIndex = Number(dot.dataset.slideDot);
          if (Number.isNaN(nextIndex)) return;
          setSlide(nextIndex);
          start();
        });
      });

      prevButton?.addEventListener("click", () => {
        setSlide(activeIndex - 1);
        start();
        releaseButtonState(prevButton);
      });

      nextButton?.addEventListener("click", () => {
        setSlide(activeIndex + 1);
        start();
        releaseButtonState(nextButton);
      });

      slider.addEventListener("mouseenter", () => window.clearInterval(timer));
      slider.addEventListener("mouseleave", start);
      slider.addEventListener("focusin", () => window.clearInterval(timer));
      slider.addEventListener("focusout", start);

      setSlide(0);
      start();
    });
  }

  if (yearTarget) {
    yearTarget.textContent = new Date().getFullYear();
  }

  // Site startup: initialize all optional behaviors if matching markup exists.
  finderForms.forEach(setupPackageFinder);
  setupAutoGrowTextareas();
  setupContactForms();
  setupBillingForms();
  setupDemoForms();
  setupHomeRegistrationFlow();
  setupVpsPage();
  setupInvestorDocumentCenter();
  setupFinancialArchiveFilters();
  setupSmoothScrollLinks();
  setupBackToTop();
  setupPartnerSliders();
  setupHeroVideoFallbacks();
  setupHeroSliders();
  setupLottieLogos();
  setupRevealAnimations();
  setActiveNavLink();
  setNavbarState();
  updateStickyHeaderMetrics();

  window.addEventListener("scroll", setNavbarState, { passive: true });
  window.addEventListener("resize", updateStickyHeaderMetrics);
  window.addEventListener("load", updateStickyHeaderMetrics, { once: true });
  document.querySelectorAll(".navbar-collapse").forEach((collapse) => {
    collapse.addEventListener("shown.bs.collapse", updateStickyHeaderMetrics);
    collapse.addEventListener("hidden.bs.collapse", updateStickyHeaderMetrics);
  });
})();






// Browser-only examples. A second guard is the deployed form-action policy.
document.addEventListener('submit', event => event.preventDefault(), true);
