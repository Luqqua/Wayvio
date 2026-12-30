<x-field :label="__('messages.Heading Text:')" for="title">
    <input type="text" id="title" name="title" value="{{ old('title', $title) }}" class="form-control">
</x-field>
