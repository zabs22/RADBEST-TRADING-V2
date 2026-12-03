/* RAD Best Trading — site interactions (draft 2). Vanilla JS, no dependencies.
   Every effect degrades gracefully: content and links work without JS, and
   motion is disabled for visitors who prefer reduced motion. */
(function () {
  "use strict";

  var d = document;
  var w = window;
  var reduceMotion = w.matchMedia("(prefers-reduced-motion: reduce)").matches;
  var finePointer = w.matchMedia("(pointer: fine)").matches;
  var WA_NUMBER = d.documentElement.getAttribute("data-wa") || "251903444440";
  var EMAIL = d.documentElement.getAttribute("data-email") || "info@radbesttrading.com";

  function $(sel, ctx) { return (ctx || d).querySelector(sel); }
  function $$(sel, ctx) { return Array.prototype.slice.call((ctx || d).querySelectorAll(sel)); }
  function clamp(v, a, b) { return Math.max(a, Math.min(b, v)); }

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

  /* ---------- 3D stages: layered cards that follow the pointer ---------- */
  /* Desktop: the scene follows the mouse.
     Touch: drag sideways to turn it, tilt the phone (gyroscope), or tap a card
     to bring it forward; while idle it sways gently so the depth is visible. */
  $$("[data-stage]").forEach(function (stage) {
    var scene = $("[data-scene]", stage);
    var bx = parseFloat(stage.getAttribute("data-rx") || "6");
    var by = parseFloat(stage.getAttribute("data-ry") || "-10");
    var base = function () {
      var k = w.innerWidth < 700 ? 0.55 : 1;
      return { x: bx * k, y: by * k };
    };
    var cur = base();
    var target = base();
    var running = false;
    var visible = true;
    var touchMode = !finePointer;
    var dragging = false;
    var gyro = null;
    var lastInput = 0;
    var t0 = performance.now();
    var area = stage.closest("section") || stage;
    var cards = $$(".stage-card", stage);
    var hint = $(".stage-hint", stage.parentNode);

    requestAnimationFrame(function () {
      setTimeout(function () { stage.classList.add("is-in"); }, 80);
    });

    /* tap (or click) a card to bring it to the front; tap again to put it back */
    cards.forEach(function (card) {
      card.addEventListener("click", function () {
        if (stage.dataset.dragged === "1") return;
        var on = !card.classList.contains("is-front");
        cards.forEach(function (c) { c.classList.toggle("is-front", on && c === card); });
        stage.classList.toggle("has-front", on);
        interacted();
      });
    });
    function interacted() {
      lastInput = performance.now();
      if (hint) hint.classList.add("is-done");
    }

    if (reduceMotion) return;

    function frame(now) {
      var b = base();
      var tx = target.x, ty = target.y;
      if (touchMode && !dragging) {
        if (gyro) {
          tx = b.x + gyro.x; ty = b.y + gyro.y;
        } else if (now - lastInput > 1600) {
          var t = (now - t0) / 1000;
          tx = b.x + Math.sin(t * 0.7) * 3.5;
          ty = b.y + Math.sin(t * 0.45) * 9;
        }
      }
      cur.x += (tx - cur.x) * 0.08;
      cur.y += (ty - cur.y) * 0.08;
      scene.style.setProperty("--rx", cur.x.toFixed(2) + "deg");
      scene.style.setProperty("--ry", cur.y.toFixed(2) + "deg");
      var settled = Math.abs(tx - cur.x) < 0.01 && Math.abs(ty - cur.y) < 0.01;
      if ((touchMode && visible) || !settled) requestAnimationFrame(frame);
      else running = false;
    }
    function kick() { if (!running) { running = true; requestAnimationFrame(frame); } }

    if (!touchMode) {
      area.addEventListener("pointermove", function (e) {
        if (e.pointerType !== "mouse" && e.pointerType !== "pen") return;
        var r = stage.getBoundingClientRect();
        var b = base();
        var dx = clamp((e.clientX - (r.left + r.width / 2)) / (r.width / 2), -1.4, 1.4);
        var dy = clamp((e.clientY - (r.top + r.height / 2)) / (r.height / 2), -1.4, 1.4);
        target.x = b.x - dy * 7;
        target.y = b.y + dx * 11;
        kick();
      });
      area.addEventListener("pointerleave", function () {
        target = base(); kick();
      });
      return;
    }

    /* ---- touch: drag sideways to rotate (vertical swipes still scroll the page) ---- */
    var sx = 0, sy = 0, startY = 0, startX = 0;
    stage.addEventListener("pointerdown", function (e) {
      dragging = true;
      stage.dataset.dragged = "0";
      sx = e.clientX; sy = e.clientY;
      startX = cur.x; startY = cur.y;
      interacted();
    });
    stage.addEventListener("pointermove", function (e) {
      if (!dragging) return;
      var dx = e.clientX - sx, dy = e.clientY - sy;
      if (Math.abs(dx) > 6) stage.dataset.dragged = "1";
      target.y = clamp(startY + (dx / stage.offsetWidth) * 50, -32, 32);
      target.x = clamp(startX - (dy / stage.offsetHeight) * 18, -14, 18);
      interacted();
    });
    var endDrag = function () {
      if (!dragging) return;
      dragging = false;
      target = base();
      lastInput = performance.now();
      setTimeout(function () { stage.dataset.dragged = "0"; }, 60);
    };
    stage.addEventListener("pointerup", endDrag);
    stage.addEventListener("pointercancel", endDrag);
    stage.addEventListener("pointerleave", endDrag);

    /* ---- touch: phone tilt (iOS asks permission on the first tap) ---- */
    var onOrient = function (e) {
      if (e.beta == null || e.gamma == null) return;
      gyro = {
        x: clamp((e.beta - 50) / 40, -1, 1) * -8,
        y: clamp(e.gamma / 30, -1, 1) * 14
      };
    };
    var DOE = w.DeviceOrientationEvent;
    if (DOE && typeof DOE.requestPermission === "function") {
      stage.addEventListener("click", function ask() {
        stage.removeEventListener("click", ask);
        DOE.requestPermission().then(function (state) {
          if (state === "granted") w.addEventListener("deviceorientation", onOrient);
        }).catch(function () {});
      });
    } else if (DOE) {
      w.addEventListener("deviceorientation", onOrient);
    }

    /* only animate while the stage is on screen */
    if ("IntersectionObserver" in w) {
      new IntersectionObserver(function (entries) {
        visible = entries[0].isIntersecting;
        if (visible) kick();
      }).observe(stage);
    }
    kick();
  });


  /* ---------- Tilt cards with moving glare ---------- */
  if (finePointer && !reduceMotion) {
    $$("[data-tilt]").forEach(function (card) {
      var max = parseFloat(card.getAttribute("data-tilt") || "8");
      card.addEventListener("pointermove", function (e) {
        var r = card.getBoundingClientRect();
        var px = (e.clientX - r.left) / r.width;
        var py = (e.clientY - r.top) / r.height;
        card.classList.add("is-tilting");
        card.style.setProperty("--ry", ((px - 0.5) * max * 2).toFixed(2) + "deg");
        card.style.setProperty("--rx", ((0.5 - py) * max * 2).toFixed(2) + "deg");
        card.style.setProperty("--gx", (px * 100).toFixed(1) + "%");
        card.style.setProperty("--gy", (py * 100).toFixed(1) + "%");
      });
      card.addEventListener("pointerleave", function () {
        card.classList.remove("is-tilting");
        card.style.setProperty("--rx", "0deg");
        card.style.setProperty("--ry", "0deg");
      });
    });
  }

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

  /* ---------- Quote request: compose the message for WhatsApp or email ----------
     The draft-1 form posted to a PHP script that does not exist; this sends the
     request through channels that work today, with nothing to host. */
  var form = $("#quote-form");
  if (form) {
    var lineSelect = $("#q-line", form);
    var params = new URLSearchParams(w.location.search);
    var wanted = params.get("line") || params.get("product");
    if (wanted && lineSelect) {
      Array.prototype.forEach.call(lineSelect.options, function (o) {
        if (o.value.toLowerCase() === wanted.toLowerCase()) lineSelect.value = o.value;
      });
      var details = form.closest("details");
      if (details) details.open = true;
    }
    var openFromHash = function () {
      var det = form.closest("details");
      if (det && w.location.hash === "#quote") {
        det.open = true;
        setTimeout(function () { det.scrollIntoView({ block: "start" }); }, 30);
      }
    };
    openFromHash();
    w.addEventListener("hashchange", openFromHash);
    var status = $(".form-status", form);
    var validate = function () {
      var ok = true;
      $$("[required]", form).forEach(function (field) {
        var err = d.getElementById(field.id + "-error");
        var bad = !field.value.trim() || (field.type === "email" && field.value && !/^\S+@\S+\.\S+$/.test(field.value));
        field.setAttribute("aria-invalid", bad ? "true" : "false");
        if (err) err.hidden = !bad;
        if (bad && ok) { field.focus(); ok = false; }
      });
      var email = $("#q-email", form);
      if (email && email.value && !/^\S+@\S+\.\S+$/.test(email.value)) {
        email.setAttribute("aria-invalid", "true");
        var ee = d.getElementById("q-email-error");
        if (ee) ee.hidden = false;
        if (ok) email.focus();
        ok = false;
      }
      return ok;
    };
    var compose = function () {
      var v = function (id) { var f = $("#" + id, form); return f ? f.value.trim() : ""; };
      var lines = [
        "Enquiry: RAD Best Trading",
        "Name: " + v("q-name"),
        v("q-company") ? "Company: " + v("q-company") : "",
        "Phone: " + v("q-phone"),
        v("q-email") ? "Email: " + v("q-email") : "",
        v("q-line") ? "Business line: " + v("q-line") : "",
        "",
        v("q-message")
      ].filter(function (l, i, arr) { return l !== "" || (i > 0 && arr[i - 1] !== ""); });
      return { text: lines.join("\n"), line: v("q-line") };
    };
    form.addEventListener("submit", function (e) {
      e.preventDefault();
      if (!validate()) return;
      var m = compose();
      w.open("https://wa.me/" + WA_NUMBER + "?text=" + encodeURIComponent(m.text), "_blank", "noopener");
      if (status) status.textContent = "WhatsApp has opened with your request. Press send there to deliver it.";
    });
    var emailBtn = $("[data-send-email]", form);
    if (emailBtn) {
      emailBtn.addEventListener("click", function () {
        if (!validate()) return;
        var m = compose();
        var subject = "Enquiry" + (m.line ? ": " + m.line : "");
        w.location.href = "mailto:" + (form.getAttribute("data-email") || EMAIL) + "?subject=" + encodeURIComponent(subject) + "&body=" + encodeURIComponent(m.text);
        if (status) status.textContent = "Your email app has opened with the request. Press send there to deliver it.";
      });
    }
    $$("input, select, textarea", form).forEach(function (f) {
      f.addEventListener("input", function () {
        if (f.getAttribute("aria-invalid") === "true" && f.value.trim()) {
          f.setAttribute("aria-invalid", "false");
          var err = d.getElementById(f.id + "-error");
          if (err) err.hidden = true;
        }
      });
    });
  }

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

  /* ---------- Carpet tile lab: laying patterns, colourways, tap-to-replace ---------- */
  var lab = $("[data-tilelab]");
  if (lab) {
    var floor = $(".lab-floor", lab);
    var COLS = 7, ROWS = 5;
    var frag = d.createDocumentFragment();
    for (var r = 0; r < ROWS; r++) {
      for (var c = 0; c < COLS; c++) {
        var t = d.createElement("button");
        t.type = "button";
        t.tabIndex = -1; /* decorative demo; the real controls are the buttons in the panel */
        t.className = "lab-tile" + (r % 2 ? " r-odd" : "") + (c % 2 ? " c-odd" : "") + ((r + c) % 2 ? " chk" : "");
        t.style.setProperty("--i", r + c);
        frag.appendChild(t);
      }
    }
    floor.appendChild(frag);
    floor.addEventListener("click", function (e) {
      var tileEl = e.target.closest(".lab-tile");
      if (!tileEl || reduceMotion) return;
      tileEl.classList.remove("is-swapping");
      void tileEl.offsetWidth; /* restart the animation */
      tileEl.classList.add("is-swapping");
    });
    floor.addEventListener("animationend", function (e) { e.target.classList.remove("is-swapping"); });

    var PATTERNS = {
      monolithic: "All tiles face the same direction for a smooth, continuous look.",
      ashlar: "Tiles face the same direction, with each column shifted by half a tile.",
      brick: "Tiles face the same direction, with each row shifted by half a tile, like brickwork.",
      quarter: "Each tile is turned 90° from its neighbours for a subtle chequerboard texture."
    };
    var patBtns = $$(".lab-patterns button", lab), desc = $("[data-lab-desc]", lab);
    patBtns.forEach(function (b) {
      b.addEventListener("click", function () {
        patBtns.forEach(function (x) { x.setAttribute("aria-pressed", x === b ? "true" : "false"); });
        floor.setAttribute("data-pattern", b.getAttribute("data-pattern"));
        if (desc) desc.textContent = PATTERNS[b.getAttribute("data-pattern")] || "";
      });
    });
    var swBtns = $$(".lab-swatches button", lab), swLabel = $("[data-lab-colour]", lab);
    swBtns.forEach(function (b, i) {
      b.addEventListener("click", function () {
        swBtns.forEach(function (x) { x.setAttribute("aria-pressed", x === b ? "true" : "false"); });
        floor.style.setProperty("--tc", b.style.getPropertyValue("--sw"));
        if (swLabel) swLabel.textContent = String(i + 1).padStart(2, "0");
      });
    });
  }

  /* ---------- WACKER grade finder ---------- */
  var finder = $("[data-finder]");
  if (finder) {
    var fChips = $$(".finder-chips button", finder), fGrades = $$("[data-grade]", finder);
    fChips.forEach(function (chip) {
      chip.addEventListener("click", function () {
        fChips.forEach(function (x) { x.setAttribute("aria-pressed", x === chip ? "true" : "false"); });
        var match = chip.getAttribute("data-match").split(" ");
        var all = match[0] === "all";
        finder.classList.toggle("is-filtered", !all);
        fGrades.forEach(function (g) {
          g.classList.toggle("is-match", !all && match.indexOf(g.getAttribute("data-grade")) > -1);
        });
      });
    });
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

  /* ---------- Site search (header button, "/" or Ctrl+K) ----------
     A static index of every business line, section and product on the site.
     When a product is added to a page, add a line here so it can be found. */
  var searchBtns = $$("[data-search-open]");
  if (searchBtns.length) {
    // page URLs come from the Laravel routes (window.RADBEST, set in partials/head.blade.php)
    var R = (window.RADBEST && window.RADBEST.routes) || {};
    var HOME = R.home || "index.html", QUOTE = R.quote || "request-quote.html",
        OF = R.office || "office-furniture.html", FSL = R.fsl || "fsl-lighting.html", WB = R.blinds || "window-blinds.html",
        CT = R.carpet || "carpet-tiles.html", WK = R.sealant || "silicone-sealant.html", FC = R.facade || "facade-systems.html";
    // [title, where it is, link, extra words people may type]
    var INDEX = [
      ["Office Furniture", "Business line", OF, "desk chair table cabinet storage workstation boardroom meeting reception sofa furniture"],
      ["Executive Office Chair", "Office Furniture · Office", OF + "#office", "leather chair ergonomic manager"],
      ["Executive Desk", "Office Furniture · Office", OF + "#office", "manager table l-shaped"],
      ["Workstation Desk", "Office Furniture · Office", OF + "#office", "open plan staff cubicle"],
      ["Conference Table", "Office Furniture · Office", OF + "#office", "meeting boardroom table"],
      ["Filing Cabinet", "Office Furniture · Office", OF + "#office", "storage drawer cupboard file"],
      ["Visitor Chair", "Office Furniture · Office", OF + "#office", "guest chair seating"],
      ["Reception Desk", "Office Furniture · Commercial", OF + "#commercial", "front desk counter lobby"],
      ["Waiting Area Sofa", "Office Furniture · Commercial", OF + "#commercial", "lounge couch seating waiting room"],
      ["Restaurant Table Set", "Office Furniture · Commercial", OF + "#commercial", "cafe dining hospitality chairs"],
      ["Hotel Lounge Chair", "Office Furniture · Commercial", OF + "#commercial", "armchair hospitality lobby"],
      ["Custom Office Fit-Out", "Office Furniture · Custom & made-to-measure", OF + "#custom", "bespoke interior project fitout"],
      ["Made-to-Measure Shelving", "Office Furniture · Custom & made-to-measure", OF + "#custom", "bespoke shelves bookcase storage wall unit"],
      ["Bespoke Sofa", "Office Furniture · Custom & made-to-measure", OF + "#custom", "custom couch seating"],
      ["FSL Lighting", "Business line · Exclusive FSL importer", FSL, "light lights lamp led bulb fsl foshan lighting"],
      ["Residential Lighting", "FSL Lighting", FSL + "#residential", "home house bulb filament candle ceiling lamp"],
      ["Commercial Lighting", "FSL Lighting", FSL + "#commercial", "office retail downlight track spotlight panel"],
      ["Outdoor Lighting", "FSL Lighting", FSL + "#outdoor", "street light streetlight floodlight landscape exterior garden"],
      ["Smart Lighting", "FSL Lighting", FSL + "#smart", "rgb remote app colour changing wifi"],
      ["LED A-Bulb", "FSL Lighting · Popular fittings", FSL + "#range", "bulb lamp e27"],
      ["High-Power LED T-Bulb", "FSL Lighting · Popular fittings", FSL + "#range", "bulb lamp high power"],
      ["LED Floodlight", "FSL Lighting · Popular fittings", FSL + "#range", "flood light outdoor security"],
      ["Automotive LED & Halogen Bulbs (H4, H7)", "FSL Lighting", FSL, "car vehicle headlight headlamp h4 h7 halogen"],
      ["Choosing Light Colour (3000K, 4000K, 6500K)", "FSL Lighting", FSL + "#kelvin", "warm white cool white daylight kelvin colour temperature"],
      ["FSL Catalogue & Price List", "FSL Lighting", FSL + "#docs", "catalog catalogue price list brochure"],
      ["Window Blinds", "Business line", WB, "blind curtain shade window"],
      ["Roller Blinds", "Window Blinds", WB + "#range", "roller shade"],
      ["Zebra Blinds", "Window Blinds", WB + "#range", "day night dual"],
      ["Venetian Blinds", "Window Blinds", WB + "#range", "slat aluminium wooden"],
      ["Vertical Blinds", "Window Blinds", WB + "#range", "vertical slats"],
      ["Roman Blinds", "Window Blinds", WB + "#range", "fabric fold"],
      ["Blackout Blinds", "Window Blinds", WB + "#range", "dark room block light"],
      ["Carpet Tiles", "Business line", CT, "carpet floor flooring rug tile nylon"],
      ["Modular 500 × 500 mm Carpet Tiles", "Carpet Tiles", CT + "#modular", "modular square replace tile"],
      ["Nylon Carpet with PVC Backing", "Carpet Tiles · Features", CT + "#features", "nylon waterproof pvc backing durable"],
      ["Carpet Colourways & Laying Patterns", "Carpet Tiles", CT + "#lab", "colour color pattern grey blue sand charcoal"],
      ["Carpet Samples", "Carpet Tiles", CT + "#docs", "sample swatch"],
      ["WACKER® Sealant", "Business line · Official exclusive distributor", WK, "silicone sealant wacker glue caulk adhesive"],
      ["WACKER® GP", "WACKER Sealant · Grades", WK + "#grades", "general purpose silicone anti fungal"],
      ["WACKER® GS", "WACKER Sealant · Grades", WK + "#grades", "glazing glass silicone"],
      ["WACKER® WN", "WACKER Sealant · Grades", WK + "#grades", "weatherproof neutral construction"],
      ["WACKER® HS / HA", "WACKER Sealant · Grades", WK + "#grades", "hybrid adhesive sealant"],
      ["Specialty & Façade Sealants", "WACKER Sealant · Grades", WK + "#grades", "facade structural specialty"],
      ["Sealant Datasheets", "WACKER Sealant", WK + "#docs", "datasheet tds technical"],
      ["Façade Systems", "Business line", FC, "aluminium aluminum glass facade building"],
      ["Curtain Wall Systems", "Façade Systems", FC + "#systems", "curtain wall glazing glass facade"],
      ["Aluminium Windows & Doors", "Façade Systems", FC + "#systems", "aluminum window door sliding"],
      ["Cladding & Sun Shading", "Façade Systems", FC + "#systems", "cladding panel louvre shade"],
      ["Shopfronts & Glass Partitions", "Façade Systems", FC + "#systems", "shop front glass partition office"],
      ["New Arrivals", "Home", HOME + "#new-arrivals", "new latest stock just arrived"],
      ["Solutions by Space", "Home", HOME + "#solutions", "office bank hotel school space room"],
      ["Why RAD Best", "Home", HOME + "#why", "about company"],
      ["How We Work", "Home", HOME + "#process", "process installation delivery quotation"],
      ["Showroom & Contact", "Garad Mall, Wello Sefer, Addis Ababa", HOME + "#contact", "address location map visit phone contact"],
      ["Request a Quote", "Contact us", QUOTE, "quote quotation price enquiry contact form"]
    ];
    var SUGGEST = [0, 14, 25, 32, 37, 44];

    var norm = function (s) {
      return s.toLowerCase().normalize("NFD").replace(/[̀-ͯ]/g, "").replace(/[®&·×,()/-]/g, " ");
    };
    var stem = function (t) { return t.length > 3 ? t.replace(/(es|s)$/, "") : t; };
    var esc = function (s) { return s.replace(/[&<>"]/g, function (c) { return { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;" }[c]; }); };
    var HAY = INDEX.map(function (e) { return { title: norm(e[0]), all: norm(e.join(" ")) }; });

    var sd = d.createElement("div");
    sd.className = "search";
    sd.id = "site-search";
    sd.hidden = true;
    sd.innerHTML =
      '<div class="search-backdrop" data-search-close></div>' +
      '<div class="search-panel" role="dialog" aria-modal="true" aria-label="Search the site">' +
        '<form class="search-field" role="search" action="#">' +
          '<svg class="i" aria-hidden="true"><use href="#i-search"/></svg>' +
          '<input type="search" placeholder="Search products, e.g. zebra blinds, floodlight" aria-label="Search products and pages" autocomplete="off" spellcheck="false" />' +
          '<button class="search-close" type="button" data-search-close><svg class="i" aria-hidden="true"><use href="#i-close"/></svg><span class="visually-hidden">Close search</span></button>' +
        "</form>" +
        '<div class="search-body"><p class="search-label" aria-live="polite"></p><div class="search-results"></div></div>' +
        '<p class="search-hint">Press Enter to open the first result, Esc to close.</p>' +
      "</div>";
    d.body.appendChild(sd);
    var sInput = $("input", sd), sList = $(".search-results", sd), sLabel = $(".search-label", sd), sOpener = null;

    var render = function () {
      var q = sInput.value.trim();
      var tokens = norm(q).split(/\s+/).filter(Boolean).map(stem);
      var hits;
      if (!tokens.length) {
        sLabel.textContent = "Business lines";
        hits = SUGGEST;
      } else {
        hits = [];
        HAY.forEach(function (h, i) {
          var ok = tokens.every(function (t) { return h.all.indexOf(t) > -1; });
          if (!ok) return;
          var score = tokens.reduce(function (s, t) { return s + (h.title.indexOf(t) > -1 ? 2 : 0) + (h.title.indexOf(t) === 0 ? 1 : 0); }, 0);
          hits.push({ i: i, s: score });
        });
        hits.sort(function (a, b) { return b.s - a.s || a.i - b.i; });
        hits = hits.slice(0, 12).map(function (h) { return h.i; });
        sLabel.textContent = hits.length ? hits.length + (hits.length === 1 ? " result" : " results") : "";
      }
      if (!hits.length) {
        var wa = "https://wa.me/" + WA_NUMBER + "?text=" + encodeURIComponent("Hello RAD Best, do you supply: " + q + "?");
        sList.innerHTML = '<p class="search-empty">Nothing on the site matches “' + esc(q) + '”. We may still be able to supply it: <a href="' + wa + '" target="_blank" rel="noopener">ask us on WhatsApp</a>.</p>';
        return;
      }
      var marker = tokens.length ? new RegExp("(" + tokens.map(function (t) { return t.replace(/[.*+?^${}()|[\]\\]/g, "\\$&"); }).join("|") + ")", "gi") : null;
      sList.innerHTML = hits.map(function (i) {
        var e = INDEX[i], title = esc(e[0]);
        if (marker) title = title.replace(marker, "<mark>$1</mark>");
        return '<a href="' + e[2] + '"><strong>' + title + "</strong><small>" + esc(e[1]) + '</small><svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a>';
      }).join("");
    };

    var setSearch = function (open, opener) {
      if (open) {
        sOpener = opener || d.activeElement;
        sd.hidden = false;
        d.documentElement.style.overflow = "hidden";
        render();
        sInput.focus();
        sInput.select();
      } else {
        sd.hidden = true;
        d.documentElement.style.overflow = "";
        if (sOpener && sOpener.focus) sOpener.focus({ preventScroll: true });
      }
    };

    searchBtns.forEach(function (b) { b.addEventListener("click", function () { setSearch(true, b); }); });
    $$("[data-search-close]", sd).forEach(function (b) { b.addEventListener("click", function () { setSearch(false); }); });
    sInput.addEventListener("input", render);
    $("form", sd).addEventListener("submit", function (e) {
      e.preventDefault();
      var first = $("a", sList);
      if (first) first.click();
    });
    sList.addEventListener("click", function (e) {
      if (e.target.closest("a[href]") && !e.target.closest("[target]")) setSearch(false);
    });
    sd.addEventListener("keydown", function (e) {
      if (e.key === "Escape") { e.preventDefault(); setSearch(false); return; }
      var links = $$("a", sList);
      var at = links.indexOf(d.activeElement);
      if (e.key === "ArrowDown" && links.length) {
        e.preventDefault();
        links[Math.min(at + 1, links.length - 1)].focus();
      } else if (e.key === "ArrowUp" && at > -1) {
        e.preventDefault();
        if (at === 0) sInput.focus(); else links[at - 1].focus();
      } else if (e.key === "Tab") {
        var f = [sInput].concat(links, [$(".search-close", sd)]);
        var k = f.indexOf(d.activeElement);
        if (e.shiftKey && k <= 0) { e.preventDefault(); f[f.length - 1].focus(); }
        else if (!e.shiftKey && k === f.length - 1) { e.preventDefault(); f[0].focus(); }
      }
    });
    d.addEventListener("keydown", function (e) {
      if (!sd.hidden) return;
      var typing = /^(INPUT|TEXTAREA|SELECT)$/.test(d.activeElement.tagName) || d.activeElement.isContentEditable;
      if ((e.key === "/" && !typing) || ((e.key || "").toLowerCase() === "k" && (e.ctrlKey || e.metaKey))) {
        e.preventDefault();
        setSearch(true);
      }
    });
  }

})();
