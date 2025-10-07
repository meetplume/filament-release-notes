@php
    use Carbon\Carbon;
    use Filament\Support\Facades\FilamentAsset;
    use Filament\Support\Markdown;
@endphp

<x-app>
    <div class="container">
        <div class="max-w-4xl mx-auto prose dark:prose-invert">
            <h1>{{ __('Changelog') }}</h1>
            <div class="grid gap-8">
                @foreach($notes as $version)
                    <article class="changelog__release border border-black/20 dark:border-white/20 rounded-xl p-4 sm:p-6">
                        <div class="changelog__heading flex items-center justify-between">
                            <div class="flex gap-4">
                                <h2 class="changelog__version m-0">
                                    v{{ $version->version }}
                                </h2>
                                @if($version->isLatest())
                                    <div class="changelog__latest-badge flex items-center justify-center rounded-full border border-green-500 px-2 py-0.5 text-sm text-green-500 font-medium">
                                        {{ __('Latest') }}
                                    </div>
                                @endif
                            </div>
                            <p class="changelog__release_date m-0">
                                {{ Carbon::parse($version->created_at)->format('F j, Y') }}
                            </p>
                        </div>
                        <hr class="border-black/20 dark:border-white/20 mt-4 mb-4">
                        {{ Markdown::block($version->notes) }}
                    </article>
                @endforeach
            </div>

            @if ($notes->hasPages())
                <div class="mt-16">
                    {{ $notes->links() }}
                </div>
            @endif
        </div>
    </div>

</x-app>
