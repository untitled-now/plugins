'use strict';

Object.defineProperty(exports, '__esModule', { value: true });

function setUntitled(value) {
  if (typeof document === 'undefined') return;
  var el = document.querySelector('meta[name="untitled"]');
  if (!el) {
    if (!document.head) return;
    el = document.createElement('meta');
    el.setAttribute('name', 'untitled');
    document.head.appendChild(el);
  }
  el.setAttribute('content', value);
}

function header(value) {
  return 'X-Untitled: ' + value;
}

function headerObject(value) {
  return { 'X-Untitled': value };
}

exports.setUntitled = setUntitled;
exports.header = header;
exports.headerObject = headerObject;
