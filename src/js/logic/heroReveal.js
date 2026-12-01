import gsap from "gsap";

// Staged left-to-right reveal of the hero title words, one after the other (2s in total).
export default function heroReveal(selectors, total = 2) {
  const words = selectors.map((selector) => document.querySelector(selector)).filter(Boolean);
  const tl = gsap.timeline({ paused: true });

  if (!words.length || window.matchMedia("(prefers-reduced-motion: reduce)").matches) return tl;

  // Words overlap: the next starts when the previous is 60% done, so the last one ends exactly at `total`
  const duration = total / (1 + 0.6 * (words.length - 1));

  gsap.set(words, { clipPath: "inset(0% 100% 0% 0%)", opacity: 0, x: -12 });

  words.forEach((word, index) => {
    tl.to(
      word,
      { clipPath: "inset(0% 0% 0% 0%)", opacity: 1, x: 0, duration, ease: "power2.out" },
      index * duration * 0.6,
    );
  });

  return tl;
}
