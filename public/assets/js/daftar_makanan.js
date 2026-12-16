(function () {
  var panels = document.querySelectorAll(".gm-food-panel");
  var buttons = document.querySelectorAll(".gm-food-btn");

  function tutupSemua() {
    panels.forEach(function (p) {
      p.hidden = true;
    });
    buttons.forEach(function (b) {
      b.setAttribute("aria-expanded", "false");
    });
  }

  buttons.forEach(function (btn) {
    btn.addEventListener("click", function () {
      var panel = document.getElementById(btn.getAttribute("aria-controls"));
      var sudahBuka = !panel.hidden;
      tutupSemua();
      if (!sudahBuka) {
        panel.hidden = false;
        btn.setAttribute("aria-expanded", "true");
      }
    });
  });

  document.addEventListener("click", function (e) {
    if (!e.target.closest(".gm-food")) {
      tutupSemua();
    }
  });
  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape") {
      tutupSemua();
    }
  });

  document.querySelectorAll(".gm-food-panel input").forEach(function (inp) {
    inp.addEventListener("keydown", function (e) {
      if (e.key === "Enter") {
        e.preventDefault();
        var tombol = inp
          .closest(".gm-food-panel")
          .querySelector(".gm-btn-tambah");
        if (tombol) {
          tombol.click();
        }
      }
    });
  });

  document.querySelectorAll(".gm-grup").forEach(function (grup) {
    var input = grup.querySelector(".gm-grup-cari input");
    var tombol = grup.querySelector(".gm-grup-cari-btn");
    var kosong = grup.querySelector(".gm-food-grid + .gm-grup-kosong");
    if (!input) {
      return;
    }

    function saring() {
      var q = input.value.trim().toLowerCase();
      var ada = 0;
      grup.querySelectorAll(".gm-food").forEach(function (f) {
        var cocok = q === "" || f.getAttribute("data-nama").indexOf(q) !== -1;
        f.hidden = !cocok;
        if (cocok) {
          ada++;
        }
      });
      if (kosong) {
        kosong.hidden = ada > 0;
      }
    }

    input.addEventListener("input", saring);
    input.addEventListener("keydown", function (e) {
      if (e.key === "Enter") {
        e.preventDefault();
        saring();
      }
    });
    if (tombol) {
      tombol.addEventListener("click", saring);
    }
  });
})();
