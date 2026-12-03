/* RAD Best Trading: pages/request-quote.js
   Split from the original radbest.js; needs global/core.js first. */
(function () {
  "use strict";

  var RB = window.RadBest,
      d = RB.d, w = RB.w, $ = RB.$, $$ = RB.$$, WA_NUMBER = RB.WA_NUMBER, EMAIL = RB.EMAIL;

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

})();
