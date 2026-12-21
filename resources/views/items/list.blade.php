@extends('layouts.app')

@section('content')
        @if($enable_auth_admin_controls && $apps->isNotEmpty())
            <div id="app-list-filter" class="searchform" style="display: none; max-width: 460px; margin-top: 30px;">
                <div class="input-container" style="width: 100%;">
                    <input id="app-list-search" type="search" autocomplete="off"
                           placeholder="{{ __('app.settings.search') }}…"
                           aria-label="{{ __('app.apps.filter_apps') }}" aria-controls="app-list">
                </div>
            </div>
        @endif

        <section class="module-container" @if($enable_auth_admin_controls && $apps->isNotEmpty()) style="margin-bottom: auto;" @endif>
            @if($enable_auth_admin_controls)
            <header>
                <div class="section-title">
                    {{ __('app.apps.app_list') }}
                    @if( isset($trash) && $trash->count() > 0 )
                        <a class="trashed" href="{{ route('items.index', ['trash' => true]) }}">{{ __('app.apps.view_trash') }} ({{ $trash->count() }})</a>
                    @endif

                </div>
                <div class="module-actions">
                    <a href="{{ route('applist', []) }}" class="button"><i class="fa fa-cloud-download"></i><span>{{ __('app.buttons.downloadapps') }}</span></a>
                    <a href="{{ route('items.create', []) }}" title="" class="button"><i class="fa fa-plus"></i><span>{{ __('app.buttons.add') }}</span></a>
                    <a href="{{ route('dash', []) }}" class="button"><i class="fa fa-ban"></i><span>{{ __('app.buttons.cancel') }}</span></a>
                </div>
            </header>

            <table id="app-list" class="table table-hover">
                <thead>
                    <tr>
                        <th>{{ __('app.title') }}</th>
                        <th>{{ __('app.url') }}</th>
                        <th>{{ __('app.apps.tags') }}</th>
                        <th class="text-center" width="100">{{ __('app.settings.edit') }}</th>
                        <th class="text-center" width="100">{{ __('app.delete') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @if($apps->first())
                        @foreach($apps as $app)
                            <tr data-app-row>
                                <td>{{ $app->title }}</td>
                                <td><a href="{{ $app->url }}">{{ $app->link }}</a></td>
                                <td>{{ $app->getTagList() }}</td>
                                <td class="text-center"><a{{ $app->target }} href="{!! route('items.edit', [$app->id]) !!}" title="{{ __('app.settings.edit') }} {{ $app->title }}"><i class="fas fa-edit"></i></a></td>
                                <td class="text-center">
                                        {{ html()->form('DELETE', route('items.destroy', $app->id))->style('display:inline')->open() }}
                                        <button class="link" type="submit"><i class="fa fa-trash-alt"></i></button>
                                        {{ html()->form()->close() }}
                                </td>
                            </tr>
                        @endforeach
                        <tr id="app-list-no-matches" hidden>
                            <td colspan="5" class="text-center" role="status">{{ __('app.apps.no_filter_matches') }}</td>
                        </tr>
                    @else
                        <tr>
                            <td colspan="5" class="form-error text-center">
                                <strong>{{ __('app.settings.no_items') }}</strong>
                            </td>
                        </tr>
                    @endif

                
                </tbody>
            </table>
            @else
            <header>
                <div class="section-title">
                    {{ __('app.unauthorized_for_form') }}
                </div>
            </header>
            @endif
        </section>


@endsection

@section('scripts')
    @if($enable_auth_admin_controls && $apps->isNotEmpty())
        <script>
            (() => {
                const search = document.getElementById('app-list-search');
                const noMatches = document.getElementById('app-list-no-matches');
                const normalize = (value) => value.normalize('NFD').replace(/\p{M}/gu, '').toLowerCase();
                const apps = Array.from(document.querySelectorAll('#app-list [data-app-row]'), (row) => ({
                    row,
                    text: normalize([
                        row.cells[0].textContent,
                        row.cells[1].textContent,
                        row.cells[1].querySelector('a').getAttribute('href'),
                        row.cells[2].textContent,
                    ].join(' ')),
                }));

                function filterApps() {
                    const terms = normalize(search.value.trim()).split(/\s+/);
                    let hasMatches = false;

                    for (const { row, text } of apps) {
                        const matches = terms.every((term) => text.includes(term));
                        row.hidden = !matches;
                        hasMatches = hasMatches || matches;
                    }

                    noMatches.hidden = hasMatches;
                }

                search.addEventListener('input', filterApps);
                filterApps();
                document.getElementById('app-list-filter').style.removeProperty('display');
            })();
        </script>
    @endif
@endsection
