// Odtwarzacz przykładowej rozmowy w górnej sekcji strony głównej
// (template-parts/front-page/call-demo.php).
function initCallDemo() {
  const root = document.querySelector("[data-call-demo]");
  if (!root) return;
  if (root.dataset.inited === "true") return;
  root.dataset.inited = "true";

  const audio = root.querySelector("[data-call-audio]");
  const playBtn = root.querySelector("[data-call-play]");
  const seek = root.querySelector("[data-call-seek]");
  const currentEl = root.querySelector("[data-call-current]");
  const totalEl = root.querySelector("[data-call-total]");
  const tabs = [...root.querySelectorAll(".call-demo-tab")];
  if (!audio || !playBtn || !seek) return;

  const format = (seconds) => {
    const s = Math.max(0, Math.floor(seconds || 0));
    return Math.floor(s / 60) + ":" + String(s % 60).padStart(2, "0");
  };

  // Wypełniona część paska: zmienna CSS, bo suwak nie ma własnego „postępu” w WebKit.
  const paint = () => {
    const max = Number(seek.max) || 1;
    seek.style.setProperty("--progress", (Number(seek.value) / max) * 100 + "%");
    currentEl.textContent = format(seek.value);
  };

  const setPlaying = (playing) => {
    root.classList.toggle("is-playing", playing);
    playBtn.setAttribute(
      "aria-label",
      playing ? "Zatrzymaj rozmowę" : "Odtwórz rozmowę",
    );
  };

  playBtn.addEventListener("click", () => {
    if (audio.paused) {
      audio.play().catch(() => setPlaying(false));
    } else {
      audio.pause();
    }
  });

  audio.addEventListener("play", () => setPlaying(true));
  audio.addEventListener("pause", () => setPlaying(false));
  audio.addEventListener("ended", () => {
    setPlaying(false);
    seek.value = 0;
    paint();
  });
  audio.addEventListener("loadedmetadata", () => {
    if (!Number.isFinite(audio.duration)) return;
    seek.max = Math.floor(audio.duration);
    totalEl.textContent = format(audio.duration);
    paint();
  });
  audio.addEventListener("timeupdate", () => {
    if (seek.matches(":active")) return;
    seek.value = Math.floor(audio.currentTime);
    paint();
  });

  seek.addEventListener("input", paint);
  seek.addEventListener("change", () => {
    audio.currentTime = Number(seek.value);
  });

  tabs.forEach((tab) => {
    tab.addEventListener("click", () => {
      if (tab.classList.contains("is-active")) return;

      tabs.forEach((other) => {
        const active = other === tab;
        other.classList.toggle("is-active", active);
        other.setAttribute("aria-pressed", active ? "true" : "false");
      });

      const wasPlaying = !audio.paused;
      audio.pause();
      audio.src = tab.dataset.src;
      seek.max = tab.dataset.duration;
      seek.value = 0;
      totalEl.textContent = format(tab.dataset.duration);
      paint();
      if (wasPlaying) audio.play().catch(() => setPlaying(false));
    });
  });

  paint();
}

window.initCallDemo = initCallDemo;
document.addEventListener("DOMContentLoaded", initCallDemo);
