# STUDIO OBRAHON --- DESIGN SYSTEM

> **Design direction:** Playful Creative Brutalism --- a dark-first,
> editorial packaging universe\
> **Document role:** Single source of truth for the visual design and
> front-end implementation of Studio OBRAHON\
> **Primary reference:** `SLUSH-DESIGN.md` --- composition, typography,
> sticker-book logic, tactile shapes, and full-bleed section rhythm
> only\
> **Brand palette:** Studio OBRAHON's established colors; SLUSH colors
> are not part of this system

------------------------------------------------------------------------

## 1. Brand Design Philosophy

### 1.1 Brand context

**Studio OBRAHON** is a creative packaging and branding studio based in
Kalibo, Aklan, Philippines. It helps businesses and independent creators
present products through thoughtful packaging, visual identity, and
distinctive brand expression.

The studio's website must communicate that packaging is more than a
protective container. It is a physical brand touchpoint: it can attract
attention, express personality, make an item feel considered, and help a
product become memorable.

### 1.2 Design concept: Playful Creative Brutalism

The website translates the tactile world of packaging into a bold
digital environment. Its visual language combines:

-   **Dark editorial foundation:** Pitch Black creates a confident,
    high-contrast canvas.
-   **Expressive typography:** Large, tightly composed headlines behave
    like graphic objects.
-   **Sticker-book composition:** Labels, seals, tags, tape, and die-cut
    shapes appear as purposeful graphic accents.
-   **Packaging-inspired dimensionality:** Boxes, folded paper, sleeves,
    labels, and mockups provide visual character.
-   **Color-blocked rhythm:** Violet, Aqua, White, and Energetic Orange
    create occasional full-bleed interruptions against the black
    foundation.
-   **Playful restraint:** Composition can be surprising, but
    navigation, content, and calls to action remain clear.

### 1.3 Brand personality

  -----------------------------------------------------------------------
  Trait                               Visual expression
  ----------------------------------- -----------------------------------
  Creative                            Unconventional layouts,
                                      art-directed imagery, and
                                      expressive type

  Playful                             Rotated stickers, unexpected
                                      overlaps, tactile graphic details

  Expressive                          Large statements, bold contrast,
                                      distinctive color blocks

  Contemporary                        Clean sans-serif UI, deliberate
                                      spacing, responsive behavior

  Artistic                            Packaging mockups, material
                                      details, editorial compositions

  Premium yet approachable            Confident art direction balanced
                                      with clear information
  -----------------------------------------------------------------------

### 1.4 Design principles

1.  **Make the message a graphic.** Headlines should carry the
    composition, not merely label a section.
2.  **Treat decoration as brand language.** Every sticker, tag, stamp,
    or shape should relate to packaging or the studio's creative
    process.
3.  **Use asymmetry with intent.** Offset objects and uneven layouts
    should create energy without damaging reading order.
4.  **Let black do the structural work.** Accent colors are more
    powerful when used selectively.
5.  **Build tactile contrast.** Pair flat color fields with real-looking
    paper, print, folds, labels, and product photography.
6.  **Keep interfaces unmistakably usable.** Buttons, forms, navigation,
    and product information must remain obvious.
7.  **Create rhythm, not repetition.** Sections may have different
    compositions while sharing the same tokens and component rules.
8.  **Prefer a few strong moments.** One memorable hero and a handful of
    carefully placed details are better than decoration everywhere.

------------------------------------------------------------------------

## 2. Reference Interpretation

`SLUSH-DESIGN.md` is a reference for visual behavior, not a source of
Studio OBRAHON brand assets.

### 2.1 Characteristics to reinterpret

  -----------------------------------------------------------------------
  SLUSH reference characteristic      Studio OBRAHON interpretation
  ----------------------------------- -----------------------------------
  Pastel paper canvas                 Pitch Black as the dominant canvas,
                                      punctuated by bold White, Violet,
                                      and Aqua sections

  Huge compressed display type        Oversized, heavy display headlines
                                      with tight leading and responsive
                                      limits

  Inflatable 3D ribbon motif          Packaging-derived signature
                                      objects: folded strips, curled
                                      tape, box forms, labels, seals, and
                                      sculptural paper

  Sticker-book accents                Die-cut labels, shipping marks,
                                      product tags, stamps, tape
                                      graphics, and illustrated packaging
                                      symbols

  Rounded pill navigation             Compact pill navigation with clear
                                      contrast and strong outline

  Rounded outlined components         Rounded product surfaces, badges,
                                      buttons, and form controls with
                                      deliberate borders

  Full-bleed color bands              Full-width black, violet, aqua, or
                                      white section panels

  Collage-like asymmetry              Layered product imagery, offset
                                      captions, rotated labels, and
                                      intentional overlaps
  -----------------------------------------------------------------------

### 2.2 What must not be copied

-   Do not use SLUSH's Electric Blue, Mint Pop, Lavender, Ember,
    Sunburst, or Voltage Violet.
-   Do not reproduce the SLUSH logo, wordmark, ribbon artwork,
    illustrations, or exact page compositions.
-   Do not make an inflatable blue ribbon the Studio OBRAHON signature
    motif.
-   Do not copy SLUSH's light pastel page background.
-   Do not assume SLUSH's font files are available.
-   Do not apply every accent color to every screen.
-   Do not copy its no-photography rule: Studio OBRAHON needs strong
    packaging and product imagery.

The goal is to borrow the *design grammar*---oversized type, collage,
stickers, tactile shapes, rounded controls, and color-blocked
sections---while creating an original Studio OBRAHON visual identity.

------------------------------------------------------------------------

## 3. Color System

### 3.1 Established brand palette

These five values are fixed brand colors. Preserve their HEX values
exactly.

  ----------------------------------------------------------------------------------
  Color             HEX               Token                        Role
  ----------------- ----------------- ---------------------------- -----------------
  Pitch Black       `#000000`         `--color-pitch-black`        Dominant page
                                                                   background, dark
                                                                   sections, strong
                                                                   text, outlines

  White             `#FFFFFF`         `--color-white`              Primary text on
                                                                   dark surfaces,
                                                                   light panels,
                                                                   product-card
                                                                   surfaces

  Violet            `#AC58E9`         `--color-violet`             Primary
                                                                   expressive brand
                                                                   accent and
                                                                   feature color
                                                                   block

  Aqua              `#64DBE8`         `--color-aqua`               Secondary accent
                                                                   for labels,
                                                                   supporting
                                                                   panels, and
                                                                   contrast

  Energetic Orange  `#FF6D04`         `--color-energetic-orange`   Selective
                                                                   high-attention
                                                                   accent for
                                                                   primary actions
                                                                   and small
                                                                   highlights
  ----------------------------------------------------------------------------------

### 3.2 Color hierarchy

1.  **Pitch Black --- foundation:** the dominant visual background and
    primary structural color.
2.  **White --- clarity:** the main text color on black, and the primary
    contrasting surface.
3.  **Violet --- signature accent:** the main expressive color for
    selected panels, labels, and visual moments.
4.  **Aqua --- counterpoint:** a cooler secondary accent that balances
    Violet.
5.  **Energetic Orange --- punctuation:** use sparingly for the most
    important action or a small graphic detail.

As a general composition guideline, most pages should read as
predominantly black and white, with Violet or Aqua providing one clear
accent moment and Orange appearing only in limited doses. This is a
visual guideline, not a rigid percentage requirement.

### 3.3 Semantic color tokens

  -------------------------------------------------------------------------------
  Semantic role           Token                        Value
  ----------------------- ---------------------------- --------------------------
  Main page background    `--color-bg`                 `#000000`

  Primary dark surface    `--color-surface-dark`       `#000000`

  Primary light surface   `--color-surface-light`      `#FFFFFF`

  Main text on dark       `--color-text-on-dark`       `#FFFFFF`

  Main text on light      `--color-text-on-light`      `#000000`

  Primary brand accent    `--color-accent-primary`     `#AC58E9`

  Secondary brand accent  `--color-accent-secondary`   `#64DBE8`

  Attention accent        `--color-accent-attention`   `#FF6D04`

  Dark border             `--color-border-dark`        `#000000`

  Light border            `--color-border-light`       `#FFFFFF`

  Muted text on dark      `--color-text-muted-dark`    `rgba(255,255,255,0.72)`

  Muted text on light     `--color-text-muted-light`   `rgba(0,0,0,0.68)`
  -------------------------------------------------------------------------------

Muted values are derived transparencies of the established black and
white, not additional brand colors.

### 3.4 Recommended combinations

  -----------------------------------------------------------------------
  Surface                 Text / foreground       Use
  ----------------------- ----------------------- -----------------------
  Pitch Black             White                   Default page sections,
                                                  navigation, footer

  Pitch Black             Violet                  Small labels or
                                                  selected graphic
                                                  details; check contrast
                                                  for small text

  Pitch Black             Aqua                    Small labels, outlined
                                                  details, supporting
                                                  graphic accents

  Pitch Black             Energetic Orange        High-priority CTA or
                                                  short emphasis; check
                                                  text contrast

  Violet                  Pitch Black             Bold color-block
                                                  section, large title,
                                                  graphic panel

  Violet                  White                   Use for large text only
                                                  after checking
                                                  contrast; do not assume
                                                  small-text
                                                  accessibility

  Aqua                    Pitch Black             Strong, readable
                                                  color-block section

  White                   Pitch Black             Product surfaces,
                                                  editorial interludes,
                                                  form panels

  White                   Violet / Orange         Small accents and
                                                  labels where contrast
                                                  is sufficient
  -----------------------------------------------------------------------

### 3.5 Color usage rules

-   Pitch Black remains the default background unless a section
    intentionally changes the visual rhythm.
-   Use one dominant accent per section; a second accent may appear as a
    small supporting detail.
-   Orange is not a default card background. Reserve it for a primary
    action or a small, unmistakable highlight.
-   Violet and Aqua may alternate as full-bleed section colors, but
    avoid placing them side-by-side without a clear compositional
    reason.
-   White panels should create contrast and breathing room, not turn the
    whole site into a light theme.
-   Never use color alone to communicate validation, errors, or status.
-   Check text contrast for every foreground/background pairing,
    especially small labels and buttons.
-   Do not introduce gradients as a default treatment. Solid fills are
    the primary visual language.

------------------------------------------------------------------------

## 4. Typography System

### 4.1 Typography direction

Typography is a major visual asset. Use large, heavy, condensed or
grotesk display type for short statements, paired with a clean
sans-serif for navigation, body copy, product information, and forms.

The SLUSH reference uses an extreme 200--640px display range. Studio
OBRAHON may use similarly oversized type on large screens, but must
scale fluidly and avoid clipping or unreadable text on smaller screens.

### 4.2 Font recommendations

Use locally available or web-safe font files where possible. Do not
assume paid fonts are licensed or installed.

  -----------------------------------------------------------------------
  Role                    Preferred direction     Practical options
  ----------------------- ----------------------- -----------------------
  Display                 Heavy, condensed,       Anton, Archivo Black,
                          poster-like             Bebas Neue

  UI and body             Neutral contemporary    Inter, Satoshi, General
                          sans-serif              Sans

  Optional expressive     Use only if it          A restrained mono or
  accent                  strengthens the brand   editorial serif for
                                                  micro-details
  -----------------------------------------------------------------------

**Recommended practical pairing:** Anton for selected display headlines
and Inter for UI/body. If a more flexible display family is preferred,
use Archivo Black. Keep the actual selected font consistent throughout
the implementation.

### 4.3 Type scale

Use the following as starting desktop values. Scale with `clamp()` and
adjust line breaks at responsive breakpoints.

  ---------------------------------------------------------------------------------
  Role                  Desktop size         Weight    Line height   Letter spacing
  ----------- ---------------------- -------------- -------------- ----------------
  Hero             6rem--clamp(5rem,       800--900      0.78--0.9      -0.045em to
  display             13vw, 12.5rem)                                        -0.02em

  Section         clamp(3.5rem, 8vw,       800--900     0.82--0.95          -0.04em
  display                      8rem)                               

  Heading 1      clamp(2.75rem, 5vw,            800     0.95--1.05         -0.035em
                               5rem)                               

  Heading 2       clamp(2rem, 3.2vw,       700--800       1.0--1.1         -0.025em
                             3.5rem)                               

  Heading 3             1.5rem--2rem            700       1.1--1.2         -0.015em

  Body large      1.0625rem--1.25rem       400--500      1.45--1.6          -0.01em

  Body          0.9375rem--1.0625rem       400--500      1.5--1.65                0

  Caption         0.75rem--0.8125rem       500--600      1.35--1.5           0.01em

  Eyebrow /     0.6875rem--0.8125rem            700            1.2    0.06em--0.1em
  label                                                            

  Button /      0.8125rem--0.9375rem       600--700              1   0.02em--0.04em
  nav                                                              
  ---------------------------------------------------------------------------------

### 4.4 Typography rules

-   Use oversized display type for short, intentional statements---not
    paragraphs.
-   Use tight leading only for display text; body copy needs comfortable
    line spacing.
-   Prefer deliberate line breaks over letting every headline wrap
    arbitrarily.
-   Do not set display text to a fixed 200px on all screens.
-   Avoid text clipping, especially when decorative elements overlap
    headlines.
-   Use uppercase for compact labels and selected graphic statements,
    not for long body copy.
-   Maintain a clear hierarchy between display, heading, body, and
    metadata.
-   Keep paragraph measure comfortable; avoid very long full-width text
    lines.

------------------------------------------------------------------------

## 5. Spacing and Layout System

### 5.1 Base unit and scale

**Base spacing unit: 4px.** Use the scale below to create consistent
rhythm while allowing larger editorial spacing where composition
requires it.

  Token            Value
  -------------- -------
  `--space-1`        4px
  `--space-2`        8px
  `--space-3`       12px
  `--space-4`       16px
  `--space-5`       20px
  `--space-6`       24px
  `--space-7`       28px
  `--space-8`       32px
  `--space-10`      40px
  `--space-12`      48px
  `--space-15`      60px
  `--space-20`      80px
  `--space-24`      96px
  `--space-32`     128px
  `--space-40`     160px

### 5.2 Containers and grid

-   **Maximum content width:** 1440px.
-   **Wide visual sections:** may extend full viewport width.
-   **Desktop gutters:** 48--72px, adjusted to viewport width.
-   **Tablet gutters:** 28--36px.
-   **Mobile gutters:** 18--24px.
-   **Grid:** use a flexible 12-column editorial grid on large screens
    where useful; do not force every component into a grid.
-   **Section spacing:** 80--128px on desktop; 56--88px on tablet;
    48--72px on mobile.
-   **Element gaps:** 8--24px for related elements.
-   **Card padding:** generally 20--28px.

### 5.3 Layout behavior

The layout should feel like a sequence of designed posters rather than a
repeated stack of identical website sections.

Use:

-   Left-aligned and offset headlines.
-   Product imagery that intentionally crosses a grid boundary.
-   Floating captions and labels anchored to a related image.
-   Uneven columns for editorial storytelling.
-   Full-bleed color bands.
-   Large negative spaces around important visual objects.
-   Overlap only where the stacking order remains understandable.

### 5.4 Responsive breakpoints

Use these breakpoints as a practical starting point; adapt them to
actual content.

  Name                        Width
  -------------- ------------------
  Small mobile         360px--479px
  Mobile               480px--767px
  Tablet              768px--1023px
  Desktop            1024px--1439px
  Wide desktop     1440px and above

On mobile, simplify overlaps, reduce display type, stack columns, and
keep every action reachable. Do not shrink a desktop collage until it
becomes cluttered; recompose it.

------------------------------------------------------------------------

## 6. Shape, Border, and Surface System

### 6.1 Shape language

Use rounded shapes to create a friendly, tactile contrast with bold
typography and hard color blocks.

  Element                      Radius
  ---------------------- ------------
  Navigation capsule            999px
  Pill button                   999px
  Small badge                   999px
  Standard card                  20px
  Large feature card       28px--36px
  Image frame              16px--28px
  Form field               12px--16px
  Small icon container     12px--16px

### 6.2 Borders

-   Default component border: 1px solid, using a contrasting black or
    white border as appropriate.
-   Strong graphic outline: 2px--3px for sticker-like elements where
    needed.
-   Avoid adding thick borders to every component.
-   Use outlines to separate surfaces, define sticker shapes, and
    strengthen tactile presentation.
-   Maintain consistent focus indicators that are more visible than
    decorative borders.

### 6.3 Surface treatments

-   Prefer flat color fills.
-   Use a subtle paper grain or print texture only when it does not
    reduce text clarity or increase page weight excessively.
-   Product imagery may contain real material texture, folds, paper
    edges, and print detail.
-   Avoid generic drop shadows. If depth is needed, use a clear offset
    outline, layered surface, or carefully art-directed image.
-   Avoid glassmorphism and generic SaaS-style translucent panels.

------------------------------------------------------------------------

## 7. Component Design System

All components must use the color, type, spacing, radius, and border
tokens defined in this document. Components should be reusable in PHP
templates and ordinary HTML/CSS.

### 7.1 Global navigation

**Purpose:** consistent access to the three public pages and the primary
inquiry action.

-   Wordmark at the left.
-   Navigation links: Home, Products, Studio.
-   Primary action: Start a Project.
-   Compact pill or capsule treatment with a clear outline.
-   On dark sections, use a black or near-black navigation surface with
    white text and a visible border; a white capsule may be used when
    the surrounding composition needs contrast.
-   Keep the header readable and usable over hero imagery.
-   Mobile: use a simple menu toggle with a clear accessible label and
    visible open/close state.

Do not add links to pages that are outside the agreed public scope.

### 7.2 Wordmark treatment

-   Use the official Studio OBRAHON wordmark or approved text treatment.
-   Do not invent a new logo mark or alter an approved logo.
-   Maintain clear space around the wordmark.
-   Use white on black as the default; black on white or violet/aqua
    surfaces when contrast requires it.
-   A small packaging-label or stamp motif may accompany the wordmark
    only if it does not compete with it.

### 7.3 Primary CTA button

**Purpose:** highest-priority action on a screen, usually "Start a
Project" or "Discuss Your Project."

-   Pill-shaped.
-   Energetic Orange fill with Pitch Black text may be used as the
    primary brand action.
-   Alternative high-contrast treatment: White fill with Pitch Black
    text.
-   Bold, compact label with clear hover/focus states.
-   Use one visually dominant primary CTA per section.
-   Do not use Orange for every button on the page.

### 7.4 Secondary CTA button

-   Transparent or dark fill with a 1px contrasting outline.
-   White text on black sections; black text on light sections.
-   Pill radius.
-   Use for "Explore Products," "View Services," or similar secondary
    actions.

### 7.5 Ghost / text link action

-   Minimal background treatment.
-   Clear underline, arrow, or small directional indicator.
-   Provide visible hover and keyboard-focus feedback.
-   Do not make text links look like disabled controls.

### 7.6 Product card

**Purpose:** present a product record from the MySQL products table.

-   Use a consistent image area and content order.
-   Include product image, name, category, concise description, price or
    starting price when supplied, and inquiry action.
-   Use a rounded surface; alternate between White and dark surfaces
    according to the section composition.
-   Keep the product name visually dominant after the image.
-   Use category as a small sticker-like label.
-   Do not overdecorate the card with multiple badges and stickers.
-   Cards must adapt to variable content and images.
-   Product content must be rendered from database records, not
    hardcoded into the template.

### 7.7 Product image container

-   Use consistent aspect ratios within a catalog section.
-   Prefer 4:5 or 1:1 crops depending on the product photography.
-   Use `object-fit: cover` for photography and `contain` for isolated
    mockups when appropriate.
-   Keep the product visible and avoid cutting off important packaging
    details.
-   A product may visually break out of its frame in a featured
    editorial composition, but standard catalog cards should remain
    orderly.

### 7.8 Category label / sticker badge

-   Small capsule or die-cut shape.
-   Use Violet, Aqua, White, or Orange selectively.
-   Use bold compact type.
-   Slight rotation is acceptable for decorative labels; keep functional
    labels level and readable.
-   Use labels for categories or short descriptors, not long sentences.

### 7.9 Decorative sticker

-   Packaging-related motif with a clear visual purpose.
-   Examples: "CUSTOM MADE," "PACKED WITH INTENT," a fragile symbol,
    tape strip, box icon, seal, or die-cut label.
-   Use a 1px--2px contrasting outline.
-   Allow slight rotation and overlap.
-   Decorative elements must not cover navigation, product details, form
    labels, or interactive controls.
-   Mark purely decorative elements as hidden from assistive technology.

### 7.10 Service list item

-   Present service name, concise explanation, and optional index or
    small symbol.
-   Prefer editorial rows or a compact list over four identical
    oversized cards.
-   Use divider lines or alternating accent details to organize the
    list.
-   Keep descriptions short and specific.

### 7.11 Marquee / announcement strip

-   Optional full-bleed band.
-   Use a high-contrast solid fill and uppercase compact text.
-   Suitable messages: "PACKAGING WITH PERSONALITY," "DESIGNED TO BE
    REMEMBERED," or other approved brand statements.
-   Motion is optional; if animated, provide a pause/ reduced-motion
    alternative and do not make essential information available only
    through motion.
-   Avoid excessive repeated marquees.

### 7.12 Inquiry form fields

Fields: Full Name, Email Address, Business or Brand Name, Packaging
Requirement, and Project Description.

-   Clear visible labels; do not rely on placeholder text as the only
    label.
-   Use dark or light field surfaces with a strong contrasting border.
-   Rounded 12--16px corners.
-   Provide clear focus, invalid, and success states.
-   Keep field spacing consistent.
-   Error messages must explain how to correct the issue.
-   Submit button uses the primary CTA treatment.
-   Do not claim an inquiry has been sent unless the backend actually
    processes it.

### 7.13 Footer

-   Strong closing brand statement.
-   Links to Home, Products, and Studio.
-   Confirmed business contact details only.
-   Location: Kalibo, Aklan, Philippines.
-   Copyright line.
-   Use a black or contrasting full-bleed section with expressive
    typography, but keep utility links easy to scan.

### 7.14 Admin interface components

The admin interface is a functional utility area, not a public brand
showcase.

-   Retain the same palette and typography.
-   Use a calmer, more compact layout than the public pages.
-   Prioritize readable tables, form labels, status messages, and action
    buttons.
-   Use consistent form controls and visible focus states.
-   Use clear Create, Edit, and Delete actions.
-   Confirm destructive actions.
-   Avoid decorative stickers, giant headlines, marquees, and
    overlapping imagery in admin workflows.

------------------------------------------------------------------------

## 8. Decorative and Graphic Language

### 8.1 Studio OBRAHON graphic vocabulary

Create a recognizable collection of packaging-inspired graphic details:

-   Die-cut sticker silhouettes.
-   Product labels and tags.
-   Shipping and handling symbols.
-   Packaging tape strips.
-   Box outlines and folded carton forms.
-   Seals and circular stamps.
-   Paper tabs and cutout corners.
-   Registration marks and print alignment details.
-   Abstract folded-paper shapes.
-   Oversized typographic labels.

### 8.2 Signature motif

The Studio OBRAHON signature motif should be **the expressive packaging
label / folded-packaging composition**, not SLUSH's inflatable ribbon.

Possible recurring treatments:

1.  A large die-cut label overlapping a product image.
2.  A folded strip of printed tape crossing a section edge.
3.  A box or sleeve mockup partially extending beyond its image frame.
4.  A bold circular seal attached to a product composition.
5.  A rotated typographic tag with a short studio phrase.

Choose one or two recurring motifs and repeat them consistently. Do not
use every motif in every section.

### 8.3 Placement rules

-   Anchor a sticker or label to the object or message it describes.
-   Use slight rotation, generally within approximately -8° to +8°.
-   Avoid random confetti placement.
-   Keep important text unobstructed.
-   Ensure decorative overlaps do not create horizontal scrolling.
-   Recompose decorative layers on mobile rather than merely shrinking
    them.

------------------------------------------------------------------------

## 9. Imagery and Art Direction

### 9.1 Image subject matter

Prioritize imagery related to the actual services and products:

-   Custom packaging boxes.
-   Printed labels and stickers.
-   Packaging sleeves.
-   Paper bags and wraps.
-   Branded product presentation.
-   Packaging mockups.
-   Material and print details.
-   Close-up textures, folds, edges, and finishes.
-   Creative studio process imagery, when available.

### 9.2 Photography direction

-   Use art-directed compositions rather than generic office stock
    photography.
-   Favor strong silhouettes and clear packaging details.
-   Use controlled lighting and deliberate shadows in the photography
    itself.
-   Compose images to leave room for labels or typography where
    appropriate.
-   Keep a coherent image treatment across product records.
-   Do not use an image that misrepresents the product being described.

### 9.3 Image ratios

  Context                  Suggested ratio
  ------------------------ -------------------------
  Featured hero object     Flexible / art-directed
  Product catalog          4:5 or 1:1
  Wide editorial section   16:9 or 2:1
  Small supporting image   1:1
  Detail crop              3:2 or 4:3

### 9.4 Image behavior

-   Use responsive image sizing.
-   Provide meaningful alt text for informative images.
-   Use empty alt text for purely decorative images.
-   Lazy-load below-the-fold imagery.
-   Avoid oversized source files.
-   Use `object-fit` deliberately.
-   Preserve product proportions when showing isolated mockups.

------------------------------------------------------------------------

## 10. Motion and Interaction Philosophy

### 10.1 Overall approach

Motion should make the interface feel responsive and tactile, not turn
it into an animation showcase.

Use simple CSS transitions and small amounts of vanilla JavaScript. Do
not require a motion library for basic hover and reveal behavior.

### 10.2 Motion tokens

  --------------------------------------------------------------------------------
  Token                                                Value Use
  --------------------- ------------------------------------ ---------------------
  `--motion-fast`                                      140ms Small color and
                                                             opacity changes

  `--motion-base`                                      220ms Button and card
                                                             transitions

  `--motion-slow`                                      360ms Larger visual
                                                             transitions

  `--ease-standard`         `cubic-bezier(0.2, 0.7, 0.2, 1)` General UI movement

  `--ease-springy`        `cubic-bezier(0.2, 0.85, 0.25, 1)` Subtle playful object
                                                             movement
  --------------------------------------------------------------------------------

### 10.3 Approved interactions

-   Button color and outline transitions.
-   Slight product-card image scale on hover.
-   Small sticker rotation or positional shift.
-   Subtle navigation state changes.
-   Simple mobile navigation open/close.
-   Optional restrained section reveal.
-   Optional marquee with reduced-motion fallback.

### 10.4 Motion restrictions

-   Do not animate every decorative object.
-   Do not use continuous movement that competes with reading.
-   Do not delay access to page content behind an intro animation.
-   Do not make hover the only way to reveal essential information.
-   Respect `prefers-reduced-motion`.
-   Keep transitions short and purposeful.

------------------------------------------------------------------------

## 11. Page-Level Visual Direction

The public website contains exactly three primary pages: **Home,
Products, and Studio**. Admin login and product management are protected
utility routes, not additional public pages.

### 11.1 Home

**Goal:** introduce the studio, communicate its point of view, and
direct visitors to the catalog or inquiry.

Recommended composition:

1.  **Navigation:** wordmark, Home / Products / Studio, Start a Project.
2.  **Hero:** oversized headline, concise supporting copy, one dominant
    packaging visual, and one or two clear actions. Use one packaging
    label or tape graphic as a signature accent.
3.  **Studio statement:** a short explanation of the belief that
    packaging is part of a product's identity.
4.  **Services overview:** concise editorial list of Custom Packaging
    Design, Branding Services, Packaging Production, and Special
    Packaging Projects.
5.  **Selected products:** a small preview of database-driven product
    records; avoid a long repeated showcase.
6.  **Closing CTA:** expressive statement and link to the Studio inquiry
    section.
7.  **Footer:** shared public footer.

The hero should be memorable but not so complex that the core message
becomes difficult to understand.

### 11.2 Products

**Goal:** present the database-driven catalog clearly and make it easy
to inquire.

Recommended composition:

1.  Shared navigation.
2.  Large page headline and concise catalog introduction.
3.  Product catalog sourced from the MySQL `products` table.
4.  Each product displays image, name, category, description, and price
    or starting price when confirmed.
5.  Product inquiry action links to the Studio inquiry section.
6.  A compact closing CTA and shared footer.

Use a playful editorial arrangement for featured items, but keep the
full catalog easy to scan. Do not add cart, checkout, payment, customer
accounts, or order tracking unless the project scope is explicitly
changed.

### 11.3 Studio

**Goal:** explain who the studio is, what it offers, how it works, and
how a visitor can start a project.

Recommended composition:

1.  Shared navigation.
2.  About Studio OBRAHON statement.
3.  Service list with concise explanations.
4.  Creative process, presented as a clear sequence.
5.  Indicative pricing range, clearly labeled as dependent on project
    requirements.
6.  Project inquiry form.
7.  Shared footer.

Use typography and packaging-inspired graphic details to make the page
expressive, but keep pricing and inquiry information straightforward.

### 11.4 Admin utility area

-   Separate login and protected product-management routes.
-   Consistent brand colors and typography.
-   Compact, functional layouts.
-   Readable product table and forms.
-   No unnecessary visual effects or decorative collage elements.

------------------------------------------------------------------------

## 12. Accessibility and Responsive Rules

### 12.1 Accessibility

-   Maintain sufficient text contrast; verify every accent/text
    combination.
-   Do not place small white text on Aqua or small white text on Orange
    without contrast verification.
-   Provide visible keyboard focus states.
-   Use semantic HTML landmarks and heading order.
-   Associate every form field with a visible label.
-   Provide useful alt text for informative product images.
-   Mark decorative graphics as hidden from assistive technology.
-   Ensure all interactive elements work by keyboard.
-   Use clear error and success messages.
-   Do not communicate state through color alone.
-   Respect reduced-motion preferences.

### 12.2 Responsive rules

**Desktop** - Allow oversized typography and more expressive overlap. -
Use asymmetrical multi-column composition. - Keep large images and
labels within the viewport.

**Tablet** - Reduce the number of overlapping elements. - Use simpler
two-column or stacked arrangements. - Reduce display type and section
spacing.

**Mobile** - Stack content in a clear reading order. - Reduce headline
scale using `clamp()`. - Remove or reposition decorative overlaps that
interfere with content. - Keep buttons comfortably tappable. - Use a
compact mobile navigation. - Ensure product cards remain readable. -
Prevent horizontal overflow. - Do not use fixed-height sections that
clip content.

### 12.3 Reduced motion

When `prefers-reduced-motion: reduce` is enabled:

-   Disable nonessential marquee animation.
-   Remove large parallax or scroll-based movement.
-   Remove decorative object motion.
-   Keep state changes immediate and understandable.

------------------------------------------------------------------------

## 13. CSS Design Tokens

The following is the canonical starting token set for the
implementation. If a component needs a new token, add it here rather
than scattering unexplained values throughout the stylesheet.

``` css
:root {
  /* Brand palette — fixed values */
  --color-pitch-black: #000000;
  --color-white: #FFFFFF;
  --color-violet: #AC58E9;
  --color-aqua: #64DBE8;
  --color-energetic-orange: #FF6D04;

  /* Semantic colors */
  --color-bg: var(--color-pitch-black);
  --color-surface-dark: var(--color-pitch-black);
  --color-surface-light: var(--color-white);
  --color-text-on-dark: var(--color-white);
  --color-text-on-light: var(--color-pitch-black);
  --color-accent-primary: var(--color-violet);
  --color-accent-secondary: var(--color-aqua);
  --color-accent-attention: var(--color-energetic-orange);
  --color-border-dark: var(--color-pitch-black);
  --color-border-light: var(--color-white);
  --color-text-muted-dark: rgba(255, 255, 255, 0.72);
  --color-text-muted-light: rgba(0, 0, 0, 0.68);

  /* Typography */
  --font-display: "Anton", "Arial Narrow", Impact, sans-serif;
  --font-body: "Inter", "Helvetica Neue", Arial, sans-serif;

  --font-weight-regular: 400;
  --font-weight-medium: 500;
  --font-weight-semibold: 600;
  --font-weight-bold: 700;
  --font-weight-black: 900;

  --text-caption: 0.75rem;
  --text-body: 1rem;
  --text-body-lg: 1.125rem;
  --text-subheading: clamp(1.5rem, 2.2vw, 2rem);
  --text-heading-sm: clamp(2rem, 3.2vw, 3rem);
  --text-heading: clamp(2.75rem, 5vw, 5rem);
  --text-display: clamp(4rem, 9vw, 9rem);
  --text-display-xl: clamp(4.5rem, 13vw, 12.5rem);

  --leading-tight: 0.84;
  --leading-heading: 1.02;
  --leading-body: 1.55;
  --leading-caption: 1.4;

  --tracking-display: -0.04em;
  --tracking-body: 0;
  --tracking-label: 0.07em;

  /* Spacing — 4px base unit */
  --space-1: 4px;
  --space-2: 8px;
  --space-3: 12px;
  --space-4: 16px;
  --space-5: 20px;
  --space-6: 24px;
  --space-7: 28px;
  --space-8: 32px;
  --space-10: 40px;
  --space-12: 48px;
  --space-15: 60px;
  --space-20: 80px;
  --space-24: 96px;
  --space-32: 128px;
  --space-40: 160px;

  /* Layout */
  --container-max: 1440px;
  --container-gutter: clamp(18px, 4vw, 72px);
  --section-space: clamp(48px, 8vw, 128px);
  --card-padding: 24px;
  --content-measure: 68ch;

  /* Radii */
  --radius-nav: 999px;
  --radius-pill: 999px;
  --radius-badge: 999px;
  --radius-card: 20px;
  --radius-card-large: 32px;
  --radius-image: 20px;
  --radius-field: 14px;
  --radius-icon: 14px;

  /* Borders */
  --border-thin: 1px;
  --border-strong: 2px;
  --border-sticker: 2px;

  /* Motion */
  --motion-fast: 140ms;
  --motion-base: 220ms;
  --motion-slow: 360ms;
  --ease-standard: cubic-bezier(0.2, 0.7, 0.2, 1);
  --ease-springy: cubic-bezier(0.2, 0.85, 0.25, 1);

  /* Layering */
  --z-base: 1;
  --z-decoration: 2;
  --z-content: 3;
  --z-header: 20;
  --z-menu: 30;
  --z-modal: 50;

  /* Breakpoints — reference values for media queries:
     mobile: 767px
     tablet: 1023px
     desktop: 1024px
     wide: 1440px
  */
}

/* Example responsive container */
.container {
  width: min(
    calc(100% - (var(--container-gutter) * 2)),
    var(--container-max)
  );
  margin-inline: auto;
}

/* Example display heading */
.display-heading {
  font-family: var(--font-display);
  font-size: var(--text-display-xl);
  font-weight: var(--font-weight-black);
  line-height: var(--leading-tight);
  letter-spacing: var(--tracking-display);
  text-transform: uppercase;
}

/* Example primary action */
.button-primary {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  min-height: 48px;
  padding: 12px 22px;
  border: var(--border-thin) solid var(--color-energetic-orange);
  border-radius: var(--radius-pill);
  background: var(--color-energetic-orange);
  color: var(--color-pitch-black);
  font: var(--font-weight-bold) 0.875rem/1 var(--font-body);
  letter-spacing: 0.02em;
  text-decoration: none;
  transition:
    background var(--motion-base) var(--ease-standard),
    color var(--motion-base) var(--ease-standard),
    transform var(--motion-base) var(--ease-standard);
}

.button-primary:hover {
  transform: translateY(-2px);
}

.button-primary:focus-visible {
  outline: 3px solid var(--color-aqua);
  outline-offset: 3px;
}

@media (max-width: 767px) {
  :root {
    --section-space: 56px;
    --card-padding: 20px;
  }
}

@media (prefers-reduced-motion: reduce) {
  *,
  *::before,
  *::after {
    scroll-behavior: auto !important;
    animation-duration: 0.01ms !important;
    animation-iteration-count: 1 !important;
    transition-duration: 0.01ms !important;
  }
}
```

The tokens above are a starting implementation contract. Use the same
variables in all page stylesheets. Do not create a competing palette or
redefine brand colors locally.

------------------------------------------------------------------------

## 14. Design Do's and Don'ts

### Do

-   Use Pitch Black as the primary visual foundation.
-   Use Violet and Aqua to create distinct, deliberate section moments.
-   Use Energetic Orange selectively for the highest-priority action or
    a small visual punctuation.
-   Use large, expressive headlines with responsive scaling.
-   Create asymmetrical editorial layouts with a clear reading order.
-   Use packaging-inspired stickers, tags, seals, tape, and folded
    shapes.
-   Use real product imagery and carefully art-directed mockups.
-   Keep interactive elements clearly identifiable.
-   Reuse tokens and component patterns across all three pages.
-   Simplify the collage on mobile.
-   Preserve the brand palette exactly.

### Don't

-   Do not import SLUSH's palette or signature ribbon.
-   Do not turn the site into a generic SaaS landing page.
-   Do not use every accent color in every section.
-   Do not use gradients as a default background treatment.
-   Do not add random stickers merely to fill empty space.
-   Do not overlap decorative objects with important content or
    controls.
-   Do not repeat the same card grid in every section.
-   Do not use giant display type for long paragraphs.
-   Do not add excessive shadows, glassmorphism, or glow effects.
-   Do not sacrifice readability for visual novelty.
-   Do not invent business contact details, product prices, or service
    claims.
-   Do not add unapproved public pages or unnecessary e-commerce
    functionality.

------------------------------------------------------------------------

## 15. AI Implementation Prompt Guide

Any AI coding agent working on Studio OBRAHON must treat this file as
the authoritative design system.

### 15.1 Global implementation instruction

> Build the Studio OBRAHON interface using `DESIGN.md` as the single
> source of truth for colors, typography, spacing, shapes, components,
> imagery, motion, and responsive behavior. Preserve the exact brand
> colors: Pitch Black `#000000`, White `#FFFFFF`, Violet `#AC58E9`, Aqua
> `#64DBE8`, and Energetic Orange `#FF6D04`. Interpret the
> SLUSH-inspired direction through oversized editorial typography,
> sticker-like packaging graphics, rounded outlined components,
> asymmetrical composition, and full-bleed color panels. Do not copy
> SLUSH's palette, logo, or inflatable ribbon motif. Use packaging
> labels, tape, seals, folded paper, and box forms as Studio OBRAHON's
> own visual language. Keep the result expressive but readable,
> responsive, and practical for HTML, CSS, vanilla JavaScript, PHP, and
> MySQL.

### 15.2 Example component prompts

**1. Hero section**

> Create a dark-first Studio OBRAHON hero. Use a Pitch Black full-bleed
> background, oversized responsive display typography in White, and a
> short supporting statement in the body font. Place one large packaging
> mockup to the right or behind the headline, with a Violet or Aqua
> label graphic overlapping the composition. Use Energetic Orange for
> the primary Start a Project action only. The composition should be
> asymmetrical and poster-like, but the headline and actions must remain
> readable on mobile.

**2. Navigation**

> Build a reusable Studio OBRAHON header with the wordmark, Home,
> Products, and Studio links, plus a Start a Project CTA. Use a compact
> pill/capsule treatment, clear contrast, and a visible focus state.
> Keep the desktop header minimal. On mobile, collapse the links into an
> accessible menu. Use the shared design tokens; do not invent new
> colors or radii.

**3. Product card**

> Create a reusable product card for the Studio OBRAHON catalog. Show a
> consistent product image, category sticker, product name, concise
> description, optional confirmed price, and inquiry link. Use a rounded
> surface with a deliberate contrasting border. The card must accept
> dynamic product data from PHP/MySQL and must not contain hardcoded
> sample product details.

**4. Sticker label**

> Create a decorative packaging-label element using the Studio OBRAHON
> palette. Use a solid Violet, Aqua, White, or Orange fill, a
> contrasting 1--2px outline, compact bold type, and a slight rotation.
> The label should look like a physical die-cut packaging sticker. Keep
> it anchored to a related image or headline and mark purely decorative
> instances as hidden from assistive technology.

**5. Services list**

> Create an editorial services section with a large display heading and
> four concise service rows: Custom Packaging Design, Branding Services,
> Packaging Production, and Special Packaging Projects. Use strong
> typography, clear separators, and small packaging-inspired graphic
> details. Avoid four generic identical feature cards.

**6. Inquiry form**

> Create an accessible project inquiry form using the Studio OBRAHON
> design tokens. Include visible labels for Full Name, Email Address,
> Business or Brand Name, Packaging Requirement, and Project
> Description. Use high-contrast fields, rounded corners, visible focus
> and error states, and the primary CTA treatment for submission. Do not
> claim submission succeeded unless the backend confirms it.

**7. Footer**

> Create a full-bleed Studio OBRAHON footer with a bold closing
> statement, links to Home, Products, and Studio, confirmed contact
> information, Kalibo, Aklan, Philippines, and a copyright line. Use
> expressive typography and one restrained packaging-label motif. Keep
> all utility information readable and accessible.

**8. Product catalog section**

> Build a responsive Products page section that reads product records
> from the existing MySQL-backed PHP data source. Use a consistent
> catalog layout with product imagery, category labels, names,
> descriptions, optional confirmed prices, and inquiry actions.
> Introduce one or two editorial layout variations for featured items,
> but preserve scanability and avoid unnecessary showcase repetition.

### 15.3 Implementation guardrails

-   Read this `DESIGN.md` before writing or modifying front-end code.
-   Reuse the existing project structure and stack; do not introduce a
    framework without approval.
-   Define and use CSS custom properties for design tokens.
-   Keep shared navigation, footer, buttons, cards, and form controls
    reusable.
-   Keep product content database-driven.
-   Do not invent content that is not present in the approved project
    proposal or confirmed by the project owner.
-   Do not add new public pages, shopping cart, checkout, payment, or
    customer-account features.
-   Do not redesign the brand palette.
-   Do not generate random decorative assets that conflict with the
    packaging-inspired visual language.
-   Check desktop, tablet, and mobile layouts before considering a page
    complete.
-   Verify contrast, keyboard access, focus states, and reduced-motion
    behavior.

------------------------------------------------------------------------

## Final Design Statement

**Studio OBRAHON is a playful, expressive creative packaging studio with
a bold dark-first digital identity.**

Its visual language borrows the compositional confidence of
SLUSH---oversized typography, rounded controls, sticker-book details,
collage-like asymmetry, and full-bleed color sections---then rebuilds
those ideas around Studio OBRAHON's own packaging-inspired graphic
vocabulary and established palette.

The result should feel tactile, memorable, contemporary, and
unmistakably Studio OBRAHON: **a creative studio identity, not a
template.**
