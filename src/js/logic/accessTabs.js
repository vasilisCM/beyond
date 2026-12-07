// Visit "Access": tabs on desktop (one always open), accordion on tablet/mobile (tap to open/close).
// Markup: button.access-visit__tab + div.access-visit__content pairs inside [data-access].

const mobile = window.matchMedia("(max-width: 1024px)");

export default function accessTabs() {
  document.querySelectorAll("[data-access]").forEach((root) => {
    const tabs = Array.from(root.querySelectorAll(".access-visit__tab"));

    const setOpen = (tab, open) => {
      const panel = document.getElementById(tab.getAttribute("aria-controls"));
      tab.classList.toggle("is-active", open);
      tab.setAttribute("aria-expanded", open ? "true" : "false");
      if (panel) panel.classList.toggle("is-active", open);
    };

    tabs.forEach((tab) => {
      tab.addEventListener("click", () => {
        const isOpen = tab.classList.contains("is-active");
        if (mobile.matches && isOpen) {
          setOpen(tab, false);
          return;
        }
        tabs.forEach((other) => setOpen(other, other === tab));
      });

      // Desktop: arrow keys move between tabs
      tab.addEventListener("keydown", (event) => {
        if (mobile.matches || !["ArrowDown", "ArrowUp"].includes(event.key)) return;
        event.preventDefault();
        const next = tabs[(tabs.indexOf(tab) + (event.key === "ArrowDown" ? 1 : -1) + tabs.length) % tabs.length];
        next.focus();
        next.click();
      });
    });

    // Back to desktop with everything closed: open the first tab
    mobile.addEventListener("change", () => {
      if (!mobile.matches && !tabs.some((tab) => tab.classList.contains("is-active"))) {
        setOpen(tabs[0], true);
      }
    });
  });
}
