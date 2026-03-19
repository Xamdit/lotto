@php
$onEvent = empty($onEvent) ? '' : $onEvent;
$id = empty($id) ? '' : $id;
$href = empty($href) ? '' : $href;
$name = empty($name) ? '' : $id;
$classStyle = empty($classStyle) ? '' : $classStyle;
$label = empty($label) ? 'คำนวณออกรางวัล' : $label;
@endphp

<a id="{{ $id }}" name="{{ $name }}" onclick="{{ $onEvent }}" type="button"
    href="{{ base_url($href) }}" class="btn btn-warning btn-cal-award {{ $classStyle }}"><i
        class="fas fa-calculator"></i>
    {{ $label }}</a>

@push('scripts')
    <script>
        function handleBtnCalAwardPermission(item) {
            if (item.permission.create_permission === 0) {
                $('.btn-cal-award').css('display', 'none')
            }
        }
        var menus = {!! json_encode($_SESSION['menus']['menus'], JSON_HEX_QUOT) !!}

        var hostName = window.location.hostname
        var path = window.location.pathname
        var arrPath = path.split('/')

        var pathCurrent = hostName === 'localhost' ? arrPath[2] : arrPath[1]

        var findMenuLv1 = menus.menuLv1.find((item) => item.menu.path_menu === pathCurrent)

        if (findMenuLv1 !== undefined) {
            handleBtnCalAwardPermission(findMenuLv1)
        } else {
            let findMenuLv2 = menus.menuLv2.find((item) => item.menu.path_menu === pathCurrent)
            if (findMenuLv2 !== undefined) {
                handleBtnCalAwardPermission(findMenuLv2)
            }
        }
    </script>
@endpush
