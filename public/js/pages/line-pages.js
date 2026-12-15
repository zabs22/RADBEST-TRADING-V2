/* RAD Best Trading: pages/line-pages.js
   Split from the original radbest.js; needs global/core.js first. */
(function () {
  "use strict";

  var RB = window.RadBest,
      d = RB.d, w = RB.w, $ = RB.$, $$ = RB.$$, reduceMotion = RB.reduceMotion, finePointer = RB.finePointer;

  /* ---------- Line-page gallery: thumbnails swap the main photo ---------- */
  $$("[data-gallery]").forEach(function (g) {
    var main = $(".p-stage-main", g);
    var img = $("img", main);
    var buttons = $$(".p-thumbs button", g);
    buttons.forEach(function (btn) {
      btn.addEventListener("click", function () {
        if (btn.getAttribute("aria-pressed") === "true") return;
        buttons.forEach(function (b) { b.setAttribute("aria-pressed", b === btn ? "true" : "false"); });
        var swap = function () {
          img.src = btn.getAttribute("data-src");
          img.srcset = btn.getAttribute("data-srcset") || "";
          img.alt = btn.getAttribute("data-alt") || "";
          main.classList.toggle("is-contain", btn.hasAttribute("data-contain"));
          img.classList.remove("is-swapping");
        };
        if (reduceMotion) return swap();
        img.classList.add("is-swapping");
        setTimeout(swap, 280);
      });
    });
  });

  /* ---------- FSL types: thumbnails / arrows swap the card photo ---------- */
  $$("[data-fgal]").forEach(function (fig) {
    var img = $(":scope > img", fig), btns = $$(".fsl-thumbs button", fig), count = $(".fsl-count", fig);
    var cur = 0, wrap = $(".fsl-thumbs", fig);
    function go(i) {
      i = (i + btns.length) % btns.length;
      if (i === cur) return;
      cur = i;
      btns.forEach(function (x, k) { x.setAttribute("aria-pressed", k === i ? "true" : "false"); });
      var b = btns[i];
      if (count) count.textContent = (i + 1) + " / " + btns.length;
      if (wrap && wrap.scrollWidth > wrap.clientWidth) wrap.scrollTo({ left: b.offsetLeft - (wrap.clientWidth - b.offsetWidth) / 2, behavior: reduceMotion ? "auto" : "smooth" });
      var swap = function () { img.src = b.getAttribute("data-src"); img.alt = b.getAttribute("data-alt") || ""; img.classList.remove("is-swapping"); };
      if (reduceMotion) return swap();
      img.classList.add("is-swapping"); setTimeout(swap, 220);
    }
    btns.forEach(function (b, i) { b.addEventListener("click", function () { go(i); }); });
    var pv = $(".fsl-nav--prev", fig), nx = $(".fsl-nav--next", fig);
    if (pv) pv.addEventListener("click", function () { go(cur - 1); });
    if (nx) nx.addEventListener("click", function () { go(cur + 1); });
  });

  /* ---------- Window blinds: filter the gallery by category ---------- */
  $$("[data-bcat]").forEach(function (root) {
    var tabs = $$(".bcat-tab", root), items = $$(".bcat-grid li", root),
        infos = $$(".bcat-info", root), track = $(".bcat-grid", root), counter = $(".bcat-count", root);
    function visible() { return items.filter(function (li) { return !li.hidden; }); }
    function paintCounter() {
      if (!counter || !track) return;
      var vis = visible();
      if (!vis.length) { counter.innerHTML = ""; return; }
      var step = vis.length > 1 ? vis[1].offsetLeft - vis[0].offsetLeft : 1;
      var idx = step > 0 ? Math.min(vis.length - 1, Math.max(0, Math.round(track.scrollLeft / step))) : 0;
      var dots = "";
      if (vis.length <= 8) vis.forEach(function (_, i) { dots += '<i class="' + (i === idx ? "is-on" : "") + '"></i>'; });
      counter.innerHTML = '<span>' + (idx + 1) + " / " + vis.length + "</span>" + dots;
    }
    function show(cat) {
      tabs.forEach(function (t) {
        var on = t.getAttribute("data-cat") === cat;
        t.setAttribute("aria-selected", on ? "true" : "false");
        if (on && t.parentNode.scrollWidth > t.parentNode.clientWidth) {
          t.parentNode.scrollTo({ left: t.offsetLeft - (t.parentNode.clientWidth - t.offsetWidth) / 2, behavior: reduceMotion ? "auto" : "smooth" });
        }
      });
      infos.forEach(function (i) { i.hidden = i.getAttribute("data-info") !== cat; });
      items.forEach(function (li) { li.hidden = !(cat === "all" || li.getAttribute("data-cat") === cat); });
      if (track) track.scrollLeft = 0;
      paintCounter();
    }
    tabs.forEach(function (t) { t.addEventListener("click", function () { show(t.getAttribute("data-cat")); }); });
    $$("[data-bcat-go]").forEach(function (a) { a.addEventListener("click", function () { show(a.getAttribute("data-bcat-go")); }); });
    var ticking = false;
    if (track) track.addEventListener("scroll", function () {
      if (ticking) return; ticking = true;
      requestAnimationFrame(function () { ticking = false; paintCounter(); });
    }, { passive: true });
    w.addEventListener("resize", paintCounter);
    paintCounter();
  });

  /* ---------- Sub-navigation highlight on line pages ---------- */
  var subLinks = $$(".subnav a[href^='#']");
  if (subLinks.length && "IntersectionObserver" in w) {
    var subObs = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        subLinks.forEach(function (a) {
          a.classList.toggle("is-active", a.getAttribute("href") === "#" + entry.target.id);
        });
      });
    }, { rootMargin: "-40% 0px -55% 0px" });
    subLinks.forEach(function (a) {
      var t = d.getElementById(a.getAttribute("href").slice(1));
      if (t) subObs.observe(t);
    });
  }

  /* ---------- Product hero: light and grid follow the cursor ---------- */
  if (!reduceMotion && finePointer) {
    $$(".p-hero").forEach(function (h) {
      var pending = null;
      h.addEventListener("pointermove", function (e) {
        if (pending) return;
        pending = requestAnimationFrame(function () {
          var r = h.getBoundingClientRect();
          h.style.setProperty("--mx", ((e.clientX - r.left) / r.width * 100).toFixed(1) + "%");
          h.style.setProperty("--my", ((e.clientY - r.top) / r.height * 100).toFixed(1) + "%");
          pending = null;
        });
      });
    });
  }

})();
