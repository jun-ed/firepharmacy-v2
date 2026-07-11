# Frontend Guide (`resources/`)

Blade + Livewire 4 + Tailwind CSS. Server-rendered, fully responsive (mobile-first).

## Layout
- `views/layouts/` — `app.blade.php` (customer shell), `admin.blade.php` (admin shell), `guest.blade.php` (auth).
- `views/components/` — reusable Blade components (buttons, cards, badges, trust-badges, form fields).
- `views/livewire/` — Livewire component views (catalog, cart, checkout, prescription upload, admin queues).
- `views/pages/` — static/content pages (home, about, policies).
- `css/app.css` — Tailwind entry + design tokens; `js/app.js` — minimal JS.

## Design system — "Clinical Trust"
- **Palette:** primary deep blue `#0B5FFF`-ish + teal accent; neutral grays; success green, warning amber, danger red. Defined as Tailwind theme tokens in `css/app.css` (`@theme`).
- Generous white space, clean sans-serif (Inter/system), rounded-lg cards, subtle borders over heavy shadows.
- Trust badges (Licensed Pharmacy / 100% Genuine / Secure Payments) visible in header/footer.
- **Rx vs OTC**: always visually distinguish — Rx items show a "Prescription required" badge.

## Conventions
- **Blade/JS asset files:** kebab-case (`trust-badge.blade.php`, `product-card.blade.php`).
- Mobile-first Tailwind breakpoints; test down to ~360px. Wide tables/scrollers use `overflow-x-auto`.
- Accessibility: label inputs, sufficient contrast, focus states.
- Keep logic out of views — Livewire components hold UI state; business rules stay in `app/Services`.
- Money displayed as `₹` with 2 decimals; use a shared formatting helper/component.
