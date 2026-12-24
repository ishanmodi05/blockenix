# Blockenix

A light WordPress theme for the block editor, by Ishan Modi.

- Mega menu, built from the normal WordPress menu screen
- Header, menu and footer colours
- Body and heading fonts, sizes and line heights
- Boxed, full or custom page width
- Four footer columns that take any block

## Install

1. Download this repository as a ZIP file.
2. In WordPress, open Appearance > Themes > Add New > Upload Theme.
3. Activate it, then open Appearance > Customize.

## Mega menu

In Appearance > Menus, put items under a top item to open a wide panel. Items one level deeper become lists under each column title.

## Changes

### 1.1.0

- Block styles and plugin scripts now load (`wp_footer()` was missing)
- Post lists, single posts, archives and search results now show their content
- The mega menu opens at full width, stays on the screen and works with the keyboard
- The body line height setting now works
- Fonts come from a built-in list, so no Google API key is used
- Customizer styles are added to the page, without a separate PHP stylesheet
