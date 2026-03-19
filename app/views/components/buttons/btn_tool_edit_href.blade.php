@php
$propArr = [
    'btn_credit' => ['target' => '', 'eventOnClick' => '', 'onShow' => true, 'label' => 'เติมเครดิต'],
    'btn_detail' => ['target' => '', 'eventOnClick' => '', 'onShow' => true, 'label' => 'ดูรายละเอียด'],
    'btn_edit' => ['target' => '', 'eventOnClick' => '', 'onShow' => true, 'label' => 'แก้ไข'],
    'btn_delete' => ['target' => '', 'eventOnClick' => '', 'onShow' => true, 'label' => 'ลบ'],
];

$propArr['btn_credit']['onShow'] = empty($props['btn_credit']['onShow']) ? true : $props['btn_credit']['onShow'];
$propArr['btn_credit']['label'] = empty($props['btn_credit']['label']) ? 'เติมเครดิต' : $props['btn_credit']['label'];
$propArr['btn_credit']['target'] = empty($props['btn_credit']['target']) ? '#' : $props['btn_credit']['target'];

$propArr['btn_detail']['onShow'] = empty($props['btn_detail']['onShow']) ? true : $props['btn_detail']['onShow'];
$propArr['btn_detail']['label'] = empty($props['btn_detail']['label']) ? 'ดูรายละเอียด' : $props['btn_detail']['label'];
$propArr['btn_detail']['target'] = empty($props['btn_detail']['target']) ? '#' : $props['btn_detail']['target'];

$propArr['btn_edit']['onShow'] = empty($props['btn_edit']['onShow']) ? true : $props['btn_edit']['onShow'];
$propArr['btn_edit']['label'] = empty($props['btn_edit']['label']) ? 'แก้ไข' : $props['btn_edit']['label'];
$propArr['btn_edit']['target'] = empty($props['btn_edit']['target']) ? '#' : $props['btn_edit']['target'];

$propArr['btn_delete']['onShow'] = empty($props['btn_delete']['onShow']) ? true : $props['btn_delete']['onShow'];
$propArr['btn_delete']['label'] = empty($props['btn_delete']['label']) ? 'ลบ' : $props['btn_delete']['label'];
$propArr['btn_delete']['target'] = empty($props['btn_delete']['target']) ? '#' : $props['btn_delete']['target'];

@endphp
@push('scripts')
    <script>
        function handleBtnToolPermission(item) {
            if (item.permission.status === 0) {
                $('.btn-tool-detail').css('display', 'none')
            }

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

        @if ($propArr['btn_credit']['onShow'])
            <button class="dropdown-item btn-tool-detail" data-bs-toggle="modal"
                data-bs-target="{{ $propArr['btn_credit']['target'] }}"
                onClick="{{ empty($propArr['btn_credit']['eventOnClick']) ? '' : $propArr['btn_credit']['eventOnClick'] }}">{{ $propArr['btn_credit']['label'] }}</button>
        @endif


        @if ($propArr['btn_detail']['onShow'])
            <button class="dropdown-item btn-tool-detail" data-bs-toggle="modal"
                data-bs-target="{{ $propArr['btn_detail']['target'] }}"
                onClick="{{ empty($propArr['btn_detail']['eventOnClick']) ? null : $propArr['btn_detail']['eventOnClick'] }}">
                {{ $propArr['btn_detail']['label'] }}
            </button>
        @endif

        @if ($propArr['btn_edit']['onShow'])
            <a class="dropdown-item btn-tool-edit"
                href="{{ empty($propArr['btn_edit']['target']) ? '#' : base_url($propArr['btn_edit']['target']) }}">
                {{ $propArr['btn_edit']['label'] }}
            </a>
        @endif

        @if ($propArr['btn_delete']['onShow'])
            <button class="dropdown-item btn-tool-delete" data-bs-toggle="modal"
                data-bs-target="{{ $propArr['btn_delete']['target'] }}">
                {{ $propArr['btn_delete']['label'] }}
            </button>
        @endif
    </div>
</div>
