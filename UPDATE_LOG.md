# Update log: glossy iOS redesign

**Date:** 2026-12-14
**Goal:** Restyle every page with a glossy, iOS-style design.

## Files
| File | Change |
|---|---|
| `public/assets/css/site.css` | Rewritten. Uses frosted glass panels, iOS system colors (blue `#007AFF`), grouped lists, large titles and capsule buttons. Follows the device's dark mode and the "reduce transparency" setting. |
| `app/Helpers/icon_helper.php` | **New.** Small inline SVG icons (phone, mail, tabs, school tiles). Load it with `helper('icon')`, then call `icon('phone')`. |
| `app/Views/includes/header.php` | Floating glass top bar. The current page's tab is highlighted. On phones the nav becomes a bottom tab bar with icons, like iOS. Font changed to the system font (San Francisco on Apple devices, Inter on others). |
| `app/Views/includes/footer.php` | Unchanged apart from the new styles. |
| `app/Views/index.php` | Restyled: glass process diagram, glass team cards, and profiles laid out like iOS Contacts (round photo, Call and Email buttons, grouped lists). All text unchanged. |
| `app/Views/pages/school.php` | Each section is a grouped list with a Settings-style colored icon. Text unchanged. |
| `app/Views/pages/developers.php` | Grouped list. The GitHub link is now a button. Text unchanged. |
| `app/Views/pages/contact.php` | Contact cards with Call and Email buttons, and an iOS-style form. The success and error messages are now green and red banners. Inline `style=""` attributes moved into the CSS. Validation logic not touched. |
| `app/Views/pages/projects.php` | Moved to the new layout (it still used the old Bootstrap template markup). |

## Fixes made along the way
- **`/projects` crashed:** the view printed `$p['roles']` as text, but the controller sends an array. It now loops over the roles. The controller is not changed.
- **Escaping:** form values, flash messages and project data now go through `esc()`.

## Tested
- In CodeIgniter 4.7.6, every route returns 200: `/`, `/school`, `/developers`, `/contact`, `/projects`.
- Contact form: bad input shows the 3 validation errors; good input shows the success message.
- Checked on desktop, on a phone screen (390px) and in dark mode.

## Not changed (needs a team decision)
- The **Projects** tab links to the home page section `/#projects`, not to the `/projects` page.
- The certificate still says "CSS (Customer Service Skills)". The TESDA CSS NC II is *Computer Systems Servicing*.
- `/AdminPage` is still a dead route.
- Old unused files are still there: `main.css`, `main.js`, `sidebar.php`, `nav.php`.

---

# Update log: frontend redesign

**Date:** 2026-12-11
**Goal:** Replace the iPortfolio template look with a modern, minimal design that doesn't look templated.

## What changed

### Files
| File | Change |
|---|---|
| `app/Views/index.php` | Rebuilt the markup. All profile, project, certificate and contact text kept word for word. |
| `app/Views/includes/header.php` | New `<head>` and a slim sticky top bar. Bootstrap, AOS, Swiper, GLightbox and Bootstrap Icons links removed. |
| `app/Views/includes/footer.php` | Simple footer. Vendor `<script>` tags removed. |
| `public/assets/css/site.css` | **New.** One hand-written stylesheet, about 300 lines, no framework. |

### Design
- **Look:** cool off-white page, dark ink text, one deep-teal accent. Font is *Schibsted Grotesk* (one family, replacing Roboto, Poppins and Raleway).
- **Hero:** the old typed-text line is gone. The team's 4-step process now shows as a data flow diagram (the same Gane–Sarson notation used for DFDs in systems analysis): 1.0 Documentation → 2.0 Analysis & Design → 3.0 Development ⇄ 4.0 Testing. The arrows draw in once when the page loads. On phones the diagram stacks top to bottom.
- **Layout:** each section has its title in a left column and content on the right. On phones it's a single column.
- **Profiles:** set out like a résumé. Name and contact details stay in view (sticky) while you scroll; skills sit in a two-column list; dates line up on the right.
- **Projects:** shown as rows (image, description, who did what) instead of cards.
- **Contact:** a table with clickable email (`mailto:`) and phone (`tel:`) links.
- **Accessibility:** skip link, visible keyboard focus, real headings and lists, and the animation turns off when the device asks for reduced motion.

### Sections merged or removed (design or layout reasons)
- "Meet the Team" and "The Team" showed the same three people twice, so they are merged into one **Team** section.
- "Our Development Process" is now the hero diagram, with the same steps and descriptions.
- The **stats strip** (3 members / 3 projects / 1 cert / 100% dedication) is removed: those were template filler counters.
- The large dark GitHub banner is now one line under Contact. Its text now says the site is built with CodeIgniter 4, since Bootstrap is no longer used.
- The left sidebar plus the second navbar are replaced by one top bar.

## Left as is (needs your decision)
- **Certificate text:** it says "CSS (Customer Service Skills)". The TESDA CSS NC II is *Computer Systems Servicing*. Not changed.
- **Admin page:** `/AdminPage` → `Admin::index` is fully commented out, so that route errors. Not touched.
- **Vendor folder:** `public/assets/vendor/` is missing from the repo, because `.gitignore` has `vendor/`. The old design was loading files that don't exist. The new design doesn't need them.
- **Unused old files** (still there, no longer loaded): `assets/css/main.css`, `assets/js/main.js`, `includes/sidebar.php`, `includes/nav.php`, plus template images in `assets/img/portfolio` and `assets/img/testimonials`. Safe to delete if you want.
- Project images are still the Unsplash stock photos.
