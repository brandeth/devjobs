<?php

use App\Models\JobListing;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;

/*
 * Home page (designs: "Home - Desktop - Light", "Home - Tablet - Light" and "Home - Mobile - Light").
 *
 * Header with search filters, then the newest jobs and a Load More button. Searching
 * and Load More update the list without reloading the page; the filters and page stay
 * in the query string (?title=…&location=…&full_time=1&page=2), so links and the back
 * button still work, and Load More is a real link if JavaScript is off.
 *
 * Desktop (lg): the 1110px content column is centered; the grid starts 80px below the
 * search filters, and 104px of space follows Load More.
 * Tablet (md): the grid has 29px side margins (710px wide at 768px, so slightly wider
 * than the header's 689px, as designed), starts 45px below the search filters, and
 * 65px of space follows Load More.
 * Mobile: 24px side margins; the cards stack 24px apart, starting 32px below the search
 * bar; Load More sits 40px below them, and 58px of space follows it.
 * On tablet and desktop Load More sits 56px below the grid.
 */
new #[Layout('layouts::site')] class extends Component {
    /** Jobs shown at first, and added by each Load More. */
    public const PER_PAGE = 12;

    /**
     * The most pages Load More goes to (600 jobs), so a link like ?page=1000000 can't
     * make the database fetch millions of rows.
     */
    public const MAX_PAGE = 50;

    #[Url(except: '')]
    public string $title = '';

    #[Url(except: '')]
    public string $location = '';

    #[Url(as: 'full_time', except: false)]
    public bool $fullTime = false;

    /** Load More keeps the earlier jobs: page 2 shows the first 24, and so on. */
    #[Url(except: 1)]
    public int $page = 1;

    /**
     * What's typed in the search bar; applied (and put in the URL) only on Search.
     *
     * @var array{title: string, location: string, fullTime: bool}
     */
    public array $draft = ['title' => '', 'location' => '', 'fullTime' => false];

    public function mount(): void
    {
        $this->page = $this->pages();
        $this->draft = ['title' => $this->title, 'location' => $this->location, 'fullTime' => $this->fullTime];
    }

    public function search(): void
    {
        $this->title = trim((string) $this->draft['title']);
        $this->location = trim((string) $this->draft['location']);
        $this->fullTime = (bool) $this->draft['fullTime'];
        $this->page = 1;
    }

    public function loadMore(): void
    {
        $this->page = min($this->pages() + 1, self::MAX_PAGE);
    }

    /** The page to show, kept between 1 and MAX_PAGE whatever the URL or request says. */
    private function pages(): int
    {
        return min(max(1, $this->page), self::MAX_PAGE);
    }

    /**
     * The jobs to show, plus one more when there's anything left to load.
     *
     * @return Collection<int, JobListing>
     */
    #[Computed]
    public function results(): Collection
    {
        return JobListing::query()
            ->with('company')
            ->visibleTo(Auth::user())
            ->search($this->title, $this->location, $this->fullTime)
            ->latest('posted_at')
            ->orderByDesc('id')
            ->limit($this->pages() * self::PER_PAGE + 1)
            ->get();
    }

    /**
     * The cards take plain values, so the view doesn't depend on the models.
     *
     * @return list<array<string, mixed>>
     */
    #[Computed]
    public function jobs(): array
    {
        return $this->results->take($this->pages() * self::PER_PAGE)->map(fn (JobListing $job) => [
            'title' => $job->title,
            'company' => $job->company->name,
            'location' => $job->location,
            'contract' => $job->contract->label(),
            'posted_at' => $job->posted_at,
            'logo' => $job->company->logo_url,
            'logo_background' => $job->company->logo_background,
            'url' => route('jobs.show', $job),
        ])->values()->all();
    }

    /** The next page's link, or null when every matching job is shown. */
    #[Computed]
    public function loadMoreUrl(): ?string
    {
        if ($this->pages() >= self::MAX_PAGE || $this->results->count() <= $this->pages() * self::PER_PAGE) {
            return null;
        }

        return route('home', array_filter([
            'title' => $this->title,
            'location' => $this->location,
            'full_time' => $this->fullTime ? 1 : null,
            'page' => $this->pages() + 1,
        ], fn ($value) => $value !== '' && $value !== null));
    }
}; ?>

<div>
    <x-site-header>
        <x-search-filters live :action="route('home')" :title="$title" :location="$location" :full-time="$fullTime" />
    </x-site-header>

    <main class="px-6 pt-8 pb-14.5 md:px-7.25 md:pt-11.25 md:pb-16.25 lg:px-10 lg:pt-20 lg:pb-26">
        <h1 class="sr-only">Developer jobs</h1>

        {{-- Tells screen reader users that a search finished --}}
        <p class="sr-only" aria-live="polite">
            {{ trans_choice('{0} No jobs found|{1} 1 job shown|[2,*] :count jobs shown', count($this->jobs)) }}
        </p>

        <div
            class="mx-auto flex max-w-277.5 flex-col items-center gap-10 transition-opacity md:gap-14"
            wire:loading.class="opacity-60"
            wire:target="search"
        >
            <x-job-listing :jobs="$this->jobs" class="w-full" />

            @if ($this->loadMoreUrl)
                <x-button :href="$this->loadMoreUrl" wire:click.prevent="loadMore" wire:loading.attr="aria-busy" wire:target="loadMore">
                    Load More
                </x-button>
            @endif
        </div>
    </main>
</div>
