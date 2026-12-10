# Landing Page Style Guide

**Status:** Draft — DSN-01  
**Scope:** Public landing pages and landing components  
**Design reference:** Rui's landing page prototype

This guide documents the Civic Tech Moncton landing-page design system. It separates existing implementation details from proposed design standards that should be verified against Rui's prototype before being treated as final.

## 1. Design principles

- Use a consistent CTM blue colour palette.
- Keep landing-page typography distinct from the Auth, Member and Admin application theme.
- Use generous spacing and clear content hierarchy.
- Keep layouts responsive across mobile, tablet and desktop.
- Reuse consistent buttons, cards, section headings and media treatments.

## 2. Colour palette

The landing theme is defined in `resources/css/app.css`.

| Token | Hex value | Intended use |
|---|---|---|
| `ctm-navy` | `#1e3a8a` | Primary brand colour, headings and emphasis |
| `ctm-sky` | `#b9ddff` | Light blue backgrounds and footer |
| `ctm-sky-soft` | `#d6ecff` | Soft section backgrounds and accents |
| Tailwind `blue-600` | `#2563eb` | Primary actions and buttons |
| Tailwind slate colours | Tailwind defaults | Body text, muted text and borders |

### Usage

- Use CTM navy for prominent brand elements.
- Use CTM sky and sky-soft for backgrounds and supporting sections.
- Use blue-600 for interactive primary actions.
- Use slate colours for readable body text and secondary information.
- Maintain sufficient contrast between text and backgrounds.

## 3. Typography

The landing theme defines these font tokens in `resources/css/app.css`:

| Token | Font family | Intended use |
|---|---|---|
| `font-display` | Inter | Headings and prominent display text |
| `font-lato` | Lato | Body text and supporting content |

### Recommended hierarchy

| Element | Recommended treatment |
|---|---|
| Hero heading | Large, bold display heading |
| Section heading | Bold display heading |
| Card heading | Semibold or bold heading |
| Body text | Regular Lato |
| Supporting text | Smaller, muted Lato |
| Eyebrow label | Small, bold, uppercase text |

Use Inter weights 700–900 for headings and Lato regular or italic for body content, as specified in DSN-01.

Responsive font sizes should scale down on smaller screens. Exact sizes should be confirmed against Rui's prototype.

**Implementation note:** `package.json` includes `@fontsource/inter` and `@fontsource/lato`, but the current `resources/css/app.css` imports only Noto Sans Variable. Confirm the Inter and Lato font imports before relying on these fonts in rendered pages.

## 4. Layout and spacing

Use Tailwind's responsive utilities and consistent content widths.

| Pattern | Recommended utility |
|---|---|
| Standard content width | `max-w-5xl` |
| Wide content width | `max-w-7xl` |
| Centered container | `mx-auto` |
| Horizontal page padding | `px-4 sm:px-6 lg:px-8` |
| Flexible section layout | `flex` or `grid` |
| Responsive columns | `grid-cols-1 md:grid-cols-2` |
| Consistent section spacing | `py-*` utilities |

Use generous vertical section padding and consistent gaps between related elements. Confirm exact spacing values against the prototype.

## 5. Components

### Primary button

Recommended treatment:

- Blue-600 background.
- White, bold text.
- Pill-shaped corners using `rounded-full`.
- Comfortable horizontal and vertical padding.
- Hover state using a darker blue.
- Visible keyboard focus state.

Existing example: the sign-in button in `resources/js/components/landing/site-header.tsx`.

### Call-to-action button

Use a more substantial CTA treatment where appropriate:

- `rounded-xl` corners.
- Clear visual contrast.
- Bold, readable text.
- Consistent hover and focus states.

Confirm the final CTA appearance against Rui's prototype.

### Section heading

Recommended structure:

1. Optional eyebrow label.
2. Main heading using Inter.
3. Short blue underline or accent bar.
4. Optional supporting description.

### Eyebrow label

Use small, bold, uppercase text to introduce a section or category. Maintain sufficient contrast and spacing from the main heading.

### Cards

Recommended card treatment:

- `rounded-2xl` corners.
- Subtle border.
- Light shadow.
- Consistent internal padding.
- Clear heading and body-text hierarchy.

### Media frames

Use consistent aspect ratios for image and video content. Images should fill their containers without distortion. Use appropriate cropping and rounded corners where the prototype specifies them.

Exact aspect ratios and image treatments remain to be confirmed.

## 6. Background treatments

### Tide texture

The existing `tide-bg` utility is defined in `resources/css/app.css`.

It uses:

- Slate-100 background.
- Slate-300 radial dots.
- `16px` background spacing.

Use this texture for the section specified by the landing design, currently associated with "What drives us".

## 7. Existing implementation examples

### Header

File: `resources/js/components/landing/site-header.tsx`

Existing patterns:

- Sticky positioning with `sticky top-0`.
- Translucent white background and `backdrop-blur-md`.
- `max-w-7xl` centered container.
- `h-20` header height.
- Responsive horizontal padding.
- Navigation hidden below the `md` breakpoint.
- Blue-600 pill-shaped sign-in button.

The component includes TODO comments for further visual polishing and mobile navigation.

### Footer

File: `resources/js/components/landing/site-footer.tsx`

Existing patterns:

- CTM sky background.
- Dark blue text.
- `max-w-5xl` centered content.
- `py-12` vertical padding.
- Responsive stacked and horizontal layouts.
- Social icons using consistent sizing.

The component still includes a TODO to align it with Rui's design.

### Placeholder sections

The following home sections currently use `SectionPlaceholder`:

- `hero-section.tsx`
- `what-drives-us-section.tsx`
- `final-cta-section.tsx`

Their final layouts and visual treatments must be implemented and checked against the prototype.

## 8. Responsive behaviour

Use Tailwind breakpoints consistently:

- Mobile: single-column layouts and simplified navigation.
- Tablet: introduce additional columns and horizontal arrangements where appropriate.
- Desktop: use wider content containers and full navigation.

Check that buttons, text, cards and media remain readable and usable at all screen sizes.

## 9. Prototype screenshots

The following screenshots from Rui's prototype illustrate the landing page's visual patterns and responsive layout.

**Screenshot status:** Five mobile screenshots added. Desktop-specific screenshots and any remaining design details can be added after further review.

### Homepage hero

![Homepage hero](images/01-home-hero.webp)

*Mobile hero layout featuring a bold navy heading, supporting text, and rounded media frame.*

### Volunteer page

![Volunteer page](images/02-volunteer-page.webp)

*Section heading with a blue underline, rounded image, descriptive text, and primary action button.*

### Content sections and tide background

![Tide background and cards](images/03-home-content-tide-bg.webp)

*Dotted tide background with an eyebrow label, prominent heading, and stacked content cards.*

### Events and final CTA

![Events and CTA](images/04-home-events-and-cta.webp)

*Upcoming events displayed with thumbnails and blue titles, followed by a centered registration CTA.*

### Homepage footer

![Homepage footer](images/05-home-footer.webp)

*Light-blue footer with navigation links, chapter branding, copyright information, and social links.*

## 10. Implementation notes and review
**Implementation note:** Inter and Lato are installed through `@fontsource/inter` and `@fontsource/lato` and configured for self-hosting through the Laravel Vite font plugin in `vite.config.ts`. Noto Sans Variable is imported separately in `resources/css/app.css` for the application UI.

Before treating this guide as final:

- Confirm each colour and font maps to an existing CSS/Tailwind token or propose a new token.
- Keep the landing theme separate from Auth, Member and Admin themes.
- Verify typography, spacing and component treatments against Rui's prototype.
- Request technical lead review and, ideally, Rui's design review.

**Related files:**
- `resources/css/app.css`
- `resources/js/components/landing/site-header.tsx`
- `resources/js/components/landing/site-footer.tsx`
- `resources/js/components/landing/home/`
