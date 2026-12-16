# Design system

**Live style guide:** open [`/design-system`](http://localhost:8000/design-system) while the app is running (`composer dev`). It shows every color, text preset, spacing step and radius, and every component in its states. The light / dark toggle in its header switches the whole page, so you can check both themes. The page is [`resources/views/design-system.blade.php`](../resources/views/design-system.blade.php), and its route is only registered outside production. When you add a token or component, add it to that page too. Write classes out in full there (for example `'bg-violet'`), because Tailwind can't detect class names built from pieces.

The DevJobs design tokens live in the `@theme` block of [`resources/css/app.css`](../resources/css/app.css). Tailwind CSS v4 turns each token into utility classes, so use the classes in Blade views instead of hard-coding hex values or pixel sizes.

Tailwind only outputs a token's CSS variable once a class or `var(--…)` in the source uses it, so an unused token won't appear in the built CSS.

## Colors

| Token | Hex | Example classes |
| --- | --- | --- |
| `midnight` | `#121721` | `bg-midnight`, `text-midnight` |
| `very-dark-blue` | `#19202D` | `bg-very-dark-blue` |
| `dark-grey` | `#6E8098` | `text-dark-grey` |
| `grey` | `#9DAEC2` | `text-grey`, `border-grey` |
| `light-grey` | `#F4F6F8` | `bg-light-grey` |
| `violet` | `#5964E0` | `bg-violet`, `text-violet` |
| `light-violet` | `#939BF4` | `hover:bg-light-violet` |

- Black and white use Tailwind's built-in `black` and `white`.
- `grey` is spelled with an "e" so it doesn't get mixed up with Tailwind's built-in `gray-*` scale.
- `violet` works alongside Tailwind's built-in `violet-*` scale: `bg-violet` is the brand color and `bg-violet-500` is still Tailwind's.

### Flux accent

[Flux](https://fluxui.dev), the Livewire UI component library, takes its accent color from these variables. They point at the brand violet:

| Variable | Used for | Light mode | Dark mode |
| --- | --- | --- | --- |
| `--color-accent` | Primary buttons, focus rings | `violet` | `violet` |
| `--color-accent-content` | Accent text, links | `violet` | `light-violet` |
| `--color-accent-foreground` | Text on accent backgrounds | `white` | `white` |

Dark mode uses `light-violet` for text because `violet` on `very-dark-blue` is only about 3.4:1 contrast, which fails WCAG AA for body text. White on `violet` is 4.85:1, which passes.

## Typography

The font is **Kumbh Sans**, set as `--font-sans`, so it's the default for the whole app. [`vite.config.js`](../vite.config.js) loads it through the Laravel Vite plugin's `bunny()` helper (weights 400, 500, 600, 700). The files download at build time and are served from the app itself.

Each preset class sets font size, line height and font weight together:

| Class | Size | Line height | Weight | Typical use |
| --- | --- | --- | --- | --- |
| `text-preset-1` | 28px | 125% | 700 | Page titles |
| `text-preset-2` | 24px | 125% | 700 | Section headings |
| `text-preset-3` | 20px | 125% | 700 | Card titles |
| `text-preset-4-bold` | 16px | 125% | 700 | Labels, buttons |
| `text-preset-4` | 16px | 162.5% | 400 | Body copy |
| `text-preset-5` | 14px | 120% | 700 | Small headings |

```blade
<h1 class="text-preset-1 text-midnight dark:text-white">Senior Software Engineer</h1>
<p class="text-preset-4 text-dark-grey">We're looking for…</p>
```

To override part of a preset, add the utility next to it. It takes precedence: `text-preset-3 font-medium`, `text-preset-4 leading-tight`.

## Spacing

Spacing is based on a 4px unit, set as `--spacing: 0.25rem`. Every Tailwind spacing class (`p-*`, `m-*`, `gap-*`, `space-*`, `inset-*`, `w-*`, `h-*` and so on) is a multiple of it: the class number × 4px. So the design's scale doesn't need named tokens; use the class number from this table:

| Design value | Class number | Example classes |
| --- | --- | --- |
| 0px | `0` | `p-0`, `gap-0` |
| 4px | `1` | `p-1`, `gap-1` |
| 6px | `1.5` | `gap-1.5` |
| 8px | `2` | `p-2`, `gap-2` |
| 10px | `2.5` | `py-2.5` |
| 12px | `3` | `gap-3` |
| 16px | `4` | `p-4`, `gap-4` |
| 24px | `6` | `px-6`, `mb-6` |
| 30px | `7.5` | `gap-7.5` |
| 32px | `8` | `p-8`, `mt-8` |
| 40px | `10` | `py-10` |
| 44px | `11` | `mt-11` |
| 48px | `12` | `py-12`, `gap-12` |
| 56px | `14` | `px-14` |

Stick to these values so layouts match the design. Other numbers work in Tailwind (`p-5` = 20px), but they aren't in the design scale.

In custom CSS, use Tailwind's `--spacing()` function, for example `margin-top: --spacing(6);` for 24px.

Don't add named spacing tokens such as `--spacing-200`. They would clash with Tailwind's number scale: `p-200` would no longer mean 200 × 4px.

## Radius

| Design value | Class | Token |
| --- | --- | --- |
| 0px | `rounded-none` | none (built in) |
| 4px | `rounded-sm` | `--radius-sm` |
| 6px | `rounded-md` | `--radius-md` |
| 12px | `rounded-xl` | `--radius-xl` |
| 16px | `rounded-2xl` | `--radius-2xl` |
| 40px | `rounded-5xl` | `--radius-5xl` (custom) |
| 100px (pill) | `rounded-full` | none (built in) |

- `sm`, `md`, `xl` and `2xl` already match Tailwind's defaults. They're declared in `app.css` anyway, so the design values stay put if Tailwind's defaults change. That has happened before: `rounded-sm` was 2px in Tailwind v3.
- `rounded-5xl` is the only new token. It continues Tailwind's naming after `4xl` (32px).
- The design's 100px radius means "fully rounded". `rounded-full` does the same and stays fully round at any element height.
- Corner and side variants work too: `rounded-t-xl`, `rounded-tl-5xl`, `rounded-s-md`.
- Tailwind's `rounded-xs`, `rounded-lg`, `rounded-3xl` and `rounded-4xl` aren't part of the design scale, so don't use them on DevJobs pages. Flux components use some of them internally, which is fine.

## Components

### Job listing card — `<x-job-listing-card>`

[`resources/views/components/job-listing-card.blade.php`](../resources/views/components/job-listing-card.blade.php)

```blade
<x-job-listing-card
    title="Senior Software Engineer"
    company="Scoot"
    location="United Kingdom"
    contract="Full Time"
    :posted-at="now()->subHours(5)"
    logo="/images/logos/scoot.svg"
    logo-background="#E99210"
    :href="route('jobs.show', $job)"
/>
```

| Prop | Required | Notes |
| --- | --- | --- |
| `title` | yes | `text-preset-3`, `very-dark-blue` (`white` in dark mode). At most 2 lines; longer titles are cut off with "…" and the full title shows on hover (`title` attribute). |
| `company` | yes | `text-preset-4`, `dark-grey` |
| `location` | yes | `text-preset-5`, `violet` |
| `contract` | yes | For example "Full Time" or "Part Time" |
| `posted-at` | yes | A date renders as a short relative time ("5h ago", "1w ago") in a `<time>` element. A string is shown as is. |
| `logo` | no | Image URL, centered in the 50×50 logo box. Without it, the company's first letter is shown. |
| `logo-background` | no | Brand color behind the logo (defaults to `violet`). On a light hex color, such as `#F2DECB`, the fallback letter is `very-dark-blue` instead of white. |
| `href` | no | Makes the whole card a link. Only linked cards get the hover state (title turns `dark-grey`) and a violet focus outline. |

Layout follows the design: a white (dark mode: `very-dark-blue`) `rounded-md` card with 32px side padding and a 50×50 `rounded-2xl` logo that sits half above the card (25px). The logo is followed by a 24px gap, then the details: 12px gaps within the meta block and 40px before the location. The details block always reserves room for a 2-line title (`min-h-31.5` = time 26 + 12 + title 2 × 25 + 12 + company 26 = 126px), so every card is the same height: 253px, or 278px including the logo overhang. That is 25px taller than the design's single-line card (228px). With a 1-line title, the spare space sits between the company and the location, so the title and company stay together. If you change the line heights of `text-preset-3` or `text-preset-4`, update that `min-h` too. A few geometry values (25px, 50px, 21px) aren't on the spacing scale. They use quarter-step classes (`mt-6.25`, `size-12.5`, `pb-5.25`) to match the design exactly. Extra classes passed to the component are merged onto the `<article>`.

### Company logo — `<x-company-logo>`

[`resources/views/components/company-logo.blade.php`](../resources/views/components/company-logo.blade.php)

```blade
<x-company-logo company="Scoot" :logo="$logoUrl" background="#E99210" class="size-12.5 rounded-2xl" />
```

The company's logo, centered on its brand color (`background`, `violet` if none). The caller sets the size and shape with `class`: the job listing card uses 50×50 `rounded-2xl`, and the job page's company card uses 140×140. Without a `logo`, the company's first letter is shown in `letter-class` (default `text-preset-3`). It's white, or `very-dark-blue` on a light hex color such as `#F2DECB`.

### Job listing — `<x-job-listing>`

[`resources/views/components/job-listing.blade.php`](../resources/views/components/job-listing.blade.php)

```blade
<x-job-listing :jobs="$jobs" empty="No jobs match your search." />
```

Renders the jobs as a list of cards in a grid: 1 column on mobile, 2 from `md` (768px), 3 from `lg` (1024px). Rows are 24px apart on mobile and 40px from `md` (`gap-y-6 md:gap-y-10`). Columns are 10px apart on tablet (`gap-x-2.5`, from the tablet design) and 30px from `lg` (`lg:gap-x-7.5`). Each job can be an array or an object, such as an Eloquent model, with `title`, `company`, `location`, `contract`, `posted_at`, and optionally `logo`, `logo_background` and `url`. With no jobs, it shows the `empty` message. All three layouts follow their designs.

### Site header — `<x-site-header>`

[`resources/views/components/site-header.blade.php`](../resources/views/components/site-header.blade.php)

```blade
<x-site-header>
    <x-search-filters :action="route('home')" />
</x-site-header>
```

The page header (design: "Header" on the desktop, tablet and mobile home designs): a `violet` band, 136px tall on mobile (`h-34`) and 160px from `md` (`md:h-40`), with three rounded shapes in white at 8% (515×457, `rounded-5xl`, rotated 12° and -35°). The shapes sit at fixed pixel offsets from the left edge (865px, 37px and -290px), as in both designs, so on tablet and mobile the right-hand one is out of view. On mobile the two left shapes sit 75px higher, as in the mobile design. From `md` up, its bottom-left corner is rounded by 100px (`rounded-bl-[100px]`; `rounded-bl-full` would give 160px on a band this tall). On top sit the white "devjobs" wordmark, linking home, and an `<x-theme-toggle>`, inside the 1110px content column (`max-w-277.5`, with 40px side padding on tablet), 44px from the top (32px on mobile, with 24px side padding). Whatever is in the slot comes 44px below that row (32px on mobile), so the 80px search filters hang 40px below the band, as designed. The band looks the same in both themes.

The wordmark is text for now (32px bold Kumbh Sans); swap in the design's SVG logo when it's exported.

Before the theme toggle sit account links, which aren't in the designs: **Log in** (white `text-preset-4-bold`) and a **Try the demo** button (32px tall, white with `violet` text) for guests, or **Dashboard** when signed in. With demo mode off the button is **Sign up**. On mobile there's no room for text, so one 24px account icon links to the login page (which also offers the demo) or the dashboard. Everything stays 32px tall or less, so the row keeps its designed height. Pass `:account-links="false"` to leave them out, as the account pages do.

### Theme toggle — `<x-theme-toggle>`

[`resources/views/components/theme-toggle.blade.php`](../resources/views/components/theme-toggle.blade.php)

```blade
<x-theme-toggle />
```

The light / dark switch for the header (design: "Light - Dark Toggle Button"): a white sun icon (20px), a 48×24 white `rounded-full` track with a 14px `violet` knob, and a white moon icon (12px), 16px apart. Its icons are white, so put it on a dark background such as the header.

| State | Knob |
| --- | --- |
| Light mode | Left (6px in) |
| Dark mode | Right (slides 22px, `translate-x-5.5`) |
| Hover, either mode | `light-violet` |

- It's a `<button role="switch">` named "Dark mode", with `aria-checked` showing whether dark mode is on. Keyboard focus shows a white outline.
- Clicking it saves "light" or "dark" in the same place as Settings → Appearance (Flux's `flux.appearance` in local storage). To follow the operating system again, choose "System" in Settings → Appearance.
- The knob position comes from the `.dark` class on `<html>` (`dark:translate-x-5.5`), so it's right before any JavaScript runs. A small script, output once per page, handles clicks and keeps `aria-checked` in sync with any appearance change, including ones made elsewhere.
- It works on plain Blade pages and on Livewire pages that load Flux's JavaScript, which replaces the appearance helper with its own store.
- The knob slides in 200ms, or instantly if the user prefers reduced motion.

### Button — `<x-button>`

[`resources/views/components/button.blade.php`](../resources/views/components/button.blade.php)

```blade
<x-button>Load More</x-button>
<x-button type="submit">Search</x-button>
<x-button variant="secondary" :href="$job->company_url">Company Site</x-button>
```

| Variant | Design | Default | Hover |
| --- | --- | --- | --- |
| `primary` (default) | Button Style 1 | `violet`, white text | `light-violet` |
| `secondary` | Button Style 2 | `violet` at 10%, `violet` text | `violet` at 35% |
| `secondary` in dark mode | Button Style 3 | `white` at 10%, white text | `white` at 25% |

Both use `text-preset-4-bold` and `rounded-md`, with the design's padding: 12px × 32px for primary (44px tall) and 14px × 20px for secondary (48px tall). The design names the second state "Active"; it's used as the hover state here.

- With `href`, it renders a link (`<a>`); otherwise a `<button>`. Buttons default to `type="button"`, so pass `type="submit"` inside forms.
- Extra attributes and classes are merged onto the element, for example `class="w-full"`.
- An unknown `variant` throws an error, so typos show up right away.
- Keyboard focus shows a 2px violet outline.

White text on `light-violet` (the primary hover) is only about 2.6:1 contrast. That's what the design specifies; it's acceptable for a brief hover state but don't use `light-violet` as a resting button color.

### Search filters — `<x-search-filters>`

[`resources/views/components/search-filters.blade.php`](../resources/views/components/search-filters.blade.php)

```blade
<x-search-filters :action="route('home')" />
```

A GET form (`role="search"`) with three filters and a Search button. It submits `title`, `location` and `full_time` (`1` when checked), so a search is a shareable URL such as `/?title=engineer&full_time=1`.

| Prop | Default | Notes |
| --- | --- | --- |
| `action` | current URL | Where the form submits |
| `title` | `?title=` from the request | Value of the title field |
| `location` | `?location=` from the request | Value of the location field |
| `full-time` | `?full_time=` from the request | Whether "Full Time Only" is ticked |

Because the fields fill themselves from the query string, the filters stay filled in after a search. Leaving out a prop or passing `null` both mean "use the query string"; pass `""` (or `:full-time="false"`) to force a field empty. Extra attributes, such as classes or `wire:` attributes, go on the `<form>`.

From `md` (768px) up, the filters are a white `rounded-md` bar, 80px tall. The title field takes the free space, then come the location field, the full-time checkbox and the button. 1px dividers in `dark-grey` at 20% (`border-dark-grey/20`) separate the three parts.

| Part | Tablet (`md`, 768–1023px) | Desktop (`lg`, 1024px and up) |
| --- | --- | --- |
| Title field | 24px side padding, placeholder "Filter by title…" | 32px left / 24px right padding, placeholder "Filter by title, companies, expertise…" |
| Location field | 216px wide (`md:w-54`), 24px side padding | 300px wide (`w-75`), 32px side padding |
| Checkbox | "Full Time", 24px after the divider | "Full Time Only", 32px after the divider |
| Button | 14px side padding (`md:max-lg:px-3.5`), 27px after the checkbox | 32px side padding, 32px after the checkbox |

The shorter placeholder comes from the input's `data-short-placeholder` attribute: a small script, output once per page, swaps it in below 1024px (tablet and mobile). Without JavaScript the full placeholder shows, cut off with "…". "Only" is hidden on tablet with `md:max-lg:hidden`, so there the checkbox is labelled "Full Time" for everyone, screen readers included.

On mobile (below 768px, design "Home - Mobile - Light") the bar is still 80px tall, with 16px padding, but holds only:

- the title field, without its icon, placeholder "Filter by title…";
- a 20×20 filter icon button ("More filters"), `dark-grey` (white in dark mode), `violet` on hover. Its tap area is extended to 44×44;
- 24px later, a 48×48 `violet` `rounded-md` Search button with a white search icon (`light-violet` on hover).

The filter button opens a modal `<dialog>` with the location field, a divider, the "Full Time Only" checkbox and a full-width Search button. It's up to 327px wide (24px from the screen edges), white (`very-dark-blue` in dark mode) and `rounded-md`, over a `black` at 50% backdrop. Escape or a tap outside closes it, and it closes by itself if the screen grows to 768px or more. The mobile design doesn't show this dialog, so its look is an assumption.

From `md` up, the same `<dialog>` gets `display: contents`, so its location field, checkbox and button are laid out inline in the bar. Each field exists only once in the form, whatever the screen size.

- **Fields:** `text-preset-4`, `very-dark-blue`. Placeholders are `very-dark-blue` at 50%, and the text cursor is `violet` (`caret-violet`). Each field has a visually hidden label for screen readers.
- **Icons:** violet search (24×24) and location pin (17×24) icons, drawn as inline SVG in the component.
- **Checkbox:** 24×24 `rounded-sm`, `very-dark-blue` at 10%. Checked: `violet` with a white tick. Hovering the checkbox or its label tints it `violet` at 25%.
- **Button:** a primary `<x-button type="submit">`.
- The checkbox and button show a violet focus outline for keyboard users. The text fields show the violet cursor when focused.

The hover colors are assumptions too; the reference only showed the four desktop states. For dark mode, see below.

### Form field — `<x-form-field>`

[`resources/views/components/form-field.blade.php`](../resources/views/components/form-field.blade.php)

```blade
<x-form-field name="email" type="email" label="Email address" required autocomplete="email" />
<x-form-field name="password" type="password" label="Password" viewable />
```

A label (`text-preset-5`), a 48px input and the field's first validation error, for the account pages (not in the designs). The input is white with a `very-dark-blue` 15% border, `rounded-md`, `text-preset-4` and a `violet` cursor. When focused, the border turns `violet` with a soft violet ring. With an error, the border and message are red. In dark mode the input is `midnight`, with a white 15% border.

- The value comes back from `old()` after a failed submit, except for passwords.
- `viewable` adds a Show/Hide button (`text-preset-5`, `violet`) inside password fields.
- An `aside` slot sits at the right of the label row, such as "Forgot password?".
- `type="textarea"` gives a multi-line box (pass `rows`), and `type="select"` a dropdown with a violet chevron, whose `<option>`s are the slot.
- `wire:model` and other attributes go on the control, so it works in Livewire forms too.
- Hints and errors are linked to the input with `aria-describedby`, and an error sets `aria-invalid`.

Red isn't a design token yet: the error state uses Tailwind's `red-500` (border) and `red-600` / `red-400` (text). Add a token if a design ever specifies it.

### Checkbox — `<x-checkbox>`

[`resources/views/components/checkbox.blade.php`](../resources/views/components/checkbox.blade.php)

```blade
<x-checkbox name="remember" label="Remember me" :checked="old('remember')" />
```

The search filters' checkbox as a component (24×24, `violet` when checked), with a regular `text-preset-4` label.

### Account pages

Log in, sign up, forgot and reset password, confirm password, verify email and the two-factor challenge share [`layouts/auth/simple`](../resources/views/layouts/auth/simple.blade.php). None of them is in the designs. The `<x-site-header>` band, without account links, has the page's card hanging over it, as the company card does on job pages. The card is white (`very-dark-blue` in dark mode), 460px wide at most (`max-w-115`), with 24px padding on mobile and 40px from `md`. Inside, `<x-auth-header>` shows a `text-preset-1` title over `text-preset-4` grey text, then `<x-form-field>`s, a full-width `<x-button>`, and a centered line linking to the other page. Log in and sign up end with `<x-demo-invite>`: a rule, a line and a secondary "Try the demo" button. For demo accounts, `<x-demo-notice>` opens every dashboard page: a `violet` 10% box saying their content is private and when it's deleted; their own job pages get a similar notice.

### Dashboard

The employer dashboard and the settings pages share [`layouts/app`](../resources/views/layouts/app.blade.php), and none of them is in the designs. It's the `<x-site-header>` band with [`<x-dashboard-menu>`](../resources/views/components/dashboard-menu.blade.php) in its `menu` slot, and the page on a white card hanging over the band, like the account pages.

- **Card width:** the full 1110px column for lists and settings, or the job page's 730px for forms (`#[Layout('layouts::app', ['width' => 'narrow'])]`).
- **Menu:** from `md`, the menu shows "Your jobs" and "Company" (white `text-preset-4-bold`, the current page underlined), the theme toggle, and a 32px white avatar with the user's initials in `violet`. The avatar opens an account menu: name and email, View job board, Settings and Log out. On mobile the page links move into that menu.
- **Your jobs:** rows in the job cards' style (time • contract, `text-preset-3` title, `violet` location), with secondary Edit and Delete buttons. Empty states are dashed boxes with a company logo, a short line and a primary button.
- **Company:** a live preview of the job page's company card above the form.
- **Settings:** violet tabs on the left (`violet` at 10% for the current page). Their forms are still Flux components, in the Flux accent violet.

### Error pages

[`<x-error-page>`](../resources/views/components/error-page.blade.php) is used by every view in [`resources/views/errors`](../resources/views/errors): 401, 403, 404, 419, 429, 500 and 503, with `4xx` and `5xx` for any other code. Like the account pages, it's the site header's band with a 460px card over it. The card shows the status code in `violet` (80px, 96px from `md`), a `text-preset-1` heading, a line in `dark-grey`, and a "Back to all jobs" button (401 adds "Log in").

They stay plain so they still work when the app doesn't: no account links (they'd look up the signed-in user, and a 404 from an unknown URL has no session), no Livewire or Flux scripts, and no database. Search engines are told not to index them. Preview each one from the design system's Pages section (`/design-system/errors/{code}`). With `APP_DEBUG=true`, a real 500 shows Laravel's debug page instead.

### Emails

Account emails use Laravel's mail template with the devjobs theme ([`themes/devjobs.css`](../resources/views/vendor/mail/html/themes/devjobs.css), set in `config/mail.php`): the wordmark on a violet band, then a white card with a `text-preset-2`-sized heading, `dark-grey` text and a violet "Button Style 1", on `light-grey`. Only the header, the message layout and the theme are published to `resources/views/vendor/mail`; Laravel's own copies cover the rest, including the plain-text version.

The wording for "Confirm your email" and "Reset your password" is in `AppServiceProvider::configureEmails()`. Preview both from the design system's Pages section (`/design-system/emails/{verify-email|reset-password}`).

Email clients are strict, so the theme avoids what they drop: no media queries (inlining removes them; don't write that word with an @ even in a comment, or the inliner removes the rules after it), no negative margins, and the font set on each element.

### Page titles and icon

[`partials/head`](../resources/views/partials/head.blade.php) builds every tab title as "{page} | devjobs" (the app name comes from `APP_NAME`), or "devjobs | Find developer jobs" on the home page. Job pages use "{title} at {company}", with the start of the job description as the search snippet.

The favicon is a white "d" on a `violet` tile with rounded corners: [`favicon.svg`](../public/favicon.svg) for modern browsers, with `favicon.ico` (16, 32 and 48px) and a square 180px `apple-touch-icon.png` (iOS rounds its corners) drawn from the same shapes. The browser's theme color is `violet`.

### Dark mode

Components follow the app appearance: Flux's `@fluxAppearance` (in `partials/head`) puts a `dark` class on `<html>` based on the user's Settings → Appearance choice or their system theme, and `dark:` classes apply under it. The header's `<x-theme-toggle>` switches between the two. On the job listing card, dark mode changes only two things (design: "Job Listing Card - Dark"):

| Part | Light | Dark |
| --- | --- | --- |
| Card background | `white` | `very-dark-blue` |
| Title | `very-dark-blue` | `white` |
| Title on hover | `dark-grey` | `dark-grey` |

The time, contract, company (`dark-grey`), location (`violet`) and logo colors are the same in both themes. Pages showing cards in dark mode use `midnight` as the background behind them.

On the search filters (design: "Search Filters - Dark"):

| Part | Light | Dark |
| --- | --- | --- |
| Bar background | `white` | `very-dark-blue` |
| Typed text | `very-dark-blue` | `white` |
| Placeholders | `very-dark-blue` at 50% | `white` at 50% |
| Checkbox (unchecked) | `very-dark-blue` at 10% | `white` at 10% |
| "Full Time Only" label | `very-dark-blue` | `white` |

The icons, dividers, text cursor, checked checkbox, hover tint and button are the same in both themes.

On buttons, only the `secondary` variant changes in dark mode (see [Button](#button--x-button)); `primary` is the same in both themes.

## Adding or changing tokens

1. Edit the `@theme` block in `resources/css/app.css`. Colors use `--color-<name>`, text presets use `--text-<name>` with optional `--text-<name>--line-height` and `--text-<name>--font-weight`, the spacing base unit is `--spacing`, and radii use `--radius-<name>`.
2. To change fonts, update the `bunny()` call in `vite.config.js` and `--font-sans` in `app.css`.
3. Run `npm run build` (or `npm run dev`) and update this document.
