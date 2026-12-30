<x-field :label="__('messages.Text to display')" for="text">
    <textarea class="form-control" id="text" name="text" rows="6">{{ old('text', $title ?? '') }}</textarea>
</x-field>
