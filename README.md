# Koshas Collective website

This is the website theme for **Koshas Collective**, with a guide to changing the site yourself. The site runs on WordPress. You do not need any coding.

![The home page](docs/home.jpg)

## Contents

1. [Start here](#start-here)
2. [Write an article](#write-an-article)
3. [Change how text looks](#change-how-text-looks)
4. [Change a page](#change-a-page)
5. [Themes and sub-themes](#themes-and-sub-themes)
6. [Menus, footer and social links](#menus-footer-and-social-links)
7. [Logo and header](#logo-and-header)
8. [Authors and signature](#authors-and-signature)
9. [Contact form](#contact-form)
10. [Undo a mistake](#undo-a-mistake)
11. [Look after the site](#look-after-the-site)
12. [Before launch](#before-launch)
13. [Install or update the theme](#install-or-update-the-theme)
14. [For developers](#for-developers)

## Start here

1. Open your website address with `/wp-admin` at the end, and sign in.
2. Click **Koshas** in the black menu on the left. This is your guide. Every task has short steps and a button that opens the right screen.
3. Visitors see nothing new until you click **Publish**, **Save** or **Update**.

| I want to change | Go to |
|---|---|
| Articles | Posts › All Posts |
| Home, About, Founder, Connect, Privacy Policy | Pages › All Pages |
| Themes and sub-themes | Posts › Categories |
| Pictures and documents | Media |
| Menus, footer, colours | Appearance › Editor |
| Logo, header, contact form | Koshas › Settings |
| Your name, photo and biography | Users › Profile |

## Write an article

1. Go to **Posts › Add Post**.
2. Type the title, then the text below it.
3. On the right, under **Post**, choose **Categories**: one theme and one sub-theme.
4. Add a **Featured image**. A wide picture works best.
5. Fill in the **Excerpt**: one or two sentences. This is the summary shown under the title and on the cards.
6. Click **Publish**, then **Publish** again.

The article appears by itself on Home, Perspectives and its theme page.

**To choose the featured article on Home:** go to **Posts › All Posts**, point at the article, click **Quick Edit**, tick **Make this post sticky**, and click **Update**. Take the tick away from the old one. With no tick anywhere, the newest article is featured.

**To add references:** in the article, click **+**, then **Patterns › Koshas › References**.

## Change how text looks

Select the words, then use the bar above them, as in Word.

![The text tools](docs/text-tools.jpg)

| Button | What it does |
|---|---|
| **B**, *I*, U | Bold, italic, underline |
| **Aa** | Font, size, text colour and highlight colour |
| Lines | Align left, centre or right, or justify |

- To change a whole paragraph, click in it without selecting words, then use **Aa**.
- To go back, click **Aa**, then **Remove all formatting**.
- Page titles, menus and article cards follow the design, so the site stays consistent.
- Some fonts, such as Calibri and Garamond, are not on every phone. Those visitors see a similar font.

## Change a page

1. Go to **Pages › All Pages** and click the page.
2. Click any text and type.
3. To change a picture, click it, then **Replace** in the bar above it.
4. Click **Save**.

The line under a page title is the page's **Excerpt**, on the right. The picture beside the title is its **Featured image**.

**The text at the top of Perspectives** is the one exception. Go to **Koshas › Guide** and click **Edit Perspectives**.

**To add a page:** go to **Pages › Add Page** and choose one of the ready-made designs. Type the title, change the text and click **Publish**. Then add the page to the menu.

## Themes and sub-themes

Go to **Posts › Categories**.

- **Rename a theme:** click it, change the **Name**, and click **Update**. The **Description** is the text on the theme's own page.
- **Add a sub-theme:** type a name on the left, choose its theme under **Parent Category**, and click **Add Category**.
- **Change the picture or icon:** click the theme and scroll to **On the website**.

## Menus, footer and social links

The easiest way is **Koshas › Guide**, under **Menu, footer, logo**.

- **Menu:** click a name to change it, or **+** to add a page. Click **Save**.
- **Social links:** click LinkedIn or Instagram in the footer, paste your address, press **Enter**, and click **Save**.

The year in the footer changes by itself.

## Logo and header

Go to **Koshas › Settings**.

- **Logo:** choose the symbol with the name beside it, or the complete original logo.
- **While scrolling:** choose whether the header stays visible.

Click **Save Changes**.

## Authors and signature

Go to **Users › Profile**.

- **Display name publicly as** is the name shown on your articles.
- **Biographical Info** is the text under your articles. Without it, the author box stays hidden.
- **Photo**, **Role** and **Signature** are at the bottom.

**To add another author:** go to **Users › Add User** and choose the role **Author**. They can write and publish their own articles, but cannot change the rest of the site.

## Contact form

Go to **Koshas › Settings › Contact form**. Set the email address that receives messages, and change the labels, the button and the thank-you text. Visitors never see the address.

If messages do not arrive, look in Spam first. Then add a free mail plugin, such as FluentSMTP.

## Undo a mistake

- **While editing:** click the curved **Undo** arrow at the top.
- **After saving:** open the article or page, click **Revisions** on the right, choose an earlier version, and click **Restore**.
- **After deleting:** open the list of articles or pages, click **Trash**, then **Restore**. Items stay there for 30 days.

## Look after the site

About once a month:

1. Check in your hosting account that a recent backup exists.
2. Go to **Dashboard › Updates** and update what is listed.
3. Open the website on a computer and a phone, and look at a few pages.

Good habits:

- Keep your password private. Give each person their own account.
- Do not add plugins you do not need. They can slow the site down.
- If a change does not show, clear the cache: **LiteSpeed Cache › Purge All** in the top bar.

## Before launch

- [ ] Sample articles moved to Trash
- [ ] Real text and portrait on Founder, Home and About
- [ ] Real LinkedIn and Instagram links in the footer
- [ ] Contact email set, and a test message received
- [ ] Privacy policy approved
- [ ] Author name, site title and time zone checked
- [ ] A recent backup exists

## Install or update the theme

1. Download [`koshas-3.9.0.zip`](koshas-3.9.0.zip). Do not unpack it.
2. In WordPress, go to **Appearance › Themes › Add New Theme › Upload Theme**.
3. Choose the file and click **Install Now**.
4. If an older version is there, click **Replace installed with uploaded**. Your pages, articles and pictures stay as they are.
5. On a new site, click **Activate**, then **Set up now** in the notice on the Dashboard. It creates the pages, menus, themes and sample articles.

Please use this file, not GitHub's green **Code › Download ZIP** button. That one has a different structure and will not install.

## For developers

| Path | Contents |
|---|---|
| `koshas/` | The theme source, version 3.9.0 |
| `koshas/README.md` | Design settings and technical notes |
| `koshas-3.9.0.zip` | The same theme, ready to install |
| `docs/` | Pictures for this page |

- WordPress 6.5 or newer, PHP 7.4 or newer. Tested on WordPress 7.1.5 and 7.2.
- A native block theme: no page builder, no build step, no paid plugins and no licence fees.
- Raise `Version` in `koshas/style.css` with every change, so browsers load the new files.

## Ownership and licences

- The Koshas Collective name, logo, signature and written content belong to Koshas Collective and may not be reused.
- The theme code is under the GNU General Public License, version 2 or later.
- The fonts Inter, Playfair Display and Rouge Script are under the SIL Open Font License. The licence texts are in `koshas/assets/fonts`.
