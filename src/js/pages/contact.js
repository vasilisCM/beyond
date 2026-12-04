// Contact page: small touches on the Ninja Forms form
// - Country select gets an empty "Select country" option (Ninja Forms has no placeholder for it)
// - Selects showing their empty option get .is-placeholder (greyed like the Figma placeholder)

const countryPlaceholder = {
  el: "Επιλέξτε χώρα",
  en: "Select country",
};

function markPlaceholder(select) {
  select.classList.toggle("is-placeholder", select.value === "");
}

function enhanceForm(root) {
  const lang = (document.documentElement.lang || "en").slice(0, 2);

  root.querySelectorAll(".nf-country select").forEach((select) => {
    const empty = select.querySelector('option[value=""]');
    if (empty) {
      empty.textContent = countryPlaceholder[lang] || countryPlaceholder.en;
    } else {
      const option = document.createElement("option");
      option.value = "";
      option.textContent = countryPlaceholder[lang] || countryPlaceholder.en;
      select.prepend(option);
      select.value = "";
      // keep Ninja Forms' own model in sync with the empty value
      select.dispatchEvent(new Event("change", { bubbles: true }));
    }
  });

  root.querySelectorAll("select.nf-element").forEach((select) => {
    markPlaceholder(select);
    select.addEventListener("change", () => markPlaceholder(select));
  });
}

function contact() {
  const form = document.querySelector(".contact-contact__form");
  if (!form) return;

  // Ninja Forms renders with JS after load: wait for its fields to appear
  if (form.querySelector("select.nf-element")) {
    enhanceForm(form);
    return;
  }
  const observer = new MutationObserver(() => {
    if (form.querySelector("select.nf-element")) {
      observer.disconnect();
      enhanceForm(form);
    }
  });
  observer.observe(form, { childList: true, subtree: true });
}

document.addEventListener("DOMContentLoaded", contact);
