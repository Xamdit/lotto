@php
$actionUrl = empty($actionUrl) ? 'lotto_blank' : $actionUrl;
$id = empty($id) ? 0 : $id;
$modalId = empty($modalId) ? 'modal-blank' : $modalId;
$modelTitle = '';
$strRequired = '*';
$classBorderBottom = '';
switch ($mode) {
    case 'create':
        $modelTitle = 'เพิ่มข้อมูล';
        break;
    default:
        $modelTitle = 'แก้ไขข้อมูล';
        break;
}
$modalContent = empty($modalContent) ? new stdClass() : $modalContent;
@endphp

<!-- Modal -->
<div class="modal fade" id="{{ $modalId }}" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="staticBackdropLabel" aria-hidden="true">

    <div class="modal-dialog ">
        <form action="{{ url($actionUrl) }}" method="POST">
            <input type="hidden" name="{{ $csrf['name'] }}" value="{{ $csrf['hash'] }}" />
            <input type="hidden" name="id" value="{{ $id }}">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ $modelTitle }}</h5>
                </div>
                <div class="modal-body text-start">

                </div>
                <div class="modal-footer">
                    @if ($mode == 'create' || $mode == 'edit')
                        @include('/components/buttons/btn_save')
                    @endif
                    @include('/components/buttons/btn_close_modal')
                </div>
            </div>
        </form>
    </div>
</div>
<!-- End Modal -->
