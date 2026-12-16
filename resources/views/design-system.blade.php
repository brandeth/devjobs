{{--
    Design system: a living style guide for the DevJobs tokens and components.
    Route: /design-system (not registered in production).

    Tailwind only generates classes it can find as complete strings in the source,
    so every class used in the loops below is written out in full.

    The page follows the app appearance (Flux's `.dark` class on <html>); the
    <x-theme-toggle> in the header switches it between light and dark.
--}}
@php
    $colors = [
        ['name' => 'Midnight', 'token' => 'midnight', 'hex' => '#121721', 'swatch' => 'bg-midnight'],
        ['name' => 'Very Dark Blue', 'token' => 'very-dark-blue', 'hex' => '#19202D', 'swatch' => 'bg-very-dark-blue'],
        ['name' => 'Dark Grey', 'token' => 'dark-grey', 'hex' => '#6E8098', 'swatch' => 'bg-dark-grey'],
        ['name' => 'Grey', 'token' => 'grey', 'hex' => '#9DAEC2', 'swatch' => 'bg-grey'],
        ['name' => 'Light Grey', 'token' => 'light-grey', 'hex' => '#F4F6F8', 'swatch' => 'bg-light-grey ring-1 ring-grey/40 ring-inset'],
        ['name' => 'White', 'token' => 'white', 'hex' => '#FFFFFF', 'swatch' => 'bg-white ring-1 ring-grey/40 ring-inset'],
        ['name' => 'Violet', 'token' => 'violet', 'hex' => '#5964E0', 'swatch' => 'bg-violet'],
        ['name' => 'Light Violet', 'token' => 'light-violet', 'hex' => '#939BF4', 'swatch' => 'bg-light-violet'],
    ];

    $type = [
        ['class' => 'text-preset-1', 'size' => '28px', 'leading' => '125%', 'weight' => 'Bold', 'sample' => 'Senior Software Engineer'],
        ['class' => 'text-preset-2', 'size' => '24px', 'leading' => '125%', 'weight' => 'Bold', 'sample' => 'Senior Software Engineer'],
        ['class' => 'text-preset-3', 'size' => '20px', 'leading' => '125%', 'weight' => 'Bold', 'sample' => 'Senior Software Engineer'],
        ['class' => 'text-preset-4-bold', 'size' => '16px', 'leading' => '125%', 'weight' => 'Bold', 'sample' => 'Senior Software Engineer'],
        ['class' => 'text-preset-4', 'size' => '16px', 'leading' => '162.5%', 'weight' => 'Regular', 'sample' => 'Scoot is looking for a Senior Software Engineer passionate about building approachable, innovative and user-first mobile applications.'],
        ['class' => 'text-preset-5', 'size' => '14px', 'leading' => '120%', 'weight' => 'Bold', 'sample' => 'United Kingdom'],
    ];

    $spacing = [
        ['px' => 0, 'step' => '0', 'bar' => 'w-0'],
        ['px' => 4, 'step' => '1', 'bar' => 'w-1'],
        ['px' => 6, 'step' => '1.5', 'bar' => 'w-1.5'],
        ['px' => 8, 'step' => '2', 'bar' => 'w-2'],
        ['px' => 10, 'step' => '2.5', 'bar' => 'w-2.5'],
        ['px' => 12, 'step' => '3', 'bar' => 'w-3'],
        ['px' => 16, 'step' => '4', 'bar' => 'w-4'],
        ['px' => 24, 'step' => '6', 'bar' => 'w-6'],
        ['px' => 30, 'step' => '7.5', 'bar' => 'w-7.5'],
        ['px' => 32, 'step' => '8', 'bar' => 'w-8'],
        ['px' => 40, 'step' => '10', 'bar' => 'w-10'],
        ['px' => 44, 'step' => '11', 'bar' => 'w-11'],
        ['px' => 48, 'step' => '12', 'bar' => 'w-12'],
        ['px' => 56, 'step' => '14', 'bar' => 'w-14'],
    ];

    $radii = [
        ['px' => '0px', 'class' => 'rounded-none', 'corner' => 'rounded-tl-none'],
        ['px' => '4px', 'class' => 'rounded-sm', 'corner' => 'rounded-tl-sm'],
        ['px' => '6px', 'class' => 'rounded-md', 'corner' => 'rounded-tl-md'],
        ['px' => '12px', 'class' => 'rounded-xl', 'corner' => 'rounded-tl-xl'],
        ['px' => '16px', 'class' => 'rounded-2xl', 'corner' => 'rounded-tl-2xl'],
        ['px' => '40px', 'class' => 'rounded-5xl', 'corner' => 'rounded-tl-5xl'],
        ['px' => '100px (pill)', 'class' => 'rounded-full', 'corner' => 'rounded-tl-full'],
    ];

    // A neutral placeholder mark to demonstrate the card's `logo` prop.
    $sampleLogo = 'data:image/svg+xml,'.rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><circle cx="8" cy="12" r="6" fill="#fff"/><circle cx="16" cy="12" r="6" fill="#fff" fill-opacity=".6"/></svg>');

    $sampleJobs = [
        ['title' => 'Senior Software Engineer', 'company' => 'Scoot', 'location' => 'United Kingdom', 'contract' => 'Full Time', 'posted_at' => now()->subHours(5), 'logo_background' => '#E99210', 'url' => '#listing'],
        ['title' => 'Haskell and PureScript Dev', 'company' => 'Blogr', 'location' => 'United States', 'contract' => 'Part Time', 'posted_at' => now()->subHours(20), 'logo_background' => '#E54D25', 'url' => '#listing'],
        ['title' => 'Midlevel Back End Engineer', 'company' => 'Vector', 'location' => 'Russia', 'contract' => 'Part Time', 'posted_at' => now()->subDay(), 'logo_background' => '#34353F', 'url' => '#listing'],
        ['title' => 'Senior Application Engineer', 'company' => 'Office Lite', 'location' => 'Japan', 'contract' => 'Full Time', 'posted_at' => now()->subDays(3), 'logo_background' => '#2F4FC7', 'url' => '#listing'],
        ['title' => 'Remote DevOps Engineer', 'company' => 'Pod', 'location' => 'Thailand', 'contract' => 'Part Time', 'posted_at' => now()->subDays(5), 'logo_background' => '#132034', 'url' => '#listing'],
        ['title' => 'Desktop Support Manager', 'company' => 'Creative', 'location' => 'Germany', 'contract' => 'Part Time', 'posted_at' => now()->subWeek(), 'logo_background' => '#4E1853', 'url' => '#listing'],
    ];

    $sections = ['colors' => 'Colors', 'typography' => 'Typography', 'spacing' => 'Spacing', 'radius' => 'Radius', 'components' => 'Components', 'pages' => 'Pages'];
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        @include('partials.head', ['title' => 'Design system'])
    </head>
    <body class="min-h-screen bg-white font-sans text-very-dark-blue antialiased dark:bg-very-dark-blue dark:text-white">
        <header class="bg-midnight text-white">
            <div class="mx-auto flex max-w-320 flex-wrap items-center justify-between gap-6 px-6 py-12 md:px-10">
                <p class="text-preset-1">devjobs <span class="font-normal text-grey">design system</span></p>
                <div class="flex flex-wrap items-center gap-x-10 gap-y-6">
                    <nav aria-label="Sections">
                        <ul class="flex flex-wrap gap-x-6 gap-y-2 text-preset-4-bold">
                            @foreach ($sections as $id => $label)
                                <li><a href="#{{ $id }}" class="text-grey transition-colors hover:text-white">{{ $label }}</a></li>
                            @endforeach
                        </ul>
                    </nav>
                    <x-theme-toggle />
                </div>
            </div>
        </header>

        <main class="mx-auto flex max-w-320 flex-col gap-14 px-6 py-14 md:px-10">
            {{-- Colors --}}
            <section id="colors" aria-labelledby="colors-title" class="flex scroll-mt-6 flex-col gap-8">
                <div class="flex flex-col gap-6">
                    <h2 id="colors-title" class="text-preset-2">Colors</h2>
                    <hr class="border-very-dark-blue/15 dark:border-white/15">
                </div>
                <ul class="grid grid-cols-2 gap-8 md:grid-cols-4">
                    @foreach ($colors as $color)
                        @php([$r, $g, $b] = sscanf($color['hex'], '#%02x%02x%02x'))
                        <li class="flex flex-col gap-3">
                            <div class="h-24 rounded-md dark:ring-1 dark:ring-white/15 dark:ring-inset {{ $color['swatch'] }}"></div>
                            <p class="text-preset-4-bold">{{ $color['name'] }}</p>
                            <dl class="grid grid-cols-[auto_1fr] gap-x-8 gap-y-1 text-preset-4">
                                <dt class="text-dark-grey">HEX</dt><dd>{{ $color['hex'] }}</dd>
                                <dt class="text-dark-grey">RGB</dt><dd>{{ $r }}, {{ $g }}, {{ $b }}</dd>
                                <dt class="text-dark-grey">Token</dt><dd><code class="text-preset-5 text-violet">{{ $color['token'] }}</code></dd>
                            </dl>
                        </li>
                    @endforeach
                </ul>
            </section>

            {{-- Typography --}}
            <section id="typography" aria-labelledby="typography-title" class="flex scroll-mt-6 flex-col gap-8">
                <div class="flex flex-col gap-6">
                    <h2 id="typography-title" class="text-preset-2">Typography</h2>
                    <hr class="border-very-dark-blue/15 dark:border-white/15">
                </div>
                <p class="text-preset-4 text-dark-grey">Font: Kumbh Sans. Each preset class sets size, line height and weight together.</p>
                <ul class="flex flex-col gap-10">
                    @foreach ($type as $preset)
                        <li class="flex flex-col gap-6 border-b border-light-grey pb-10 dark:border-white/10 last:border-0 last:pb-0">
                            <code class="text-preset-4-bold text-violet">{{ $preset['class'] }}</code>
                            <p class="{{ $preset['class'] }} max-w-200">{{ $preset['sample'] }}</p>
                            <ul class="flex flex-wrap gap-4 text-preset-4">
                                <li class="rounded-md border border-grey/50 px-4 py-1"><span class="text-dark-grey">Font size:</span> {{ $preset['size'] }}</li>
                                <li class="rounded-md border border-grey/50 px-4 py-1"><span class="text-dark-grey">Line height:</span> {{ $preset['leading'] }}</li>
                                <li class="rounded-md border border-grey/50 px-4 py-1"><span class="text-dark-grey">Weight:</span> {{ $preset['weight'] }}</li>
                            </ul>
                        </li>
                    @endforeach
                </ul>
            </section>

            {{-- Spacing --}}
            <section id="spacing" aria-labelledby="spacing-title" class="flex scroll-mt-6 flex-col gap-8">
                <div class="flex flex-col gap-6">
                    <h2 id="spacing-title" class="text-preset-2">Spacing</h2>
                    <hr class="border-very-dark-blue/15 dark:border-white/15">
                </div>
                <p class="text-preset-4 text-dark-grey">4px base unit: the class number × 4px, for example <code class="text-violet">p-6</code> = 24px.</p>
                <table class="w-full max-w-200 text-left text-preset-4">
                    <thead class="text-preset-4-bold">
                        <tr class="border-b border-light-grey dark:border-white/10">
                            <th scope="col" class="py-2 pr-4 font-bold">Pixels</th>
                            <th scope="col" class="py-2 pr-4 font-bold">Class number</th>
                            <th scope="col" class="py-2 font-bold">Size</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($spacing as $space)
                            <tr class="border-b border-light-grey dark:border-white/10">
                                <td class="py-2 pr-4">{{ $space['px'] }}px</td>
                                <td class="py-2 pr-4"><code class="text-violet">{{ $space['step'] }}</code></td>
                                <td class="py-2"><div class="h-10 bg-very-dark-blue dark:bg-grey {{ $space['bar'] }}"></div></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </section>

            {{-- Radius --}}
            <section id="radius" aria-labelledby="radius-title" class="flex scroll-mt-6 flex-col gap-8">
                <div class="flex flex-col gap-6">
                    <h2 id="radius-title" class="text-preset-2">Radius</h2>
                    <hr class="border-very-dark-blue/15 dark:border-white/15">
                </div>
                <table class="w-full max-w-200 text-left text-preset-4">
                    <thead class="text-preset-4-bold">
                        <tr class="border-b border-light-grey dark:border-white/10">
                            <th scope="col" class="py-2 pr-4 font-bold">Pixels</th>
                            <th scope="col" class="py-2 pr-4 font-bold">Class</th>
                            <th scope="col" class="py-2 font-bold">Corner</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($radii as $radius)
                            <tr class="border-b border-light-grey dark:border-white/10">
                                <td class="py-2 pr-4">{{ $radius['px'] }}</td>
                                <td class="py-2 pr-4"><code class="text-violet">{{ $radius['class'] }}</code></td>
                                <td class="py-2"><div class="h-25 w-40 border-t border-l border-dashed border-very-dark-blue bg-light-grey dark:border-grey dark:bg-midnight {{ $radius['corner'] }}"></div></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </section>

            {{-- Components --}}
            <section id="components" aria-labelledby="components-title" class="flex scroll-mt-6 flex-col gap-8">
                <div class="flex flex-col gap-6">
                    <h2 id="components-title" class="text-preset-2">Components</h2>
                    <hr class="border-very-dark-blue/15 dark:border-white/15">
                </div>

                <div id="theme-toggle" class="flex scroll-mt-6 flex-col gap-6">
                    <div class="flex flex-col gap-2">
                        <h3 class="text-preset-3"><code>&lt;x-theme-toggle&gt;</code></h3>
                        <p class="text-preset-4 text-dark-grey">Click it to switch the whole page. The knob sits left in light mode and right in dark mode, and turns light violet on hover. It's meant for the header, so its icons are white.</p>
                    </div>
                    <figure class="flex flex-col items-start gap-3 rounded-md bg-midnight p-8">
                        <x-theme-toggle />
                        <figcaption class="text-preset-5 text-grey">Same toggle as in the page header</figcaption>
                    </figure>
                </div>

                <div id="buttons" class="flex scroll-mt-6 flex-col gap-6">
                    <div class="flex flex-col gap-2">
                        <h3 class="text-preset-3"><code>&lt;x-button&gt;</code></h3>
                        <p class="text-preset-4 text-dark-grey">Hover or tab to the buttons to see the hover and focus states. In dark mode, the secondary button turns white (Button Style 3).</p>
                    </div>
                    <div class="grid gap-8 rounded-md bg-light-grey p-8 sm:grid-cols-2 dark:bg-midnight">
                        <figure class="flex flex-col items-start gap-3 rounded-md bg-white p-8 dark:bg-very-dark-blue">
                            <x-button>Load More</x-button>
                            <figcaption class="text-preset-5 text-dark-grey"><code>variant="primary"</code> (default): Button Style 1</figcaption>
                        </figure>
                        <figure class="flex flex-col items-start gap-3 rounded-md bg-white p-8 dark:bg-very-dark-blue">
                            <x-button variant="secondary" href="#buttons">Company Site</x-button>
                            <figcaption class="text-preset-5 text-dark-grey"><code>variant="secondary"</code> as a link: Button Style 2, or 3 in dark mode</figcaption>
                        </figure>
                    </div>
                </div>

                <div id="company-logo" class="flex scroll-mt-6 flex-col gap-6">
                    <div class="flex flex-col gap-2">
                        <h3 class="text-preset-3"><code>&lt;x-company-logo&gt;</code></h3>
                        <p class="text-preset-4 text-dark-grey">The company's logo on its brand color. Without a logo it shows the first letter: white, or very dark blue on a light brand color. Without a brand color it's violet. The caller sets the size and shape.</p>
                    </div>
                    <div class="flex flex-col gap-8 rounded-md bg-light-grey p-8 dark:bg-midnight">
                        <div class="flex flex-wrap items-end gap-8">
                            <figure class="flex flex-col items-start gap-3">
                                <x-company-logo company="Scoot" background="#E99210" class="size-12.5 rounded-2xl" />
                                <figcaption class="text-preset-5 text-dark-grey">Letter</figcaption>
                            </figure>
                            <figure class="flex flex-col items-start gap-3">
                                <x-company-logo company="Coffeeroasters" background="#F2DECB" class="size-12.5 rounded-2xl" />
                                <figcaption class="text-preset-5 text-dark-grey">Light brand color</figcaption>
                            </figure>
                            <figure class="flex flex-col items-start gap-3">
                                <x-company-logo company="Maker" :logo="$sampleLogo" background="#21427D" class="size-12.5 rounded-2xl" />
                                <figcaption class="text-preset-5 text-dark-grey">Logo image</figcaption>
                            </figure>
                            <figure class="flex flex-col items-start gap-3">
                                <x-company-logo company="Pomodoro" class="size-12.5 rounded-2xl" />
                                <figcaption class="text-preset-5 text-dark-grey">No brand color</figcaption>
                            </figure>
                        </div>
                        <figure class="flex flex-col items-start gap-3">
                            <x-company-logo company="Scoot" background="#E99210" letter-class="text-[3rem] leading-none font-bold" class="size-35" />
                            <figcaption class="text-preset-5 text-dark-grey">140×140 square, as on the job page from 768px (<code>class="size-35"</code>)</figcaption>
                        </figure>
                    </div>
                </div>

                <div id="site-header" class="flex scroll-mt-6 flex-col gap-6">
                    <div class="flex flex-col gap-2">
                        <h3 class="text-preset-3"><code>&lt;x-site-header&gt;</code></h3>
                        <p class="text-preset-4 text-dark-grey">The violet band with the devjobs logo and the theme toggle. Its slot (here a placeholder) hangs over the band's bottom edge: the search bar on the home page, the company card on job pages. The band is 136px tall on mobile and 160px from 768px, with a rounded bottom-left corner.</p>
                    </div>
                    <figure class="flex flex-col gap-3">
                        <div class="overflow-hidden rounded-md bg-light-grey pb-8 dark:bg-midnight">
                            <x-site-header>
                                <div class="flex h-20 items-center justify-center rounded-md border-2 border-dashed border-violet/40 bg-white text-preset-5 text-dark-grey dark:bg-very-dark-blue">Slot</div>
                            </x-site-header>
                        </div>
                        <figcaption class="text-preset-5 text-dark-grey">Resize the window to see the mobile and tablet bands</figcaption>
                    </figure>
                </div>

                <div id="search-filters" class="flex scroll-mt-6 flex-col gap-6">
                    <div class="flex flex-col gap-2">
                        <h3 class="text-preset-3"><code>&lt;x-search-filters&gt;</code></h3>
                        <p class="text-preset-4 text-dark-grey">One row from 1024px, stacked below. Type in the fields or tick the checkbox to try the states. Submitting reloads this page with the filters in the URL.</p>
                    </div>
                    <div class="flex flex-col gap-10 rounded-md bg-light-grey p-8 dark:bg-midnight">
                        <figure class="flex flex-col gap-3">
                            <x-search-filters title="" location="" :full-time="false" action="#search-filters" />
                            <figcaption class="text-preset-5 text-dark-grey">Default (placeholders)</figcaption>
                        </figure>
                        <figure class="flex flex-col gap-3">
                            <x-search-filters title="Software Engineer" location="" :full-time="false" action="#search-filters" />
                            <figcaption class="text-preset-5 text-dark-grey">Title filled in</figcaption>
                        </figure>
                        <figure class="flex flex-col gap-3">
                            <x-search-filters title="" location="New York" :full-time="false" action="#search-filters" />
                            <figcaption class="text-preset-5 text-dark-grey">Location filled in</figcaption>
                        </figure>
                        <figure class="flex flex-col gap-3">
                            <x-search-filters title="" location="" :full-time="true" action="#search-filters" />
                            <figcaption class="text-preset-5 text-dark-grey">Full time checked</figcaption>
                        </figure>
                    </div>
                </div>

                <div class="flex flex-col gap-6">
                    <div class="flex flex-col gap-2">
                        <h3 class="text-preset-3"><code>&lt;x-job-listing-card&gt;</code></h3>
                        <p class="text-preset-4 text-dark-grey">Hover or tab to the linked cards to see the hover and focus states. Use the light / dark toggle at the top to see both designs.</p>
                    </div>
                    <div class="grid gap-x-7.5 gap-y-10 rounded-md bg-light-grey p-8 dark:bg-midnight md:grid-cols-2 lg:grid-cols-3">
                        <figure class="flex flex-col gap-3">
                            <x-job-listing-card
                                title="Senior Software Engineer"
                                company="Scoot"
                                location="United Kingdom"
                                contract="Full Time"
                                :posted-at="now()->subHours(5)"
                                logo-background="#E99210"
                                href="#components"
                            />
                            <figcaption class="text-preset-5 text-dark-grey">Linked card (company initial, no logo)</figcaption>
                        </figure>
                        <figure class="flex flex-col gap-3">
                            <x-job-listing-card
                                title="Remote DevOps Engineer"
                                company="Pod"
                                location="Thailand"
                                contract="Part Time"
                                :posted-at="now()->subDays(5)"
                                :logo="$sampleLogo"
                                logo-background="#132034"
                                href="#components"
                            />
                            <figcaption class="text-preset-5 text-dark-grey">With a logo image</figcaption>
                        </figure>
                        <figure class="flex flex-col gap-3">
                            <x-job-listing-card
                                title="Desktop Support Manager"
                                company="Creative"
                                location="Germany"
                                contract="Part Time"
                                posted-at="1w ago"
                                logo-background="#4E1853"
                            />
                            <figcaption class="text-preset-5 text-dark-grey">Not linked (no hover state), text date</figcaption>
                        </figure>
                        <figure class="flex flex-col gap-3">
                            <x-job-listing-card
                                title="Senior Full Stack Engineer, Payments Infrastructure and Platform Reliability"
                                company="Typemaster"
                                location="United Kingdom"
                                contract="Full Time"
                                :posted-at="now()->subWeeks(2)"
                                logo-background="#F16718"
                                href="#components"
                            />
                            <figcaption class="text-preset-5 text-dark-grey">Long title cut off at 2 lines (full title on hover)</figcaption>
                        </figure>
                        <figure class="flex flex-col gap-3">
                            <x-job-listing-card
                                title="iOS Engineer"
                                company="Pomodoro"
                                location="United States"
                                contract="Full Time"
                                :posted-at="now()->subMonth()"
                                href="#components"
                            />
                            <figcaption class="text-preset-5 text-dark-grey">Default logo background (violet)</figcaption>
                        </figure>
                    </div>
                </div>

                <div id="listing" class="flex scroll-mt-6 flex-col gap-6">
                    <div class="flex flex-col gap-2">
                        <h3 class="text-preset-3"><code>&lt;x-job-listing&gt;</code></h3>
                        <p class="text-preset-4 text-dark-grey">1 column on mobile, 2 from 768px, 3 from 1024px.</p>
                    </div>
                    <div class="rounded-md bg-light-grey p-8 dark:bg-midnight">
                        <x-job-listing :jobs="$sampleJobs" />
                    </div>
                    <div class="flex flex-col gap-2">
                        <p class="text-preset-4-bold">Empty state</p>
                        <div class="rounded-md bg-light-grey p-8 dark:bg-midnight">
                            <x-job-listing :jobs="[]" />
                        </div>
                    </div>
                </div>
            </section>

            {{-- Error pages and emails --}}
            <section id="pages" aria-labelledby="pages-title" class="flex scroll-mt-6 flex-col gap-8">
                <div class="flex flex-col gap-2">
                    <h2 id="pages-title" class="text-preset-2">Pages</h2>
                    <p class="text-preset-4 text-dark-grey">Pages that are hard to reach on purpose, each opening as it would really appear.</p>
                </div>

                <div class="grid gap-8 md:grid-cols-2">
                    <div class="flex flex-col gap-4">
                        <h3 class="text-preset-3">Error pages <code class="text-preset-4 text-dark-grey">&lt;x-error-page&gt;</code></h3>
                        <ul class="flex flex-wrap gap-3" data-test="error-previews">
                            @foreach (['401', '403', '404', '419', '429', '500', '503'] as $code)
                                <li><x-button variant="secondary" :href="route('design-system.error', $code)">{{ $code }}</x-button></li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="flex flex-col gap-4">
                        <h3 class="text-preset-3">Emails</h3>
                        <ul class="flex flex-wrap gap-3" data-test="email-previews">
                            <li><x-button variant="secondary" :href="route('design-system.email', 'verify-email')">Confirm your email</x-button></li>
                            <li><x-button variant="secondary" :href="route('design-system.email', 'reset-password')">Reset your password</x-button></li>
                        </ul>
                    </div>
                </div>
            </section>
        </main>
    </body>
</html>
