/* Kompyuter injiniringi sayti – klient tomoni (JavaScript)
   1) Mobil menyu  2) Yangiliklar: jonli qidiruv/filtr/sahifalash (AJAX)
   3) Aloqa formasi: validatsiya + AJAX  4) O'quv reja: semestr tablari, qidiruv, chop etish
   5) Resurslar: jonli qidiruv
   Barcha funksiyalar JavaScript o'chiq bo'lsa ham sayt ishlashi uchun "qo'shimcha" sifatida yozilgan. */
(function () {
  "use strict";

  /* ---------- 1) Mobil menyu ---------- */
  var nav = document.getElementById("nav");
  var btn = document.getElementById("bg");
  if (nav && btn) {
    btn.addEventListener("click", function () {
      var open = nav.classList.toggle("open");
      btn.classList.toggle("x", open);
      btn.setAttribute("aria-expanded", open);
    });
  }

  function debounce(fn, ms) {
    var t;
    return function () {
      var args = arguments, self = this;
      clearTimeout(t);
      t = setTimeout(function () { fn.apply(self, args); }, ms);
    };
  }

  /* ---------- 2) Yangiliklar (AJAX) ---------- */
  var newsForm = document.getElementById("news-filter");
  var newsGrid = document.getElementById("news-grid");
  if (newsForm && newsGrid && window.fetch) {
    var countEl = document.getElementById("news-count");
    var pagerEl = document.getElementById("news-pager");
    var reqId = 0;

    var el = function (tag, cls, text) {
      var n = document.createElement(tag);
      if (cls) n.className = cls;
      if (text !== undefined) n.textContent = text;
      return n;
    };

    var renderNews = function (data) {
      newsGrid.textContent = "";
      var old = document.getElementById("news-empty");
      if (old) old.remove();

      data.items.forEach(function (n, i) {
        var wrap = el("div", "fi");
        wrap.style.setProperty("--d", Math.min(i + 3, 8));
        var a = el("a", "card nc");
        a.href = n.url;
        var ni = el("div", "ni");
        if (n.image) {
          ni.style.backgroundImage = "url('" + encodeURI(n.image) + "')";
        } else {
          ni.style.setProperty("--pos", (30 + (n.id * 17) % 50) + "% " + (30 + (n.id * 29) % 40) + "%");
        }
        ni.appendChild(el("span", "", n.date));
        var nb = el("div", "nb");
        nb.appendChild(el("span", "cat", n.category));
        nb.appendChild(el("h3", "", n.title));
        nb.appendChild(el("p", "", n.summary));
        nb.appendChild(el("span", "more", "Batafsil o\u2018qish \u2192"));
        a.appendChild(ni);
        a.appendChild(nb);
        wrap.appendChild(a);
        newsGrid.appendChild(wrap);
      });

      if (!data.items.length) {
        var note = el("div", "note", "Hech narsa topilmadi. Boshqa so\u2018z bilan qidirib ko\u2018ring.");
        note.id = "news-empty";
        newsGrid.after(note);
      }
      if (countEl) countEl.textContent = data.total + " ta natija";

      pagerEl.textContent = "";
      if (data.pages > 1) {
        var pager = el("nav", "pager");
        pager.setAttribute("aria-label", "Sahifalash");
        for (var p = 1; p <= data.pages; p++) {
          if (p === data.page) {
            var cur = el("span", "cur", String(p));
            cur.setAttribute("aria-current", "page");
            pager.appendChild(cur);
          } else {
            var b = el("a", "", String(p));
            b.href = "#";
            b.dataset.page = p;
            pager.appendChild(b);
          }
        }
        pagerEl.appendChild(pager);
      }
    };

    var loadNews = function (page) {
      var params = new URLSearchParams(new FormData(newsForm));
      params.set("page", page || 1);
      var id = ++reqId;
      fetch("api/news.php?" + params.toString(), { headers: { Accept: "application/json" } })
        .then(function (r) { if (!r.ok) throw new Error(r.status); return r.json(); })
        .then(function (data) {
          if (id !== reqId) return; // eskirgan javob
          renderNews(data);
          var shown = new URLSearchParams(params);
          Array.from(shown.keys()).forEach(function (k) { if (!shown.get(k) || (k === "page" && shown.get(k) === "1")) shown.delete(k); });
          history.replaceState(null, "", shown.toString() ? "?" + shown.toString() : location.pathname);
        })
        .catch(function (err) {
          if (countEl) countEl.textContent = err instanceof TypeError
            ? "Tarmoq xatosi. Internetni tekshiring."
            : "Serverda xatolik. Keyinroq qayta urinib ko\u2018ring.";
        });
    };

    newsForm.addEventListener("submit", function (e) { e.preventDefault(); loadNews(1); });
    newsForm.q.addEventListener("input", debounce(function () { loadNews(1); }, 300));
    newsForm.cat.addEventListener("change", function () { loadNews(1); });
    pagerEl.addEventListener("click", function (e) {
      var a = e.target.closest("a[data-page]");
      if (!a) return;
      e.preventDefault();
      loadNews(parseInt(a.dataset.page, 10));
      newsForm.scrollIntoView({ behavior: "smooth", block: "start" });
    });
  }

  /* ---------- 3) Aloqa formasi ---------- */
  var cf = document.getElementById("contact-form");
  if (cf) {
    var status = document.getElementById("form-status");
    var counter = document.getElementById("msg-count");
    var rules = {
      full_name: function (v) { return v.length < 3 ? "Ism-familiya kamida 3 ta belgidan iborat bo\u2018lsin." : ""; },
      email: function (v) { return /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v) ? "" : "Elektron pochta noto\u2018g\u2018ri formatda."; },
      phone: function (v) { var digits = v.replace(/\D/g, "").length;
        var ok = /^\+?[0-9\s\-()]{7,20}$/.test(v) && /^[^()]*(\([0-9]+\)[^()]*)*$/.test(v) && digits >= 7 && digits <= 15;
        return v === "" || ok ? "" : "Telefon raqam noto\u2018g\u2018ri formatda (masalan: +998 90 123 45 67)."; },
      subject: function (v) { return v.length < 3 ? "Mavzu kamida 3 ta belgidan iborat bo\u2018lsin." : ""; },
      message: function (v) { return v.length < 10 ? "Xabar kamida 10 ta belgidan iborat bo\u2018lsin." : ""; }
    };

    var setError = function (name, msg) {
      var input = cf.elements[name];
      var span = document.getElementById("e-" + name);
      if (!input || !span) return;
      span.textContent = msg || "";
      input.classList.toggle("bad", !!msg);
      input.setAttribute("aria-invalid", msg ? "true" : "false");
      if (msg) input.setAttribute("aria-describedby", "e-" + name); else input.removeAttribute("aria-describedby");
    };
    var check = function (name) {
      var msg = rules[name](cf.elements[name].value.trim());
      setError(name, msg);
      return !msg;
    };
    var showStatus = function (type, text) {
      status.hidden = false;
      status.className = "alert " + type;
      status.textContent = text;
      status.setAttribute("role", type === "ok" ? "status" : "alert");
    };

    Object.keys(rules).forEach(function (name) {
      cf.elements[name].addEventListener("blur", function () { check(name); });
      cf.elements[name].addEventListener("input", function () { if (cf.elements[name].classList.contains("bad")) check(name); });
    });
    if (counter) {
      var upd = function () { counter.textContent = cf.elements.message.value.length; };
      cf.elements.message.addEventListener("input", upd);
      upd();
    }

    cf.addEventListener("submit", function (e) {
      var allOk = true, firstBad = null;
      Object.keys(rules).forEach(function (name) {
        if (!check(name)) { allOk = false; firstBad = firstBad || cf.elements[name]; }
      });
      if (!allOk) { e.preventDefault(); firstBad.focus(); return; }
      if (!window.fetch) return; // eski brauzer: oddiy POST

      e.preventDefault();
      var submit = cf.querySelector("button[type=submit]");
      submit.disabled = true;
      var label = submit.textContent;
      submit.textContent = "Yuborilmoqda\u2026";

      fetch("api/contact.php", { method: "POST", body: new FormData(cf), headers: { Accept: "application/json" } })
        .then(function (r) {
          // javob keldi, lekin JSON emas — bu server xatosi, tarmoq xatosi emas
          return r.json().catch(function () {
            return { ok: false, message: "Serverda xatolik yuz berdi. Keyinroq qayta urinib ko\u2018ring." };
          }).then(function (j) { return { status: r.status, body: j }; });
        })
        .then(function (res) {
          if (res.body.ok) {
            showStatus("ok", res.body.message);
            cf.reset();
            if (counter) counter.textContent = "0";
            Object.keys(rules).forEach(function (n) { setError(n, ""); });
          } else {
            Object.keys(res.body.errors || {}).forEach(function (n) { setError(n, res.body.errors[n]); });
            showStatus("err", res.body.message || "Xatolik yuz berdi.");
          }
          status.scrollIntoView({ behavior: "smooth", block: "center" });
        })
        .catch(function () { showStatus("err", "Tarmoq xatosi. Internetni tekshirib, qayta urinib ko\u2018ring."); })
        .then(function () { submit.disabled = false; submit.textContent = label; });
    });
  }

  /* ---------- 4) O'quv reja ---------- */
  var tabs = document.getElementById("sem-tabs");
  var semSections = document.querySelectorAll(".sem");
  if (tabs && semSections.length) {
    var search = document.getElementById("plan-search");
    var emptyMsg = document.getElementById("plan-empty");
    var current = "all";

    var applyPlan = function () {
      var q = (search ? search.value : "").trim().toLowerCase();
      var anyRow = false;
      semSections.forEach(function (sec) {
        var inTab = current === "all" || sec.dataset.sem === current;
        var rows = sec.querySelectorAll("tbody tr");
        var vis = 0;
        rows.forEach(function (tr) {
          var match = !q || tr.textContent.toLowerCase().indexOf(q) !== -1;
          tr.hidden = !match;
          if (match) vis++;
        });
        sec.hidden = !inTab || vis === 0;
        if (!sec.hidden) anyRow = true;
      });
      if (emptyMsg) emptyMsg.hidden = anyRow;
    };

    tabs.addEventListener("click", function (e) {
      var b = e.target.closest("button[data-sem]");
      if (!b) return;
      current = b.dataset.sem;
      tabs.querySelectorAll("button").forEach(function (x) {
        var on = x === b;
        x.classList.toggle("on", on);
        x.setAttribute("aria-selected", on);
      });
      applyPlan();
    });
    if (search) {
      search.addEventListener("input", debounce(applyPlan, 150));
      search.form.addEventListener("submit", function (e) { e.preventDefault(); applyPlan(); });
      if (search.value) applyPlan();
    }
    var printBtn = document.querySelector("[data-print]");
    if (printBtn) {
      printBtn.addEventListener("click", function () {
        // Chop etishda barcha semestrlar chiqishi uchun vaqtincha ochamiz
        semSections.forEach(function (s) { s.hidden = false; s.querySelectorAll("tr").forEach(function (r) { r.hidden = false; }); });
        window.print();
        applyPlan();
      });
    }
  }

  /* ---------- 5) Resurslar: jonli qidiruv ---------- */
  var resSearch = document.getElementById("res-search");
  if (resSearch) {
    var items = document.querySelectorAll(".res-item");
    var groups = document.querySelectorAll(".res-group");
    var filterRes = function () {
      var q = resSearch.value.trim().toLowerCase();
      items.forEach(function (it) { it.hidden = !!q && it.dataset.text.indexOf(q) === -1; });
      groups.forEach(function (g) { g.hidden = !g.querySelector(".res-item:not([hidden])"); });
    };
    resSearch.addEventListener("input", debounce(filterRes, 150));
    resSearch.form.addEventListener("submit", function (e) { e.preventDefault(); filterRes(); });
    if (resSearch.value) filterRes();
  }
})();
