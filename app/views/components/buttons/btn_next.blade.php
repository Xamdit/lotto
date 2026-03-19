@php
$onEvent = empty($onEvent) ? '' : $onEvent;
$id = empty($id) ? '' : $id;
$name = empty($name) ? '' : $id;
$classStyle = empty($classStyle) ? '' : $classStyle;
$label = empty($label) ? 'ถัดไป' : $label;
@endphp

<button id="{{ $id }}" name="{{ $name }}" onclick="{{ $onEvent }}" type="button"
    class="btn btn-secondary {{ $classStyle }}">
    <i class="fas fa-angle-right"></i>
    {{ $label }}</button>
