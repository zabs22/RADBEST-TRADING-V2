/* RAD Best Trading: pages/silicone-sealant.js
   Split from the original radbest.js; needs global/core.js first. */
(function () {
  "use strict";

  var RB = window.RadBest,
      d = RB.d, $ = RB.$, $$ = RB.$$;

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

})();
