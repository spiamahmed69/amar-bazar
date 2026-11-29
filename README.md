# আমার বাজার (Amar Bazar) — PHP + MySQL

Grocery store in plain PHP + MySQLi (no framework), modelled on the UI/UX of
https://barirbazar.borbila.net/ (browsed 2026-11-30) with আমার বাজারের own
branding, products and contact details. No emoji anywhere — all icons are
inline SVG.

## Design (one shared system — every page)
- `includes/header.php` + `includes/footer.php` + `includes/functions.php`
  (`page_head()`, `product_card()`, cart helpers) — used on EVERY page.
- One stylesheet `assets/css/style.css` (mobile-first, breakpoints 768px /
  1024px), loaded as `style.css?v=3` — bump the version when CSS changes.
- Colours: primary purple #673DE6, darker purple gradient #573F95, lavender
  #EDE7FC section strips/banners, black buttons, white cards, red #FF4D4D
  sale badges / 404, green #25D366 WhatsApp.
- Header: white top bar (logo, search with black border + purple button,
  location/account/cart + cart total) + full-width purple nav bar
  (Home, Shop / Contact Us, My account). Hamburger opens the side navigation
  bar: profile block, search pill, nav items with count badges, Top
  Categories, FREE-delivery promo card, Light/Dark toggle, collapsible to an
  icon rail on desktop.
- Homepage: ALL CATEGORY sidebar + purple-gradient hero (own Bengali
  headline), 4 trust cards, lavender "All Products" / "Sale Products" strips,
  black View All buttons, 5-col product grid, black MORE PRODUCTS buttons.
- Product card: white bordered card, square photo, Bengali name, bold purple
  price (range for variable products), wide purple Buy Now + square purple
  cart-icon button.
- Shop/category: purple banner, left filter card (search, categories with
  count pills, Size / Price Range / Average Rating / Stock Status, Apply
  Filter + Reset All), 4-col grid, numbered pagination.
- Mobile bottom nav: Phone / Shop / Home (raised black circle) / Cart /
  Account. Green WhatsApp floating button on every page.
- Grids: products 2 cols mobile -> 3 cols tablet -> 4/5 cols desktop;
  shop sidebar stacks above the grid on mobile; tables scroll horizontally.

## Logo & favicon (approved by the user)
- `assets/img/logo.webp` — purple basket + "আমার বাজার", wide 3:1. Used in
  the header (36px mobile / 46px desktop), footer col 1 and admin login,
  each with a purple text fallback if the image fails to load.
- `assets/img/favicon.png` (1600x1600), `apple-touch-icon.png` (180x180),
  `icon-512.png` (512x512) + `site.webmanifest`. Linked in the shared header
  and admin head, with `<meta name="theme-color" content="#673DE6">`.

## Catalogue (26 products, 10 categories)
- Spices and Aromatics 4, Vegetables 3, Organic Dates 1, Ghee and Oil 3,
  Date Molasses 3, Fish and Meat 1, Breakfast 4, Honey 2, Rice 3, Pickles 1.
- Products 1-20 are the previous catalogue, remapped to the new categories;
  21-26 are new (ভাজা রুই মাছ, কাঁচা আমের আচার, খেজুরের গুড় পাউডার,
  আতপ চাল, মসলা কম্বো প্যাক, মধু ও চিয়া কম্বো).
- Photos: `assets/img/p01-p20` (products), `c01-c10` (categories),
  `b01-b03` (blogs), `s01-s03` (hero slides), `promo01-promo05`.
  `p21-fish.jpg` (fried Rui fish, Wikimedia Commons, CC BY) and
  `p22-pickle.jpg` (pickled mangoes, Flickr via Openverse, CC BY 2.0) are
  stock photos, visually verified — replace with real product photos via the
  admin ImgBB upload when available.
- Prices in ৳, honest: no fake ratings anywhere ("0 reviews" where none).

## Pages
Home, Shop, Category, Product, Offers, New Arrivals, Cart, Checkout (guest +
logged-in, COD/bKash/Nagad/Card, delivery Dhaka ৳60 / outside ৳120, FREE over
৳1000, order IDs AMB-XXXXXX), Order Success, Track Order (order ID + email
OR phone), Contact (info cards, office hours, Dhaka map), About, Blogs +
single Blog, FAQ (numbered, "উত্তর:" answers), Shipping, Return & Exchange
(numbered 1-5), Terms (numbered 1-7), Privacy, Login (phone or email),
Register (Terms checkbox), My Account, 404. Admin: login, dashboard
(purple gradient stat cards), products, add/edit, orders, order view,
messages, report, settings (banking-dashboard style, icon rail + menu
sidebar, topbar search, dark mode, collapse).

## Demo mode
Without a MySQL server the site runs on seed data (demo mode) — pages never
go blank. Orders/users/products edited in admin are kept in the session.

## InfinityFree install (folder amar-bazar) — NOT deployed yet
1. Create a MySQL database, e.g. `if0_43475595_amar_bazar` (host sql312.infinityfree.com).
2. Import `database/amar_bazar.sql` in phpMyAdmin.
3. IMPORTANT: the SQL file seeds two demo users with real bcrypt hashes:
   admin@amarbazar.local / change-me (CHANGE after first login) and
   demo@amarbazar.local / demo123 — the demo customer can also log in with
   phone 01712345678 / demo123.
4. Upload the files to `htdocs/amar-bazar/` and edit `includes/db.php` with the
   live DB_HOST / DB_USER / DB_PASS / DB_NAME (never commit live values).
5. Admin: `/amar-bazar/admin/login.php` — admin@amarbazar.local / change-me
   (change after first login). Demo customer: demo@amarbazar.local / demo123,
   or phone 01712345678 / demo123.

## ImgBB
`includes/config.php` holds `IMGBB_API_KEY` (empty placeholder — no key in the
repo). When the owner provides the key, set it in the live config.php (or the
`IMGBB_API_KEY` env var); admin product form then uploads photos to ImgBB.
