@php
    $style = normalizeContentBlockStyle($link->form_style ?? 'bold', 'bold');
    $rawOutlineWidth = $link->form_border_width ?? 2;
    $outlineWidth = is_numeric($rawOutlineWidth) ? max(0, min(10, (int) $rawOutlineWidth)) : 2;
    $isOutlined = $style === 'clean' && $outlineWidth > 0;
@endphp

@if(app(\App\Services\Forms\FormsAccess::class)->formsAllowedForHub($userinfo))
<div class="hub-card is-{{ $style }}{{ $isOutlined ? ' is-outlined' : '' }}" @if($isOutlined) style="--hub-card-line: {{ $outlineWidth }}px;" @endif>
    <x-forms.embed
        form-key="hub_contact_block"
        :hub="$userinfo"
        context="hub_block"
        :title="trim((string) ($link->title ?? ''))"
        :description="trim((string) ($link->form_description ?? ''))"
    />
</div>
@endif
