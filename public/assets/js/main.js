/*
Template Name: Automara - AI Automation Agency HTML Template
Version: 1.2
---------------------------------
TABLE OF CONTENTS
1. Header (sticky + mobile menu)
2. Scroll Reveal
3. Counters
4. Chat Demo
5. ROI Calculator
6. Audio Cards
7. Forms (validation + AJAX)
8. Motion Effects
9. Back to Top
10. Voice Player Tabs
11. Billing Toggle
12. Quiz Progress
13. Custom Select
14. Portfolio Filter
15. Search & Filters (Integrations + FAQ)
16. Multi-Step Booking Wizard
17. Copy Link & Share
18. Office Clocks
19. Countdown (Coming Soon)
20. Password Toggle & Auth Forms
21. Contents Highlight (legal pages)
22. Service Index (services page)
23. Lightbox (video & images)
24. Pagination
25. Blog Links (tag & search in the URL)
*/

(function () {
  "use strict";

  var reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  /* ===== 1. Header Start ===== */
  var header = document.querySelector(".site-header");
  var toggle = document.querySelector(".menu-toggle");
  var menu = document.querySelector(".menu");
  var toTop = document.querySelector(".to-top");

  function setMenu(open) {
    menu.classList.toggle("is-open", open);
    toggle.setAttribute("aria-expanded", open ? "true" : "false");
    toggle.setAttribute("aria-label", open ? "Close menu" : "Open menu");
    toggle.innerHTML = open ? '<i class="ic ic-close-square-linear"></i>' : '<i class="ic ic-hamburger-menu-linear"></i>';
  }

  if (toggle && menu) {
    toggle.addEventListener("click", function () {
      setMenu(!menu.classList.contains("is-open"));
    });
    // One delegated listener closes the menu when any link inside it is clicked
    menu.addEventListener("click", function (e) {
      if (e.target.closest("a")) {
        setMenu(false);
      }
    });
  }

  function onScroll() {
    if (header) {
      header.classList.toggle("is-scrolled", window.scrollY > 20);
    }
    if (toTop) {
      toTop.classList.toggle("is-visible", window.scrollY > 700);
    }
  }

  window.addEventListener("scroll", onScroll, { passive: true });
  onScroll();
  /* ===== 1. Header End ===== */

  /* ===== 2. Scroll Reveal Start ===== */
  var watched = document.querySelectorAll(".reveal, [data-counter], [data-chat]");

  if ("IntersectionObserver" in window) {
    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) {
          return;
        }
        var el = entry.target;
        el.classList.add("is-visible");
        if (el.hasAttribute("data-counter")) {
          runCounter(el);
        }
        if (el.hasAttribute("data-chat")) {
          runChat(el);
        }
        observer.unobserve(el);
      });
    }, { threshold: 0.15 });

    watched.forEach(function (el) {
      observer.observe(el);
    });
  } else {
    watched.forEach(function (el) {
      el.classList.add("is-visible");
    });
  }
  /* ===== 2. Scroll Reveal End ===== */

  /* ===== 3. Counters Start ===== */
  function runCounter(el) {
    var raw = el.getAttribute("data-counter");
    var target = parseFloat(raw);
    var decimals = (raw.split(".")[1] || "").length;
    var duration = reduceMotion ? 0 : 2000;
    var start = null;

    function step(time) {
      if (!start) {
        start = time;
      }
      var progress = duration ? Math.min((time - start) / duration, 1) : 1;
      var eased = 1 - Math.pow(1 - progress, 3);
      el.textContent = (target * eased).toLocaleString("en-US", {
        minimumFractionDigits: decimals,
        maximumFractionDigits: decimals
      });
      if (progress < 1) {
        window.requestAnimationFrame(step);
      }
    }

    window.requestAnimationFrame(step);
  }
  /* ===== 3. Counters End ===== */

  /* ===== 4. Chat Demo Start ===== */
  var chatTimers = [];

  function runChat(app) {
    var messages = app.querySelectorAll(".chat__msg");
    var typing = app.querySelector(".chat__typing");
    var actions = app.querySelectorAll(".action");
    var delay = reduceMotion ? 0 : 1300;

    chatTimers.forEach(window.clearTimeout);
    chatTimers = [];
    messages.forEach(function (msg) {
      msg.classList.remove("is-shown");
    });
    actions.forEach(function (action) {
      action.classList.remove("is-done");
    });

    messages.forEach(function (msg, i) {
      chatTimers.push(window.setTimeout(function () {
        if (typing) {
          typing.classList.remove("is-shown");
        }
        msg.classList.add("is-shown");

        // Mark the agent actions linked to this message as done
        var done = msg.getAttribute("data-done");
        if (done) {
          done.split(",").forEach(function (index) {
            if (actions[index]) {
              actions[index].classList.add("is-done");
            }
          });
        }

        var next = messages[i + 1];
        if (typing && next && next.classList.contains("chat__msg--ai")) {
          next.parentNode.insertBefore(typing, next);
          typing.classList.add("is-shown");
        }
      }, delay * (i + 1)));
    });
  }

  var replay = document.querySelector("[data-chat-replay]");
  if (replay) {
    replay.addEventListener("click", function () {
      runChat(document.querySelector("[data-chat]"));
    });
  }
  /* ===== 4. Chat Demo End ===== */

  /* ===== 5. ROI Calculator Start ===== */
  var roi = document.querySelector("[data-roi]");

  if (roi) {
    var ranges = roi.querySelectorAll(".range");
    var money = roi.querySelector("[data-roi-money]");
    var hours = roi.querySelector("[data-roi-hours]");
    var automationRate = 0.6; // share of repetitive work AI can take over
    var weeksPerYear = 52;

    var updateRoi = function () {
      var employees = +roi.querySelector("#roiEmployees").value;
      var weekly = +roi.querySelector("#roiHours").value;
      var cost = +roi.querySelector("#roiCost").value;
      var savedHours = Math.round(employees * weekly * weeksPerYear * automationRate);

      ranges.forEach(function (range) {
        var pct = (range.value - range.min) / (range.max - range.min) * 100;
        range.style.setProperty("--fill", pct + "%");
        var out = roi.querySelector('output[for="' + range.id + '"]');
        if (out) {
          out.textContent = (range.id === "roiCost" ? "£" : "") + range.value;
        }
      });

      money.textContent = "£" + (savedHours * cost).toLocaleString("en-GB");
      hours.textContent = savedHours.toLocaleString("en-GB");
      var month = roi.querySelector("[data-roi-month]");
      var fte = roi.querySelector("[data-roi-fte]");
      var today = roi.querySelector("[data-roi-today]");
      var after = roi.querySelector("[data-roi-after]");
      var todayCost = Math.round(employees * weekly * weeksPerYear * cost);
      if (today && after) {
        today.textContent = "£" + todayCost.toLocaleString("en-GB");
        after.textContent = "£" + Math.max(todayCost - savedHours * cost, 0).toLocaleString("en-GB");
      }
      if (month) {
        month.textContent = "£" + Math.round(savedHours * cost / 12).toLocaleString("en-GB");
      }
      if (fte) {
        fte.textContent = (savedHours / 1880).toFixed(1); // 1,880 working hours in a year
      }
    };

    var presets = roi.querySelectorAll("[data-roi-preset]");

    // Delegated: the input event bubbles, so one listener covers all sliders
    roi.addEventListener("input", function (e) {
      if (e.target.matches(".range")) {
        presets.forEach(function (btn) { btn.classList.remove("is-active"); });
        updateRoi();
      }
    });

    // Preset buttons fill all three sliders at once: "employees,hours,cost"
    roi.addEventListener("click", function (e) {
      var btn = e.target.closest("[data-roi-preset]");
      if (!btn) return;
      var values = btn.getAttribute("data-roi-preset").split(",");
      ranges.forEach(function (range, i) {
        if (values[i]) {
          range.value = values[i];
        }
      });
      presets.forEach(function (other) { other.classList.toggle("is-active", other === btn); });
      updateRoi();
    });
    updateRoi();
  }
  /* ===== 5. ROI Calculator End ===== */

  /* ===== 6. Audio Cards Start ===== */
  var audios = document.querySelectorAll(".audio");

  // Delegated: one listener on the document handles every play button
  if (audios.length) {
    document.addEventListener("click", function (e) {
      var btn = e.target.closest(".audio__play");
      if (!btn) return;
      var card = btn.closest(".audio");
      var title = card.querySelector("h3").textContent;
      var wasPlaying = card.classList.contains("is-playing");
      audios.forEach(function (other) {
        var otherBtn = other.querySelector(".audio__play");
        other.classList.remove("is-playing");
        otherBtn.innerHTML = '<i class="ic ic-play-bold"></i>';
        otherBtn.setAttribute("aria-label", "Play " + other.querySelector("h3").textContent);
      });
      if (!wasPlaying) {
        card.classList.add("is-playing");
        btn.innerHTML = '<i class="ic ic-pause-bold"></i>';
        btn.setAttribute("aria-label", "Pause " + title);
      }
    });
  }
  /* ===== 6. Audio Cards End ===== */

  // Popup shown after a form is sent
  function showAlert(ok, title, text) {
    var box = document.createElement("dialog");
    box.className = "alert-box" + (ok ? "" : " alert-box--error");
    box.setAttribute("aria-labelledby", "alertTitle");
    box.setAttribute("aria-describedby", "alertText");
    box.innerHTML = '<span class="alert-box__ico"><i class="ic ' + (ok ? "ic-check-read-linear" : "ic-danger-triangle-linear") + '" aria-hidden="true"></i></span>'
      + '<h2 id="alertTitle"></h2><p id="alertText"></p><button type="button" class="alert-box__btn">' + (ok ? "Done" : "Close") + "</button>";
    box.querySelector("h2").textContent = title;
    box.querySelector("p").textContent = text;
    box.addEventListener("click", function (e) {
      if (e.target === box || e.target.closest("button")) {
        box.close();
      }
    });
    box.addEventListener("close", function () { box.remove(); });
    document.body.appendChild(box);
    box.showModal();
  }

  // Sends a form once, shows the result and calls done() when it was accepted
  function sendForm(form, done) {
    var button = form.querySelector('button[type="submit"]');
    if (button.disabled) {
      return;
    }
    button.disabled = true;
    form.setAttribute("aria-busy", "true");
    fetch(form.getAttribute("action"), { method: "POST", headers: { Accept: "application/json" }, body: new FormData(form) })
      .then(function (res) {
        return res.json();
      })
      .then(function (data) {
        if (data.success) {
          form.reset();
          done();
          showAlert(true, data.title, data.message);
        } else {
          showAlert(false, "Not sent yet", data.message);
        }
      })
      .catch(function () {
        showAlert(false, "Not sent yet", "Sorry, something went wrong. Please try again, or email contact@savehours.co.uk.");
      })
      .then(function () {
        resetHumanCheck(form);
        button.disabled = false;
        form.removeAttribute("aria-busy");
      });
  }

  // A Turnstile answer works once, so ask for a new one after each attempt
  function resetHumanCheck(form) {
    var box = form.querySelector(".cf-turnstile");
    if (box && window.turnstile) {
      window.turnstile.reset(box);
    }
  }

  /* ===== 7. Forms Start ===== */
  var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

  document.querySelectorAll("form[data-ajax]").forEach(function (form) {
    var msg = form.querySelector("[data-form-msg]") || form.parentNode.querySelector("[data-form-msg]");

    function show(text, type) {
      if (msg) {
        msg.textContent = text;
        msg.classList.remove("is-success", "is-error");
        msg.classList.add("is-" + type);
      }
    }

    form.addEventListener("submit", function (e) {
      e.preventDefault();
      var fields = form.querySelectorAll("[required]");
      for (var i = 0; i < fields.length; i++) {
        // A radio group counts as filled when any option in it is checked
        var value = fields[i].type === "radio"
          ? (form.querySelector('input[name="' + fields[i].name + '"]:checked') ? "checked" : "")
          : fields[i].value.trim();
        // A required checkbox (e.g. "I agree") must be ticked
        if (fields[i].type === "checkbox") {
          value = fields[i].checked ? "checked" : "";
        }
        if (!value) {
          show(fields[i].type === "checkbox" ? "Please tick the box to continue." : "Please fill in all required fields.", "error");
          // A custom select hides its native field, so focus its button instead
          var custom = fields[i].closest(".cselect");
          (custom ? custom.querySelector(".cselect__btn") : fields[i]).focus();
          return;
        }
        if (fields[i].type === "email" && !emailPattern.test(value)) {
          show("Please enter a valid email address.", "error");
          fields[i].focus();
          return;
        }
      }

      sendForm(form, function () {
        show("", "success");
      });
    });
  });
  /* ===== 7. Forms End ===== */

  /* ===== 8. Motion Effects Start ===== */
  var finePointer = window.matchMedia("(pointer: fine)").matches;

  // Scroll progress bar
  var progress = document.createElement("div");
  progress.className = "scroll-progress";
  progress.setAttribute("aria-hidden", "true");
  document.body.prepend(progress);

  function updateProgress() {
    var max = document.documentElement.scrollHeight - window.innerHeight;
    progress.style.transform = "scaleX(" + (max > 0 ? window.scrollY / max : 0) + ")";
  }

  window.addEventListener("scroll", updateProgress, { passive: true });
  updateProgress();

  if (finePointer && !reduceMotion) {
    // Spotlight that follows the mouse inside cards
    document.addEventListener("mousemove", function (e) {
      var card = e.target.closest(".svc, .plan, .audio, .industry--tile");
      if (card) {
        var rect = card.getBoundingClientRect();
        card.style.setProperty("--mx", e.clientX - rect.left + "px");
        card.style.setProperty("--my", e.clientY - rect.top + "px");
      }
    }, { passive: true });

    // Hero cards drift with the mouse
    var hero = document.querySelector(".hero-cc, .hero-s");
    if (hero) {
      var floaters = hero.querySelectorAll(".toast, .hero-s__float");
      hero.addEventListener("mousemove", function (e) {
        var rect = hero.getBoundingClientRect();
        var dx = (e.clientX - rect.left) / rect.width - 0.5;
        var dy = (e.clientY - rect.top) / rect.height - 0.5;
        floaters.forEach(function (el, i) {
          var depth = (i % 3 + 1) * 10;
          el.style.setProperty("--px", dx * depth + "px");
          el.style.setProperty("--py", dy * depth + "px");
        });
      });
    }
  }
  /* ===== 8. Motion Effects End ===== */

  // Rotating headline word
  document.querySelectorAll("[data-words]").forEach(function (el) {
    var words = el.getAttribute("data-words").split("|");
    var index = 0;
    if (reduceMotion || words.length < 2) {
      return;
    }
    window.setInterval(function () {
      el.classList.add("is-out");
      window.setTimeout(function () {
        index = (index + 1) % words.length;
        el.textContent = words[index];
        el.classList.remove("is-out");
      }, 450);
    }, 2600);
  });

  /* ===== 9. Back to Top Start ===== */
  if (toTop) {
    toTop.addEventListener("click", function () {
      window.scrollTo({ top: 0, behavior: reduceMotion ? "auto" : "smooth" });
    });
  }
  /* ===== 9. Back to Top End ===== */

  /* ===== 10. Voice Player Tabs Start ===== */
  document.querySelectorAll("[data-player]").forEach(function (player) {
    var tabs = player.querySelectorAll('[role="tab"]');

    var selectTab = function (tab) {
      tabs.forEach(function (other) {
        var panel = document.getElementById(other.getAttribute("aria-controls"));
        var active = other === tab;
        // Stop a call that is still playing before hiding its panel
        if (!active && panel.classList.contains("is-playing")) {
          panel.querySelector(".audio__play").dispatchEvent(new MouseEvent("click", { bubbles: true }));
        }
        other.classList.toggle("is-active", active);
        other.setAttribute("aria-selected", active ? "true" : "false");
        other.setAttribute("tabindex", active ? "0" : "-1");
        panel.hidden = !active;
      });
    };

    // Delegated on the player: one click and one keydown listener for all tabs
    player.addEventListener("click", function (e) {
      var tab = e.target.closest('[role="tab"]');
      if (tab) {
        selectTab(tab);
      }
    });
    player.addEventListener("keydown", function (e) {
      var tab = e.target.closest('[role="tab"]');
      if (!tab) return;
      var i = Array.prototype.indexOf.call(tabs, tab);
      var step = e.key === "ArrowDown" || e.key === "ArrowRight" ? 1 : e.key === "ArrowUp" || e.key === "ArrowLeft" ? -1 : 0;
      if (step) {
        e.preventDefault();
        var next = tabs[(i + step + tabs.length) % tabs.length];
        next.focus();
        selectTab(next);
      }
    });
  });
  /* ===== 10. Voice Player Tabs End ===== */

  /* ===== 11. Billing Toggle Start ===== */
  // Buttons carry data-period="month|year"; prices swap between their data-month and data-year text
  document.querySelectorAll("[data-billing]").forEach(function (billing) {
    var section = billing.closest("section");
    var buttons = billing.querySelectorAll("[data-period]");

    billing.addEventListener("click", function (e) {
      var btn = e.target.closest("[data-period]");
      if (!btn) return;
      var period = btn.getAttribute("data-period");
      buttons.forEach(function (other) {
        other.classList.toggle("is-active", other === btn);
        other.setAttribute("aria-pressed", other === btn ? "true" : "false");
      });
      billing.classList.toggle("is-yearly", period === "year");
      section.querySelectorAll("[data-month]").forEach(function (el) {
        el.textContent = el.getAttribute("data-" + period);
      });
    });
  });
  /* ===== 11. Billing Toggle End ===== */

  /* ===== 12. Quiz Progress Start ===== */
  // Fills one step per answered question in form[data-quiz] and updates the "0/4" counter
  document.querySelectorAll("form[data-quiz]").forEach(function (form) {
    var card = form.closest(".form-card") || form;
    var steps = card.querySelectorAll(".quiz__steps span");
    var count = card.querySelector("[data-quiz-count]");
    var names = [];

    form.querySelectorAll("[required]").forEach(function (field) {
      if (names.indexOf(field.name) === -1) {
        names.push(field.name);
      }
    });

    var update = function () {
      var done = names.filter(function (name) {
        var field = form.elements[name];
        if (field instanceof RadioNodeList) {
          return field.value !== "";
        }
        return field.type === "email" ? emailPattern.test(field.value.trim()) : field.value.trim() !== "";
      }).length;
      steps.forEach(function (step, i) {
        step.classList.toggle("is-done", i < done);
      });
      if (count) {
        count.textContent = done + "/" + names.length;
      }
    };

    form.addEventListener("input", update);
    form.addEventListener("change", update);
    form.addEventListener("reset", function () {
      window.setTimeout(update, 0);
    });
    update();
  });
  /* ===== 12. Quiz Progress End ===== */

  /* ===== 13. Custom Select Start ===== */
  // Replaces the look of every select.form-select with a styled listbox.
  // The native select stays in the form (hidden) and always holds the real value.
  document.querySelectorAll("select.form-select").forEach(function (select) {
    var wrap = document.createElement("div");
    var btn = document.createElement("button");
    var list = document.createElement("ul");
    var label = select.id ? document.querySelector('label[for="' + select.id + '"]') : null;
    var options = [];
    var active = -1;

    wrap.className = "cselect";
    select.parentNode.insertBefore(wrap, select);
    wrap.appendChild(select);
    select.classList.add("cselect__native");
    select.tabIndex = -1;
    select.setAttribute("aria-hidden", "true");

    btn.type = "button";
    btn.className = "form-select cselect__btn";
    btn.id = select.id + "Btn";
    btn.setAttribute("aria-haspopup", "listbox");
    btn.setAttribute("aria-expanded", "false");
    list.className = "cselect__list";
    list.id = select.id + "List";
    list.tabIndex = -1;
    list.setAttribute("role", "listbox");
    btn.setAttribute("aria-controls", list.id);

    if (label) {
      label.id = label.id || select.id + "Label";
      label.setAttribute("for", btn.id);
      btn.setAttribute("aria-labelledby", label.id + " " + btn.id);
      list.setAttribute("aria-labelledby", label.id);
    }

    Array.prototype.forEach.call(select.options, function (opt, i) {
      if (!opt.value) {
        return;
      }
      var li = document.createElement("li");
      li.id = list.id + "-" + i;
      li.setAttribute("role", "option");
      li.textContent = opt.textContent;
      li.dataset.value = opt.value;
      list.appendChild(li);
      options.push(li);
    });

    wrap.appendChild(btn);
    wrap.appendChild(list);

    // Delegated on the list: options are handled by one click and one mousemove listener
    list.addEventListener("click", function (e) {
      var li = e.target.closest('[role="option"]');
      if (li) {
        choose(options.indexOf(li));
      }
    });
    list.addEventListener("mousemove", function (e) {
      var li = e.target.closest('[role="option"]');
      if (li && options.indexOf(li) !== active) {
        setActive(options.indexOf(li));
      }
    });

    function sync() {
      var opt = select.options[select.selectedIndex];
      btn.textContent = opt ? opt.textContent : "";
      wrap.classList.toggle("is-filled", select.value !== "");
      options.forEach(function (li) {
        li.setAttribute("aria-selected", li.dataset.value === select.value ? "true" : "false");
      });
    }

    function setActive(i) {
      if (i < 0 || i >= options.length) {
        return;
      }
      if (options[active]) {
        options[active].classList.remove("is-active");
      }
      active = i;
      options[i].classList.add("is-active");
      list.setAttribute("aria-activedescendant", options[i].id);
      options[i].scrollIntoView({ block: "nearest" });
    }

    function open() {
      wrap.classList.add("is-open");
      btn.setAttribute("aria-expanded", "true");
      var current = options.findIndex(function (li) {
        return li.dataset.value === select.value;
      });
      setActive(current > -1 ? current : 0);
      list.focus();
    }

    function close(focusBtn) {
      wrap.classList.remove("is-open");
      btn.setAttribute("aria-expanded", "false");
      if (focusBtn) {
        btn.focus();
      }
    }

    function choose(i) {
      if (!options[i]) {
        return;
      }
      select.value = options[i].dataset.value;
      select.dispatchEvent(new Event("change", { bubbles: true }));
      sync();
      close(true);
    }

    btn.addEventListener("click", function () {
      if (wrap.classList.contains("is-open")) {
        close(true);
      } else {
        open();
      }
    });

    btn.addEventListener("keydown", function (e) {
      if (e.key === "ArrowDown" || e.key === "ArrowUp") {
        e.preventDefault();
        open();
      }
    });

    list.addEventListener("keydown", function (e) {
      if (e.key === "ArrowDown") {
        e.preventDefault();
        setActive(Math.min(active + 1, options.length - 1));
      } else if (e.key === "ArrowUp") {
        e.preventDefault();
        setActive(Math.max(active - 1, 0));
      } else if (e.key === "Home" || e.key === "End") {
        e.preventDefault();
        setActive(e.key === "Home" ? 0 : options.length - 1);
      } else if (e.key === "Enter" || e.key === " ") {
        e.preventDefault();
        choose(active);
      } else if (e.key === "Escape") {
        e.preventDefault();
        close(true);
      } else if (e.key === "Tab") {
        close(false);
      } else if (e.key.length === 1) {
        // Jump to the first option starting with the typed letter
        var letter = e.key.toLowerCase();
        var hit = options.findIndex(function (li) {
          return li.textContent.trim().toLowerCase().indexOf(letter) === 0;
        });
        setActive(hit);
      }
    });

    if (select.form) {
      select.form.addEventListener("reset", function () {
        window.setTimeout(sync, 0);
      });
    }
    sync();
  });
  // One delegated listener closes any open custom select when clicking outside it
  document.addEventListener("click", function (e) {
    document.querySelectorAll(".cselect.is-open").forEach(function (wrap) {
      if (!wrap.contains(e.target)) {
        wrap.classList.remove("is-open");
        wrap.querySelector(".cselect__btn").setAttribute("aria-expanded", "false");
      }
    });
  });
  /* ===== 13. Custom Select End ===== */

  /* ===== 14. Portfolio Filter Start ===== */
  // Buttons with data-filter="all|tag" show only the cards whose data-tags contain that tag
  document.querySelectorAll("[data-filters]").forEach(function (bar) {
    var grid = document.querySelector(bar.getAttribute("data-filters"));
    var buttons = bar.querySelectorAll("[data-filter]");

    // Delegated on the filter bar: one listener for all filter buttons
    bar.addEventListener("click", function (e) {
      var btn = e.target.closest("[data-filter]");
      if (!btn) return;
      var tag = btn.getAttribute("data-filter");
      buttons.forEach(function (other) {
        other.classList.toggle("is-active", other === btn);
        other.setAttribute("aria-pressed", other === btn ? "true" : "false");
      });
      grid.querySelectorAll("[data-tags]").forEach(function (card) {
        var show = tag === "all" || card.getAttribute("data-tags").split(" ").indexOf(tag) > -1;
        card.classList.toggle("is-hidden", !show);
      });
      bar.dispatchEvent(new CustomEvent("filter:change", { bubbles: true }));
    });
  });
  /* ===== 14. Portfolio Filter End ===== */

  /* ===== 15. Search & Filters Start ===== */
  // Live search for Integrations
  var integInput = document.querySelector("#integSearch");
  if (integInput) {
    integInput.addEventListener("input", function () {
      var query = integInput.value.toLowerCase().trim();
      document.querySelectorAll(".icard").forEach(function (card) {
        var text = card.textContent.toLowerCase();
        var match = query === "" || text.indexOf(query) > -1;
        card.classList.toggle("is-hidden", !match);
      });
    });
  }

  // Live search for Blog: hides posts that don't match (works together with the topic filter)
  var blogInput = document.querySelector("#blogSearch");
  if (blogInput) {
    var postEmpty = document.querySelector("[data-post-empty]");
    blogInput.addEventListener("input", function () {
      var query = blogInput.value.toLowerCase().trim();
      var shown = 0;
      document.querySelectorAll(".bpost").forEach(function (post) {
        var match = query === "" || post.textContent.toLowerCase().indexOf(query) > -1;
        post.classList.toggle("is-off", !match);
        if (match && !post.classList.contains("is-hidden")) {
          shown++;
        }
      });
      if (postEmpty) {
        postEmpty.hidden = shown > 0;
      }
    });
  }
  // Live search for FAQ: hides questions and empty topics, shows [data-faq-empty] when nothing matches
  var faqInput = document.querySelector("#faqSearch");
  if (faqInput) {
    var faqEmpty = document.querySelector("[data-faq-empty]");
    faqInput.addEventListener("input", function () {
      var query = faqInput.value.toLowerCase().trim();
      var total = 0;
      document.querySelectorAll(".faqx__group").forEach(function (group) {
        var shown = 0;
        group.querySelectorAll(".faq__item").forEach(function (item) {
          var match = query === "" || item.textContent.toLowerCase().indexOf(query) > -1;
          item.classList.toggle("is-hidden", !match);
          if (match) {
            shown++;
          }
        });
        group.classList.toggle("is-hidden", shown === 0);
        total += shown;
      });
      if (faqEmpty) {
        faqEmpty.hidden = total > 0;
      }
    });
  }
  /* ===== 15. Search & Filters End ===== */

  /* ===== 16. Multi-Step Booking Wizard Start ===== */
  // form[data-wizard]: .wizard-step panels, [data-wizard-next]/[data-wizard-prev] buttons,
  // [data-wizard-track] list of step labels, .cal-date + .time-slot pickers, posts to the enquiries.store route
  var wizard = document.querySelector("form[data-wizard]");
  if (wizard) {
    var steps = wizard.querySelectorAll(".wizard-step");
    var track = document.querySelectorAll("[data-wizard-track] li");
    var summary = wizard.querySelector("[data-wizard-summary]");
    var wizMsg = wizard.querySelector("[data-form-msg]");
    var currentStep = 0;

    function wizShow(text) {
      if (wizMsg) {
        wizMsg.textContent = text;
        wizMsg.className = "form-msg" + (text ? " is-error" : "");
      }
    }

    function updateWizard() {
      steps.forEach(function (st, idx) {
        st.classList.toggle("is-active", idx === currentStep);
      });
      track.forEach(function (li, idx) {
        li.classList.toggle("is-active", idx === currentStep);
        li.classList.toggle("is-done", idx < currentStep);
      });
      wizShow("");
    }

    // Checks the required fields of one step; radio groups count once
    function stepValid(stepEl) {
      var fields = stepEl.querySelectorAll("[required]");
      for (var i = 0; i < fields.length; i++) {
        var f = fields[i];
        var filled = f.type === "radio" || f.type === "checkbox"
          ? !!wizard.querySelector('input[name="' + f.name + '"]:checked')
          : f.value.trim() !== "";
        if (!filled) {
          wizShow("Please fill in all required fields.");
          var custom = f.closest(".cselect");
          (custom ? custom.querySelector(".cselect__btn") : f).focus();
          return false;
        }
        if (f.type === "email" && !emailPattern.test(f.value.trim())) {
          wizShow("Please enter a valid email address.");
          f.focus();
          return false;
        }
      }
      return true;
    }

    function goTo(index) {
      currentStep = index;
      updateWizard();
      var first = steps[currentStep].querySelector("input, select, textarea, button");
      if (first && first.type !== "hidden") {
        first.focus({ preventScroll: true });
      }
    }

    // Date and time pickers write into hidden fields and the summary line
    var pickers = [];
    function pick(selector, hiddenId, attr) {
      pickers.push([selector, hiddenId, attr]);
    }

    // One delegated click listener on the wizard handles next, back, date and time buttons
    wizard.addEventListener("click", function (e) {
      if (e.target.closest("[data-wizard-next]")) {
        if (stepValid(steps[currentStep]) && currentStep < steps.length - 1) {
          goTo(currentStep + 1);
        }
        return;
      }
      if (e.target.closest("[data-wizard-prev]")) {
        if (currentStep > 0) {
          goTo(currentStep - 1);
        }
        return;
      }
      pickers.forEach(function (p) {
        var btn = e.target.closest(p[0]);
        if (!btn || !wizard.contains(btn)) return;
        wizard.querySelectorAll(p[0]).forEach(function (b) {
          b.classList.toggle("is-active", b === btn);
          b.setAttribute("aria-pressed", b === btn ? "true" : "false");
        });
        wizard.querySelector(p[1]).value = btn.getAttribute(p[2]);
        updateSummary();
      });
    });

    function updateSummary() {
      if (!summary) {
        return;
      }
      var day = wizard.querySelector(".cal-date.is-active");
      var time = wizard.querySelector(".time-slot.is-active");
      summary.textContent = (day ? day.getAttribute("aria-label") : "") + (time ? " · " + time.getAttribute("data-time") : "");
    }

    // [data-cal]: two weeks from this Monday; past days and weekends are disabled
    var cal = wizard.querySelector("[data-cal]");
    if (cal) {
      var today = new Date();
      today.setHours(0, 0, 0, 0);
      var start = new Date(today);
      start.setDate(today.getDate() - ((today.getDay() + 6) % 7));
      var fmtLong = new Intl.DateTimeFormat("en-US", { weekday: "short", month: "short", day: "numeric" });
      var fmtShort = new Intl.DateTimeFormat("en-US", { month: "short", day: "numeric" });
      var two = function (n) { return (n < 10 ? "0" : "") + n; };
      var html = "";
      var firstFree = "";
      var end = new Date(start);
      for (var d = 0; d < 14; d++) {
        var day = new Date(start);
        day.setDate(start.getDate() + d);
        end = day;
        var off = day.getDay() === 0 || day.getDay() === 6 || day <= today;
        var iso = day.getFullYear() + "-" + two(day.getMonth() + 1) + "-" + two(day.getDate());
        var active = !off && !firstFree;
        if (active) {
          firstFree = iso;
        }
        html += '<button class="cal-date' + (active ? " is-active" : "") + '" type="button" data-date="' + iso + '" aria-label="' + fmtLong.format(day) + '" aria-pressed="' + active + '"' + (off ? " disabled" : "") + ">" + day.getDate() + "</button>";
      }
      cal.innerHTML = html;
      wizard.querySelector("#selectedBookingDate").value = firstFree;
      var calLabel = wizard.querySelector("[data-cal-label]");
      if (calLabel) {
        calLabel.textContent = fmtShort.format(start) + " – " + fmtShort.format(end);
      }
    }

    pick(".cal-date:not([disabled])", "#selectedBookingDate", "data-date");
    pick(".time-slot", "#selectedBookingTime", "data-time");
    updateSummary();
    var firstTime = wizard.querySelector(".time-slot.is-active") || wizard.querySelector(".time-slot");

    wizard.addEventListener("submit", function (e) {
      e.preventDefault();
      if (!stepValid(steps[currentStep])) {
        return;
      }
      sendForm(wizard, function () {
        // Back to the first step with the first day and time chosen again
        goTo(0);
        firstTime.click();
        wizard.querySelector(".cal-date:not([disabled])").click();
      });
    });

    updateWizard();
  }
  /* ===== 16. Multi-Step Booking Wizard End ===== */

  /* ===== 17. Copy Link & Share Start ===== */
  // [data-copy-link] copies the page URL; only the button's text changes, so its icon stays
  // Delegated: one document listener serves every copy-link button
  document.addEventListener("click", function (e) {
    var copyBtn = e.target.closest("[data-copy-link]");
    if (!copyBtn) return;
    e.preventDefault();
    if (!navigator.clipboard) {
      return;
    }
    navigator.clipboard.writeText(window.location.href).then(function () {
      var label = null;
      copyBtn.childNodes.forEach(function (node) {
        if (!label && node.nodeType === 3 && node.textContent.trim()) {
          label = node;
        }
      });
      if (!label) {
        return;
      }
      var original = label.textContent;
      label.textContent = "Link copied!";
      window.setTimeout(function () {
        label.textContent = original;
      }, 2000);
    });
  });
  /* ===== 17. Copy Link & Share End ===== */

  /* ===== 18. Office Clocks Start ===== */
  // [data-tz="Europe/London"] shows that city's local time; [data-tz-status] says if the office is open (Mon-Fri, 9:00-18:00)
  var clocks = document.querySelectorAll("[data-tz], [data-tz-status]");

  function updateClocks() {
    clocks.forEach(function (el) {
      var zone = el.getAttribute("data-tz") || el.getAttribute("data-tz-status");
      var parts;
      try {
        parts = new Intl.DateTimeFormat("en-GB", { timeZone: zone, hour: "2-digit", minute: "2-digit", weekday: "short", hour12: false }).formatToParts(new Date());
      } catch (err) {
        return;
      }
      var get = function (type) {
        var part = parts.filter(function (p) { return p.type === type; })[0];
        return part ? part.value : "";
      };
      if (el.hasAttribute("data-tz")) {
        el.textContent = get("hour") + ":" + get("minute");
      } else {
        var hour = parseInt(get("hour"), 10);
        var open = ["Sat", "Sun"].indexOf(get("weekday")) === -1 && hour >= 9 && hour < 18;
        el.textContent = open ? "Open now" : "Closed now";
        el.classList.toggle("is-closed", !open);
      }
    });
  }

  if (clocks.length && window.Intl) {
    updateClocks();
    window.setInterval(updateClocks, 30000);
  }
  /* ===== 18. Office Clocks End ===== */
/* ===== 19. Countdown Start ===== */
  // [data-countdown="2026-12-15T09:00:00"] fills its [data-unit] children.
  // If the date has passed (an old demo), it counts down 30 days from now instead.
  document.querySelectorAll("[data-countdown]").forEach(function (box) {
    var end = new Date(box.getAttribute("data-countdown")).getTime();
    if (isNaN(end) || end < Date.now()) {
      end = Date.now() + 30 * 24 * 3600 * 1000;
    }
    var units = {
      days: box.querySelector('[data-unit="days"]'),
      hours: box.querySelector('[data-unit="hours"]'),
      minutes: box.querySelector('[data-unit="minutes"]'),
      seconds: box.querySelector('[data-unit="seconds"]')
    };
    var pad = function (n) { return (n < 10 ? "0" : "") + n; };

    function tick() {
      var left = Math.max(0, Math.floor((end - Date.now()) / 1000));
      var values = {
        days: Math.floor(left / 86400),
        hours: Math.floor(left % 86400 / 3600),
        minutes: Math.floor(left % 3600 / 60),
        seconds: left % 60
      };
      Object.keys(units).forEach(function (key) {
        if (units[key]) {
          units[key].textContent = pad(values[key]);
        }
      });
    }

    tick();
    window.setInterval(tick, 1000);
  });
  /* ===== 19. Countdown End ===== */

  /* ===== 20. Password Toggle & Auth Forms Start ===== */
  // Show / hide password
  document.addEventListener("click", function (e) {
    var btn = e.target.closest("[data-password-toggle]");
    if (!btn) return;
    var input = document.getElementById(btn.getAttribute("aria-controls"));
    var show = input.type === "password";
    input.type = show ? "text" : "password";
    btn.setAttribute("aria-pressed", show ? "true" : "false");
    btn.setAttribute("aria-label", show ? "Hide password" : "Show password");
    btn.innerHTML = '<i class="ic ' + (show ? "ic-eye-closed-linear" : "ic-eye-linear") + '" aria-hidden="true"></i>';
  });

  // Password strength meter: [data-strength="inputId"] gets is-1 ... is-4
  document.querySelectorAll("[data-strength]").forEach(function (meter) {
    var input = document.getElementById(meter.getAttribute("data-strength"));
    var label = meter.querySelector("[data-strength-label]");
    var names = ["Too short", "Weak", "Okay", "Good", "Strong"];
    input.addEventListener("input", function () {
      var v = input.value;
      var score = 0;
      if (v.length >= 8) {
        score = 1;
        if (/[A-Z]/.test(v) && /[a-z]/.test(v)) { score++; }
        if (/\d/.test(v)) { score++; }
        if (/[^A-Za-z0-9]/.test(v) || v.length >= 14) { score++; }
      }
      meter.className = meter.className.replace(/\bis-\d\b/g, "").trim() + " is-" + score;
      if (label) {
        label.textContent = v ? names[score] : "";
      }
    });
  });

  // form[data-auth]: checks the fields, then shows a demo message.
  // Connect the form's action to your own login / sign-up backend.
  document.querySelectorAll("form[data-auth]").forEach(function (form) {
    var msg = form.querySelector("[data-form-msg]");
    form.addEventListener("submit", function (e) {
      e.preventDefault();
      var error = "";
      form.querySelectorAll("[required]").forEach(function (field) {
        if (error) {
          return;
        }
        if (field.type === "checkbox" ? !field.checked : !field.value.trim()) {
          error = field.type === "checkbox" ? "Please accept the terms to continue." : "Please fill in all required fields.";
        } else if (field.type === "email" && !emailPattern.test(field.value.trim())) {
          error = "Please enter a valid email address.";
        } else if (field.type === "password" && field.hasAttribute("minlength") && field.value.length < parseInt(field.getAttribute("minlength"), 10)) {
          error = "Your password needs at least " + field.getAttribute("minlength") + " characters.";
        }
        if (error) {
          field.focus();
        }
      });
      if (msg) {
        msg.textContent = error || form.getAttribute("data-auth");
        msg.className = "form-msg " + (error ? "is-error" : "is-success");
      }
      form.dispatchEvent(new CustomEvent(error ? "auth:error" : "auth:ok"));
    });
  });

  // [data-pass="formId"]: the access pass mirrors the form while typing
  document.querySelectorAll("[data-pass]").forEach(function (pass) {
    var form = document.getElementById(pass.getAttribute("data-pass"));
    if (!form) {
      return;
    }
    var nameIn = form.querySelector("[name='name']");
    var mailIn = form.querySelector("[name='email']");
    var companyIn = form.querySelector("[name='company']");
    var keyIn = form.querySelector("[name='password']");
    var nameOut = pass.querySelector("[data-pass-name]");
    var mailOut = pass.querySelector("[data-pass-mail]");
    var companyOut = pass.querySelector("[data-pass-company]");
    var initialsOut = pass.querySelector("[data-pass-initials]");
    var stateOut = pass.querySelector("[data-pass-state]");
    var closedText = stateOut.textContent;

    // "alex.morgan@acme.com" -> "Alex Morgan"
    function nameFromMail(mail) {
      return mail.split("@")[0].split(/[._\-+0-9]+/).filter(Boolean).map(function (w) {
        return w.charAt(0).toUpperCase() + w.slice(1);
      }).join(" ");
    }

    function show(out, value) {
      if (!out) {
        return;
      }
      if (!out.hasAttribute("data-empty")) {
        out.setAttribute("data-empty", out.textContent);
      }
      out.textContent = value || out.getAttribute("data-empty");
      out.classList.toggle("is-empty", !value);
    }

    function update() {
      var mail = mailIn ? mailIn.value.trim() : "";
      var name = nameIn ? nameIn.value.trim() : nameFromMail(mail);
      var initials = name.split(/\s+/).filter(Boolean).slice(0, 2).map(function (w) {
        return w.charAt(0).toUpperCase();
      }).join("");
      show(nameOut, name);
      show(mailOut, mail);
      show(companyOut, companyIn ? companyIn.value.trim() : "");
      initialsOut.textContent = initials || "?";
      pass.classList.toggle("is-filled", !!initials);
      var open = keyIn && keyIn.value.length >= (parseInt(keyIn.getAttribute("minlength"), 10) || 1);
      pass.classList.toggle("is-open", !!open);
      stateOut.textContent = open ? stateOut.getAttribute("data-open") : closedText;
      pass.classList.remove("is-granted");
    }

    form.addEventListener("input", update);
    form.addEventListener("auth:ok", function () { pass.classList.add("is-granted"); });
    form.addEventListener("auth:error", function () { pass.classList.remove("is-granted"); });
    update();
  });
  /* ===== 20. Password Toggle & Auth Forms End ===== */
/* ===== 21. Contents Highlight Start ===== */
  // [data-toc] links light up while their section is on screen
  document.querySelectorAll("[data-toc]").forEach(function (toc) {
    var links = toc.querySelectorAll('a[href^="#"]');
    if (!("IntersectionObserver" in window) || !links.length) {
      return;
    }
    var spy = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          links.forEach(function (link) {
            link.classList.toggle("is-active", link.getAttribute("href") === "#" + entry.target.id);
          });
        }
      });
    }, { rootMargin: "-30% 0px -60% 0px" });
    links.forEach(function (link) {
      var target = document.querySelector(link.getAttribute("href"));
      if (target) {
        spy.observe(target);
      }
    });
  });
  /* ===== 21. Contents Highlight End ===== */
/* ===== 22. Service Index Start ===== */
  // [data-svc-index]: hovering or focusing a .sindex__row[data-svc] shows the matching [data-svc-panel]
  document.querySelectorAll("[data-svc-index]").forEach(function (index) {
    var rows = index.querySelectorAll("[data-svc]");
    var panels = index.querySelectorAll("[data-svc-panel]");

    function show(id) {
      rows.forEach(function (row) {
        row.classList.toggle("is-active", row.getAttribute("data-svc") === id);
      });
      panels.forEach(function (panel) {
        panel.classList.toggle("is-active", panel.getAttribute("data-svc-panel") === id);
      });
    }

    // Delegated on the index: mouseover and focusin bubble, so one listener each covers every row
    function fromRow(e) {
      var row = e.target.closest("[data-svc]");
      if (row && index.contains(row)) {
        show(row.getAttribute("data-svc"));
      }
    }
    index.addEventListener("mouseover", fromRow);
    index.addEventListener("focusin", fromRow);

    // "Jump to" chips in the banner open that service in the index
    document.addEventListener("click", function (e) {
      var chip = e.target.closest("[data-svc-jump]");
      if (chip) {
        show(chip.getAttribute("data-svc-jump"));
      }
    });
  });
  /* ===== 22. Service Index End ===== */
  /* ===== 23. Lightbox Start ===== */
  // Any link with [data-lightbox] opens its href (an .mp4/.webm video or an image) in a popup.
  // Links that share the same data-lightbox value form a gallery with previous / next buttons.
  (function () {
    var triggers = document.querySelectorAll("[data-lightbox]");
    if (!triggers.length) return;

    var box = document.createElement("div");
    box.className = "lbox";
    box.setAttribute("role", "dialog");
    box.setAttribute("aria-modal", "true");
    box.setAttribute("aria-label", "Media viewer");
    box.hidden = true;
    box.innerHTML =
      '<button class="lbox__close" type="button" aria-label="Close"><i class="ic ic-close-square-linear" aria-hidden="true"></i></button>' +
      '<button class="lbox__nav lbox__nav--prev" type="button" aria-label="Previous"><i class="ic ic-arrow-left-linear" aria-hidden="true"></i></button>' +
      '<div class="lbox__stage"></div>' +
      '<button class="lbox__nav lbox__nav--next" type="button" aria-label="Next"><i class="ic ic-arrow-right-linear" aria-hidden="true"></i></button>' +
      '<p class="lbox__cap"></p>';
    document.body.appendChild(box);

    var stage = box.querySelector(".lbox__stage");
    var cap = box.querySelector(".lbox__cap");
    var closeBtn = box.querySelector(".lbox__close");
    var prevBtn = box.querySelector(".lbox__nav--prev");
    var nextBtn = box.querySelector(".lbox__nav--next");
    var group = [];
    var current = 0;
    var lastFocus = null;

    function isVideo(url) { return /\.(mp4|webm|ogg)(\?|$)/i.test(url); }

    function render() {
      var link = group[current];
      var url = link.getAttribute("href");
      var title = link.getAttribute("data-title") || link.getAttribute("aria-label") || "";
      stage.innerHTML = "";
      if (isVideo(url)) {
        var v = document.createElement("video");
        v.src = url;
        v.controls = true;
        v.autoplay = true;
        v.playsInline = true;
        stage.appendChild(v);
      } else {
        var img = document.createElement("img");
        img.src = url;
        var inner = link.querySelector("img");
        img.alt = inner ? inner.alt : title;
        stage.appendChild(img);
      }
      cap.textContent = title;
      var multi = group.length > 1;
      prevBtn.hidden = !multi;
      nextBtn.hidden = !multi;
    }

    function open(link) {
      var name = link.getAttribute("data-lightbox");
      group = Array.prototype.filter.call(triggers, function (t) { return t.getAttribute("data-lightbox") === name; });
      current = group.indexOf(link);
      lastFocus = document.activeElement;
      render();
      box.hidden = false;
      document.body.classList.add("lbox-open");
      closeBtn.focus();
    }

    function close() {
      box.hidden = true;
      stage.innerHTML = "";
      document.body.classList.remove("lbox-open");
      if (lastFocus) lastFocus.focus();
    }

    function step(dir) {
      current = (current + dir + group.length) % group.length;
      render();
    }

    // Delegated: one document listener opens any [data-lightbox] link
    document.addEventListener("click", function (e) {
      var link = e.target.closest("[data-lightbox]");
      if (!link) return;
      e.preventDefault();
      open(link);
    });
    closeBtn.addEventListener("click", close);
    prevBtn.addEventListener("click", function () { step(-1); });
    nextBtn.addEventListener("click", function () { step(1); });
    box.addEventListener("click", function (e) { if (e.target === box) close(); });
    document.addEventListener("keydown", function (e) {
      if (box.hidden) return;
      if (e.key === "Escape") close();
      if (e.key === "ArrowLeft" && group.length > 1) step(-1);
      if (e.key === "ArrowRight" && group.length > 1) step(1);
      if (e.key === "Tab") {
        // keep focus inside the popup
        var items = Array.prototype.filter.call(box.querySelectorAll("button, video"), function (el) { return !el.hidden; });
        var first = items[0], last = items[items.length - 1];
        if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
        else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
      }
    });
  })();
  /* ===== 23. Lightbox End ===== */

  /* ===== 24. Pagination Start ===== */
  // <nav class="pager" data-paginate="#grid" data-per-page="6"> splits the grid's cards into pages.
  // It works together with the filter buttons: filtering resets to page 1.
  document.querySelectorAll("[data-paginate]").forEach(function (pager) {
    var grid = document.querySelector(pager.getAttribute("data-paginate"));
    if (!grid) return;
    var perPage = parseInt(pager.getAttribute("data-per-page"), 10) || 6;
    var anchor = pager.getAttribute("data-anchor") || "";
    var page = 1;

    function cards() {
      return Array.prototype.filter.call(grid.children, function (c) { return !c.classList.contains("is-hidden") && !c.classList.contains("is-off"); });
    }

    function draw() {
      var list = cards();
      var pages = Math.max(1, Math.ceil(list.length / perPage));
      if (page > pages) page = pages;
      Array.prototype.forEach.call(grid.children, function (c) { c.classList.remove("is-paged"); });
      list.forEach(function (c, i) {
        if (Math.floor(i / perPage) + 1 !== page) c.classList.add("is-paged");
      });
      var html = "";
      for (var n = 1; n <= pages; n++) {
        html += n === page
          ? '<span aria-current="page">' + n + "</span>"
          : '<a href="' + anchor + '" data-page="' + n + '" aria-label="Page ' + n + '">' + n + "</a>";
      }
      if (page < pages) {
        html += '<a class="pager__next" href="' + anchor + '" data-page="' + (page + 1) + '">Next page<i class="ic ic-arrow-right-linear" aria-hidden="true"></i></a>';
      } else if (pages > 1) {
        html += '<a class="pager__next" href="' + anchor + '" data-page="' + (page - 1) + '"><i class="ic ic-arrow-left-linear" aria-hidden="true"></i>Previous page</a>';
      }
      pager.innerHTML = html;
      pager.hidden = pages < 2;
    }

    pager.addEventListener("click", function (e) {
      var link = e.target.closest("[data-page]");
      if (!link) return;
      e.preventDefault();
      page = parseInt(link.getAttribute("data-page"), 10);
      draw();
      var top = grid.getBoundingClientRect().top + window.scrollY - 140;
      window.scrollTo({ top: top, behavior: "smooth" });
    });

    // re-draw after a filter button is clicked
    var filterBar = document.querySelector('[data-filters="' + pager.getAttribute("data-paginate") + '"]');
    if (filterBar) {
      filterBar.addEventListener("filter:change", function () { page = 1; draw(); });
    }

    // re-draw after typing in the blog search
    var search = document.querySelector("#blogSearch");
    if (search && grid.querySelector(".bpost")) {
      search.addEventListener("input", function () { page = 1; draw(); });
    }

    draw();
  });
  /* ===== 24. Pagination End ===== */

  /* ===== 25. Blog Links (?tag= and ?q=) Start ===== */
  // blog.html?tag=Voice%20AI opens the matching topic tab, blog.html?q=agents fills the search box.
  // Tags without their own tab are searched as text.
  (function () {
    var bar = document.querySelector('[data-filters="#postGrid"]');
    var search = document.querySelector("#blogSearch");
    if (!bar || !window.URLSearchParams) return;
    var params = new URLSearchParams(window.location.search);
    var tag = (params.get("tag") || "").trim();
    var query = (params.get("q") || "").trim();
    if (tag) {
      var match = Array.prototype.filter.call(bar.querySelectorAll("[data-filter]"), function (btn) {
        return btn.textContent.trim().toLowerCase() === tag.toLowerCase();
      })[0];
      if (match) {
        match.dispatchEvent(new MouseEvent("click", { bubbles: true }));
      } else {
        query = tag;
      }
    }
    if (query && search) {
      search.value = query;
      search.dispatchEvent(new Event("input"));
    }
    if (tag || query) {
      var target = document.querySelector("#all-posts");
      if (target) {
        setTimeout(function () { target.scrollIntoView(); }, 50);
      }
    }
  })();
  /* ===== 25. Blog Links End ===== */
})();
