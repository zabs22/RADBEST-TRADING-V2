/* RAD Best Trading — site interactions (draft 2). Vanilla JS, no dependencies.
   Every effect degrades gracefully: content and links work without JS, and
   motion is disabled for visitors who prefer reduced motion. */
(function () {
  "use strict";

  var d = document;
  var w = window;

  /* Shared helpers: every other script reads them from window.RadBest */
  w.RadBest = {
    d: d,
    w: w,
    reduceMotion: w.matchMedia("(prefers-reduced-motion: reduce)").matches,
    finePointer: w.matchMedia("(pointer: fine)").matches,
    WA_NUMBER: d.documentElement.getAttribute("data-wa") || "251903444440",
    EMAIL: d.documentElement.getAttribute("data-email") || "info@radbesttrading.com",
    $: function (sel, ctx) { return (ctx || d).querySelector(sel); },
    $$: function (sel, ctx) { return Array.prototype.slice.call((ctx || d).querySelectorAll(sel)); },
    clamp: function (v, a, b) { return Math.max(a, Math.min(b, v)); }
  };
})();
