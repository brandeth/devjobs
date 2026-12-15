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

## Adding or changing tokens

1. Edit the `@theme` block in `resources/css/app.css`. Colors use `--color-<name>`, and text presets use `--text-<name>` with optional `--text-<name>--line-height` and `--text-<name>--font-weight`.
2. To change fonts, update the `bunny()` call in `vite.config.js` and `--font-sans` in `app.css`.
3. Run `npm run build` (or `npm run dev`) and update this document.
