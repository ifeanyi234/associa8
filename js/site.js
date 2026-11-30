// Associa8 public site interactions: header state, sign-in menu, mobile drawer, scroll reveal.
(function () {
  "use strict";

  // Header turns solid once the page scrolls (or always, on pages that start light).
  var header = document.getElementById("siteHeader");
  if (header) {
    var onScroll = function () {
      header.classList.toggle("is-solid", window.scrollY > 24);
    };
    onScroll();
    window.addEventListener("scroll", onScroll, { passive: true });
  }

  // Sign-in dropdown
  var menu = document.getElementById("signinMenu");
  if (menu) {
    var trigger = menu.querySelector("button");
    var setOpen = function (open) {
      menu.classList.toggle("open", open);
      trigger.setAttribute("aria-expanded", open ? "true" : "false");
    };
    trigger.addEventListener("click", function (event) {
      event.stopPropagation();
      setOpen(!menu.classList.contains("open"));
    });
    document.addEventListener("click", function (event) {
      if (!menu.contains(event.target)) setOpen(false);
    });
    document.addEventListener("keydown", function (event) {
      if (event.key === "Escape" && menu.classList.contains("open")) {
        setOpen(false);
        trigger.focus();
      }
    });
  }

  // Mobile drawer
  var drawer = document.getElementById("drawer");
  var toggle = document.getElementById("navToggle");
  if (drawer && toggle) {
    var openDrawer = function (open) {
      drawer.classList.toggle("open", open);
      drawer.setAttribute("aria-hidden", open ? "false" : "true");
      toggle.setAttribute("aria-expanded", open ? "true" : "false");
      document.body.style.overflow = open ? "hidden" : "";
      if (open) {
        var first = drawer.querySelector(".drawer-close");
        if (first) first.focus();
      } else {
        toggle.focus();
      }
    };
    toggle.addEventListener("click", function () {
      openDrawer(true);
    });
    drawer.querySelectorAll("[data-drawer-close]").forEach(function (el) {
      el.addEventListener("click", function () {
        openDrawer(false);
      });
    });
    drawer.querySelectorAll(".drawer-links a").forEach(function (link) {
      link.addEventListener("click", function () {
        openDrawer(false);
      });
    });
    document.addEventListener("keydown", function (event) {
      if (event.key === "Escape" && drawer.classList.contains("open")) openDrawer(false);
    });
  }

  // Show / hide password buttons: <button data-toggle-password="inputId">
  document.querySelectorAll("[data-toggle-password]").forEach(function (btn) {
    btn.addEventListener("click", function () {
      var input = document.getElementById(btn.getAttribute("data-toggle-password"));
      if (!input) return;
      var show = input.type === "password";
      input.type = show ? "text" : "password";
      btn.setAttribute("aria-label", show ? "Hide password" : "Show password");
      btn.setAttribute("aria-pressed", show ? "true" : "false");
      var icon = btn.querySelector("iconify-icon");
      if (icon) icon.setAttribute("icon", show ? "ph:eye-slash" : "ph:eye");
    });
  });

  // Reveal sections as they enter the viewport.
  var revealEls = document.querySelectorAll(".reveal");
  if ("IntersectionObserver" in window && revealEls.length) {
    var observer = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add("in");
            observer.unobserve(entry.target);
          }
        });
      },
      { rootMargin: "0px 0px -8% 0px", threshold: 0.08 }
    );
    revealEls.forEach(function (el) {
      observer.observe(el);
    });
  } else {
    revealEls.forEach(function (el) {
      el.classList.add("in");
    });
  }
})();
