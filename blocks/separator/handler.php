<?php

/**
 * Handles the logic for "separator" link type.
 *
 * @param \Illuminate\Http\Request $request The incoming request.
 * @param mixed $linkType The link type information.
 * @return array The prepared link data.
 */
function handleLinkType_separator($request, $linkType)
{
    $rules = [];

    $linkData = [
        'title' => (string) __('messages.block.title.separator'),
    ];

    return ['rules' => $rules, 'linkData' => $linkData];
}
