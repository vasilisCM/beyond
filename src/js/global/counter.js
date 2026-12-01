// Counts numbers up from 1 to their value when they scroll into view (once).
// Markup: <div data-counter>300+</div> — the text before/after the digits ("+", "%") is kept.
export default function counter(selector = "[data-counter]", duration = 2000) {
  const items = document.querySelectorAll(selector);
  if (!items.length) return;

  const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  const parse = (el) => {
    const match = el.textContent.trim().match(/^(\D*)([\d.,]+)(.*)$/);
    if (!match) return null;
    return { prefix: match[1], target: parseInt(match[2].replace(/[.,]/g, ""), 10), suffix: match[3] };
  };

  const run = (el) => {
    const data = parse(el);
    if (!data || data.target < 1) return;
    const start = performance.now();
    const tick = (now) => {
      const progress = Math.min((now - start) / duration, 1);
      const eased = 1 - Math.pow(1 - progress, 3);
      const value = Math.max(1, Math.round(1 + (data.target - 1) * eased));
      el.textContent = data.prefix + value + data.suffix;
      if (progress < 1) requestAnimationFrame(tick);
    };
    requestAnimationFrame(tick);
  };

  if (reduceMotion || !("IntersectionObserver" in window)) return;

  // Show "1" before the section is reached, keeping the final text for the animation
  items.forEach((el) => {
    const data = parse(el);
    if (data) el.textContent = data.prefix + 1 + data.suffix;
    el.dataset.counterFinal = data ? data.prefix + data.target + data.suffix : el.textContent;
  });

  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        const el = entry.target;
        el.textContent = el.dataset.counterFinal;
        run(el);
        observer.unobserve(el);
      });
    },
    { threshold: 0.6 },
  );

  items.forEach((el) => observer.observe(el));
}
