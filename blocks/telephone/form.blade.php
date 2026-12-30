<input type="hidden" name="button" value="phone">

<x-field :label="__('messages.Custom Title')" for="title" :hint="__('messages.Leave blank for default title')">
    <input type="text" id="title" name="title" value="{{ old('title', $title) }}" class="form-control" aria-describedby="title-hint">
</x-field>

<x-field :label="__('messages.Telephone number')" for="link" :hint="__('messages.Enter your telephone number')">
    <input type="tel" id="link" name="link" value="{{ str_replace('tel:', '', old('link', $link)) }}" class="form-control" inputmode="tel" aria-describedby="link-hint" data-wv-prefix="tel:" required>
</x-field>

<x-block-button-style :checked="old('use_button_style', $use_button_style ?? false) == '1'" />
