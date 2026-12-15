/* RAD Best Trading: global/search.js
   Split from the original radbest.js; needs global/core.js first. */
(function () {
  "use strict";

  var RB = window.RadBest,
      d = RB.d, w = RB.w, $ = RB.$, $$ = RB.$$, WA_NUMBER = RB.WA_NUMBER;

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
      ["Office Furniture", "Business Line", OF, "desk chair table cabinet storage workstation boardroom meeting reception sofa furniture"],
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
      ["Custom Office Fit-Out", "Office Furniture · Custom & Made-to-Measure", OF + "#custom", "bespoke interior project fitout"],
      ["Made-to-Measure Shelving", "Office Furniture · Custom & Made-to-Measure", OF + "#custom", "bespoke shelves bookcase storage wall unit"],
      ["Bespoke Sofa", "Office Furniture · Custom & Made-to-Measure", OF + "#custom", "custom couch seating"],
      ["FSL Lighting", "Business Line · Exclusive FSL Importer", FSL, "light lights lamp led bulb fsl foshan lighting"],
      ["Residential Lighting", "FSL Lighting", FSL + "#residential", "home house bulb filament candle ceiling lamp"],
      ["Commercial Lighting", "FSL Lighting", FSL + "#commercial", "office retail downlight track spotlight panel"],
      ["Outdoor Lighting", "FSL Lighting", FSL + "#outdoor", "street light streetlight floodlight landscape exterior garden"],
      ["Smart Lighting", "FSL Lighting", FSL + "#smart", "rgb remote app colour changing wifi"],
      ["Spot Lights", "FSL Lighting", FSL + "#type-spot", "spotlight downlight recessed gimbal"],
      ["Panel Lights", "FSL Lighting", FSL + "#type-panel", "panel ceiling 600x600 office"],
      ["Linear Lights", "FSL Lighting", FSL + "#type-linear", "linear suspended bar strip office"],
      ["Aluminium Profiles", "FSL Lighting", FSL + "#type-profiles", "aluminium profile channel led strip diffuser"],
      ["Track Lights", "FSL Lighting", FSL + "#type-track", "track rail spot shop"],
      ["Flood Lights", "FSL Lighting", FSL + "#type-flood", "flood light outdoor security stadium rgb"],
      ["Exit Lights", "FSL Lighting", FSL + "#type-exit", "exit sign emergency arrow running man"],
      ["Emergency Lights", "FSL Lighting", FSL + "#type-emergency", "emergency battery backup power failure bulkhead"],
      ["Magnetic Lights", "FSL Lighting", FSL + "#type-magnetic", "magnetic rail track slim connector"],
      ["Automotive LED & Halogen Bulbs (H4, H7)", "FSL Lighting", FSL, "car vehicle headlight headlamp h4 h7 halogen"],
      ["Choosing Light Colour (3000K, 4000K, 6500K)", "FSL Lighting", FSL + "#kelvin", "warm white cool white daylight kelvin colour temperature"],
      ["FSL Catalogue & Price List", "FSL Lighting", FSL + "#docs", "catalog catalogue price list brochure"],
      ["Window Blinds", "Business Line", WB, "blind curtain shade window"],
      ["Roller Blinds", "Window Blinds", WB + "#range", "roller shade"],
      ["Zebra Blinds", "Window Blinds", WB + "#range", "day night dual"],
      ["Venetian Blinds", "Window Blinds", WB + "#range", "slat aluminium wooden"],
      ["Vertical Blinds", "Window Blinds", WB + "#range", "vertical slats"],
      ["Roman Blinds", "Window Blinds", WB + "#range", "fabric fold"],
      ["Blackout Blinds", "Window Blinds", WB + "#range", "dark room block light"],
      ["Carpet Tiles", "Business Line", CT, "carpet floor flooring rug tile nylon"],
      ["Modular 500 × 500 mm Carpet Tiles", "Carpet Tiles", CT + "#modular", "modular square replace tile"],
      ["Nylon Carpet with PVC Backing", "Carpet Tiles · Features", CT + "#features", "nylon waterproof pvc backing durable"],
      ["Carpet Colourways & Laying Patterns", "Carpet Tiles", CT + "#lab", "colour color pattern grey blue sand charcoal"],
      ["Carpet Samples", "Carpet Tiles", CT + "#docs", "sample swatch"],
      ["WACKER® Sealant", "Business Line · Official Exclusive Distributor", WK, "silicone sealant wacker glue caulk adhesive"],
      ["WACKER® GP", "WACKER Sealant · Grades", WK + "#grades", "general purpose silicone anti fungal"],
      ["WACKER® GS", "WACKER Sealant · Grades", WK + "#grades", "glazing glass silicone"],
      ["WACKER® WN", "WACKER Sealant · Grades", WK + "#grades", "weatherproof neutral construction"],
      ["WACKER® HS / HA", "WACKER Sealant · Grades", WK + "#grades", "hybrid adhesive sealant"],
      ["Specialty & Façade Sealants", "WACKER Sealant · Grades", WK + "#grades", "facade structural specialty"],
      ["Sealant Datasheets", "WACKER Sealant", WK + "#docs", "datasheet tds technical"],
      ["Façade Systems", "Business Line", FC, "aluminium aluminum glass facade building"],
      ["Curtain Wall Systems", "Façade Systems", FC + "#systems", "curtain wall glazing glass facade"],
      ["Aluminium Windows & Doors", "Façade Systems", FC + "#systems", "aluminum window door sliding"],
      ["Cladding & Sun Shading", "Façade Systems", FC + "#systems", "cladding panel louvre shade"],
      ["Shopfronts & Glass Partitions", "Façade Systems", FC + "#systems", "shop front glass partition office"],
      ["New Arrivals", "Home", HOME + "#new-arrivals", "new latest stock just arrived"],
      ["Solutions by Space", "Home", HOME + "#solutions", "office bank hotel school space room"],
      ["Why RAD Best", "Home", HOME + "#why", "about company"],
      ["How We Work", "Home", HOME + "#process", "process installation delivery quotation"],
      ["Showroom & Contact", "Garad Mall, Wello Sefer, Addis Ababa", HOME + "#contact", "address location map visit phone contact"],
      ["Request a Quote", "Contact Us", QUOTE, "quote quotation price enquiry contact form"]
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
