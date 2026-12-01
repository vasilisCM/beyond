import Carousel from "../logic/carousel.js";
import Tabs from "../logic/tabs.js";
import Accordion from "../logic/accordion.js";
import GalleryLightbox from "../logic/galleryLightbox.js";
import heroReveal from "../logic/heroReveal.js";

function home() {
  console.log("Home");

  const carousel = new Carousel(".carousel");
  const tabs = new Tabs(".tabs");
  const accordion = new Accordion(".accordion");
  const galleryLightbox = new GalleryLightbox(".gallery");

  carousel.init();
  tabs.init();
  accordion.init();
  galleryLightbox.init();
}

document.addEventListener("DOMContentLoaded", () => {
  // Hide the hero words while the loader still covers the page, play them once it is gone
  const reveal = heroReveal([".hero-home__intelligence", ".hero-home__into", ".hero-home__business"]);

  document.addEventListener("loaderDone", () => {
    reveal.play();
    home();
  });
});
