@php
$onEvent = empty($onEvent) ? '' : $onEvent;
$id = empty($id) ? '' : $id;
$href = empty($href) ? '' : $href;
$name = empty($name) ? '' : $id;
$classStyle = empty($classStyle) ? '' : $classStyle;
@endphp

<a id="{{ $id }}" name="{{ $name }}" onclick="{{ $onEvent }}" type="button"
    href="{{ base_url($href) }}" class="btn btn-danger {{ $classStyle }}"><i class="fas fa-times-circle"></i>
    ยกเลิก</a>
