/* RAD Best Trading: global/navigation.js
   Split from the original radbest.js; needs global/core.js first. */
(function () {
  "use strict";

  var RB = window.RadBest,
      d = RB.d, w = RB.w, $ = RB.$, $$ = RB.$$, reduceMotion = RB.reduceMotion, finePointer = RB.finePointer;

  /* ---------- Header: shadow when scrolled, hide on scroll down ---------- */
  var header = $(".site-header");
  if (header) {
    var lastY = w.scrollY;
    var headerTick = false;
    w.addEventListener("scroll", function () {
      if (headerTick) return;
      headerTick = true;
      requestAnimationFrame(function () {
        headerTick = false;
        var y = w.scrollY;
        header.classList.toggle("is-scrolled", y > 8);
        var megaOpen = $(".has-mega[data-open='true']");
        if (y > 480 && y > lastY + 4 && !megaOpen) header.classList.add("is-hidden");
        else if (y < lastY - 4 || y < 480) header.classList.remove("is-hidden");
        lastY = y;
      });
    }, { passive: true });
  }

  /* ---------- Business lines mega menu ---------- */
  $$(".has-mega").forEach(function (item) {
    var btn = $(".nav-link", item);
    var closeTimer;
    function set(open) {
      item.setAttribute("data-open", open ? "true" : "false");
      btn.setAttribute("aria-expanded", open ? "true" : "false");
    }
    btn.addEventListener("click", function () { set(item.getAttribute("data-open") !== "true"); });
    if (finePointer) {
      item.addEventListener("mouseenter", function () { clearTimeout(closeTimer); set(true); });
      item.addEventListener("mouseleave", function () { closeTimer = setTimeout(function () { set(false); }, 140); });
    }
    item.addEventListener("keydown", function (e) {
      if (e.key === "Escape") { set(false); btn.focus(); }
    });
    item.addEventListener("focusout", function (e) {
      if (!item.contains(e.relatedTarget)) set(false);
    });
    d.addEventListener("click", function (e) { if (!item.contains(e.target)) set(false); });
  });

  /* ---------- Mobile drawer ---------- */
  var drawer = $("#drawer");
  if (drawer) {
    var opener = null;
    var openBtns = $$("[data-drawer-open]");
    var setDrawer = function (open) {
      drawer.classList.toggle("is-open", open);
      drawer.setAttribute("aria-hidden", open ? "false" : "true");
      if ("inert" in drawer) drawer.inert = !open;
      d.body.classList.toggle("is-locked", open);
      openBtns.forEach(function (b) { b.setAttribute("aria-expanded", open ? "true" : "false"); });
      if (open) {
        var first = $(".drawer-close", drawer);
        setTimeout(function () { first && first.focus(); }, 60);
      } else if (opener) {
        opener.focus();
      }
    };
    if ("inert" in drawer) drawer.inert = true;
    openBtns.forEach(function (b) {
      b.addEventListener("click", function () { opener = b; setDrawer(true); });
    });
    $$("[data-drawer-close]", drawer).forEach(function (b) {
      b.addEventListener("click", function () { setDrawer(false); });
    });
    drawer.addEventListener("click", function (e) {
      if (e.target.closest("a[href]")) setDrawer(false);
    });
    d.addEventListener("keydown", function (e) {
      if (e.key === "Escape" && drawer.classList.contains("is-open")) setDrawer(false);
    });
  }

  /* ---------- Footer: link groups collapse on phones, always open on desktop ---------- */
  var footCols = $$(".f-col");
  if (footCols.length) {
    var phoneQuery = w.matchMedia("(max-width: 639px)");
    var syncFooter = function () {
      footCols.forEach(function (col) { col.open = !phoneQuery.matches; });
    };
    footCols.forEach(function (col) {
      $("summary", col).addEventListener("click", function (e) {
        if (!phoneQuery.matches) e.preventDefault();
      });
    });
    syncFooter();
    if (phoneQuery.addEventListener) phoneQuery.addEventListener("change", syncFooter);
    else if (phoneQuery.addListener) phoneQuery.addListener(syncFooter);
  }

  /* ---------- Scroll progress bar (all pages) ---------- */
  if (!reduceMotion) {
    var sBar = d.createElement("div");
    sBar.className = "scroll-bar";
    sBar.setAttribute("aria-hidden", "true");
    d.body.appendChild(sBar);
    var sTick = false;
    var sUpdate = function () {
      var max = d.documentElement.scrollHeight - w.innerHeight;
      sBar.style.setProperty("--p", max > 0 ? Math.min(1, w.scrollY / max).toFixed(4) : 0);
      sTick = false;
    };
    w.addEventListener("scroll", function () { if (!sTick) { sTick = true; requestAnimationFrame(sUpdate); } }, { passive: true });
    sUpdate();
  }

  /* ---------- Back to top (in the floating dock, all pages) ---------- */
  var toTop = $("[data-to-top]");
  if (toTop) {
    var topTick = false;
    var showTop = function () {
      toTop.classList.toggle("is-shown", w.scrollY > 600);
      topTick = false;
    };
    w.addEventListener("scroll", function () {
      if (!topTick) { topTick = true; w.requestAnimationFrame(showTop); }
    }, { passive: true });
    showTop();
    toTop.addEventListener("click", function () {
      w.scrollTo({ top: 0, behavior: reduceMotion ? "auto" : "smooth" });
      var brand = $(".site-header .brand");
      if (brand) brand.focus({ preventScroll: true });
    });
  }

})();
