import gsap from "gsap";

// Hide the header when scrolling down, show it (with the sticky style) when scrolling up.
// Runs at most once per frame and only starts a tween when the direction changes:
// Lenis fires many scroll events per frame, and a tween + layout read on each of them
// made the smooth scroll stutter (mostly on pages with iframes: home video, visit map).
function stickyHeader(headerSelector, headerModifier) {
  const header = document.querySelector(headerSelector);
  if (!header) return;

  let lastScrollPosition = 0;
  let isHidden = false;
  let ticking = false;

  let startX = 0;
  let startY = 0;
  let isHorizontalSwipe = false;

  function setHidden(hidden) {
    if (hidden === isHidden) return;
    isHidden = hidden;
    gsap.to(header, { yPercent: hidden ? -100 : 0, overwrite: true });
  }

  function showHideHeader() {
    ticking = false;
    const distanceFromTop = Math.max(window.scrollY || document.documentElement.scrollTop, 0);

    if (distanceFromTop > lastScrollPosition) {
      setHidden(true);
    } else if (distanceFromTop < lastScrollPosition) {
      setHidden(false);
      header.classList.add(headerModifier);
    }

    if (distanceFromTop === 0) {
      setHidden(false);
      header.classList.remove(headerModifier);
    }

    lastScrollPosition = distanceFromTop;
  }

  // Check if hamburger menu is open
  let isHamburgerMenuOpen = false;
  document.addEventListener("hamburgerMenuIsOpen", () => {
    isHamburgerMenuOpen = true;
  });
  document.addEventListener("hamburgerMenuIsClosed", () => {
    isHamburgerMenuOpen = false;
  });

  // Detect touch events to check for horizontal swipes
  window.addEventListener(
    "touchstart",
    (event) => {
      const touch = event.touches[0];
      startX = touch.clientX;
      startY = touch.clientY;
      isHorizontalSwipe = false; // Reset the flag
    },
    { passive: true },
  );

  window.addEventListener(
    "touchmove",
    (event) => {
      const touch = event.touches[0];
      const deltaX = Math.abs(touch.clientX - startX);
      const deltaY = Math.abs(touch.clientY - startY);

      // If horizontal swipe is more significant than vertical, set the flag
      if (deltaX > deltaY) {
        isHorizontalSwipe = true;
      }
    },
    { passive: true },
  );

  window.addEventListener(
    "scroll",
    () => {
      // Disable if mobile menu is open or if it's a horizontal swipe
      if (isHamburgerMenuOpen || isHorizontalSwipe || ticking) return;
      ticking = true;
      requestAnimationFrame(showHideHeader);
    },
    { passive: true },
  );
}

export default stickyHeader;
