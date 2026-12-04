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

/***/ "./src/js/pages/contact.js":
/*!*********************************!*\
  !*** ./src/js/pages/contact.js ***!
  \*********************************/
/***/ (() => {

eval("// Contact page: small touches on the Ninja Forms form\n// - Country select gets an empty \"Select country\" option (Ninja Forms has no placeholder for it)\n// - Selects showing their empty option get .is-placeholder (greyed like the Figma placeholder)\n\nconst countryPlaceholder = {\n  el: \"Επιλέξτε χώρα\",\n  en: \"Select country\",\n};\n\nfunction markPlaceholder(select) {\n  select.classList.toggle(\"is-placeholder\", select.value === \"\");\n}\n\nfunction enhanceForm(root) {\n  const lang = (document.documentElement.lang || \"en\").slice(0, 2);\n\n  root.querySelectorAll(\".nf-country select\").forEach((select) => {\n    const empty = select.querySelector('option[value=\"\"]');\n    if (empty) {\n      empty.textContent = countryPlaceholder[lang] || countryPlaceholder.en;\n    } else {\n      const option = document.createElement(\"option\");\n      option.value = \"\";\n      option.textContent = countryPlaceholder[lang] || countryPlaceholder.en;\n      select.prepend(option);\n      select.value = \"\";\n      // keep Ninja Forms' own model in sync with the empty value\n      select.dispatchEvent(new Event(\"change\", { bubbles: true }));\n    }\n  });\n\n  root.querySelectorAll(\"select.nf-element\").forEach((select) => {\n    markPlaceholder(select);\n    select.addEventListener(\"change\", () => markPlaceholder(select));\n  });\n}\n\nfunction contact() {\n  const form = document.querySelector(\".contact-contact__form\");\n  if (!form) return;\n\n  // Ninja Forms renders with JS after load: wait for its fields to appear\n  if (form.querySelector(\"select.nf-element\")) {\n    enhanceForm(form);\n    return;\n  }\n  const observer = new MutationObserver(() => {\n    if (form.querySelector(\"select.nf-element\")) {\n      observer.disconnect();\n      enhanceForm(form);\n    }\n  });\n  observer.observe(form, { childList: true, subtree: true });\n}\n\ndocument.addEventListener(\"DOMContentLoaded\", contact);\n\n\n//# sourceURL=webpack://boilerplate/./src/js/pages/contact.js?");

/***/ })

/******/ 	});
/************************************************************************/
/******/ 	
/******/ 	// startup
/******/ 	// Load entry module and return exports
/******/ 	// This entry module can't be inlined because the eval devtool is used.
/******/ 	var __webpack_exports__ = {};
/******/ 	__webpack_modules__["./src/js/pages/contact.js"]();
/******/ 	
/******/ })()
;