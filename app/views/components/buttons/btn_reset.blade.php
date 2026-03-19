@php
$onEvent = empty($onEvent) ? '' : $onEvent;
$id = empty($id) ? '' : $id;
$name = empty($name) ? '' : $id;
$classStyle = empty($classStyle) ? '' : $classStyle;
@endphp

<a type="button" href="{{ url($actionUrl) }}" id="{{ $id }}" name="{{ $name }}"
    onclick="{{ $onEvent }}" class="btn btn-pill btn-secondary {{ $classStyle }}">รีเซ็ต</a>
