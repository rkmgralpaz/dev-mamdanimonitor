# New Yorkers Archive: Grid Layout Structure

This document describes the HTML structure and CSS hierarchy used for the New Yorkers archive page layouts.

## General Grid Container
All rows are contained within:
```html
<div class="archive-layout__content grid">
  <!-- Rows go here -->
</div>
```

## Layout 1 (3 items: 1 Text/Img + 2 Videos)
**Example Class:** `.layout-1--text-2-video` or `.layout-1--image-2-video`
```html
<div class="row layout-1--[type]">
  <div class="subrow-1">
    <div class="item item-1"><!-- Card (Text or Image) --></div>
  </div>
  <div class="subrow-2">
    <div class="item item-2"><!-- Card (Video) --></div>
    <div class="item item-3"><!-- Card (Video) --></div>
  </div>
</div>
```

## Layout 2 (3 items: 1 Video + 2 Others)

### Variant 1: Mixed (Video + Image + Text)
**Example Class:** `.layout-2--video-image-text`
```html
<div class="row layout-2--video-image-text">
  <div class="subrow-1">
    <div class="item"><!-- Card (Video) --></div>
  </div>
  <div class="subrow-2">
    <div class="item"><!-- Card (Image) --></div>
    <div class="item"><!-- Card (Text) --></div>
  </div>
</div>
```

### Variant 2: Same Type (Video + 2 Text OR 2 Image)
**Example Class:** `.layout-2--video-2-text` or `.layout-2--video-2-image`
```html
<div class="row layout-2--video-2-[type]">
  <div class="subrow-1">
    <div class="item"><!-- Card (Video) --></div>
    <div class="item"><!-- Card (Item 1) --></div>
  </div>
  <div class="subrow-2">
    <div class="item"><!-- Card (Item 2) --></div>
  </div>
</div>
```

## Layout 4 (2 items: Mixed or Same)
**Example Class:** `.layout-4--2-text`, `.layout-4--image-text`, `.layout-4--2-image`
```html
<div class="row layout-4--[type]">
  <div class="subrow-1">
    <div class="item"><!-- Card (Item 1) --></div>
    <div class="item"><!-- Card (Item 2) --></div>
  </div>
</div>
```

## Layout 5 (2 items: 1 Video + 1 Text/Image)
**Example Class:** `.layout-5--video-text` or `.layout-5--video-image`
```html
<div class="row layout-5--video-[type]">
  <div class="subrow-1 subrow-video">
    <div class="item item-1"><!-- Card (Video) --></div>
  </div>
  <div class="subrow-2 subrow-[type]">
    <div class="item item-2"><!-- Card (Text or Image) --></div>
  </div>
</div>
```

## CSS Logic
- `.grid, .row, .subrow, .item`: `display: flex;`
- All containers have a `1px solid #ccc` border for visualization.
- The classes on `.row` allow for specific grid styling using Flexbox.
- Each `.item` contains a post card that renders the specific testimonial (Video, Image, or Text).
