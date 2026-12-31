# Koshas theme 3.9.0: guide

Block theme for Koshas Collective. Uses the normal WordPress editor. No page builder, no paid plugins, no animation, and only small helpers of its own (contact form button, picture pickers in the dashboard).

## Install or update
Appearance → Themes → Add New Theme → Upload Theme → choose `koshas.zip`. If an older version is installed, choose "Replace installed with uploaded".

On a new site, click **Set up now** in the yellow notice on the Dashboard. It creates the pages (Home, Perspectives, About, Founder, Connect, Privacy Policy), both menus, the five themes with sub-categories, nine sample articles, the logo and the browser icon. Pages and categories that already exist are left alone.

## Logo
The header shows the client's supplied logo set wide: the symbol with its ™, and beside it the name in the client's own lettering with its ™ (`koshas-collective-name.svg`, a vector outline taken from the supplied artwork, so it is sharp at any size). No part is recoloured or stretched; only the position of the name differs from the supplied artwork. **Koshas → Settings → Logo** switches between this and the complete original logo. The original is kept unchanged as `koshas-collective-logo.jpg`. To use another file: Appearance → Editor → Patterns → Header → click the logo → Replace; a replaced logo always shows as it is. The footer uses the site name in text.

## Everyday editing
Every task below is also explained inside WordPress: **Koshas → Guide**, with a button that opens the right screen.

- **Article:** Posts → Add Post. Fill in the title and text; on the right choose Categories (one theme, one sub-category), a Featured image and an Excerpt (the summary under the title). Preview, then Publish. It appears on Home, Perspectives, its theme pages and the author's page by itself.
- **Featured article on Home:** open the article, on the right click "Published" next to Status, tick "Sticky", then Save (in the Posts list: Quick Edit → "Make this post sticky"). Untick the old one. With none ticked, the newest article is used.
- **References at the end of an article:** + → Patterns → Koshas → References.
- **Themes and sub-categories:** Posts → Categories. The Description is the text on the theme's page. A sub-category is a category with a Parent. Each theme can also have its own **Banner picture** and **Icon** on the same screen.
- **Authors:** Users → choose the person. "Display name publicly as", "Biographical Info", and further down Photo, Role, Signature and "List this person's articles on the Founder page". Without a biography the "About the author" box stays hidden. A login name such as "admin" is never shown to visitors.
- **Text under a page title:** the page's Excerpt box. **Picture beside it:** the page's Featured image (without one, the navy colonnade is shown).
- **Menus:** Appearance → Editor → Navigation.
- **Home page and banner:** Pages → Home → Edit, like any other page. Click a text to change it; click the banner picture → Replace.
- **Perspectives page:** WordPress fills this list by itself, so its text sits in a template: Appearance → Editor → Templates → Blog Home.
- **Footer:** Appearance → Editor → Patterns → Footer. The year updates by itself.

- **Text tools (as in Word):** select words, then use the bar above the text: bold, italic, underline, and **Aa** for font, size, text colour and highlight. A paragraph also has align and **Justify**. The panel on the right (Block → Typography) changes a whole paragraph. More fonts: Appearance → Editor → Styles → Typography → Manage fonts.
- **Signature:** at the end of a person’s articles it comes from Users → the person → Signature (empty = none). The founder’s name on Home, About and Founder is a normal heading in the same style: click it and type to change it. The name “Shalini Chandrasekaran” in this style is drawn in the lettering the client chose (assets/images/founder-name.svg), because French Script may not be used as a web font; any other name is shown in Rouge Script. Anywhere else: select a heading or paragraph, then Styles → Signature on the right.
- **Header while scrolling:** Koshas → Settings → While scrolling. Always visible, or scrolling away with the page.
- **Search** finds articles only, never pages.

## Ready-made pages for later
Pages → Add Page, then choose one from the list (or + → Patterns → Koshas full pages): Consulting service, Services overview, Research publication, Professional profile, Our Approach, Resources. Nothing shows on the site until such a page is published and added to a menu.

## Design settings
- Colours: Midnight navy #0D1D2C, Antique brass #B69A62, Warm ivory #F5F1E8, Charcoal #292B2D, Deep burgundy #762F3D. The other tones in the palette are lighter or darker steps of these, for lines and small text.
- Type: Playfair Display (upright) for headings, as in the specification; Inter for text, menus and buttons; italics for quotations only. To see plain sans-serif headings instead: Appearance → Editor → Styles → Browse styles → Modern Sans.
- Signature details: a fine double brass rule under main titles, thin brass lines between bands, and a brass frame inside the portrait. No other ornament.
- Sizes at laptop width: header about 77px, home banner title 54px, page titles 42px, section headings 30px, article title 54px, article text 17px, other text 18px. Page width 1200px. In an article, the title, picture and text share one 720px column. Every article picture is shown in the same 16:9 shape.
- Spacing: `--gap` (between sections) and `--band` (inside coloured bands), at the top of `style.css`.

## Google and sharing
The theme adds a description and a sharing picture to every page (article: its excerpt and featured image). It switches this off when an SEO plugin is active (Rank Math, Yoast, All in One SEO, SEOPress, The SEO Framework).

## Contact form
Koshas → Settings → Contact form: the receiving address, the labels, the button and the thank-you text. Without an address there, messages go to Settings → General → Administration Email Address. If the host blocks mail, add a free SMTP plugin such as FluentSMTP.

## Pictures and fonts
The pictures in `assets/images` are original placeholder renders made for this site. The fonts are stored in `assets/fonts` under the SIL Open Font License.

## Before launch
Delete the sample articles; add the founder's text and portrait (Founder page, and the founder section on Home and About), contact details, real social links and an approved privacy policy; test the contact form on the live server.
