// Countdown to the event date (Global options → event_date, e.g. "2027-04-01T10:00").
// Any element with [data-countdown="<date>"] updates its [data-countdown-unit="days|hours|minutes|seconds"] children.
function countdown(selector = "[data-countdown]") {
  const blocks = document.querySelectorAll(selector);
  if (!blocks.length) return;

  const pad = (value, length) => String(value).padStart(length, "0");

  const update = () => {
    blocks.forEach((block) => {
      const target = new Date(block.dataset.countdown).getTime();
      if (Number.isNaN(target)) return;

      const diff = Math.max(0, target - Date.now());
      const values = {
        days: Math.floor(diff / 86400000),
        hours: Math.floor((diff / 3600000) % 24),
        minutes: Math.floor((diff / 60000) % 60),
        seconds: Math.floor((diff / 1000) % 60),
      };

      block.querySelectorAll("[data-countdown-unit]").forEach((unit) => {
        const name = unit.dataset.countdownUnit;
        unit.textContent = pad(values[name], name === "days" ? 3 : 2);
      });
    });
  };

  update();
  setInterval(update, 1000);
}

export default countdown;
