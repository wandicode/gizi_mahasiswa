// >>> MULAI MASCOT.JS <<<
document.addEventListener("DOMContentLoaded", function () {
  const reactions = [
    {
      anim: "act-jump",
      state: "state-happy",
      pesan: "Semangat jaga asupan gizi hari ini!",
    },
    {
      anim: "act-shock",
      state: "state-shock",
      pesan: "Oopp, Makan sikit, nanti sakit..",
    },
    {
      anim: "act-wiggle",
      state: "state-happy",
      pesan: "Jangan lupa catat makanmu ya!",
    },
    {
      anim: "act-jump",
      state: "state-shock",
      pesan: "Hore! Kalori terpantau mantap!",
    },
  ];

  function initMascotBox(box) {
    const btn = box.querySelector(".gm-mascot-btn");
    const svg = box.querySelector(".gm-mascot-svg");
    const bubble = box.querySelector(".gm-mascot-bubble");

    if (!btn || !svg || !bubble) return;

    let lastIndex = -1;
    let hideTimer = null;

    function triggerReaction() {
      let idx = Math.floor(Math.random() * reactions.length);
      if (idx === lastIndex) {
        idx = (idx + 1) % reactions.length;
      }
      lastIndex = idx;

      const item = reactions[idx];

      svg.classList.remove(
        "act-jump",
        "act-shock",
        "act-wiggle",
        "state-happy",
        "state-shock",
      );
      void svg.offsetWidth;

      svg.classList.add(item.anim);
      if (item.state) {
        svg.classList.add(item.state);
      }

      bubble.textContent = item.pesan;
      box.classList.add("show-bubble");

      clearTimeout(hideTimer);
      hideTimer = setTimeout(function () {
        box.classList.remove("show-bubble");
        svg.classList.remove(
          "act-jump",
          "act-shock",
          "act-wiggle",
          "state-happy",
          "state-shock",
        );
      }, 1800);
    }

    btn.addEventListener("click", function (e) {
      e.stopPropagation();
      triggerReaction();
    });
  }

  document.querySelectorAll(".gm-mascot-box").forEach(initMascotBox);
});
// <<< AKHIR MASCOT.JS <<<
