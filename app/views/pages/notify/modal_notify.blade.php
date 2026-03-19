@php

$modalId = empty($modalId) ? 'modal-notify' : $modalId;
$modelTitle = '';
switch ($mode) {
    case 'detail':
        $modelTitle = 'ดูรายละเอียด';
        break;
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
    <div class="modal-dialog modal-dialog-centered ">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="staticBackdropLabel">{{ $modelTitle }}</h5>
            </div>
            <div class="modal-body text-start">

                <div class="row">
                    <label class="col-form-label col-sm-3 text-sm-start">วันที่แจ้งเตือน :</label>
                    <div class="col-sm-9">
                        <label
                            class="col-form-label">{{ convertDateThaiTime($modalContent->created_at->getTimestamp()) }}</label>
                    </div>
                </div>

                <div class="row">
                    <label class="col-form-label col-sm-3 text-sm-start">ข้อความแจ้งเตือน :</label>
                    <div class="col-sm-9">
                        <label class="col-form-label">{{ $modalContent->historyAction->action_name }}</label>
                    </div>
                </div>

                <div class="row">
                    <label class="col-form-label col-sm-3 text-sm-start">รายเอียด :</label>
                    <div class="col-sm-9">
                        <label class="col-form-label">{{ $item->notify_detail }}</label>
                    </div>
                </div>

                <div class="row">
                    <label class="col-form-label col-sm-3 text-sm-start">สถานะ :</label>
                    <div class="col-sm-9 col-form-label">
                        {!! statusNotify($item->sts) !!}
                    </div>
                </div>


            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times-circle"></i> ปิด
                </button>
            </div>
        </div>
    </div>
</div>
<!-- End Modal -->
