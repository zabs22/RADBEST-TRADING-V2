/* RAD Best Trading: pages/home.js
   Split from the original radbest.js; needs global/core.js first. */
(function () {
  "use strict";

  var RB = window.RadBest,
      d = RB.d, w = RB.w, $ = RB.$, $$ = RB.$$, reduceMotion = RB.reduceMotion;

  /* ---------- Solutions by space: tabs + hotspots ---------- */
  $$("[data-spaces]").forEach(function (root) {
    var tabs = $$("[role='tab']", root);

    /* Phones: the floating cards don't fit on a small photo, so each room gets a
       detail tray under the photo. It shows the tapped marker's card, and its
       arrows (or a swipe) step through every marker in the room. */
    var trays = [];
    $$(".space-figure", root).forEach(function (fig) {
      var spots = $$(".hotspot", fig);
      if (!spots.length) return;
      var tray = d.createElement("div");
      tray.className = "hs-tray";
      tray.setAttribute("aria-live", "polite");
      tray.innerHTML =
        '<div class="hs-tray-body"><p class="hs-tray-hint"><span class="hs-tray-dot" aria-hidden="true"></span><span>Tap a <b>+</b> marker or use the arrows to explore this room.</span></p></div>' +
        '<div class="hs-tray-nav">' +
          '<button type="button" class="hs-tray-btn" data-step="-1" aria-label="Previous product"><svg class="i" aria-hidden="true"><use href="#i-arrow-left"/></svg></button>' +
          '<span class="hs-tray-count">' + spots.length + ' products</span>' +
          '<button type="button" class="hs-tray-btn" data-step="1" aria-label="Next product"><svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></button>' +
        '</div>';
      fig.parentNode.insertBefore(tray, fig.nextSibling);
      trays.push({ fig: fig, spots: spots, tray: tray, body: $(".hs-tray-body", tray), count: $(".hs-tray-count", tray), hint: tray.querySelector(".hs-tray-body").innerHTML });
    });
    function trayFor(h) { for (var i = 0; i < trays.length; i++) if (trays[i].spots.indexOf(h) > -1) return trays[i]; return null; }
    function showInTray(h) {
      var t = trayFor(h); if (!t) return;
      var card = d.getElementById(h.getAttribute("aria-controls"));
      var i = t.spots.indexOf(h);
      t.body.classList.remove("is-swap"); void t.body.offsetWidth; t.body.classList.add("is-swap");
      t.body.innerHTML = '<div class="hs-tray-card">' + (card ? card.innerHTML : "") + "</div>";
      t.count.textContent = (i + 1) + " / " + t.spots.length;
      t.tray.classList.add("is-active");
    }
    function resetTrays() {
      trays.forEach(function (t) {
        t.body.innerHTML = t.hint;
        t.count.textContent = t.spots.length + " products";
        t.tray.classList.remove("is-active");
      });
    }
    function openSpot(h) {
      closeHotspots();
      h.setAttribute("aria-expanded", "true");
      var c = d.getElementById(h.getAttribute("aria-controls"));
      if (c) c.classList.add("is-open");
      showInTray(h);
    }
    trays.forEach(function (t) {
      function step(dir) {
        var cur = t.spots.filter(function (s) { return s.getAttribute("aria-expanded") === "true"; })[0];
        var i = cur ? t.spots.indexOf(cur) : (dir > 0 ? -1 : 0);
        openSpot(t.spots[(i + dir + t.spots.length) % t.spots.length]);
      }
      t.tray.addEventListener("click", function (e) {
        e.stopPropagation(); /* keep the document handler from closing the marker */
        var b = e.target.closest(".hs-tray-btn");
        if (b) step(parseInt(b.getAttribute("data-step"), 10));
      });
      /* swipe the tray sideways to move between products */
      var sx = null;
      t.tray.addEventListener("pointerdown", function (e) { sx = e.clientX; });
      t.tray.addEventListener("pointerup", function (e) {
        if (sx === null) return;
        var dx = e.clientX - sx; sx = null;
        if (Math.abs(dx) > 40) step(dx < 0 ? 1 : -1);
      });
      t.tray.addEventListener("pointercancel", function () { sx = null; });
    });

    function closeHotspots(scope) {
      $$(".hotspot[aria-expanded='true']", scope || root).forEach(function (h) {
        h.setAttribute("aria-expanded", "false");
        var c = d.getElementById(h.getAttribute("aria-controls"));
        if (c) c.classList.remove("is-open");
      });
    }
    function select(tab, focus) {
      tabs.forEach(function (t) {
        var on = t === tab;
        t.setAttribute("aria-selected", on ? "true" : "false");
        t.tabIndex = on ? 0 : -1;
        var panel = d.getElementById(t.getAttribute("aria-controls"));
        if (!panel) return;
        if (on) {
          panel.hidden = false;
          panel.classList.remove("is-entering");
          void panel.offsetWidth;
          if (!reduceMotion) panel.classList.add("is-entering");
        } else {
          panel.hidden = true;
        }
      });
      closeHotspots();
      resetTrays();
      if (focus) tab.focus();
    }
    tabs.forEach(function (tab, i) {
      tab.addEventListener("click", function () { select(tab); });
      tab.addEventListener("keydown", function (e) {
        var n = null;
        if (e.key === "ArrowRight") n = tabs[(i + 1) % tabs.length];
        if (e.key === "ArrowLeft") n = tabs[(i - 1 + tabs.length) % tabs.length];
        if (e.key === "Home") n = tabs[0];
        if (e.key === "End") n = tabs[tabs.length - 1];
        if (n) { e.preventDefault(); select(n, true); }
      });
    });
    $$(".hotspot", root).forEach(function (h) {
      h.addEventListener("click", function (e) {
        e.stopPropagation();
        var open = h.getAttribute("aria-expanded") === "true";
        if (open) { closeHotspots(); resetTrays(); }
        else openSpot(h);
      });
    });
    d.addEventListener("click", function (e) {
      if (!e.target.closest(".hotspot-card") && !e.target.closest(".hs-tray")) { closeHotspots(); resetTrays(); }
    });
    root.addEventListener("keydown", function (e) { if (e.key === "Escape") { closeHotspots(); resetTrays(); } });
  });

  /* ---------- Home: highlight the nav item for the section in view ---------- */
  if (d.body.getAttribute("data-page") === "home" && "IntersectionObserver" in w) {
    var navLinks = $$(".primary-nav a.nav-link[href^='#']");
    var navObs = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        navLinks.forEach(function (a) {
          a.classList.toggle("is-active", a.getAttribute("href") === "#" + entry.target.id);
        });
      });
    }, { rootMargin: "-45% 0px -50% 0px" });
    navLinks.forEach(function (a) {
      var t = d.getElementById(a.getAttribute("href").slice(1));
      if (t) navObs.observe(t);
    });
  }

  /* ---------- Map: load the embed only when it is about to be seen ---------- */
  $$("[data-map]").forEach(function (box) {
    var load = function () {
      if (box.querySelector("iframe")) return;
      var f = d.createElement("iframe");
      f.src = box.getAttribute("data-map");
      f.title = "Map: RAD Best Trading showroom, Garad Mall, Wello Sefer, Addis Ababa";
      f.loading = "lazy";
      f.referrerPolicy = "no-referrer-when-downgrade";
      box.appendChild(f);
      var trigger = $(".map-load", box);
      if (trigger) trigger.remove();
    };
    var trigger = $(".map-load", box);
    if (trigger) trigger.addEventListener("click", function (e) { e.preventDefault(); load(); });
    if ("IntersectionObserver" in w) {
      var mo = new IntersectionObserver(function (entries) {
        if (entries[0].isIntersecting) { load(); mo.disconnect(); }
      }, { rootMargin: "300px" });
      mo.observe(box);
    }
  });

})();
