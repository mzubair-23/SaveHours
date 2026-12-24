/*
 * Sends the contact form to the main SaveHours website, which checks it and emails the team.
 * If the main site moves (for example to www.), change SITE below.
 */
(function () {
  "use strict";

  var SITE = "https://savehours.co.uk";

  // Anywhere except the real subdomains is a test on your own computer: a double-clicked
  // file, localhost, or a local name. Run "php artisan serve" in the Laravel project first.
  var testing = !/(^|\.)savehours\.co\.uk$/.test(location.hostname);
  if (testing) {
    SITE = "http://localhost:8000";
  }

  var form = document.querySelector("[data-form]");
  var button = form.querySelector("button[type=submit]");
  var label = button.textContent;
  var humanCheck = null;
  var offline = testing
    ? "The Laravel website is not answering at " + SITE + ". Run \"php artisan serve\" and try again."
    : "Sorry, we could not send your message. Please call us or email contact@savehours.co.uk.";

  // Popup shown after the form is sent
  function showAlert(title, text, ok) {
    var box = document.createElement("dialog");
    box.className = "alert" + (ok ? "" : " alert--error");
    box.setAttribute("aria-labelledby", "alertTitle");
    box.innerHTML = '<span class="alert__ico" aria-hidden="true">' + (ok ? "✓" : "!") + '</span><h2 id="alertTitle"></h2><p></p>'
      + '<button class="btn" type="button">' + (ok ? "Done" : "Close") + "</button>";
    box.querySelector("h2").textContent = title;
    box.querySelector("p").textContent = text;
    box.addEventListener("click", function (e) {
      if (e.target === box || e.target.closest("button")) { box.close(); }
    });
    box.addEventListener("close", function () { box.remove(); });
    document.body.appendChild(box);
    box.showModal();
  }

  // The website only accepts forms carrying a token that is at least two seconds old
  function loadToken() {
    return fetch(SITE + "/form-token", { headers: { Accept: "application/json" } })
      .then(function (res) {
        if (!res.ok) { throw new Error("No token"); }
        return res.json();
      })
      .then(function (data) {
        form.elements.form_token.value = data.token;
        if (data.turnstile && humanCheck === null) { addHumanCheck(data.turnstile); }
      });
  }

  // Cloudflare Turnstile, only when it is switched on in the main website
  function addHumanCheck(siteKey) {
    humanCheck = "";
    window.onTurnstileReady = function () {
      humanCheck = window.turnstile.render("[data-human-check]", { sitekey: siteKey, appearance: "interaction-only" });
    };
    var script = document.createElement("script");
    script.src = "https://challenges.cloudflare.com/turnstile/v0/api.js?render=explicit&onload=onTurnstileReady";
    document.head.appendChild(script);
  }

  function wait(ms) {
    return new Promise(function (done) { setTimeout(done, ms); });
  }

  loadToken().catch(function () {}); // tried again when the form is sent

  form.addEventListener("submit", function (e) {
    e.preventDefault();
    button.disabled = true;
    button.textContent = "Sending…";

    var ready = form.elements.form_token.value ? Promise.resolve() : loadToken().then(function () { return wait(2500); });

    ready
      .then(function () {
        return fetch(SITE + "/product-enquiries", { method: "POST", headers: { Accept: "application/json" }, body: new FormData(form) });
      })
      .then(function (res) { return res.json(); })
      .then(function (data) {
        showAlert(data.success ? data.title : "Not sent yet", data.message || offline, data.success === true);
        if (data.success) {
          form.reset();
        } else if (data.errors && data.errors.form_token) {
          loadToken().catch(function () {});
        }
        if (humanCheck) { window.turnstile.reset(humanCheck); }
      })
      .catch(function () { showAlert("Not sent yet", offline, false); })
      .then(function () { button.disabled = false; button.textContent = label; });
  });
})();
