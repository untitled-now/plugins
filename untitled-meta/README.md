# untitled-meta

Zero-dependency package for setting the [Untitled Protocol](https://untitled.now) state in JavaScript and TypeScript projects.

Works client-side (React, Vue, Svelte, Astro, vanilla JS) and server-side (Node.js, Express, Next.js, Nuxt).

## Install

```bash
npm install untitled-meta
```

## Client-side usage

Sets or creates `<meta name="untitled" content="...">` in the document head. SSR-safe — no-op when `document` is not available.

```js
import { setUntitled } from 'untitled-meta'

setUntitled('now')
setUntitled('now, draft')
setUntitled('ephemeral, anonymous')
```

### React

```jsx
import { useEffect } from 'react'
import { setUntitled } from 'untitled-meta'

export default function DraftPost() {
  useEffect(() => { setUntitled('draft') }, [])
  return <article>...</article>
}
```

### Next.js (App Router)

In a server component, use the HTTP header helper instead:

```jsx
// app/draft/page.jsx
import { headers } from 'next/headers'
import { headerObject } from 'untitled-meta'

export async function generateMetadata() {
  return {
    other: { 'x-untitled': 'draft' }
  }
}
```

Or set the header in middleware:

```js
// middleware.js
import { NextResponse } from 'next/server'
import { headerObject } from 'untitled-meta'

export function middleware(request) {
  const response = NextResponse.next()
  const h = headerObject('now')
  response.headers.set('X-Untitled', h['X-Untitled'])
  return response
}
```

### Vue / Nuxt

```js
import { setUntitled } from 'untitled-meta'

onMounted(() => { setUntitled('collective') })
```

### Astro

```astro
---
import { setUntitled } from 'untitled-meta'
---
<script>
  import { setUntitled } from 'untitled-meta'
  setUntitled('now')
</script>
```

## Server-side usage

### `header(value)`

Returns the full `X-Untitled: value` string.

```js
import { header } from 'untitled-meta'

header('now')          // → 'X-Untitled: now'
header('now, draft')   // → 'X-Untitled: now, draft'
header('draft; version=0.3')  // → 'X-Untitled: draft; version=0.3'
```

### `headerObject(value)`

Returns `{ 'X-Untitled': value }` for direct spread into a headers object.

```js
import { headerObject } from 'untitled-meta'

// Express
app.use((req, res, next) => {
  res.set(headerObject('now'))
  next()
})

// Fetch API / Response
new Response(body, { headers: headerObject('ephemeral, anonymous') })
```

## API

| Export | Environment | Description |
|---|---|---|
| `setUntitled(value)` | Browser | Sets `<meta name="untitled">` in document head |
| `header(value)` | Server | Returns `'X-Untitled: value'` string |
| `headerObject(value)` | Server | Returns `{ 'X-Untitled': value }` object |

## Supported states

`now` · `draft` · `ephemeral` · `anonymous` · `collective` · `generative`

See [untitled.now/spec/](https://untitled.now/spec/) for the full vocabulary.

## License

MIT
