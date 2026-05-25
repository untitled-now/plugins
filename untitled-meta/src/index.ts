/**
 * Client-side: sets or creates <meta name="untitled" content="VALUE"> in the document head.
 * SSR-safe — no-op when document is not available.
 *
 * @example
 * setUntitled('now')
 * setUntitled('now, draft')
 * setUntitled('ephemeral, anonymous')
 */
export function setUntitled(value: string): void {
  if (typeof document === 'undefined') return;
  let el = document.querySelector<HTMLMetaElement>('meta[name="untitled"]');
  if (!el) {
    if (!document.head) return;
    el = document.createElement('meta');
    el.setAttribute('name', 'untitled');
    document.head.appendChild(el);
  }
  el.setAttribute('content', value);
}

/**
 * Server-side: returns the full X-Untitled header string.
 * Pass the result to your framework's header-setting API.
 *
 * @example
 * header('now')          // → 'X-Untitled: now'
 * header('now, draft')   // → 'X-Untitled: now, draft'
 * header('draft; version=0.3')  // → 'X-Untitled: draft; version=0.3'
 *
 * // Express
 * res.setHeader(...header('now').split(': '))
 *
 * // Fetch / Response
 * new Response(body, { headers: { [header('').split(':')[0]]: 'now' } })
 */
export function header(value: string): string {
  return `X-Untitled: ${value}`;
}

/**
 * Server-side: returns { 'X-Untitled': value } for direct spread into a headers object.
 *
 * @example
 * res.set(headerObject('now'))
 * new Response(body, { headers: headerObject('ephemeral, anonymous') })
 */
export function headerObject(value: string): { 'X-Untitled': string } {
  return { 'X-Untitled': value };
}
