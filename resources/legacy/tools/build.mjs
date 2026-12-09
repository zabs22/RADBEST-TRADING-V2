// RAD Best Trading — static page generator (draft 2)
// Run from the project root:  node tools/build.mjs
// Shared header, footer, contact channels and the five business lines are
// defined once here, so every page stays consistent. Edit, re-run, done.

import { writeFileSync } from "node:fs";
import { fileURLToPath } from "node:url";
import { dirname, join } from "node:path";

const ROOT = join(dirname(fileURLToPath(import.meta.url)), "..");

/* ------------------------------------------------------------------ */
/* Contact details — change them here only.                            */
/* WhatsApp business number is still to be confirmed by the client.     */
/* ------------------------------------------------------------------ */
const C = {
    phoneDisplay: "+251 90 344 4440",
    phoneTel: "+251903444440",
    wa: "251903444440",
    telegram: "https://t.me/+251903444440",
    email: "info@radbesttrading.com",
    address: "Garad Mall, Wello Sefer, Addis Ababa",
    mapLink: "https://maps.app.goo.gl/nDFi3P8b889qCHPE6",
    mapEmbed:
        "https://www.google.com/maps?q=Garad%20Mall%2C%20Wello%20Sefer%2C%20Addis%20Ababa&output=embed",
    facebook: "https://www.facebook.com/share/1A5xgWtS7w/",
    instagram: "https://www.instagram.com/radbesttradingplc/",
    site: "https://www.radbesttrading.com/",
};

/* image pixel sizes (images/web/<name>.jpg and <name>-800.jpg) */
const IMG = {
    "carpet-1": [750, 928],
    "carpet-2": [750, 917],
    "commercial-1": [1600, 905],
    "commercial-2": [1600, 900],
    "custom-1": [1600, 900],
    "custom-2": [1600, 901],
    "custom-3": [1600, 901],
    "light-1": [800, 798],
    "light-2": [951, 1280],
    "office-1": [1600, 900],
    "office-2": [1600, 900],
    "office-3": [1600, 903],
    "resources-1-1": [1600, 900],
    "resources-1-2": [1024, 1536],
    "resources-1-3": [939, 1676],
    "resources-1-4": [1122, 1402],
    "sealant-1": [1080, 1078],
    "sealant-2": [960, 1280],
    "section-benefit": [1081, 1396],
    "service-item-3": [1600, 920],
    "service-item-6": [1600, 898],
    "shatter-1": [1200, 1200],
    "shatter-2": [1179, 1203],
    "shatter-3": [886, 1280],
    "testimonials-1": [941, 1672],
    "testimonials-2": [1600, 900],
    "testimonials-3": [1600, 907],
};

/* ------------------------------------------------------------------ */
/* Helpers                                                             */
/* ------------------------------------------------------------------ */
const esc = (s) =>
    String(s)
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;");
const wa = (text) => `https://wa.me/${C.wa}?text=${encodeURIComponent(text)}`;
const mail = (subject, body = "") =>
    `mailto:${C.email}?subject=${encodeURIComponent(subject)}${body ? `&body=${encodeURIComponent(body)}` : ""}`;
const icon = (name, cls = "") =>
    `<svg class="i${cls ? " " + cls : ""}" aria-hidden="true"><use href="#i-${name}"/></svg>`;
const waIcon = (cls = "") => icon("whatsapp", ("i--fill " + cls).trim());

function src(name) {
    const [w] = IMG[name];
    return w > 800
        ? {
              src: `images/web/${name}.jpg`,
              srcset: `images/web/${name}-800.jpg 800w, images/web/${name}.jpg ${w}w`,
          }
        : { src: `images/web/${name}.jpg`, srcset: "" };
}
function img(
    name,
    {
        alt = "",
        sizes = "100vw",
        eager = false,
        priority = eager,
        cls = "",
    } = {},
) {
    const [w, h] = IMG[name];
    const s = src(name);
    return `<img${cls ? ` class="${cls}"` : ""} src="${s.src}"${s.srcset ? ` srcset="${s.srcset}" sizes="${sizes}"` : ""} width="${w}" height="${h}" alt="${esc(alt)}"${
        priority ? ' fetchpriority="high"' : eager ? "" : ' loading="lazy"'
    } decoding="async" />`;
}
const thumb = (name, alt = "", size = 80) =>
    `<img src="images/web/${name}-800.jpg" width="${size}" height="${size}" alt="${esc(alt)}" loading="lazy" decoding="async" />`;

/* ------------------------------------------------------------------ */
/* The five business lines, ordered by turnover                         */
/* ------------------------------------------------------------------ */
const LINES = [
    {
        key: "office",
        num: "01",
        file: "office-furniture.html",
        name: "Office Furniture",
        short: "Office furniture",
        tileImg: "resources-1-2",
        tileAlt:
            "Executive leather office chair at a desk with lit shelving behind",
        tileDesc:
            "Executive, workstation, boardroom, commercial and made-to-measure furniture.",
        lead: "Ergonomic chairs, desks and storage that keep your team productive and comfortable all day, plus commercial seating and made-to-measure pieces for every kind of workplace.",
        title: "Office Furniture Supplier in Addis Ababa | RAD Best Trading",
        desc: "Executive desks, office chairs, workstations, conference tables, commercial seating and custom fit-out furniture for offices, banks, hotels and schools in Addis Ababa.",
        stage: [
            {
                img: "office-1",
                alt: "White executive desk with black visitor chairs in an open-plan office",
            },
            {
                img: "testimonials-3",
                alt: "Boardroom table with black leather chairs",
            },
            {
                img: "custom-1",
                alt: "Executive desk with city views and leather chair",
            },
            {
                img: "commercial-2",
                alt: "Black leather lounge seating for a waiting area",
            },
        ],
        ratio: "16 / 10.5",
        groups: [
            {
                id: "office",
                label: "Office",
                heading: "Office furniture",
                banner: "office-2",
                bannerAlt:
                    "L-shaped executive desk with walnut top beside floor-to-ceiling windows",
                lead: "Ergonomic chairs, desks and storage that keep your team productive and comfortable all day.",
                items: [
                    "Executive Office Chair",
                    "Executive Desk",
                    "Workstation Desk",
                    "Conference Table",
                    "Filing Cabinet",
                    "Visitor Chair",
                ],
            },
            {
                id: "commercial",
                label: "Commercial",
                heading: "Commercial furniture",
                banner: "commercial-2",
                bannerAlt:
                    "Black leather sofas and armchair around a timber coffee table",
                lead: "Durable seating and fittings for hotels, restaurants, schools, waiting areas and public spaces.",
                items: [
                    "Reception Desk",
                    "Waiting Area Sofa",
                    "Restaurant Table Set",
                    "Hotel Lounge Chair",
                ],
            },
            {
                id: "custom",
                label: "Custom",
                heading: "Custom & made-to-measure",
                banner: "custom-2",
                bannerAlt:
                    "Made-to-measure executive desk and lit shelving wall",
                lead: "Made-to-order pieces built to your exact size, material and finish for spaces that need something unique.",
                items: [
                    "Custom Office Fit-Out",
                    "Made-To-Measure Shelving",
                    "Bespoke Sofa",
                ],
            },
        ],
        apps: [
            "Corporate offices",
            "Banks",
            "Hotels",
            "Schools",
            "Developers & contractors",
            "Waiting areas",
        ],
    },
    {
        key: "lighting",
        num: "02",
        file: "led-lights.html",
        name: "Lighting Solutions",
        short: "Lighting",
        tileImg: "light-1",
        tileAlt: "Gold LED ring pendant against a dark blue wall",
        tileDesc: "Energy-efficient LED, decorative and smart lighting.",
        lead: "Quality, energy-efficient LED and smart lighting solutions: pendants, chandeliers and fixtures that set the mood and complete the look of every space.",
        title: "LED & Smart Lighting Supplier in Addis Ababa | RAD Best Trading",
        desc: "Energy-efficient LED ceiling lights, pendants, chandeliers and wall lights for offices, hotels, banks and commercial spaces in Addis Ababa.",
        stage: [
            {
                img: "light-2",
                alt: "Gold layered LED chandelier with three suspended frames",
            },
            {
                img: "light-1",
                alt: "Gold LED ring pendant against a dark blue wall",
            },
        ],
        ratio: "4 / 5",
        groups: [
            {
                id: "range",
                label: "The range",
                heading: "Lighting we supply",
                lead: "Every item can be quoted on its own or as part of a complete fit-out.",
                items: [
                    "LED Ceiling Light",
                    "Pendant Light",
                    "Chandelier",
                    "Wall Sconce",
                    "Floor Lamp",
                    "Table Lamp",
                ],
            },
        ],
        apps: [
            "Offices & boardrooms",
            "Hotel lobbies",
            "Banks",
            "Retail & showrooms",
            "Residential developments",
        ],
    },
    {
        key: "carpet",
        num: "03",
        file: "carpet-tiles.html",
        name: "Carpet Tiles",
        short: "Carpet tiles",
        tileImg: "carpet-2",
        tileAlt: "Stack of carpet tiles in charcoal, navy, aqua, sand and grey",
        tileDesc: "Durable, easy-to-install tiles in a wide range of colours.",
        lead: "Durable, easy-to-install carpet tiles for offices, hotels and commercial floors, in a wide range of colours and textures.",
        title: "Carpet Tiles Supplier in Addis Ababa | RAD Best Trading",
        desc: "Office, commercial, patterned and heavy-duty carpet tiles with underlay for offices, hotels, schools and banks in Addis Ababa.",
        stage: [
            {
                img: "carpet-2",
                alt: "Stack of carpet tiles in charcoal, navy, aqua, sand and grey",
            },
            {
                img: "carpet-1",
                alt: "Five carpet tile samples fanned out on a timber floor",
            },
        ],
        ratio: "4 / 5",
        groups: [
            {
                id: "range",
                label: "The range",
                heading: "Carpet tiles we supply",
                lead: "Every item can be quoted on its own or as part of a complete fit-out.",
                items: [
                    "Office Carpet Tiles",
                    "Commercial Carpet Tiles",
                    "Patterned Carpet Tiles",
                    "Plain Carpet Tiles",
                    "Heavy-Duty Carpet Tiles",
                    "Carpet Tile Underlay",
                ],
            },
        ],
        apps: [
            "Open-plan offices",
            "Hotels",
            "Schools",
            "Conference rooms",
            "Banks",
        ],
    },
    {
        key: "blinds",
        num: "04",
        file: "window-blinds.html",
        name: "Window Blinds",
        short: "Window blinds",
        tileImg: "shatter-3",
        tileAlt:
            "Grey roller blind with chain control mounted below a window head",
        tileDesc: "Roller, zebra and venetian blinds for light and privacy.",
        lead: "Roller, zebra and venetian blinds that control light and privacy while giving every window a clean, modern finish.",
        title: "Window Blinds Supplier in Addis Ababa | RAD Best Trading",
        desc: "Roller, zebra, venetian, vertical, roman and blackout blinds for offices, meeting rooms, hotels and schools in Addis Ababa.",
        stage: [
            {
                img: "shatter-3",
                alt: "Grey roller blind with chain control mounted below a window head",
            },
            {
                img: "shatter-2",
                alt: "Zebra blinds in black, sand, grey and white",
                contain: true,
            },
            {
                img: "shatter-1",
                alt: "Roller blinds in grey, sand, white and charcoal fabrics",
                contain: true,
            },
        ],
        ratio: "4 / 5",
        groups: [
            {
                id: "range",
                label: "The range",
                heading: "Window blinds we supply",
                lead: "Every item can be quoted on its own or as part of a complete fit-out.",
                items: [
                    "Roller Blinds",
                    "Zebra Blinds",
                    "Venetian Blinds",
                    "Vertical Blinds",
                    "Roman Blinds",
                    "Blackout Blinds",
                ],
            },
        ],
        apps: ["Offices", "Meeting rooms", "Hotels", "Schools", "Banks"],
    },
    {
        key: "sealant",
        num: "05",
        file: "silicone-sealant.html",
        name: "Silicone Sealant",
        short: "Silicone sealant",
        tileImg: "sealant-2",
        tileAlt:
            "Cartridge of WACKER GP general-purpose silicone sealant on a shelf",
        tileDesc:
            "Waterproof, flexible sealants for glazing and construction joints.",
        lead: "High-performance silicone sealants for glazing, kitchens, bathrooms and construction joints: waterproof, flexible and long-lasting.",
        title: "Silicone Sealant Supplier in Addis Ababa | RAD Best Trading",
        desc: "Neutral-cure, general-purpose, sanitary, glazing, structural and fire-rated silicone sealants for contractors and developers in Addis Ababa.",
        stage: [
            {
                img: "sealant-2",
                alt: "Cartridge of WACKER GP general-purpose silicone sealant on a shelf",
            },
            {
                img: "sealant-1",
                alt: "WACKER GP general-purpose silicone sealant cartridge, made in Germany",
                contain: true,
            },
        ],
        ratio: "4 / 5",
        brandNote:
            "Shown: WACKER GP general-purpose silicone sealant, made in Germany.",
        groups: [
            {
                id: "range",
                label: "The range",
                heading: "Silicone sealants we supply",
                lead: "Every product can be quoted by the cartridge or in bulk for site supply.",
                items: [
                    "Neutral Cure Silicone",
                    "General Purpose Silicone",
                    "Sanitary Silicone",
                    "Glazing Silicone",
                    "Structural Silicone",
                    "Fire-Rated Sealant",
                ],
            },
        ],
        apps: [
            "Glazing & curtain walls",
            "Kitchens",
            "Bathrooms",
            "Construction joints",
            "Contractors & developers",
        ],
    },
];
const LINE = Object.fromEntries(LINES.map((l) => [l.key, l]));

/* ------------------------------------------------------------------ */
/* Shared pieces                                                       */
/* ------------------------------------------------------------------ */
const SPRITE = `<svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
  <symbol id="i-phone" viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.8 19.8 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92Z"/></symbol>
  <symbol id="i-whatsapp" viewBox="0 0 24 24"><path d="M17.47 14.38c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.16-.17.2-.35.22-.64.07-.3-.15-1.26-.46-2.39-1.47-.88-.79-1.48-1.76-1.65-2.06-.17-.3-.02-.46.13-.6.13-.14.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.03-.52-.07-.15-.67-1.61-.92-2.2-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.21 3.07c.15.2 2.1 3.2 5.08 4.49.71.3 1.26.49 1.7.63.71.22 1.36.19 1.87.12.57-.09 1.76-.72 2-1.42.25-.69.25-1.29.17-1.41-.07-.13-.27-.2-.57-.35M12.05 21.79h-.01a9.87 9.87 0 0 1-5.03-1.38l-.36-.21-3.74.98 1-3.65-.24-.37a9.86 9.86 0 0 1-1.51-5.26c0-5.45 4.44-9.88 9.89-9.88 2.64 0 5.12 1.03 6.99 2.9a9.83 9.83 0 0 1 2.89 6.99c0 5.45-4.44 9.88-9.88 9.88m8.41-18.3A11.82 11.82 0 0 0 12.05 0C5.5 0 .16 5.34.16 11.89c0 2.1.55 4.14 1.59 5.95L.06 24l6.3-1.65a11.88 11.88 0 0 0 5.68 1.45h.01c6.55 0 11.89-5.34 11.89-11.89 0-3.18-1.24-6.16-3.48-8.41Z"/></symbol>
  <symbol id="i-telegram" viewBox="0 0 20 20"><path d="m6.25 10.54 7.05 6.18a.63.63 0 0 0 1.02-.33L17.5 2.6a.06.06 0 0 0-.08-.07L1.56 8.7a.5.5 0 0 0 .08.94l4.6.9ZM6.25 10.54 17.45 2.5"/><path d="m9.72 13.58-2.4 2.48a.63.63 0 0 1-1.07-.43v-5.1"/></symbol>
  <symbol id="i-mail" viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></symbol>
  <symbol id="i-arrow" viewBox="0 0 24 24"><path d="M5 12h14M13 5l7 7-7 7"/></symbol>
  <symbol id="i-arrow-left" viewBox="0 0 24 24"><path d="M19 12H5M11 19l-7-7 7-7"/></symbol>
  <symbol id="i-pin" viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></symbol>
  <symbol id="i-plus" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></symbol>
  <symbol id="i-chevron" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></symbol>
  <symbol id="i-close" viewBox="0 0 24 24"><path d="M18 6 6 18M6 6l12 12"/></symbol>
  <symbol id="i-file" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><path d="M14 2v6h6M9 13h6M9 17h6"/></symbol>
  <symbol id="i-check" viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></symbol>
  <symbol id="i-layers" viewBox="0 0 24 24"><path d="m12 2 10 5-10 5L2 7l10-5Z"/><path d="m2 17 10 5 10-5M2 12l10 5 10-5"/></symbol>
  <symbol id="i-store" viewBox="0 0 24 24"><path d="M3 9h18l-1.5-5h-15L3 9Z"/><path d="M4 9v11h16V9M9 20v-6h6v6"/></symbol>
  <symbol id="i-tool" viewBox="0 0 24 24"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76Z"/></symbol>
  <symbol id="i-shield" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/><path d="m9 12 2 2 4-4"/></symbol>
  <symbol id="i-building" viewBox="0 0 24 24"><rect x="4" y="2" width="16" height="20" rx="2"/><path d="M9 22v-4h6v4M8 6h.01M12 6h.01M16 6h.01M8 10h.01M12 10h.01M16 10h.01M8 14h.01M12 14h.01M16 14h.01"/></symbol>
  <symbol id="i-facebook" viewBox="0 0 20 20"><path d="M10 17.5a7.5 7.5 0 1 0 0-15 7.5 7.5 0 0 0 0 15Z"/><path d="M13.13 6.88h-1.25A1.88 1.88 0 0 0 10 8.75v8.75M7.5 11.25h5"/></symbol>
  <symbol id="i-instagram" viewBox="0 0 20 20"><path d="M10 13.13a3.13 3.13 0 1 0 0-6.26 3.13 3.13 0 0 0 0 6.26Z"/><path d="M13.75 2.5h-7.5A3.75 3.75 0 0 0 2.5 6.25v7.5a3.75 3.75 0 0 0 3.75 3.75h7.5a3.75 3.75 0 0 0 3.75-3.75v-7.5a3.75 3.75 0 0 0-3.75-3.75Z"/><path d="M14.06 5.4v.01"/></symbol>
</svg>`;

/** Call | WhatsApp | Telegram | Email — the primary CTA group on every page */
function channels(context, { subject = "Enquiry from the website" } = {}) {
    return `<div class="channels" role="group" aria-label="Contact RAD Best">
  <a href="tel:${C.phoneTel}">${icon("phone")}<span>Call</span></a>
  <a class="is-primary" href="${wa(context)}" target="_blank" rel="noopener">${waIcon()}<span>WhatsApp</span></a>
  <a href="${C.telegram}" target="_blank" rel="noopener">${icon("telegram")}<span>Telegram</span></a>
  <a href="${mail(subject)}">${icon("mail")}<span>Email</span></a>
</div>`;
}

const socials = `<ul class="social">
  <li><a href="${C.facebook}" target="_blank" rel="noopener" aria-label="Facebook (opens in a new tab)">${icon("facebook")}</a></li>
  <li><a href="${C.instagram}" target="_blank" rel="noopener" aria-label="Instagram (opens in a new tab)">${icon("instagram")}</a></li>
  <li><a href="${C.telegram}" target="_blank" rel="noopener" aria-label="Telegram (opens in a new tab)">${icon("telegram")}</a></li>
</ul>`;

function head({ title, desc, file, preload, preloadSizes = "100vw" }) {
    const canonical = C.site + (file === "index.html" ? "" : file);
    return `<!doctype html>
<html lang="en" data-wa="${C.wa}" data-email="${C.email}">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>${esc(title)}</title>
    <meta name="description" content="${esc(desc)}" />
    <link rel="canonical" href="${canonical}" />
    <meta property="og:type" content="website" />
    <meta property="og:title" content="${esc(title)}" />
    <meta property="og:description" content="${esc(desc)}" />
    <meta property="og:url" content="${canonical}" />
    <meta name="theme-color" content="#16191b" />
    <script>document.documentElement.classList.add("js");</script>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" />
    <link rel="stylesheet" href="css/radbest.css" />${
        preload
            ? `\n    <link rel="preload" as="image" href="images/web/${preload}-800.jpg" imagesrcset="${src(preload).srcset || `images/web/${preload}.jpg`}" imagesizes="${preloadSizes}" />`
            : ""
    }
    <link rel="icon" href="images/logo/favicon.png" />
    <script src="js/radbest.js" defer></script>
  </head>`;
}

function header(page) {
    const home = page === "home";
    const h = (id) => (home ? `#${id}` : `index.html#${id}`);
    const cur = (key) => (page === key ? ' aria-current="page"' : "");
    const megaCards = LINES.map(
        (l) => `
              <div class="mega-card">
                <a href="${l.file}"${cur(l.key)}>
                  <span class="frame zoom">${thumb(l.tileImg, "", 400).replace('width="400" height="400"', `width="${IMG[l.tileImg][0]}" height="${IMG[l.tileImg][1]}"`)}</span>
                  <strong>${l.name} ${icon("arrow")}</strong>
                </a>
                <small>${
                    l.key === "office"
                        ? `<a href="office-furniture.html#office">Office</a> · <a href="office-furniture.html#commercial">Commercial</a> · <a href="office-furniture.html#custom">Custom</a>`
                        : l.tileDesc
                }</small>
              </div>`,
    ).join("");

    return `
    <a class="skip-link" href="#main">Skip to content</a>
    ${SPRITE}
    <header class="site-header">
      <div class="wrap wrap--wide">
        <a class="brand" href="${home ? "#main" : "index.html"}"><img src="images/logo/logo@2x.png" width="192" height="40" alt="RAD Best Trading home" /></a>
        <nav class="primary-nav" aria-label="Main">
          <ul>
            <li class="has-mega" data-open="false">
              <button class="nav-link" type="button" aria-expanded="false" aria-controls="mega">Business lines ${icon("chevron")}</button>
              <div class="mega" id="mega">
                <div class="wrap wrap--wide mega-inner">${megaCards}
                </div>
              </div>
            </li>
            <li><a class="nav-link" href="${h("solutions")}">Solutions by space</a></li>
            <li><a class="nav-link" href="${h("why")}">Why RAD Best</a></li>
            <li><a class="nav-link" href="${h("process")}">How we work</a></li>
            <li><a class="nav-link" href="${h("contact")}">Showroom</a></li>
          </ul>
        </nav>
        <div class="header-actions">
          <a class="header-phone" href="tel:${C.phoneTel}">${icon("phone")}${C.phoneDisplay}</a>
          <a class="btn btn--primary btn--sm" href="${wa("Hello RAD Best, I have an enquiry.")}" target="_blank" rel="noopener">${waIcon()}<span class="btn--wa-label">WhatsApp</span></a>
          <button class="menu-button" type="button" data-drawer-open aria-controls="drawer" aria-expanded="false"><span></span><span class="visually-hidden">Open menu</span></button>
        </div>
      </div>
    </header>`;
}

function drawer(page) {
    const home = page === "home";
    const h = (id) => (home ? `#${id}` : `index.html#${id}`);
    return `
    <div class="drawer" id="drawer" aria-hidden="true">
      <div class="drawer-backdrop" data-drawer-close></div>
      <div class="drawer-panel" role="dialog" aria-modal="true" aria-label="Menu">
        <div class="drawer-head">
          <img src="images/logo/logo@2x.png" width="192" height="40" alt="RAD Best Trading" />
          <button class="drawer-close" type="button" data-drawer-close>${icon("close")}<span class="visually-hidden">Close menu</span></button>
        </div>
        <div class="drawer-body">
          <nav aria-label="Mobile">
            <p class="eyebrow" style="margin-bottom:8px">Business lines</p>
            <ul class="drawer-nav">
              ${LINES.map(
                  (l) =>
                      `<li><a href="${l.file}"${page === l.key ? ' aria-current="page"' : ""}>${l.name}<small>${l.num}</small></a>${
                          l.key === "office"
                              ? `<ul class="drawer-sub"><li><a href="office-furniture.html#office">Office</a></li><li><a href="office-furniture.html#commercial">Commercial</a></li><li><a href="office-furniture.html#custom">Custom &amp; made-to-measure</a></li></ul>`
                              : ""
                      }</li>`,
              ).join("\n              ")}
            </ul>
            <p class="eyebrow" style="margin:32px 0 8px">Company</p>
            <ul class="drawer-nav">
              <li><a href="${h("solutions")}">Solutions by space</a></li>
              <li><a href="${h("why")}">Why RAD Best</a></li>
              <li><a href="${h("process")}">How we work</a></li>
              <li><a href="${h("contact")}">Showroom &amp; contact</a></li>
              <li><a href="request-quote.html"${page === "quote" ? ' aria-current="page"' : ""}>Request a quote</a></li>
            </ul>
          </nav>
          ${channels("Hello RAD Best, I have an enquiry.")}
          <div class="drawer-contact">
            <strong>Showroom</strong>
            <span>${C.address}</span>
            <a href="mailto:${C.email}">${C.email}</a>
          </div>
          ${socials}
        </div>
      </div>
    </div>`;
}

function footer(page) {
    const home = page === "home";
    const h = (id) => (home ? `#${id}` : `index.html#${id}`);
    return `
    <footer class="site-footer on-dark">
      <div class="wrap wrap--wide">
        <p class="footer-word" aria-hidden="true">RAD Best</p>
        <div class="footer-main">
          <div class="footer-brand">
            <div class="footer-brand-row">
              <img src="images/logo/footer-logo@2x.png" width="172" height="34" alt="RAD Best Trading PLC" loading="lazy" />
              ${socials}
            </div>
            <p>B2B supplier of office furniture, lighting, carpet tiles, window blinds and silicone sealant to offices, commercial and institutional clients in Ethiopia.</p>
          </div>
          <details class="f-col" open>
            <summary><h2>Business lines</h2>${icon("chevron")}</summary>
            <ul>${LINES.map((l) => `<li><a href="${l.file}">${l.name}</a></li>`).join("")}</ul>
          </details>
          <details class="f-col" open>
            <summary><h2>Company</h2>${icon("chevron")}</summary>
            <ul>
              <li><a href="${h("solutions")}">Solutions by space</a></li>
              <li><a href="${h("why")}">Why RAD Best</a></li>
              <li><a href="${h("process")}">How we work</a></li>
              <li><a href="${h("contact")}">Showroom &amp; contact</a></li>
              <li><a href="request-quote.html"${page === "quote" ? ' aria-current="page"' : ""}>Request a quote</a></li>
            </ul>
          </details>
          <details class="f-col" open>
            <summary><h2>Contact</h2>${icon("chevron")}</summary>
            <ul class="footer-contact">
              <li>${icon("pin")}<a href="${C.mapLink}" target="_blank" rel="noopener">${C.address}</a></li>
              <li>${icon("phone")}<a href="tel:${C.phoneTel}">${C.phoneDisplay}</a></li>
              <li>${waIcon()}<a href="${wa("Hello RAD Best, I have an enquiry.")}" target="_blank" rel="noopener">WhatsApp ${C.phoneDisplay}</a></li>
              <li>${icon("telegram")}<a href="${C.telegram}" target="_blank" rel="noopener">Telegram @radbesttradingplc</a></li>
              <li>${icon("mail")}<a href="mailto:${C.email}">${C.email}</a></li>
            </ul>
          </details>
        </div>
        <div class="footer-bottom">
          <p>&copy; 2026 RAD Best Trading PLC. All rights reserved.</p>
          <p>Designed &amp; developed by <a href="https://drongotechnology.com" target="_blank" rel="noopener">Drongo Technology</a></p>
        </div>
      </div>
    </footer>`;
}

function floating(context, subject) {
    return `
    <a class="float-wa" href="${wa(context)}" target="_blank" rel="noopener" aria-label="Chat with RAD Best on WhatsApp">${waIcon()}<span>Chat on WhatsApp</span></a>
    <nav class="mobile-bar" aria-label="Contact RAD Best">
      <a href="tel:${C.phoneTel}">${icon("phone")}Call</a>
      <a class="is-primary" href="${wa(context)}" target="_blank" rel="noopener">${waIcon()}WhatsApp</a>
      <a href="${C.telegram}" target="_blank" rel="noopener">${icon("telegram")}Telegram</a>
      <a href="${mail(subject)}">${icon("mail")}Email</a>
    </nav>`;
}

function lineTile(
    l,
    {
        delay = 0,
        eager = false,
        sizes = "(min-width: 1100px) 19vw, (min-width: 700px) 32vw, 50vw",
    } = {},
) {
    return `<a class="line-tile" href="${l.file}" data-tilt="7">
          <span class="frame">${img(l.tileImg, { alt: l.tileAlt, sizes, eager })}</span>
          <span class="glare" aria-hidden="true"></span>
          <span class="tile-text">
            <span class="tile-num">${l.num} / 05</span>
            <span class="tile-name">${l.name}</span>
            <span class="tile-desc">${l.tileDesc}</span>
            <span class="tile-cta">Explore ${icon("arrow")}</span>
          </span>
        </a>`;
}

const STEPS = [
    [
        "Tell us about the project",
        "Share your space, quantities and timeline by call, WhatsApp, Telegram or email, or visit the showroom.",
    ],
    [
        "Recommendation and quotation",
        "We recommend suitable products across our five lines and prepare one clear quotation.",
    ],
    [
        "Confirm and supply",
        "Once you approve, we confirm the order, lead times and a delivery schedule that suits your site.",
    ],
    [
        "Delivery, installation and support",
        "We coordinate delivery and installation and stay available for after-sales support and repeat orders.",
    ],
];
function process(lead) {
    return `
      <section id="process" class="section bg-deep on-dark" data-spotlight>
        <div class="wrap">
          <div class="section-head section-head--split">
            <div>
              <p class="eyebrow reveal">How we work</p>
              <h2 class="h2 split">From brief to <em>handover</em></h2>
            </div>
            <p class="lead reveal">${lead}</p>
          </div>
          <div class="steps-progress" data-progress aria-hidden="true"><span></span></div>
          <ol class="steps">
            ${STEPS.map(([t, p], i) => `<li class="reveal" style="--d:${i * 90}ms"><h3 class="h4">${t}</h3><p>${p}</p></li>`).join("\n            ")}
          </ol>
        </div>
      </section>`;
}

function write(file, html) {
    writeFileSync(join(ROOT, file), html.replace(/[ \t]+\n/g, "\n"), "utf8");
    console.log("wrote", file);
}

/* ------------------------------------------------------------------ */
/* Home page                                                           */
/* ------------------------------------------------------------------ */
const SPACES = [
    {
        id: "executive",
        name: "Executive office",
        img: "service-item-6",
        alt: "Executive office with a dark marble-front desk, white leather chairs, a grey rug and city views",
        intro: "A private office that has to impress visitors and work hard all day.",
        spots: [
            {
                x: 50,
                y: 30,
                line: "office",
                t: "Executive desk and chair",
                p: "Desk, executive chair and storage specified as one suite.",
            },
            {
                x: 17,
                y: 64,
                line: "office",
                t: "Visitor chairs",
                p: "Matching visitor seating for meetings at the desk.",
            },
            {
                x: 12,
                y: 22,
                line: "blinds",
                t: "Window blinds",
                p: "Roller or zebra blinds to control glare on screens.",
            },
            {
                x: 44,
                y: 86,
                line: "carpet",
                t: "Carpet tiles",
                p: "Define the desk zone and soften acoustics underfoot.",
            },
        ],
    },
    {
        id: "boardroom",
        name: "Boardroom",
        img: "testimonials-3",
        alt: "Boardroom table with integrated power points and black leather chairs",
        intro: "Meeting space where comfort, power access and lighting all matter.",
        spots: [
            {
                x: 50,
                y: 40,
                line: "office",
                t: "Conference table",
                p: "Boardroom tables with integrated power and data access.",
            },
            {
                x: 20,
                y: 62,
                line: "office",
                t: "Boardroom seating",
                p: "Upholstered meeting chairs on swivel bases.",
            },
            {
                x: 78,
                y: 12,
                line: "lighting",
                t: "Feature lighting",
                p: "LED strip and decorative lighting for display walls.",
                v: "below",
            },
            {
                x: 6,
                y: 34,
                line: "sealant",
                t: "Glazing silicone",
                p: "Neutral-cure silicone for glass partitions and frames.",
            },
            {
                x: 92,
                y: 52,
                line: "carpet",
                t: "Carpet tiles",
                p: "Zone lounge areas inside large meeting rooms.",
            },
        ],
    },
    {
        id: "director",
        name: "Director's suite",
        img: "commercial-1",
        alt: "Director's office with lit timber shelving, a leather executive chair and city views",
        intro: "Built-in storage, integrated lighting and a desk that anchors the room.",
        spots: [
            {
                x: 62,
                y: 22,
                line: "lighting",
                t: "Integrated LED lighting",
                p: "Warm LED strips that bring shelving and display walls to life.",
            },
            {
                x: 50,
                y: 50,
                line: "office",
                t: "Executive chair",
                p: "Leather executive seating with tilt and height adjustment.",
            },
            {
                x: 76,
                y: 84,
                line: "office",
                t: "Executive desk",
                p: "Desks and credenzas in timber and lacquer finishes.",
            },
            {
                x: 8,
                y: 22,
                line: "blinds",
                t: "Window blinds",
                p: "Keep the view and lose the glare with roller blinds.",
            },
            {
                x: 19,
                y: 60,
                line: "sealant",
                t: "Glazing joints",
                p: "Weatherproof silicone for window and façade joints.",
            },
        ],
    },
    {
        id: "lounge",
        name: "Reception & lounge",
        img: "resources-1-1",
        alt: "Reception lounge with two tan leather swivel chairs, a side table and planters",
        intro: "First impressions for visitors, guests and clients waiting to be seen.",
        spots: [
            {
                x: 22,
                y: 58,
                line: "office",
                t: "Lounge seating",
                p: "Commercial lounge chairs for receptions, lobbies and waiting areas.",
            },
            {
                x: 52,
                y: 52,
                line: "office",
                t: "Occasional tables",
                p: "Side and coffee tables to complete the seating group.",
            },
            {
                x: 42,
                y: 36,
                line: "lighting",
                t: "Accent lighting",
                p: "Concealed LED lighting for planters, counters and joinery.",
            },
            {
                x: 5,
                y: 22,
                line: "sealant",
                t: "Glass partitions",
                p: "Clear silicone for glazed partitions and doors.",
            },
        ],
    },
];

function spacesSection() {
    const tabs = SPACES.map(
        (s, i) =>
            `<button type="button" role="tab" id="tab-${s.id}" aria-controls="panel-${s.id}" aria-selected="${i === 0}" tabindex="${i === 0 ? 0 : -1}"><span>${String(i + 1).padStart(2, "0")}</span>${s.name}</button>`,
    ).join("\n            ");
    const panels = SPACES.map((s, i) => {
        const used = [...new Set(s.spots.map((p) => p.line))].sort(
            (a, b) => LINES.indexOf(LINE[a]) - LINES.indexOf(LINE[b]),
        );
        const spots = s.spots
            .map((p, j) => {
                const side = p.x > 66 ? "right" : p.x < 30 ? "left" : "center";
                const id = `hs-${s.id}-${j}`;
                return `<button class="hotspot" type="button" style="--x:${p.x}%;--y:${p.y}%" aria-expanded="false" aria-controls="${id}">${icon("plus")}<span class="visually-hidden">${p.t}</span></button>
                <div class="hotspot-card" id="${id}" style="--x:${p.x}%;--y:${p.y}%"${side !== "center" ? ` data-side="${side}"` : ""}${p.v ? ` data-v="${p.v}"` : ""}>
                  <small>${LINE[p.line].name}</small>
                  <strong>${p.t}</strong>
                  <p>${p.p}</p>
                  <a class="link-arrow" href="${LINE[p.line].file}">Explore ${LINE[p.line].short.toLowerCase()} ${icon("arrow")}</a>
                </div>`;
            })
            .join("\n                ");
        return `
          <div class="space-panel" id="panel-${s.id}" role="tabpanel" aria-labelledby="tab-${s.id}"${i === 0 ? "" : " hidden"}>
            <div class="space-figure">
              <div class="frame">${img(s.img, { alt: s.alt, sizes: "(min-width: 1000px) 62vw, 100vw" })}</div>
                ${spots}
            </div>
            <div class="space-aside">
              <h3 class="h3">${s.name}</h3>
              <p class="muted">${s.intro} Tap the markers to see what we supply for it.</p>
              <ul class="space-list">
                ${used.map((k) => `<li><a href="${LINE[k].file}">${thumb(LINE[k].tileImg, "", 40)}<span>${LINE[k].name}</span>${icon("arrow")}</a></li>`).join("\n                ")}
              </ul>
              <a class="btn btn--dark" href="${wa(`Hello RAD Best, I'd like help planning a ${s.name.toLowerCase()}.`)}" target="_blank" rel="noopener">${waIcon()} Plan this space with us</a>
            </div>
          </div>`;
    }).join("");
    return `
      <section id="solutions" class="section">
        <div class="wrap wrap--wide">
          <div class="section-head section-head--split">
            <div>
              <p class="eyebrow reveal">Solutions by space</p>
              <h2 class="h2 split">Complete spaces, <em>one supplier</em></h2>
            </div>
            <p class="lead reveal">Most rooms need more than furniture. See how our five lines come together in the spaces our clients fit out most often.</p>
          </div>
          <div data-spaces class="reveal">
          <div class="spaces-tabs" role="tablist" aria-label="Spaces">
            ${tabs}
          </div>${panels}
          </div>
        </div>
      </section>`;
}

const GALLERY = [
    {
        img: "custom-2",
        line: "office",
        t: "Executive desk",
        alt: "Executive desk in taupe and timber with a leather chair and lit shelving",
    },
    {
        img: "resources-1-3",
        line: "office",
        t: "Visitor chair",
        alt: "Cream leather cantilever visitor chair beside an executive desk",
    },
    {
        img: "light-1",
        line: "lighting",
        t: "LED ring pendant",
        alt: "Gold LED ring pendant against a dark blue wall",
    },
    {
        img: "resources-1-4",
        line: "office",
        t: "Lounge chair",
        alt: "Rose leather swivel lounge chair in a hotel-style lobby",
    },
    {
        img: "office-3",
        line: "office",
        t: "L-shaped executive desk",
        alt: "L-shaped executive desk with walnut top and a grey executive chair",
    },
    {
        img: "carpet-1",
        line: "carpet",
        t: "Carpet tile colourways",
        alt: "Five carpet tile samples fanned out on a timber floor",
    },
    {
        img: "testimonials-1",
        line: "office",
        t: "Desk and storage",
        alt: "Cream executive desk return with lit shelving behind",
    },
    {
        img: "shatter-2",
        line: "blinds",
        t: "Zebra blinds",
        alt: "Zebra blinds in black, sand, grey and white",
    },
];

function home() {
    const heroCards = [
        {
            cls: "main",
            img: "section-benefit",
            alt: "Executive office with lit shelving, a cream desk and visitor chairs",
            label: "Office furniture",
            short: "Office furniture",
            eager: true,
            d: 0,
        },
        {
            cls: "a",
            img: "light-2",
            alt: "Gold layered LED chandelier",
            label: "Lighting",
            short: "Lighting",
            d: 180,
        },
        {
            cls: "b",
            img: "carpet-1",
            alt: "Carpet tile samples fanned out",
            label: "Carpet tiles",
            short: "Carpet",
            d: 300,
        },
        {
            cls: "c",
            img: "shatter-2",
            alt: "Zebra blinds in four colours",
            label: "Window blinds",
            short: "Blinds",
            contain: true,
            d: 420,
        },
        {
            cls: "d",
            img: "sealant-1",
            alt: "Silicone sealant cartridge",
            label: "Silicone sealant",
            short: "Sealant",
            contain: true,
            d: 540,
        },
    ];
    const body = `
  <body data-page="home">${header("home")}

    <main id="main">
      <section class="hero">
        <div class="wrap wrap--wide hero-grid">
          <div class="hero-copy">
            <p class="eyebrow reveal">B2B supply &amp; fit-out &middot; Addis Ababa</p>
            <h1 class="display split">Workplace and fit-out solutions for <em>business.</em></h1>
            <p class="lead reveal" style="--d:200ms">Office furniture, lighting, carpet tiles, window blinds and silicone sealant, supplied to corporate offices, banks, hotels, schools, developers and contractors from one Addis Ababa partner.</p>
            <div class="reveal" style="--d:300ms">${channels("Hello RAD Best, I'd like to discuss a project.")}</div>
            <p class="hero-note reveal" style="--d:400ms"><span>${icon("store")}Showroom: ${C.address}</span></p>
          </div>
          <div class="stage-wrap">
            <div class="stage" data-stage data-rx="7" data-ry="-12" aria-hidden="true">
              <div class="stage-scene" data-scene>
                <div class="stage-shadow"></div>
                ${heroCards.map((c) => `<figure class="stage-card stage-card--${c.cls}${c.contain ? " stage-card--contain" : ""}" style="--d:${c.d}ms">${img(c.img, { alt: "", sizes: c.cls === "main" ? "(min-width: 1000px) 26vw, 60vw" : "(min-width: 1000px) 14vw, 30vw", eager: true, priority: !!c.eager })}<figcaption><span class="full">${c.label}</span><span class="short">${c.short}</span></figcaption></figure>`).join("\n                ")}
                <div class="stage-badge"><strong>5</strong><span>business lines,<br />one supply partner</span></div>
              </div>
            </div>
            <p class="stage-hint" aria-hidden="true"><span class="hint-hand"></span>Drag, tilt your phone or tap a photo</p>
          </div>
        </div>
      </section>

      <section class="lines" aria-labelledby="lines-title">
        <div class="wrap wrap--wide">
          <h2 class="visually-hidden" id="lines-title">Our five business lines</h2>
          <ul class="lines-grid">
            ${LINES.map((l, i) => `<li class="reveal" style="--d:${i * 70}ms">${lineTile(l)}</li>`).join("\n            ")}
          </ul>
          <div class="lines-foot reveal">
            <span>Five business lines for offices, commercial and institutional clients.</span>
            <a class="link-arrow" href="#solutions">See them together in a space ${icon("arrow")}</a>
          </div>
        </div>
      </section>
${spacesSection()}

      <section id="why" class="section bg-paper">
        <div class="wrap">
          <div class="why-grid">
            <div class="why-media">
              <div class="frame reveal-img" data-parallax>${img("testimonials-2", { alt: "RAD Best showroom desk with a branded mug, notebook and product catalogue", sizes: "(min-width: 900px) 45vw, 100vw" })}</div>
              <div class="why-chip reveal" style="--d:400ms">${icon("store")}<div><strong>Visit the showroom</strong><span>${C.address}</span></div></div>
            </div>
            <div>
              <div class="section-head" style="margin-bottom:var(--space-5)">
                <p class="eyebrow reveal">Why RAD Best</p>
                <h2 class="h2 split">One partner for the <em>whole fit-out</em></h2>
              </div>
              <ol class="why-list">
                <li class="reveal"><h3 class="h4">Five lines, one partner</h3><p>Furniture, lighting, carpet tiles, blinds and sealant from one supplier, with one quotation and one delivery schedule.</p></li>
                <li class="reveal" style="--d:80ms"><h3 class="h4">A showroom you can visit</h3><p>See, sit on and compare products at our Garad Mall showroom before you commit.</p></li>
                <li class="reveal" style="--d:160ms"><h3 class="h4">Supply and installation</h3><p>We coordinate delivery and installation so your space is ready when your team moves in.</p></li>
                <li class="reveal" style="--d:240ms"><h3 class="h4">After-sales support</h3><p>One team to call after handover for adjustments, additions and repeat orders.</p></li>
              </ol>
            </div>
          </div>
          <!-- Figures below must be confirmed by the client before launch (draft 1 feedback, item 4). -->
          <dl class="stats">
            <div class="reveal"><dt class="visually-hidden">Years of experience</dt><dd><strong data-count="20">20<sup>+</sup></strong><span>Years of experience</span></dd></div>
            <div class="reveal" style="--d:80ms"><dt class="visually-hidden">Customers served</dt><dd><strong data-count="1.8">1.8<sup>k</sup></strong><span>Customers served</span></dd></div>
            <div class="reveal" style="--d:160ms"><dt class="visually-hidden">Commercial projects</dt><dd><strong data-count="46">46</strong><span>Commercial projects</span></dd></div>
            <div class="reveal" style="--d:240ms"><dt class="visually-hidden">Business lines</dt><dd><strong data-count="5">5</strong><span>Business lines</span></dd></div>
          </dl>
        </div>
      </section>

      <section class="section bg-ink on-dark cf-section" aria-labelledby="gallery-title">
        <div class="wrap">
          <div class="section-head section-head--split">
            <div>
              <p class="eyebrow reveal">Inside the range</p>
              <h2 class="h2 split" id="gallery-title">A closer look at <em>what we supply</em></h2>
            </div>
            <p class="lead reveal">Drag, swipe or use the arrows to browse. Select a photo to see the full business line.</p>
          </div>
        </div>
        <div class="wrap wrap--wide">
          <div class="cf reveal" data-cf tabindex="0" role="region" aria-roledescription="carousel" aria-label="Product gallery. Use the left and right arrow keys to browse">
            <div class="cf-track">
              ${GALLERY.map((g, i) => `<figure class="cf-item" aria-roledescription="slide" aria-label="${i + 1} of ${GALLERY.length}">${img(g.img, { alt: g.alt, sizes: "(min-width: 700px) 34vw, 70vw" })}<figcaption><small>${LINE[g.line].name}</small><strong>${g.t}</strong><a class="link-arrow" href="${LINE[g.line].file}">Explore ${icon("arrow")}</a></figcaption></figure>`).join("\n              ")}
            </div>
          </div>
          <div class="cf-controls">
            <button class="cf-btn" type="button" data-cf-prev>${icon("arrow-left")}<span class="visually-hidden">Previous photo</span></button>
            <div class="cf-dots">${GALLERY.map((g, i) => `<button type="button" aria-pressed="false"><span class="visually-hidden">Show photo ${i + 1}: ${g.t}</span></button>`).join("")}</div>
            <button class="cf-btn" type="button" data-cf-next>${icon("arrow")}<span class="visually-hidden">Next photo</span></button>
          </div>
        </div>
      </section>
${process("A consultative process: we understand the space and what it needs before we talk about price.")}

      <section id="contact" class="section">
        <div class="wrap">
          <div class="contact-grid">
            <div style="display:grid;gap:var(--space-5);align-content:start">
              <p class="eyebrow reveal">Showroom &amp; contact</p>
              <h2 class="h2 split">Talk to our <em>team</em></h2>
              <p class="lead reveal">Call, message or visit, whichever is easiest. Tell us about your space and we will recommend the right products from all five lines.</p>
              <div class="channel-cards reveal">
                <a class="channel-card" href="tel:${C.phoneTel}">${icon("phone")}<small>Call</small><strong>${C.phoneDisplay}</strong></a>
                <a class="channel-card" href="${wa("Hello RAD Best, I have an enquiry.")}" target="_blank" rel="noopener">${waIcon()}<small>WhatsApp</small><strong>Chat with sales</strong></a>
                <a class="channel-card" href="${C.telegram}" target="_blank" rel="noopener">${icon("telegram")}<small>Telegram</small><strong>@radbesttradingplc</strong></a>
                <a class="channel-card" href="mailto:${C.email}">${icon("mail")}<small>Email</small><strong>${C.email}</strong></a>
              </div>
              <p class="response-note reveal">We aim to reply within one business day.</p>
            </div>
            <div class="showroom-card reveal">
              <div class="map" data-map="${C.mapEmbed}">
                <a class="map-load" href="${C.mapLink}" target="_blank" rel="noopener">${icon("pin")}<strong>RAD Best showroom</strong><span>${C.address}<br />Select to load the map</span></a>
              </div>
              <div class="address-row">
                <p>Garad Mall<span>Wello Sefer, Addis Ababa</span></p>
                <a class="btn btn--outline btn--sm" href="${C.mapLink}" target="_blank" rel="noopener">${icon("pin")} Get directions</a>
              </div>
            </div>
          </div>

          <a class="quote-link reveal" href="request-quote.html">
            <span><span class="eyebrow">Prefer a written request?</span><span class="h3">Request a quote</span></span>
            <span class="plus">${icon("arrow")}</span>
          </a>
        </div>
      </section>
    </main>
${footer("home")}
${drawer("home")}
${floating("Hello RAD Best, I have an enquiry.", "Enquiry from the website")}
  </body>
</html>
`;
    return (
        head({
            title: "RAD Best Trading | Office Furniture, Lighting & Fit-Out Supplier in Addis Ababa",
            desc: "B2B supplier of office furniture, lighting, carpet tiles, window blinds and silicone sealant for offices, banks, hotels, schools, developers and contractors in Addis Ababa.",
            file: "index.html",
            preload: "section-benefit",
            preloadSizes: "(min-width: 1000px) 26vw, 60vw",
        }) + body
    );
}

/* ------------------------------------------------------------------ */
/* Request a quote (dedicated page)                                    */
/* ------------------------------------------------------------------ */
function quoteForm() {
    return `<form class="quote-form" id="quote-form" action="mailto:${C.email}" method="post" enctype="text/plain" novalidate>
              <div class="field-row">
                <div class="field"><label for="q-name">Your name <span class="req" aria-hidden="true">*</span></label><input id="q-name" name="name" autocomplete="name" required aria-describedby="q-name-error" /><span class="field-error" id="q-name-error" hidden>Please enter your name.</span></div>
                <div class="field"><label for="q-company">Company</label><input id="q-company" name="company" autocomplete="organization" /></div>
              </div>
              <div class="field-row">
                <div class="field"><label for="q-phone">Phone number <span class="req" aria-hidden="true">*</span></label><input id="q-phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" required aria-describedby="q-phone-error" /><span class="field-error" id="q-phone-error" hidden>Please enter a phone number.</span></div>
                <div class="field"><label for="q-email">Email</label><input id="q-email" name="email" type="email" autocomplete="email" aria-describedby="q-email-error" /><span class="field-error" id="q-email-error" hidden>Please check the email address.</span></div>
              </div>
              <div class="field"><label for="q-line">Business line</label>
                <select id="q-line" name="line">
                  <option value="">Choose a business line</option>
                  ${LINES.map((l) => `<option value="${l.name}">${l.name}</option>`).join("\n                  ")}
                  <option value="Several lines / complete fit-out">Several lines / complete fit-out</option>
                </select>
              </div>
              <div class="field"><label for="q-message">Your project <span class="req" aria-hidden="true">*</span></label><textarea id="q-message" name="message" rows="5" placeholder="Tell us about the space, quantities and timeline." required aria-describedby="q-message-error"></textarea><span class="field-error" id="q-message-error" hidden>Please tell us a little about the project.</span></div>
              <div class="form-foot">
                <p>Fields marked * are required. Your request opens in WhatsApp or your email app, ready to send.</p>
                <div class="form-actions">
                  <button class="btn btn--primary" type="submit">${waIcon()} Send via WhatsApp</button>
                  <button class="btn btn--outline" type="button" data-send-email>${icon("mail")} Send by email</button>
                </div>
              </div>
              <p class="form-status" role="status"></p>
            </form>`;
}

function quotePage() {
    const next = [
        [
            "We review your request",
            "A member of our sales team reads your brief and calls or messages if anything needs clarifying.",
        ],
        [
            "Recommendation and quotation",
            "We recommend suitable products across our five lines and send one clear quotation.",
        ],
        [
            "Confirm, deliver and install",
            "Once approved, we agree lead times, delivery and installation for your site.",
        ],
    ];
    const body = `
  <body data-page="quote">${header("quote")}

    <main id="main">
      <section class="q-hero">
        <div class="wrap">
          <nav aria-label="Breadcrumb">
            <ol class="crumbs">
              <li><a href="index.html">Home</a></li>
              <li><span aria-current="page">Request a quote</span></li>
            </ol>
          </nav>
          <p class="eyebrow reveal">Request a quote</p>
          <h1 class="display split">Tell us about your <em>project.</em></h1>
          <p class="lead reveal" style="--d:200ms">Share a few details about your space and we will come back with recommendations and one quotation across furniture, lighting, carpet tiles, blinds and sealant.</p>
        </div>
      </section>

      <section class="q-section">
        <div class="wrap q-grid">
          <div class="q-main reveal">
            ${quoteForm()}
          </div>
          <aside class="q-aside" aria-label="Other ways to reach us">
            <div class="q-card reveal">
              <h2 class="h4">What happens next</h2>
              <ol class="q-steps">
                ${next.map(([t, p]) => `<li><strong>${t}</strong><span>${p}</span></li>`).join("\n                ")}
              </ol>
              <p class="response-note">We aim to reply within one business day.</p>
            </div>
            <div class="q-card reveal" style="--d:100ms">
              <h2 class="h4">Prefer to talk?</h2>
              <div class="channel-cards">
                <a class="channel-card" href="tel:${C.phoneTel}">${icon("phone")}<small>Call</small><strong>${C.phoneDisplay}</strong></a>
                <a class="channel-card" href="${wa("Hello RAD Best, I'd like a quotation.")}" target="_blank" rel="noopener">${waIcon()}<small>WhatsApp</small><strong>Chat with sales</strong></a>
                <a class="channel-card" href="${C.telegram}" target="_blank" rel="noopener">${icon("telegram")}<small>Telegram</small><strong>Message us</strong></a>
                <a class="channel-card" href="${mail("Quote request")}">${icon("mail")}<small>Email</small><strong>Send an email</strong></a>
              </div>
            </div>
            <div class="q-card q-card--deep on-dark reveal" style="--d:200ms">
              ${icon("store")}
              <div>
                <h2 class="h4">Visit the showroom</h2>
                <p>${C.address}</p>
              </div>
              <a class="link-arrow" href="${C.mapLink}" target="_blank" rel="noopener">Get directions ${icon("arrow")}</a>
            </div>
          </aside>
        </div>
      </section>
    </main>
${footer("quote")}
${drawer("quote")}
${floating("Hello RAD Best, I'd like a quotation.", "Quote request")}
  </body>
</html>
`;
    return (
        head({
            title: "Request a Quote | RAD Best Trading, Addis Ababa",
            desc: "Request a quotation for office furniture, lighting, carpet tiles, window blinds or silicone sealant from RAD Best Trading in Addis Ababa.",
            file: "request-quote.html",
        }) + body
    );
}

/* ------------------------------------------------------------------ */
/* Business-line pages                                                 */
/* ------------------------------------------------------------------ */
function linePage(l) {
    const ctx = `Hello RAD Best, I'd like a quote for ${l.name.toLowerCase()}.`;
    const subject = `Enquiry: ${l.name}`;
    const multi = l.groups.length > 1;
    const subnav = [
        ...(multi
            ? l.groups.map((g) => [g.id, g.label])
            : [["range", "The range"]]),
        ["applications", "Where it's used"],
        ["docs", "Catalogues"],
        ["process", "How we work"],
        ["more", "Other lines"],
    ];
    const [first, ...rest] = l.stage;
    const stageImg = (s, eager) =>
        img(s.img, {
            alt: s.alt,
            sizes: "(min-width: 1000px) 46vw, 92vw",
            eager,
        });

    const groups = l.groups
        .map(
            (g) => `
          <div class="range-group" id="${g.id}">
            ${g.banner ? `<div class="range-banner reveal"><div class="frame reveal-img" data-parallax>${img(g.banner, { alt: g.bannerAlt, sizes: "(min-width: 1240px) 1240px, 100vw" })}</div></div>` : ""}
            <div class="range-head">
              <div>
                <p class="eyebrow reveal">${multi ? `${l.name} &middot; ${g.label}` : "The range"}</p>
                <h2 class="h2 split" style="margin-top:12px">${g.heading}</h2>
              </div>
              <p class="lead reveal">${g.lead} Select an item to enquire about it directly.</p>
            </div>
            <ul class="items">
              ${g.items
                  .map((it, i) => {
                      const msg = `Hello RAD Best, I'd like a quote for: ${it} (${l.name}).\nQuantity:\nDelivery location:`;
                      return `<li class="item reveal" data-tilt="4" style="--d:${(i % 3) * 70}ms">
                <div class="item-top"><small>${String(i + 1).padStart(2, "0")}</small><h3>${it}</h3></div>
                <div class="item-actions">
                  <a class="is-primary" href="${wa(msg)}" target="_blank" rel="noopener" aria-label="Enquire about ${esc(it)} on WhatsApp">${waIcon()}Enquire</a>
                  <a href="${mail(`Quote request: ${it} (${l.name})`, msg.replace("Hello RAD Best, ", "Hello RAD Best,\n\n"))}" aria-label="Email about ${esc(it)}">${icon("mail")}Email</a>
                </div>
              </li>`;
                  })
                  .join("\n              ")}
            </ul>
          </div>`,
        )
        .join("");

    const others = LINES.filter((o) => o.key !== l.key);
    const body = `
  <body data-page="${l.key}">${header(l.key)}

    <main id="main">
      <section class="p-hero">
        <div class="wrap wrap--wide p-hero-grid">
          <div class="p-hero-copy">
            <nav aria-label="Breadcrumb">
              <ol class="crumbs">
                <li><a href="index.html">Home</a></li>
                <li><a href="index.html#solutions">Business lines</a></li>
                <li><span aria-current="page">${l.name}</span></li>
              </ol>
            </nav>
            <p class="eyebrow reveal">Business line ${l.num} / 05</p>
            <h1 class="display split">${l.name.replace(/ (\S+)$/, " <em>$1</em>")}</h1>
            <p class="lead reveal" style="--d:200ms">${l.lead}</p>
            ${multi ? `<div class="p-hero-chips reveal" style="--d:260ms">${l.groups.map((g) => `<a class="chip" href="#${g.id}">${g.heading}</a>`).join("")}</div>` : ""}
            <div class="reveal" style="--d:320ms">${channels(ctx, { subject })}</div>
            ${l.brandNote ? `<p class="muted reveal" style="font-size:var(--text-sm)">${l.brandNote}</p>` : ""}
          </div>
          <div class="p-stage" data-stage data-gallery data-rx="4" data-ry="-9">
            <div class="p-stage-scene" data-scene>
              <div class="p-stage-main${first.contain ? " is-contain" : ""}" style="--ratio:${l.ratio}">
                <div class="frame">${stageImg(first, true)}</div>
              </div>
              <div class="p-thumbs" role="group" aria-label="${l.name} photos">
                ${l.stage
                    .map((s, i) => {
                        const ss = src(s.img);
                        return `<button type="button" aria-pressed="${i === 0}" data-src="${ss.src}" data-srcset="${ss.srcset}" data-alt="${esc(s.alt)}"${s.contain ? " data-contain" : ""}>${thumb(s.img, "", 96)}<span class="visually-hidden">Show photo ${i + 1} of ${l.stage.length}</span></button>`;
                    })
                    .join("\n                ")}
              </div>
              <div class="p-stage-tag"><small>See it in person</small><strong>Garad Mall showroom</strong></div>
            </div>
          </div>
        </div>
      </section>

      <nav class="subnav" aria-label="On this page">
        <div class="wrap wrap--wide">
          <ul>${subnav.map(([id, label]) => `<li><a href="#${id}">${label}</a></li>`).join("")}</ul>
        </div>
      </nav>

      <section class="section">
        <div class="wrap">${groups}
        </div>
      </section>

      <section id="applications" class="section bg-paper">
        <div class="wrap">
          <div class="apps">
            <div style="display:grid;gap:var(--space-5)">
              <p class="eyebrow reveal">Where it's used</p>
              <h2 class="h2 split">Specified for <em>business</em> spaces</h2>
              <ul class="apps-list reveal">
                ${l.apps.map((a) => `<li>${icon("check")}${a}</li>`).join("\n                ")}
              </ul>
            </div>
            <div class="docs-card reveal" id="docs">
              ${icon("file", "i--lg")}
              <h3 class="h3">Catalogues &amp; datasheets</h3>
              <p class="muted">Ask for the current catalogue, specifications and datasheets for any item in the ${l.name.toLowerCase()} range. We will send them on WhatsApp or by email.</p>
              <div class="form-actions">
                <a class="btn btn--primary" href="${wa(`Hello RAD Best, please send me the ${l.name.toLowerCase()} catalogue and datasheets.`)}" target="_blank" rel="noopener">${waIcon()} Request on WhatsApp</a>
                <a class="btn btn--outline" href="${mail(`Catalogue request: ${l.name}`, `Hello RAD Best,\n\nPlease send me the current ${l.name.toLowerCase()} catalogue and datasheets.\n\nThank you.`)}">${icon("mail")} By email</a>
              </div>
            </div>
          </div>
        </div>
      </section>
${process("We make the process simple and reliable, with our team available to help at every step.")}

      <section id="more" class="section">
        <div class="wrap wrap--wide">
          <div class="section-head section-head--split">
            <div>
              <p class="eyebrow reveal">Complete the space</p>
              <h2 class="h2 split">Our other <em>business lines</em></h2>
            </div>
            <p class="lead reveal">One quotation can cover every line in your project.</p>
          </div>
          <ul class="others">
            ${others.map((o, i) => `<li class="reveal" style="--d:${i * 70}ms">${lineTile(o, { sizes: "(min-width: 900px) 24vw, 50vw" })}</li>`).join("\n            ")}
          </ul>
        </div>
      </section>

      <section class="section section--tight">
        <div class="wrap">
          <div class="cta-band on-dark reveal" data-spotlight>
            <div style="display:grid;gap:var(--space-4)">
              <p class="eyebrow">Talk to our team</p>
              <h2 class="h2">Planning a fit-out? <em>Let's talk.</em></h2>
              <div class="cta-band-foot"><span>We aim to reply within one business day.</span><a class="link-arrow" href="request-quote.html?line=${encodeURIComponent(l.name)}">Request a written quote ${icon("arrow")}</a></div>
            </div>
            <div>${channels(ctx, { subject })}</div>
          </div>
        </div>
      </section>
    </main>
${footer(l.key)}
${drawer(l.key)}
${floating(ctx, subject)}
  </body>
</html>
`;
    return (
        head({
            title: l.title,
            desc: l.desc,
            file: l.file,
            preload: first.img,
            preloadSizes: "(min-width: 1000px) 46vw, 92vw",
        }) + body
    );
}

/* ------------------------------------------------------------------ */
/* Redirects for draft-1 URLs                                          */
/* ------------------------------------------------------------------ */
function redirect(to, label) {
    return `<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>${esc(label)} | RAD Best Trading</title>
    <meta name="robots" content="noindex" />
    <link rel="canonical" href="${C.site}${to.split("#")[0]}" />
    <meta http-equiv="refresh" content="0; url=${to}" />
    <script>location.replace(${JSON.stringify(to)});</script>
    <link rel="stylesheet" href="css/radbest.css" />
  </head>
  <body>
    <main class="moved"><div><p class="eyebrow">Page moved</p><h1 class="h2">${esc(label)}</h1><a class="btn btn--primary" href="${to}">Continue</a></div></main>
  </body>
</html>
`;
}

/* ------------------------------------------------------------------ */
write("index.html", home());
write("request-quote.html", quotePage());
LINES.forEach((l) => write(l.file, linePage(l)));
write(
    "commercial-furniture.html",
    redirect(
        "office-furniture.html#commercial",
        "Commercial furniture is now part of Office Furniture",
    ),
);
write(
    "custom-furniture.html",
    redirect(
        "office-furniture.html#custom",
        "Custom furniture is now part of Office Furniture",
    ),
);
write(
    "silicon-sealant.html",
    redirect("silicone-sealant.html", "Silicone Sealant"),
);
