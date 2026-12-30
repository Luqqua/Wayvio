@extends('wayvio.layout')

@php
    $hubAppearance = hubAppearance($userinfo->id, $userinfo->theme ?? null);
    $hubPageClass = 'is-legal';
@endphp

@section('content')
    @push('wayvio-head')
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="robots" content="noindex,follow">
        <title>{{ $privacy_title }} - {{ $userinfo->name }}</title>
        @include('wayvio.modules.favicon')
        @include('wayvio.modules.assets')
    @endpush

    @push('wayvio-head-end')
        @include('wayvio.modules.theme')
    @endpush

    @push('wayvio-content')
        @php
            $privacySections = [];
            $rawText = $privacy_text ?? '';
            $lines = explode("\n", str_replace(["\r\n", "\r"], "\n", $rawText));
            $currentSection = null;
            $paragraphLines = [];
            $bulletItems = [];
            $tableRows = [];

            $flushBuffers = function() use (&$currentSection, &$paragraphLines, &$bulletItems, &$tableRows) {
                if (!empty($paragraphLines) && $currentSection !== null) {
                    $currentSection['blocks'][] = ['type' => 'p', 'lines' => $paragraphLines];
                    $paragraphLines = [];
                }
                if (!empty($bulletItems) && $currentSection !== null) {
                    $currentSection['blocks'][] = ['type' => 'ul', 'items' => $bulletItems];
                    $bulletItems = [];
                }
                if (!empty($tableRows) && $currentSection !== null) {
                    $currentSection['blocks'][] = ['type' => 'table', 'rows' => $tableRows];
                    $tableRows = [];
                }
            };

            foreach ($lines as $line) {
                $trimmed = trim($line);
                $isSectionHeader = preg_match('/^\d+[a-z]?\.\s+\S/u', $trimmed);
                $isBullet = preg_match('/^[\t ]*[•●]\s*(.*)/u', $line, $bulletMatch);
                $isTableRow = preg_match('/^\|.+\|/', $trimmed);
                $isTableSep = $isTableRow && preg_match('/^\|[\s\-|]+\|$/', $trimmed);

                if ($isSectionHeader) {
                    $flushBuffers();
                    if ($currentSection !== null) {
                        $privacySections[] = $currentSection;
                    }
                    $currentSection = ['heading' => $trimmed, 'blocks' => []];
                } elseif ($currentSection === null) {
                    continue;
                } elseif ($isTableSep) {
                    // separator row — skip
                } elseif ($isTableRow) {
                    if (!empty($paragraphLines)) {
                        $currentSection['blocks'][] = ['type' => 'p', 'lines' => $paragraphLines];
                        $paragraphLines = [];
                    }
                    if (!empty($bulletItems)) {
                        $currentSection['blocks'][] = ['type' => 'ul', 'items' => $bulletItems];
                        $bulletItems = [];
                    }
                    $cells = array_map('trim', array_slice(explode('|', $trimmed), 1, -1));
                    $tableRows[] = $cells;
                } elseif ($isBullet) {
                    if (!empty($tableRows)) {
                        $currentSection['blocks'][] = ['type' => 'table', 'rows' => $tableRows];
                        $tableRows = [];
                    }
                    if (!empty($paragraphLines)) {
                        $currentSection['blocks'][] = ['type' => 'p', 'lines' => $paragraphLines];
                        $paragraphLines = [];
                    }
                    $bulletItems[] = trim($bulletMatch[1]);
                } elseif ($trimmed === '') {
                    $flushBuffers();
                } else {
                    if (!empty($tableRows)) {
                        $currentSection['blocks'][] = ['type' => 'table', 'rows' => $tableRows];
                        $tableRows = [];
                    }
                    if (!empty($bulletItems)) {
                        $currentSection['blocks'][] = ['type' => 'ul', 'items' => $bulletItems];
                        $bulletItems = [];
                    }
                    $paragraphLines[] = $trimmed;
                }
            }
            $flushBuffers();
            if ($currentSection !== null) {
                $privacySections[] = $currentSection;
            }

            $domainResolver = app(\App\Services\Domains\DomainUrlResolver::class);
            $profileOwner = $domainResolver->ownerForPageUser($userinfo);
            $profileUrl = $domainResolver->profileUrlForEditor($profileOwner, $userinfo);
        @endphp

        <a class="hub-back" href="{{ $profileUrl }}">{{ __('messages.imprint.back_to_page') }}</a>
        <main class="hub-sheet is-prose">
            <h1>{{ $privacy_title }}</h1>

            @forelse($privacySections as $section)
            <section>
                <h2>{{ $section['heading'] }}</h2>
                @foreach($section['blocks'] as $block)
                    @if($block['type'] === 'p')
                        <p>{!! implode('<br>', array_map('e', $block['lines'])) !!}</p>
                    @elseif($block['type'] === 'ul')
                        <ul>
                            @foreach($block['items'] as $item)
                                <li>{{ $item }}</li>
                            @endforeach
                        </ul>
                    @elseif($block['type'] === 'table')
                        <div class="hub-table">
                            <table>
                                <thead>
                                    <tr>
                                        @foreach($block['rows'][0] as $cell)
                                            <th scope="col">{{ $cell }}</th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach(array_slice($block['rows'], 1) as $row)
                                        <tr>
                                            @foreach($row as $cell)
                                                <td>{{ $cell }}</td>
                                            @endforeach
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                @endforeach
            </section>
            @empty
            <section>
                <p>{!! nl2br(e($rawText)) !!}</p>
            </section>
            @endforelse
        </main>

        @include('wayvio.modules.footer', ['info' => $information->first()])
    @endpush
@endsection
