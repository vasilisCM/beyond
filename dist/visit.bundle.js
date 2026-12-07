/*
 * ATTENTION: The "eval" devtool has been used (maybe by default in mode: "development").
 * This devtool is neither made for production nor for readable output files.
 * It uses "eval()" calls to create a separate source file in the browser devtools.
 * If you are trying to read the output file, select a different devtool (https://webpack.js.org/configuration/devtool/)
 * or disable the default devtool with "devtool: false".
 * If you are looking for production-ready output files, see mode: "production" (https://webpack.js.org/configuration/mode/).
 */
/******/ (() => { // webpackBootstrap
/******/ 	"use strict";
/******/ 	var __webpack_modules__ = ({

/***/ "./src/js/logic/accessTabs.js":
/*!************************************!*\
  !*** ./src/js/logic/accessTabs.js ***!
  \************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

eval("__webpack_require__.r(__webpack_exports__);\n/* harmony export */ __webpack_require__.d(__webpack_exports__, {\n/* harmony export */   \"default\": () => (/* binding */ accessTabs)\n/* harmony export */ });\n// Visit \"Access\": tabs on desktop (one always open), accordion on tablet/mobile (tap to open/close).\n// Markup: button.access-visit__tab + div.access-visit__content pairs inside [data-access].\n\nconst mobile = window.matchMedia(\"(max-width: 1024px)\");\n\nfunction accessTabs() {\n  document.querySelectorAll(\"[data-access]\").forEach((root) => {\n    const tabs = Array.from(root.querySelectorAll(\".access-visit__tab\"));\n\n    const setOpen = (tab, open) => {\n      const panel = document.getElementById(tab.getAttribute(\"aria-controls\"));\n      tab.classList.toggle(\"is-active\", open);\n      tab.setAttribute(\"aria-expanded\", open ? \"true\" : \"false\");\n      if (panel) panel.classList.toggle(\"is-active\", open);\n    };\n\n    tabs.forEach((tab) => {\n      tab.addEventListener(\"click\", () => {\n        const isOpen = tab.classList.contains(\"is-active\");\n        if (mobile.matches && isOpen) {\n          setOpen(tab, false);\n          return;\n        }\n        tabs.forEach((other) => setOpen(other, other === tab));\n      });\n\n      // Desktop: arrow keys move between tabs\n      tab.addEventListener(\"keydown\", (event) => {\n        if (mobile.matches || ![\"ArrowDown\", \"ArrowUp\"].includes(event.key)) return;\n        event.preventDefault();\n        const next = tabs[(tabs.indexOf(tab) + (event.key === \"ArrowDown\" ? 1 : -1) + tabs.length) % tabs.length];\n        next.focus();\n        next.click();\n      });\n    });\n\n    // Back to desktop with everything closed: open the first tab\n    mobile.addEventListener(\"change\", () => {\n      if (!mobile.matches && !tabs.some((tab) => tab.classList.contains(\"is-active\"))) {\n        setOpen(tabs[0], true);\n      }\n    });\n  });\n}\n\n\n//# sourceURL=webpack://boilerplate/./src/js/logic/accessTabs.js?");

/***/ }),

/***/ "./src/js/pages/visit.js":
/*!*******************************!*\
  !*** ./src/js/pages/visit.js ***!
  \*******************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

eval("__webpack_require__.r(__webpack_exports__);\n/* harmony import */ var _logic_accessTabs__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../logic/accessTabs */ \"./src/js/logic/accessTabs.js\");\n\n\n// Visit page: photo cards (e.g. the access map) open larger in a native <dialog> lightbox\n\nfunction visit() {\n  const dialog = document.querySelector(\".photo-lightbox\");\n  const triggers = document.querySelectorAll(\"[data-lightbox-src]\");\n  if (!dialog || !triggers.length) return;\n\n  const img = dialog.querySelector(\".photo-lightbox__img\");\n  const closeButton = dialog.querySelector(\".photo-lightbox__close\");\n  let lastTrigger = null;\n\n  triggers.forEach((trigger) => {\n    trigger.addEventListener(\"click\", () => {\n      lastTrigger = trigger;\n      img.src = trigger.dataset.lightboxSrc;\n      img.alt = trigger.dataset.lightboxAlt || \"\";\n      dialog.showModal();\n      document.documentElement.style.overflow = \"hidden\";\n    });\n  });\n\n  closeButton.addEventListener(\"click\", () => dialog.close());\n\n  // Click outside the image closes it\n  dialog.addEventListener(\"click\", (event) => {\n    if (event.target !== img) dialog.close();\n  });\n\n  dialog.addEventListener(\"close\", () => {\n    document.documentElement.style.overflow = \"\";\n    if (lastTrigger) lastTrigger.focus();\n  });\n}\n\ndocument.addEventListener(\"DOMContentLoaded\", () => {\n  visit();\n  (0,_logic_accessTabs__WEBPACK_IMPORTED_MODULE_0__[\"default\"])();\n});\n\n\n//# sourceURL=webpack://boilerplate/./src/js/pages/visit.js?");

/***/ })

/******/ 	});
/************************************************************************/
/******/ 	// The module cache
/******/ 	var __webpack_module_cache__ = {};
/******/ 	
/******/ 	// The require function
/******/ 	function __webpack_require__(moduleId) {
/******/ 		// Check if module is in cache
/******/ 		var cachedModule = __webpack_module_cache__[moduleId];
/******/ 		if (cachedModule !== undefined) {
/******/ 			return cachedModule.exports;
/******/ 		}
/******/ 		// Create a new module (and put it into the cache)
/******/ 		var module = __webpack_module_cache__[moduleId] = {
/******/ 			// no module.id needed
/******/ 			// no module.loaded needed
/******/ 			exports: {}
/******/ 		};
/******/ 	
/******/ 		// Execute the module function
/******/ 		__webpack_modules__[moduleId](module, module.exports, __webpack_require__);
/******/ 	
/******/ 		// Return the exports of the module
/******/ 		return module.exports;
/******/ 	}
/******/ 	
/************************************************************************/
/******/ 	/* webpack/runtime/define property getters */
/******/ 	(() => {
/******/ 		// define getter functions for harmony exports
/******/ 		__webpack_require__.d = (exports, definition) => {
/******/ 			for(var key in definition) {
/******/ 				if(__webpack_require__.o(definition, key) && !__webpack_require__.o(exports, key)) {
/******/ 					Object.defineProperty(exports, key, { enumerable: true, get: definition[key] });
/******/ 				}
/******/ 			}
/******/ 		};
/******/ 	})();
/******/ 	
/******/ 	/* webpack/runtime/hasOwnProperty shorthand */
/******/ 	(() => {
/******/ 		__webpack_require__.o = (obj, prop) => (Object.prototype.hasOwnProperty.call(obj, prop))
/******/ 	})();
/******/ 	
/******/ 	/* webpack/runtime/make namespace object */
/******/ 	(() => {
/******/ 		// define __esModule on exports
/******/ 		__webpack_require__.r = (exports) => {
/******/ 			if(typeof Symbol !== 'undefined' && Symbol.toStringTag) {
/******/ 				Object.defineProperty(exports, Symbol.toStringTag, { value: 'Module' });
/******/ 			}
/******/ 			Object.defineProperty(exports, '__esModule', { value: true });
/******/ 		};
/******/ 	})();
/******/ 	
/************************************************************************/
/******/ 	
/******/ 	// startup
/******/ 	// Load entry module and return exports
/******/ 	// This entry module can't be inlined because the eval devtool is used.
/******/ 	var __webpack_exports__ = __webpack_require__("./src/js/pages/visit.js");
/******/ 	
/******/ })()
;