<?php

namespace App\Providers;

use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Statamic\Events\EntryBlueprintFound;
use Statamic\Facades\GlobalSet;
use Statamic\Statamic;
use Studio1902\PeakSeo\Handlers\ErrorPage;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Statamic::script('app', 'cp');
        // Statamic::style('app', 'cp');

        ErrorPage::handle404AsEntry();

        $this->showRelatedProjectsDefaults();
    }

    /**
     * In the CP, show the current "Related Projects" global defaults next to
     * the Project's Related Entries, Related Title and Related Background
     * Colour fields, so editors can see what an empty field falls back to.
     * Keep the fallbacks in step with resources/views/projects/_related.antlers.html.
     */
    protected function showRelatedProjectsDefaults(): void
    {
        Event::listen(EntryBlueprintFound::class, function (EntryBlueprintFound $event) {
            if (! Statamic::isCpRoute()
                || $event->blueprint->namespace() !== 'collections.projects'
            ) {
                return;
            }

            $globals = GlobalSet::findByHandle('related_projects')?->inDefaultSite();

            $title  = $globals?->get('related_title') ?: 'Related Projects';
            $colour = $globals?->get('related_background_colour') ?: 'blue';

            // Unset (set saved before the option existed) counts as on, as in the template.
            $showPrevious = $globals?->get('related_show_previous') !== false;

            if ($event->blueprint->hasField('bottom_entry')) {
                $event->blueprint->ensureFieldHasConfig('bottom_entry', [
                    'instructions' => 'Up to 3 projects or news entries. With none selected: '
                        .($showPrevious
                            ? '**the 3 previous projects are shown** (Globals).'
                            : '**the block is not shown** (Globals).'),
                ]);
            }

            if ($event->blueprint->hasField('related_title')) {
                $event->blueprint->ensureFieldHasConfig('related_title', [
                    'placeholder'  => $title,
                    'instructions' => "Overrides the default title (Globals: **{$title}**).",
                ]);
            }

            if ($event->blueprint->hasField('related_background_colour')) {
                $event->blueprint->ensureFieldHasConfig('related_background_colour', [
                    'instructions' => "Overrides the default colour (Globals: **{$colour}**).",
                ]);
            }
        });
    }
}
