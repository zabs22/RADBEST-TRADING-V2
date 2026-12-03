/* RAD Best Trading: components/stage-3d.js
   Split from the original radbest.js; needs global/core.js first. */
(function () {
  "use strict";

  var RB = window.RadBest,
      d = RB.d, w = RB.w, $ = RB.$, $$ = RB.$$, clamp = RB.clamp, reduceMotion = RB.reduceMotion, finePointer = RB.finePointer;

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

})();
