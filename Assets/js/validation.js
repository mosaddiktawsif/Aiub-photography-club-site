(function () {
  "use strict";

  function showErrors(form, errors) {
    var box = form.querySelector(".js-errors");
    if (!box) return;
    if (!errors.length) {
      box.hidden = true;
      box.innerHTML = "";
      return;
    }
    var ul = document.createElement("ul");
    errors.forEach(function (m) {
      var li = document.createElement("li");
      li.textContent = m;
      ul.appendChild(li);
    });
    box.innerHTML = "";
    box.appendChild(ul);
    box.hidden = false;
    box.scrollIntoView({ behavior: "smooth", block: "center" });
  }
  function val(form, name) {
    var el = form.elements[name];
    return el ? el.value.trim() : "";
  }
  var emailRe = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  var okExt = /\.(jpe?g|png)$/i;

  function checkFile(f, maxBytes) {
    if (!okExt.test(f.name))
      return '"' + f.name + '" must be a JPG or PNG image.';
    if (f.size > maxBytes)
      return (
        '"' +
        f.name +
        '" is larger than ' +
        Math.round(maxBytes / 1048576) +
        " MB."
      );
    return "";
  }

  var rules = {
    register: function (f) {
      var e = [];
      if (val(f, "name").length < 2) e.push("Please enter your full name.");
      if (!emailRe.test(val(f, "email")))
        e.push("Please enter a valid email address.");
      if (f.elements.password.value.length < 8)
        e.push("Password must be at least 8 characters.");
      if (f.elements.password.value !== f.elements.password_confirm.value)
        e.push("Passwords do not match.");
      return e;
    },
    login: function (f) {
      var e = [];
      if (!emailRe.test(val(f, "email")))
        e.push("Please enter a valid email address.");
      if (!f.elements.password.value) e.push("Please enter your password.");
      return e;
    },
    photo: function (f) {
      var e = [],
        max = parseInt(f.getAttribute("data-max-bytes"), 10) || 5242880;
      if (!val(f, "exhibition_id")) e.push("Please select an exhibition.");
      if (val(f, "title").length < 3)
        e.push("Please give your photo a title (at least 3 characters).");
      if (!val(f, "category")) e.push("Please select a category.");
      var file = f.elements.photo.files[0];
      if (!file) e.push("Please choose a photo to upload.");
      else {
        var m = checkFile(file, max);
        if (m) e.push(m);
      }
      return e;
    },
    story: function (f) {
      var e = [],
        max = parseInt(f.getAttribute("data-max-bytes"), 10) || 5242880;
      var min = parseInt(f.getAttribute("data-min"), 10) || 3,
        top = parseInt(f.getAttribute("data-max"), 10) || 10;
      if (val(f, "title").length < 3)
        e.push("Please give your story a title (at least 3 characters).");
      var files = f.elements["photos[]"].files;
      if (files.length < min || files.length > top)
        e.push(
          "Choose between " +
            min +
            " and " +
            top +
            " images (you chose " +
            files.length +
            ").",
        );
      for (var i = 0; i < files.length; i++) {
        var m = checkFile(files[i], max);
        if (m) e.push(m);
      }
      return e;
    },
  };

  document.querySelectorAll("form[data-validate]").forEach(function (form) {
    var rule = rules[form.getAttribute("data-validate")];
    if (!rule) return;
    form.addEventListener("submit", function (ev) {
      var errors = rule(form);
      showErrors(form, errors);
      if (errors.length) ev.preventDefault();
    });

    // image previews + counter for upload forms
    var input = form.querySelector("input[type=file]");
    var preview = form.querySelector("[data-preview]");
    var counter = form.querySelector("[data-file-count]");
    if (input && preview) {
      input.addEventListener("change", function () {
        preview.innerHTML = "";
        var files = Array.prototype.slice.call(input.files);
        if (counter)
          counter.textContent = files.length
            ? files.length + " photo(s) selected."
            : "No photos selected.";
        files.slice(0, 10).forEach(function (f) {
          if (!okExt.test(f.name)) return;
          var img = document.createElement("img");
          img.alt = f.name;
          var url = URL.createObjectURL(f);
          img.onload = function () {
            URL.revokeObjectURL(url);
          };
          img.src = url;
          preview.appendChild(img);
        });
      });
    }
  });
})();
