<input type="hidden" name="button" value="default email">

<x-field :label="__('messages.Custom Title')" for="title" :hint="__('messages.Leave blank for default title')">
    <input type="text" id="title" name="title" value="{{ old('title', $title) }}" class="form-control" aria-describedby="title-hint">
</x-field>

<x-field :label="__('messages.E-Mail address')" for="link" :hint="__('messages.Enter your E-Mail')">
    <input type="email" id="link" name="link" value="{{ str_replace('mailto:', '', old('link', $link)) }}" class="form-control" inputmode="email" aria-describedby="link-hint" data-wv-prefix="mailto:" required>
</x-field>

<x-block-button-style :checked="old('use_button_style', $use_button_style ?? false) == '1'" />
