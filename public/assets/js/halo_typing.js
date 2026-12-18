(function () {
  function mulaiKetikHalo() {
    var el = document.getElementById("gmHaloTyping");
    if (!el) return;

    var teksPenuh = (
      el.getAttribute("data-typing-text") ||
      el.textContent ||
      ""
    ).trim();
    if (!teksPenuh) return;

    if (el._gmKetikTimer) {
      clearTimeout(el._gmKetikTimer);
      el._gmKetikTimer = null;
    }

    var huruf = Array.from(teksPenuh);
    el.textContent = "";
    el.classList.remove("is-typing-done");
    el.setAttribute("data-gm-typed", "1");

    var i = 0;
    var jedaPerHuruf = 90;

    function ketikBerikutnya() {
      if (i < huruf.length) {
        el.textContent += huruf[i];
        i += 1;
        el._gmKetikTimer = setTimeout(ketikBerikutnya, jedaPerHuruf);
      } else {
        el.classList.add("is-typing-done");
      }
    }

    el._gmKetikTimer = setTimeout(ketikBerikutnya, 200);
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", mulaiKetikHalo);
  } else {
    mulaiKetikHalo();
  }
})();
