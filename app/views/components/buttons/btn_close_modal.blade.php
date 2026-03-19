@php
$onEvent = empty($onEvent) ? '' : $onEvent;
$id = empty($id) ? '' : $id;
$name = empty($name) ? '' : $id;
$classStyle = empty($classStyle) ? '' : $classStyle;
@endphp

<button id="{{ $id }}" name="{{ $name }}" onclick="{{ $onEvent }}" type="button"
    class="btn btn-secondary {{ $classStyle }}" data-bs-dismiss="modal"> <i class="fas fa-times-circle"></i>
    ปิด</button>
