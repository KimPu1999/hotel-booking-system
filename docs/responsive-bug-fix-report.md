# Responsive bug fix report

## Root cause

The admin CSS contained `.sidebar:not(.open){width:0;padding:0;overflow:hidden}` outside a mobile media query. Because the desktop sidebar did not carry the `open` class by default, it was hidden on desktop and laptop widths. The hamburger button also rendered at all widths.

## Changes

- Replaced the visibility model with a 1024px breakpoint.
- Added 230px laptop and 260px large-desktop sidebar widths.
- Added fixed drawer transform behavior below 1024px.
- Added backdrop, close, Escape, resize, route-change, and scroll-lock handling.
- Added sticky header/content constraints and safer narrow-screen table behavior.
- Added profile dropdown foundation and responsive header controls.

## Verification

Typecheck, unit test, and production build pass. Browser viewport tests and screenshots remain pending because browser-control tooling was unavailable in this session.
