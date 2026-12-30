<?php

/**
 * Handles the logic for "telephone" link type.
 * 
 * @param \Illuminate\Http\Request $request The incoming request.
 * @param mixed $linkType The link type information.
 * @return array The prepared link data.
 */
function handleLinkType_telephone($request, $linkType) {

    $rules = [
        'link' => [
            'required',
            'max:255',
        ],
    ];

    // Prepare the link data
    $linkData = [
        'title' => $request->title,
        'button_id' => "44",
        'link' => $request->link,
        'use_button_style' => $request->boolean('use_button_style'),
    ];

    return ['rules' => $rules, 'linkData' => $linkData];
}