// Zdarzenia Meta: przez dataLayer do GTM (tag „meta_pixel” czyta meta_event i meta_params).
// Nasłuch na document, więc działa też po przejściach Barby i podpinamy go tylko raz.
(function () {
  if (window.__doganswerTracking) return;
  window.__doganswerTracking = true;

  const track = (name, params) => {
    window.dataLayer = window.dataLayer || [];
    window.dataLayer.push({
      event: "meta_pixel",
      meta_event: name,
      meta_params: params || {},
    });
  };

  document.addEventListener(
    "click",
    (e) => {
      const link = e.target.closest ? e.target.closest("a[href]") : null;
      if (!link) return;
      const href = link.getAttribute("href") || "";
      if (href.indexOf("app.doganswer.com/signup") !== -1) {
        track("Lead", { content_name: "signup_click" });
      } else if (href.indexOf("tel:") === 0) {
        track("Contact", { content_name: "demo_phone" });
      }
    },
    true,
  );

  // „play” nie bąbelkuje, stąd faza przechwytywania. Jedno zdarzenie na nagranie.
  const played = new WeakSet();
  document.addEventListener(
    "play",
    (e) => {
      const audio = e.target;
      if (!audio.matches || !audio.matches("[data-call-audio]")) return;
      if (played.has(audio)) return;
      played.add(audio);
      track("ListenDemoCall");
    },
    true,
  );
})();
