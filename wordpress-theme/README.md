# Mae Films WordPress theme

A block (Full Site Editing) theme that turns the static one-page site in this repository into WordPress. Theme folder: `mae-films/`.

## Install

1. Zip the `mae-films` folder (the zip must contain the folder itself).
2. Install and activate the free **Advanced Custom Fields** plugin (Plugins > Add New).
3. In wp-admin go to **Appearance > Themes > Add New > Upload Theme**, upload the zip and activate it.

On first activation the theme:

- creates the four video categories (Documentaries, Shorts, Trailers, Online content),
- imports the 18 films from the static site into **Videos**,
- creates a **Home** page with the full one-page layout and sets it as the front page (only if no front page was set).

Nothing runs again on later activations.

## For Mae: everyday editing

**Text and images on the page.** Go to **Pages > Home > Edit**. Click any heading, paragraph or button and type. To change the hero picture, click the big image at the top and use **Replace**. To add your portrait, click the empty picture box in the About section and choose **Upload** or **Media Library** (visitors see a "Portrait to come" frame until then).

**Adding a film.** The video fields use the free **Advanced Custom Fields** (ACF) plugin; the field group ships with the theme in `mae-films/acf-json/`, so there is nothing to set up. (Without ACF the theme shows a built-in box with the same fields.) Go to **Videos > Add new video**:

1. Type the film title.
2. Paste the YouTube or Vimeo link, or upload an .mp4 file.
3. Pick a category, add your roles, and optionally the year, who it was made for and a short description.
4. Click **Publish**. The film appears in the gallery and the pop-up player straight away.

New films show first in their category. To reorder, change **Order** in the right-hand box (lower numbers come first). Tick "Show first in its category" to pin a film to the top.

**Categories.** **Videos > Categories** sets the filter buttons, their order (Position) and whether a category uses the large cards with descriptions.

**Header and footer.** **Appearance > Editor > Patterns > Header / Footer**.

**Contact form.** The live site uses **Fluent Forms** (free plugin). Edit the fields, the thank-you message and where messages are emailed in **Fluent Forms > All Forms > Mae Films contact** (Editor tab for fields, Settings & Integrations > Email Notifications for the recipient). Submissions are also saved under **Fluent Forms > Entries**. The theme styles any Fluent form placed in the Contact section to match the design. The theme's own `mae-films/contact-form` block remains as a fallback if Fluent Forms is ever removed.

**Colours and fonts.** **Appearance > Editor > Styles**. The sage, ochre and cream palette and the three fonts (Cormorant Garamond, Lora, Courier Prime) are self-hosted in the theme.

## Structure

```
mae-films/
├── style.css, theme.json, functions.php
├── templates/        front-page, page, single, index, 404
├── parts/            header, footer
├── patterns/         front-page.php (the one-page layout, used for the Home page)
├── blocks/
│   ├── video-gallery/   dynamic block: filters, film grid, pop-up player
│   └── contact-form/    dynamic block: form + REST handler (inc/contact.php)
├── inc/
│   ├── videos.php       "Videos" post type, categories, ACF wiring + fallback box, first-run import
│   ├── contact.php      POST /wp-json/mae-films/v1/contact, sends with wp_mail()
│   ├── head.php         favicon, meta description, Open Graph, Person schema
│   └── setup.php        supports, assets, block registration, block styles
└── assets/           css, js, self-hosted fonts, portrait placeholder
```

No build step: the editor scripts are plain JavaScript, so the folder can be zipped and uploaded as it is.
