@php
$onEvent = empty($onEvent) ? '' : $onEvent;
$id = empty($id) ? '' : $id;
$name = empty($name) ? '' : $id;
$classStyle = empty($classStyle) ? '' : $classStyle;
@endphp

<button id="{{ $id }}" name="{{ $name }}" onclick="handleLoading(this);{{ $onEvent }}"
    type="submit" class="btn btn-primary btn-save {{ $classStyle }}"><i class="fas fa-save"></i> บันทึก</button>

<script>
    function handleLoading(node) {
        $(node).text('กำลังบันทึก...')
    }
</script>

<script>
    function handleBtnSavePermission(item) {

        if (item.permission.create_permission) {
            $('.btn-save').css('display', 'revert')
        } else {
            $('.btn-save').css('display', 'none')
        }
    }
    var menus = {!! json_encode($_SESSION['menus']['menus'], JSON_HEX_QUOT) !!}

    var hostName = window.location.hostname
    var path = window.location.pathname
    var arrPath = path.split('/')

    var pathCurrent = hostName === 'localhost' ? arrPath[2] : arrPath[1]

    var findMenuLv1 = menus.menuLv1.find((item) => item.menu.path_menu === pathCurrent)


    if (findMenuLv1 !== undefined) {
        handleBtnSavePermission(findMenuLv1)
    } else {
        let findMenuLv2 = menus.menuLv2.find((item) => item.menu.path_menu === pathCurrent)
        if (findMenuLv2 !== undefined) {
            handleBtnSavePermission(findMenuLv2)
        }
    }
</script>
