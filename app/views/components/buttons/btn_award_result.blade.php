@php
$onEvent = empty($onEvent) ? '' : $onEvent;
$id = empty($id) ? '' : $id;
$name = empty($name) ? '' : $id;
$classStyle = empty($classStyle) ? 'btn btn-secondary btn-sm' : 'btn ' . $classStyle . ' btn-sm';
$label = empty($label) ? 'ตรวจรางวัล' : $label;
@endphp

<button id="{{ $id }}" name="{{ $name }}" onclick="{{ $onEvent }}" type="button"
    class="{{ $classStyle }}">
    {{ $label }}</button>


<script>
    function handleBtnAwardPermission(item) {
        if (item.permission.create_permission === 0) {
            $('.btn-pending-check').css('display', 'none')
        }
    }
    var menus = {!! json_encode($_SESSION['menus']['menus'], JSON_HEX_QUOT) !!}

    var hostName = window.location.hostname
    var path = window.location.pathname
    var arrPath = path.split('/')

    var pathCurrent = hostName === 'localhost' ? arrPath[2] : arrPath[1]

    var findMenuLv1 = menus.menuLv1.find((item) => item.menu.path_menu === pathCurrent)

    if (findMenuLv1 !== undefined) {
        handleBtnAwardPermission(findMenuLv1)
    } else {
        let findMenuLv2 = menus.menuLv2.find((item) => item.menu.path_menu === pathCurrent)
        if (findMenuLv2 !== undefined) {
            handleBtnAwardPermission(findMenuLv2)
        }
    }
</script>
