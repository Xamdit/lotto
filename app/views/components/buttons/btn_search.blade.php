@php
$onEvent = empty($onEvent) ? '' : $onEvent;
$id = empty($id) ? '' : $id;
$name = empty($name) ? '' : $id;
$classStyle = empty($classStyle) ? '' : $classStyle;
@endphp
<button type="submit" id="{{ $id }}" name="{{ $name }}" onclick="{{ $onEvent }}"
    class="btn btn-pill btn-primary {{ $classStyle }}">ค้นหา</button>
