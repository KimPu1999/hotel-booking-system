# Sidebar navigation audit

## Current implementation

The existing admin navigation is router-aware through `NavLink`, closes the drawer after selection, and maintains the shared layout across route changes. It exposes the existing Phase 16 route inventory without creating duplicate paths.

## Fixed behavior

- Desktop sidebar no longer depends on the mobile `open` state.
- Laptop and desktop hamburger is hidden at 1024px and above.
- Tablet/mobile drawer has a backdrop and accessible close control.
- Escape and viewport resize close the drawer.
- Body scroll is locked only while the drawer is open and restored on cleanup.
- Active route styling remains delegated to React Router.

## Remaining limitation

The route list contains many admin foundation modules whose page component is still a placeholder because corresponding authorized admin CRUD API endpoints do not exist in the backend. Those routes are not marked fully functional.
