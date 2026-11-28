(function () {
  "use strict";
  var form = document.querySelector("[data-editor-form]");
  if (!form) return;
  var area = form.querySelector("[data-editor-area]");
  var source = form.querySelector("[data-editor-source]");
  var toolbar = form.querySelector("[data-editor-toolbar]");
  if (!area || !source || !toolbar) return;

  area.innerHTML = source.value;
  area.hidden = false;
  toolbar.hidden = false;
  source.hidden = true;
  source.removeAttribute("required");

  toolbar.addEventListener("click", function (e) {
    var b = e.target.closest("button[data-cmd]");
    if (!b) return;
    e.preventDefault();
    area.focus();
    var cmd = b.getAttribute("data-cmd"),
      arg = b.getAttribute("data-arg") || null;
    if (cmd === "createLink") {
      var u = window.prompt("Link address (https://…)");
      if (!u) return;
      arg = u;
    }
    if (cmd === "formatBlock" && arg) arg = "<" + arg + ">";
    document.execCommand(cmd, false, arg);
  });

  form.addEventListener("submit", function (e) {
    source.value = area.innerHTML;
    if (area.textContent.trim().length < 10) {
      e.preventDefault();
      alert("Please write a little more content before publishing.");
    }
  });
})();
