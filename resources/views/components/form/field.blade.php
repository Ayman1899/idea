@props(['label' => false, 'name', 'type' => 'text'])
<div class="space-y-2">
    @if ($label)
        <label for="{{$name}}" class="label">{{$label}}</label>
    @endif

    @if ($type === 'textarea')
        <textarea id="{{ $name }}" name="{{ $name }}" class="textarea" {{ $attributes }}>{{ old($name) }}</textarea>
    @else
        <input type="{{$type}}" class="input" id="{{$name}}" name="{{$name}}" value="{{ old($name) }}" {{ $attributes }}>
    @endif

    

</div>