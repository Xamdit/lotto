@php
$propArr = [
    'btn_edit' => ['target' => '', 'eventOnClick' => '', 'onShow' => true, 'label' => 'แก้ไข'],
    'btn_delete' => ['target' => '', 'eventOnClick' => '', 'onShow' => true, 'label' => 'ลบ'],
];

$props = empty($props) ? $propArr : $props;

$props['btn_edit']['onShow'] = empty($props['btn_edit']['onShow']) ? true : $props['btn_edit']['onShow'];
$props['btn_edit']['label'] = empty($props['btn_edit']['label']) ? 'แก้ไข' : $props['btn_edit']['label'];

$props['btn_delete']['onShow'] = empty($props['btn_delete']['onShow']) ? true : $props['btn_delete']['onShow'];
$props['btn_delete']['label'] = empty($props['btn_delete']['label']) ? 'ลบ' : $props['btn_delete']['label'];

@endphp
@push('scripts')
    <script>
        function handleBtnToolPermission(item) {

            if (item.permission.edit_permission === 0) {
                $('.btn-tool-edit').css('display', 'none')
            }

            if (item.permission.delete_permission === 0) {
                $('.btn-tool-delete').css('display', 'none')
            }
        }
        var menus = {!! json_encode($_SESSION['menus']['menus'], JSON_HEX_QUOT) !!}
        var path = window.location.pathname
        var arrPath = path.split('/')
        var pathCurrent = arrPath[2]

        var findMenuLv1 = menus.menuLv1.find((item) => item.menu.path_menu === pathCurrent)

        if (findMenuLv1 !== undefined) {
            handleBtnToolPermission(findMenuLv1)
        } else {
            let findMenuLv2 = menus.menuLv2.find((item) => item.menu.path_menu === pathCurrent)
            if (findMenuLv2 !== undefined) {
                handleBtnToolPermission(findMenuLv2)
            }
        }
    </script>
@endpush
<div class="btn-group btn-group-sm">
    <button type="button" class="btn" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        <i class="fas fa-ellipsis-v"></i>
    </button>
    <div class="dropdown-menu">

        @if ($props['btn_edit']['onShow'])
            <button class="dropdown-item btn-tool-edit" data-bs-toggle="modal"
                data-bs-target="{{ $props['btn_edit']['target'] }}"
                onClick="{{ empty($props['btn_edit']['eventOnClick']) ? '' : $props['btn_edit']['eventOnClick'] }}">{{ $props['btn_edit']['label'] }}</button>
        @endif

        @if ($props['btn_delete']['onShow'])
            <button class="dropdown-item btn-tool-delete" data-bs-toggle="modal"
                data-bs-target="{{ $props['btn_delete']['target'] }}">{{ $props['btn_delete']['label'] }}</button>
        @endif
    </div>
</div>
