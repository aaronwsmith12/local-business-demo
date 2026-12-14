# Fernhollow Garden Care: a small business site, before and after

This is a demo, not client work. Fernhollow is a made-up garden care business in a made-up town.

It is two working WordPress sites. The first is a dated site like the ones many small businesses still have. The second is the same business rebuilt with Elementor, a small WooCommerce shop, and basic SEO.

| Before | After |
|---|---|
| ![Old home page](docs/screenshots/before-home-desktop.jpg) | ![New home page](docs/screenshots/after-home-desktop.jpg) |
| ![Old shop](docs/screenshots/before-shop-desktop.jpg) | ![New shop](docs/screenshots/after-shop-desktop.jpg) |

More screenshots, including phones, are in [docs/screenshots](docs/screenshots).

## Try it in your browser

- [Open the rebuilt site](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/aaronwsmith12/local-business-demo/main/demo/after.json)
- [Open the old site](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/aaronwsmith12/local-business-demo/main/demo/before.json)

Nothing to install. Each one builds a private copy of the site in your browser, which takes about a minute, so a computer works better than a phone. You are logged in as an admin, so you can also open a page in Elementor. Nothing you change is sent to anyone.

The browser version leaves out the page cache, and it runs slower than a real host. Use the speed results below, not how fast it feels.

## Run it on your computer

You need Node 20 or newer. Run `npm install` once, then:

```bash
npm start
```

The first start takes a minute or two while WordPress and the plugins download. Wait for two "Ready!" lines.

- Rebuilt site: http://127.0.0.1:9410
- Old site: http://127.0.0.1:9411
- Admin: add `/wp-admin` to either address. The login is the WordPress Playground default, `admin` and `password`. It only runs on your own computer.

Everything resets when you stop it.

## What changed and why

**Prices and services.** The old site said "ring for a price". Each service now has its own page with a starting price, how long it takes and what is included.

**Navigation.** Eight menu items became five. The empty "Useful Links" page is gone, and "click here" links now say where they go.

**Phones.** The old layout was fixed at 960 pixels, so phones showed a tiny copy of the desktop page. The new one fits any screen.

**Contact.** The old site only gave a phone number and an email address. There is now a quote form that checks what was typed, blocks simple spam and saves each request in wp-admin.

**Shop.** Same seven products at the same prices. They now have clear names, categories, care or size details, stock levels, delivery costs next to the buy button, and free collection at checkout.

**SEO.** Every old page had the same title and no description. Each page now has its own title and description, one main heading, image descriptions, a sitemap, and schema for the business, services and products.

## Speed

Measured with Lighthouse on December 13, 2026. These are the middle results of five runs per page, before and after.

| Page | Phone score | Desktop score | Page size on phone |
|---|---|---|---|
| Home | 71 → 80 | 80 → 98 | 6.61 MB → 1.48 MB |
| Services | 93 → 93 | 100 → 100 | 0.91 MB → 0.63 MB |
| Shop | 71 → 95 | 83 → 100 | 4.48 MB → 0.44 MB |
| Product | 71 → 93 | 89 → 100 | 3.69 MB → 0.47 MB |

All the numbers are in [docs/speed.md](docs/speed.md). Run `npm run measure` with both sites running to repeat the test.

What made the difference:

- Photos are resized and saved as WebP.
- Each page loads only the styles and scripts it uses.
- A page cache sends a saved copy of each page. Anyone with something in their cart gets a fresh page.
- The five-photo slider on the home page is gone.

Things to know about these numbers:

- I built the old site too. It copies habits I consider typical of sites from around 2011, such as full-size photos shrunk in the browser. It is not a real business's old site.
- Both sites ran on one computer in WordPress Playground, with the same WordPress, PHP and WooCommerce versions. A real host will give different numbers.
- The old services page was already fast because it was mostly text. The new one has photos, and on a phone its main content shows slightly later (2.6 s before, 3.2 s after).

## How it is built

| Folder | What is in it |
|---|---|
| `before/` | The dated theme and its setup |
| `after/theme/` | Child theme of Hello Elementor: header, footer, service pages, shop styling |
| `after/plugin/` | Service pages, the ACF field group, quote form, schema, speed settings |
| `after/setup.php` | Creates the pages, services, products and SEO settings |
| `shared/` | Products and photos used by both sites |
| `demo/` | The browser versions linked above |

- Home, About and Contact are built with free Elementor widgets and can be edited in Elementor.
- Service pages use one ACF field group (headline, photo, starting price, unit, time, what is included), shown with `the_field()` in `after/theme/single-service.php`.
- The quote form is custom because Elementor's form widget needs the paid version.

Uses WordPress 7.1.5, Elementor 4.4.3, Advanced Custom Fields 6.8.13, WooCommerce 11.3.2, Yoast SEO 29.0 and Cache Enabler 1.8.17. All are free versions.

## Photos and font

All photos are CC0 from Wikimedia Commons, listed in [shared/images/SOURCES.md](shared/images/SOURCES.md). The heading font is Hepta Slab, under the SIL Open Font License.
