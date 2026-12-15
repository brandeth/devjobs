# Design system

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

## Adding or changing tokens

1. Edit the `@theme` block in `resources/css/app.css`. Colors use `--color-<name>`, text presets use `--text-<name>` with optional `--text-<name>--line-height` and `--text-<name>--font-weight`, the spacing base unit is `--spacing`, and radii use `--radius-<name>`.
2. To change fonts, update the `bunny()` call in `vite.config.js` and `--font-sans` in `app.css`.
3. Run `npm run build` (or `npm run dev`) and update this document.
