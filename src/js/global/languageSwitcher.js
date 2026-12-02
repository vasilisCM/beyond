// Opens/closes the WPML language dropdown(s): click the current language, click outside or press Escape to close.
export default function languageSwitcher(selector = "[data-lang-switcher]", openClass = "lang-switcher--open") {
  const switchers = document.querySelectorAll(selector);
  if (!switchers.length) return;

  const close = (switcher) => {
    switcher.classList.remove(openClass);
    switcher.querySelector("button")?.setAttribute("aria-expanded", "false");
  };

  switchers.forEach((switcher) => {
    const button = switcher.querySelector("button");
    if (!button || !switcher.querySelector("ul")) return;

    button.addEventListener("click", (event) => {
      event.stopPropagation();
      const isOpen = switcher.classList.toggle(openClass);
      button.setAttribute("aria-expanded", String(isOpen));
    });
  });

  document.addEventListener("click", (event) => {
    switchers.forEach((switcher) => {
      if (!switcher.contains(event.target)) close(switcher);
    });
  });

  document.addEventListener("keydown", (event) => {
    if (event.key === "Escape") switchers.forEach(close);
  });
}
