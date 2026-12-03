/* RAD Best Trading: components/slider.js
   Split from the original radbest.js; needs global/core.js first. */
(function () {
  "use strict";

  var RB = window.RadBest,
      d = RB.d, w = RB.w, $ = RB.$, $$ = RB.$$, clamp = RB.clamp, reduceMotion = RB.reduceMotion;

  /* ---------- 3D coverflow gallery ---------- */
  $$("[data-cf]").forEach(function (cf) {
    var items = $$(".cf-item", cf);
    var dots = $$(".cf-dots button", cf.parentNode);
    var prev = $("[data-cf-prev]", cf.parentNode);
    var next = $("[data-cf-next]", cf.parentNode);
    var n = items.length;
    var index = Math.min(2, n - 1);
    var drag = 0;
    var auto = null;
    var userTouched = false;
    var inView = false;

    function layout() {
      var narrow = w.innerWidth < 700;
      items.forEach(function (item, i) {
        var o = i - index + drag;
        var a = Math.abs(o);
        var x = o * (narrow ? 74 : 64);
        var z = -a * (narrow ? 160 : 230);
        var ry = clamp(-o * 34, -60, 60);
        item.style.transform = "translateX(" + x + "%) translateZ(" + z + "px) rotateY(" + ry + "deg)";
        item.style.zIndex = String(100 - Math.round(a * 10));
        item.style.opacity = a > 2.6 ? "0" : "1";
        item.style.filter = "brightness(" + (1 - Math.min(a, 2) * 0.22).toFixed(2) + ")";
        var active = Math.round(o) === 0 && a < 0.5;
        item.classList.toggle("is-active", active);
        item.setAttribute("aria-hidden", active ? "false" : "true");
        $$("a", item).forEach(function (l) { l.tabIndex = active ? 0 : -1; });
      });
      dots.forEach(function (dot, i) { dot.setAttribute("aria-pressed", i === index ? "true" : "false"); });
    }
    function go(i) { index = (i + n) % n; layout(); }
    function stopAuto() { clearInterval(auto); auto = null; }
    function startAuto() {
      stopAuto();
      if (reduceMotion || userTouched || !inView) return;
      auto = setInterval(function () { go(index + 1); }, 4200);
    }
    function touched() { userTouched = true; stopAuto(); }

    prev && prev.addEventListener("click", function () { touched(); go(index - 1); });
    next && next.addEventListener("click", function () { touched(); go(index + 1); });
    dots.forEach(function (dot, i) { dot.addEventListener("click", function () { touched(); go(i); }); });
    cf.addEventListener("keydown", function (e) {
      if (e.key === "ArrowRight") { touched(); go(index + 1); }
      if (e.key === "ArrowLeft") { touched(); go(index - 1); }
    });
    items.forEach(function (item, i) {
      item.addEventListener("click", function (e) {
        if (cf.dataset.dragged === "1") { e.preventDefault(); return; }
        if (i !== index) { e.preventDefault(); touched(); go(i); }
      });
    });

    /* pointer drag */
    var startX = 0, dragging = false, width = 1;
    cf.addEventListener("pointerdown", function (e) {
      if (e.button !== 0) return;
      dragging = true; startX = e.clientX; cf.dataset.dragged = "0";
      width = items[0].getBoundingClientRect().width * 0.64 || 1;
    });
    w.addEventListener("pointermove", function (e) {
      if (!dragging) return;
      var dx = e.clientX - startX;
      if (Math.abs(dx) > 6) { cf.dataset.dragged = "1"; cf.classList.add("is-dragging"); touched(); }
      drag = clamp(dx / width, -2, 2);
      layout();
    });
    w.addEventListener("pointerup", function () {
      if (!dragging) return;
      dragging = false;
      cf.classList.remove("is-dragging");
      var step = Math.round(-drag);
      drag = 0;
      go(index + step);
      setTimeout(function () { cf.dataset.dragged = "0"; }, 50);
    });

    cf.addEventListener("mouseenter", stopAuto);
    cf.addEventListener("mouseleave", startAuto);
    if ("IntersectionObserver" in w) {
      new IntersectionObserver(function (entries) {
        inView = entries[0].isIntersecting;
        if (inView) startAuto(); else stopAuto();
      }, { threshold: 0.4 }).observe(cf);
    }
    w.addEventListener("resize", layout);
    layout();
  });

  /* ---------- Hero showcase slider ----------
     Autoplay timing lives in CSS: the active tab's progress bar animates for
     --hx-ms and we advance on its animationend. Pausing is just
     animation-play-state, so the bar and the slide change never drift apart. */
  var hero = $("[data-hx]");
  if (hero) {
    var hxStages  = $$(".hx-stage", hero);
    var hxTexts   = $$(".hx-text", hero);
    var hxAmbient = $$(".hx-ambient img", hero);
    var hxTabs    = $$(".hx-tab", hero);
    var hxCount   = hxStages.length;
    var hxIndex   = 0;
    var hxHover = false, hxFocus = false, hxInView = true, hxLeaveTimer = null;

    var hxSet = function (list, i) {
      list.forEach(function (el, k) { el.classList.toggle("is-active", k === i); });
    };
    var hxGo = function (to) {
      to = ((to % hxCount) + hxCount) % hxCount;
      if (to === hxIndex) return;
      /* keep the outgoing stage visible underneath while the new one wipes in */
      clearTimeout(hxLeaveTimer);
      hxStages.forEach(function (s) { s.classList.remove("is-leaving"); });
      hxStages[hxIndex].classList.add("is-leaving");
      hxLeaveTimer = setTimeout(function () {
        hxStages.forEach(function (s) { s.classList.remove("is-leaving"); });
      }, 1200);
      hxIndex = to;
      hxSet(hxStages, to); hxSet(hxTexts, to); hxSet(hxAmbient, to);
      hxTabs.forEach(function (t, k) { t.setAttribute("aria-current", k === to ? "true" : "false"); });
    };
    var hxState = function () {
      hero.classList.toggle("is-playing", !reduceMotion);
      hero.classList.toggle("is-paused", hxHover || hxFocus || !hxInView || d.hidden);
    };

    hero.addEventListener("animationend", function (e) {
      if (e.animationName === "hx-fill") hxGo(hxIndex + 1);
    });

    hxTabs.forEach(function (tab, i) {
      tab.setAttribute("aria-label", "Show " + tab.textContent.replace(/^\s*\d+\s*/, "").trim());
      tab.addEventListener("click", function () { hxGo(i); });
    });
    var hxPrev = $("[data-hx-prev]", hero), hxNext = $("[data-hx-next]", hero);
    if (hxPrev) hxPrev.addEventListener("click", function () { hxGo(hxIndex - 1); });
    if (hxNext) hxNext.addEventListener("click", function () { hxGo(hxIndex + 1); });

    /* Arrow keys only while focus is in the slide navigation */
    var hxNav = $(".hx-nav", hero);
    if (hxNav) hxNav.addEventListener("keydown", function (e) {
      if (e.key !== "ArrowRight" && e.key !== "ArrowLeft") return;
      e.preventDefault();
      hxGo(hxIndex + (e.key === "ArrowRight" ? 1 : -1));
      if (hxTabs[hxIndex] && d.activeElement && d.activeElement.classList.contains("hx-tab")) hxTabs[hxIndex].focus();
    });

    /* Swipe on the product stage */
    var hxStageWrap = $(".hx-stages", hero), hxStartX = null;
    if (hxStageWrap) {
      hxStageWrap.addEventListener("pointerdown", function (e) { hxStartX = e.clientX; });
      hxStageWrap.addEventListener("pointerup", function (e) {
        if (hxStartX === null) return;
        var dx = e.clientX - hxStartX; hxStartX = null;
        if (Math.abs(dx) > 40) hxGo(hxIndex + (dx < 0 ? 1 : -1));
      });
      hxStageWrap.addEventListener("pointercancel", function () { hxStartX = null; });
    }

    /* Pause while the visitor is looking at the stage or nav, or can't see it */
    [hxStageWrap, hxNav].forEach(function (el) {
      if (!el) return;
      el.addEventListener("pointerenter", function (e) { if (e.pointerType === "mouse") { hxHover = true; hxState(); } });
      el.addEventListener("pointerleave", function () { hxHover = false; hxState(); });
    });
    hero.addEventListener("focusin", function (e) {
      try { hxFocus = e.target.matches(":focus-visible"); } catch (err) { hxFocus = false; }
      hxState();
    });
    hero.addEventListener("focusout", function (e) {
      if (!hero.contains(e.relatedTarget)) { hxFocus = false; hxState(); }
    });
    d.addEventListener("visibilitychange", hxState);
    if ("IntersectionObserver" in w) {
      new IntersectionObserver(function (entries) {
        hxInView = entries[0].isIntersecting; hxState();
      }, { threshold: 0.25 }).observe(hero);
    }
    hxState();
  }

  /* ---------- Reviews slider ---------- */
  var revSlider = $("[data-reviews-slider]");
  if (revSlider) {
    var revTrack = $("[data-reviews-track]", revSlider);
    var revCards = $$(".review-card", revTrack);
    var revDots  = $$("[data-reviews-dots] button");
    var revPrev  = $("[data-reviews-prev]");
    var revNext  = $("[data-reviews-next]");
    var revIdx   = 0;
    var revAuto  = null;
    var revInView = false;

    function revPerPage() {
      if (w.innerWidth >= 1060) return 3;
      if (w.innerWidth >= 700) return 2;
      return 1;
    }
    function revMaxIdx() { return Math.max(0, revCards.length - revPerPage()); }

    function revGo(i) {
      revIdx = clamp(i, 0, revMaxIdx());
      var card = revCards[0];
      if (!card) return;
      var gap = 20;
      var offset = revIdx * (card.offsetWidth + gap);
      revTrack.style.transform = "translateX(-" + offset + "px)";
      /* dots */
      revDots.forEach(function (dot, di) {
        dot.setAttribute("aria-pressed", di === revIdx ? "true" : "false");
      });
      /* arrows */
      if (revPrev) revPrev.disabled = revIdx <= 0;
      if (revNext) revNext.disabled = revIdx >= revMaxIdx();
    }

    function revAutoStart() {
      revAutoStop();
      if (reduceMotion || !revInView) return;
      revAuto = setInterval(function () {
        revGo(revIdx >= revMaxIdx() ? 0 : revIdx + 1);
      }, 4000);
    }
    function revAutoStop() { clearInterval(revAuto); revAuto = null; }

    if (revPrev) revPrev.addEventListener("click", function () { revAutoStop(); revGo(revIdx - 1); });
    if (revNext) revNext.addEventListener("click", function () { revAutoStop(); revGo(revIdx + 1); });
    revDots.forEach(function (dot, i) {
      dot.addEventListener("click", function () { revAutoStop(); revGo(i); });
    });

    /* Touch/swipe */
    var rsx = 0, rDragging = false, rDelta = 0;
    revTrack.addEventListener("pointerdown", function (e) {
      rsx = e.clientX; rDragging = true; rDelta = 0;
      revTrack.classList.add("is-dragging");
      revAutoStop();
    });
    w.addEventListener("pointermove", function (e) {
      if (!rDragging) return;
      rDelta = e.clientX - rsx;
    });
    w.addEventListener("pointerup", function () {
      if (!rDragging) return;
      rDragging = false;
      revTrack.classList.remove("is-dragging");
      if (Math.abs(rDelta) > 40) {
        revGo(revIdx + (rDelta < 0 ? 1 : -1));
      }
    });

    /* Keyboard */
    revSlider.setAttribute("tabindex", "0");
    revSlider.addEventListener("keydown", function (e) {
      if (e.key === "ArrowRight") { revAutoStop(); revGo(revIdx + 1); }
      if (e.key === "ArrowLeft")  { revAutoStop(); revGo(revIdx - 1); }
    });

    /* Visibility */
    if ("IntersectionObserver" in w) {
      new IntersectionObserver(function (entries) {
        revInView = entries[0].isIntersecting;
        if (revInView) revAutoStart(); else revAutoStop();
      }, { threshold: 0.3 }).observe(revSlider);
    }

    /* Resize recalc */
    w.addEventListener("resize", function () { revGo(revIdx); });
    revGo(0);
  }

})();
