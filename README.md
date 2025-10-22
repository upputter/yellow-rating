# Rating 0.1.0

Add a rating shortcut.
<p align="center"><img src="SCREENSHOT.png" alt="Screenshot of the rating shortcut."></p>


## How to install an extension

[Download ZIP file](https://github.com/upputter/yellow-rating/archive/refs/heads/main.zip) and copy it into your `system/extensions` folder. [Learn more about extensions](https://github.com/annaesvensson/yellow-update).

## How to use the rating shortcut

Use the shortcut `[rate 3]` to display a rating like ★★★☆☆.

You can modify the rating with global settings or by usung additional arguments

### Arguments

`[rate RATING ICON1 ICON2]`

  * `rating`: can be simple integer (number) of rating **OR** `rating/maxRating` (eg. `7/10`) to override the configured `ratingMax`
  * `icon1`: filled rating icon
  * `icon2`: open rating icon  

### Examples
  * Shortcut `[rate 2]` will output: ★★☆☆☆
  * Shortcut `[rate 7/10`] will output: ★★★★★★★☆☆☆
  * Shortcut `[rate 3 👍 👎]` will output: 👍👍👍👎👎
  * Shortcut `[rate 9/12 🌕 🌑]` will output: 🌕🌕🌕🌕🌕🌕🌕🌕🌕🌑🌑🌑


## Settings
You can configure the following settings in the file `system/extensions/yellow-system.ini`:

  * `ratingMax`: maximum rating value
  * `ratingTitle`: Text template for the tooltip; use `%value%` and `%max%` placeholders
  * `ratingIcon1`: Icon / value of the filled ratings (use unicode, emoji or other); default `&starf;` (&starf;)
  * `ratingIcon2`: Icon / value of the open ratings (use unicode, emoji or other); default `&star;`(&star;)
  * `ratingTemplateIcon1`: HTML-template of the filled ratings, use `%icon%` placeholder; handy with usage of css-icons; default `none`
  * `ratingTemplateIcon2`: HTML-template of the open ratings, use `%icon%` placeholder; handy with usage of css-icons; default `none`


