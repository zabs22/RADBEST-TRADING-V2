/* RAD Best Trading: components/animations.js
   Split from the original radbest.js; needs global/core.js first. */
(function () {
  "use strict";

  var RB = window.RadBest,
      d = RB.d, w = RB.w, $ = RB.$, $$ = RB.$$, clamp = RB.clamp, reduceMotion = RB.reduceMotion, finePointer = RB.finePointer;

  /* ---------- Split headings into words for the rise-in effect ---------- */
  $$(".split").forEach(function (el) {
    var i = 0;
    (function walk(node) {
      Array.prototype.slice.call(node.childNodes).forEach(function (ch) {
        if (ch.nodeType === 3) {
          var frag = d.createDocumentFragment();
          ch.textContent.split(/(\s+)/).forEach(function (part) {
            if (!part) return;
            if (/^\s+$/.test(part)) { frag.appendChild(d.createTextNode(" ")); return; }
            var wrap = d.createElement("span");
            wrap.className = "w";
            var inner = d.createElement("span");
            inner.textContent = part;
            inner.style.setProperty("--i", i++);
            wrap.appendChild(inner);
            frag.appendChild(wrap);
          });
          node.replaceChild(frag, ch);
        } else if (ch.nodeType === 1 && ch.tagName !== "BR") {
          walk(ch);
        }
      });
    })(el);
  });

  /* ---------- Reveal on scroll ---------- */
  var revealEls = $$(".reveal, .reveal-img, .split");
  if (!reduceMotion && "IntersectionObserver" in w) {
    var revealer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        entry.target.classList.add("is-visible");
        revealer.unobserve(entry.target);
      });
    }, { rootMargin: "0px 0px -8% 0px", threshold: 0.06 });
    revealEls.forEach(function (el) { revealer.observe(el); });
  } else {
    revealEls.forEach(function (el) { el.classList.add("is-visible"); });
  }

  /* ---------- Count-up figures (final values are in the HTML) ---------- */
  var counters = $$("[data-count]");
  if (counters.length && !reduceMotion && "IntersectionObserver" in w) {
    var counterObs = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        counterObs.unobserve(entry.target);
        var el = entry.target;
        var target = parseFloat(el.getAttribute("data-count"));
        var decimals = (el.getAttribute("data-count").split(".")[1] || "").length;
        var label = el.firstChild;
        var start = null;
        function tick(t) {
          if (!start) start = t;
          var p = Math.min((t - start) / 1600, 1);
          var eased = 1 - Math.pow(1 - p, 4);
          label.nodeValue = (target * eased).toFixed(decimals);
          if (p < 1) requestAnimationFrame(tick);
        }
        requestAnimationFrame(tick);
      });
    }, { threshold: 0.6 });
    counters.forEach(function (el) { counterObs.observe(el); });
  }

  /* ---------- Scroll-linked: photo parallax + process progress ---------- */
  var parallaxEls = $$("[data-parallax]");
  var progressEls = $$("[data-progress]");
  if (!reduceMotion && (parallaxEls.length || progressEls.length)) {
    var scrollTick = false;
    var update = function () {
      scrollTick = false;
      var vh = w.innerHeight;
      parallaxEls.forEach(function (el) {
        var r = el.getBoundingClientRect();
        if (r.bottom < -200 || r.top > vh + 200) return;
        var offset = ((r.top + r.height / 2) - vh / 2) * -0.08;
        el.style.setProperty("--parallax", offset.toFixed(1) + "px");
      });
      progressEls.forEach(function (el) {
        var r = el.getBoundingClientRect();
        var p = (vh * 0.8 - r.top) / (r.height + vh * 0.2);
        el.style.setProperty("--progress", clamp(p, 0, 1).toFixed(3));
      });
    };
    w.addEventListener("scroll", function () {
      if (!scrollTick) { scrollTick = true; requestAnimationFrame(update); }
    }, { passive: true });
    w.addEventListener("resize", update);
    update();
  }

  /* ---------- Pointer light on dark CTA bands ---------- */
  if (finePointer && !reduceMotion) {
    $$("[data-spotlight]").forEach(function (el) {
      el.addEventListener("pointermove", function (e) {
        var r = el.getBoundingClientRect();
        el.style.setProperty("--mx", (e.clientX - r.left) + "px");
        el.style.setProperty("--my", (e.clientY - r.top) + "px");
      });
    });
  }

})();
