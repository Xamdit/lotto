@php
$onEvent = empty($onEvent) ? '' : $onEvent;
$id = empty($id) ? '' : $id;
$name = empty($name) ? '' : $id;
$classStyle = empty($classStyle) ? '' : $classStyle;
@endphp

<button id="{{ $id }}" name="{{ $name }}" onclick="{{ $onEvent }}" type="submit"
    class="btn btn-lg btn-primary {{ $classStyle }}">เข้าสู่ระบบ</button>
