import accessTabs from "../logic/accessTabs";

// Visit page: photo cards (e.g. the access map) open larger in a native <dialog> lightbox

function visit() {
  const dialog = document.querySelector(".photo-lightbox");
  const triggers = document.querySelectorAll("[data-lightbox-src]");
  if (!dialog || !triggers.length) return;

  const img = dialog.querySelector(".photo-lightbox__img");
  const closeButton = dialog.querySelector(".photo-lightbox__close");
  let lastTrigger = null;

  triggers.forEach((trigger) => {
    trigger.addEventListener("click", () => {
      lastTrigger = trigger;
      img.src = trigger.dataset.lightboxSrc;
      img.alt = trigger.dataset.lightboxAlt || "";
      dialog.showModal();
      document.documentElement.style.overflow = "hidden";
    });
  });

  closeButton.addEventListener("click", () => dialog.close());

  // Click outside the image closes it
  dialog.addEventListener("click", (event) => {
    if (event.target !== img) dialog.close();
  });

  dialog.addEventListener("close", () => {
    document.documentElement.style.overflow = "";
    if (lastTrigger) lastTrigger.focus();
  });
}

document.addEventListener("DOMContentLoaded", () => {
  visit();
  accessTabs();
});
