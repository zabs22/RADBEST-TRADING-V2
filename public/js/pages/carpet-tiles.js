/* RAD Best Trading: pages/carpet-tiles.js
   Split from the original radbest.js; needs global/core.js first. */
(function () {
  "use strict";

  var RB = window.RadBest,
      d = RB.d, w = RB.w, $ = RB.$, $$ = RB.$$, reduceMotion = RB.reduceMotion;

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

})();
