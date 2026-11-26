// Hide the full-screen preloader as soon as the page is usable.
// It previously waited for every external asset (fonts, CDN scripts) plus 900ms,
// which blocked each admin page for a second or more. CSS fades it in only after
// 350ms, so fast navigations never show it at all.
(function () {
  function hidePreloader() {
    var preloader = document.getElementById("preloader");
    if (preloader) preloader.classList.add("is-hidden");
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", hidePreloader, { once: true });
  } else {
    hidePreloader();
  }

  // Safety net in case DOMContentLoaded was missed.
  setTimeout(hidePreloader, 2500);
})();
