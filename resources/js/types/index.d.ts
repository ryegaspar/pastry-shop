/*
 * Shared application types, imported as `import type { X } from '@/types'`.
 *
 * Wired into every file through tsconfig.json's `"types": ["vite/client", "./resources/js/types"]`,
 * which resolves this directory to this file, so it has to exist even while empty.
 *
 * Declare shapes as type aliases (`export type X = { ... }`), not interfaces.
 */
export {}
