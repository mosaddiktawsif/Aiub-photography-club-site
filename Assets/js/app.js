(function () {
  "use strict";

  var toggle = document.querySelector("[data-nav-toggle]");
  var nav = document.querySelector("[data-nav]");
  if (toggle && nav) {
    toggle.addEventListener("click", function () {
      var open = nav.classList.toggle("open");
      toggle.setAttribute("aria-expanded", open ? "true" : "false");
    });
  }

  document.addEventListener("submit", function (e) {
    var msg = e.target.getAttribute && e.target.getAttribute("data-confirm");
    if (msg && !window.confirm(msg)) e.preventDefault();
  });

  document.addEventListener("click", function (e) {
    var a = e.target.closest ? e.target.closest("[data-lightbox]") : null;
    if (!a) return;
    e.preventDefault();
    var box = document.createElement("div");
    box.className = "lightbox";
    box.setAttribute("role", "dialog");
    var img = document.createElement("img");
    img.src = a.getAttribute("href");
    img.alt = a.getAttribute("data-lightbox") || "";
    var cap = document.createElement("p");
    cap.textContent = a.getAttribute("data-lightbox") || "";
    box.appendChild(img);
    box.appendChild(cap);
    function close() {
      box.remove();
      document.removeEventListener("keydown", onKey);
    }
    function onKey(ev) {
      if (ev.key === "Escape") close();
    }
    box.addEventListener("click", close);
    document.addEventListener("keydown", onKey);
    document.body.appendChild(box);
  });
})();
