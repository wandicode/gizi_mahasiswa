(function () {
  // Klik bulan: buka/tutup kalender tanggal
  document.querySelectorAll(".gm-bulan-btn").forEach(function (btn) {
    btn.addEventListener("click", function () {
      var panel = document.getElementById(btn.getAttribute("aria-controls"));
      var buka = btn.getAttribute("aria-expanded") === "true";
      btn.setAttribute("aria-expanded", buka ? "false" : "true");
      panel.hidden = buka;
    });
  });

  // Klik tanggal: tampilkan tabel catatan hari itu (satu tanggal per bulan)
  document.querySelectorAll(".gm-tgl-btn").forEach(function (btn) {
    btn.addEventListener("click", function () {
      var bulan = btn.closest(".gm-bulan-panel");
      var target = document.getElementById(btn.getAttribute("aria-controls"));
      var sudahBuka = btn.getAttribute("aria-expanded") === "true";

      bulan.querySelectorAll(".gm-tgl-btn").forEach(function (b) {
        b.setAttribute("aria-expanded", "false");
      });
      bulan.querySelectorAll(".gm-hari-panel").forEach(function (p) {
        p.hidden = true;
      });

      if (!sudahBuka) {
        btn.setAttribute("aria-expanded", "true");
        target.hidden = false;
      }
    });
  });
})();
