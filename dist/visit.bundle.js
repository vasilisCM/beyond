/*
 * ATTENTION: The "eval" devtool has been used (maybe by default in mode: "development").
 * This devtool is neither made for production nor for readable output files.
 * It uses "eval()" calls to create a separate source file in the browser devtools.
 * If you are trying to read the output file, select a different devtool (https://webpack.js.org/configuration/devtool/)
 * or disable the default devtool with "devtool: false".
 * If you are looking for production-ready output files, see mode: "production" (https://webpack.js.org/configuration/mode/).
 */
/******/ (() => { // webpackBootstrap
/******/ 	var __webpack_modules__ = ({

/***/ "./src/js/pages/visit.js":
/*!*******************************!*\
  !*** ./src/js/pages/visit.js ***!
  \*******************************/
/***/ (() => {

eval("// Visit page: photo cards (e.g. the access map) open larger in a native <dialog> lightbox\n\nfunction visit() {\n  const dialog = document.querySelector(\".photo-lightbox\");\n  const triggers = document.querySelectorAll(\"[data-lightbox-src]\");\n  if (!dialog || !triggers.length) return;\n\n  const img = dialog.querySelector(\".photo-lightbox__img\");\n  const closeButton = dialog.querySelector(\".photo-lightbox__close\");\n  let lastTrigger = null;\n\n  triggers.forEach((trigger) => {\n    trigger.addEventListener(\"click\", () => {\n      lastTrigger = trigger;\n      img.src = trigger.dataset.lightboxSrc;\n      img.alt = trigger.dataset.lightboxAlt || \"\";\n      dialog.showModal();\n      document.documentElement.style.overflow = \"hidden\";\n    });\n  });\n\n  closeButton.addEventListener(\"click\", () => dialog.close());\n\n  // Click outside the image closes it\n  dialog.addEventListener(\"click\", (event) => {\n    if (event.target !== img) dialog.close();\n  });\n\n  dialog.addEventListener(\"close\", () => {\n    document.documentElement.style.overflow = \"\";\n    if (lastTrigger) lastTrigger.focus();\n  });\n}\n\ndocument.addEventListener(\"DOMContentLoaded\", visit);\n\n\n//# sourceURL=webpack://boilerplate/./src/js/pages/visit.js?");

/***/ })

/******/ 	});
/************************************************************************/
/******/ 	
/******/ 	// startup
/******/ 	// Load entry module and return exports
/******/ 	// This entry module can't be inlined because the eval devtool is used.
/******/ 	var __webpack_exports__ = {};
/******/ 	__webpack_modules__["./src/js/pages/visit.js"]();
/******/ 	
/******/ })()
;