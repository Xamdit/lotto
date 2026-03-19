@php

$modalId = empty($modalId) ? 'modal-history' : $modalId;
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

                <div class="row mb-1">
                    <label class="col-form-label col-sm-3 ">วันที่ทำรายการ :</label>
                    <div class="col-sm-7 col-form-label">
                        <span>{{ convertDateThaiTime($modalContent->created_at->getTimestamp()) }}</span>
                    </div>
                </div>

                <div class="row mb-1">
                    <label class="col-form-label col-sm-3 ">ประเภทประวัติ :</label>
                    <div class="col-sm-7 col-form-label">
                        <span>{{ $modalContent->historyAction->action_name }}</span>
                    </div>
                </div>

                <div class="row mb-1">
                    <label class="col-form-label col-sm-3 ">username :</label>
                    <div class="col-sm-7 col-form-label">
                        <span>{{ $modalContent->username }}</span>
                    </div>
                </div>

                <div class="row mb-1">
                    <label class="col-form-label col-sm-3 ">ชื่อสมาชิก :</label>
                    <div class="col-sm-7 col-form-label">
                        <span>{{ $modalContent->firstname . ' ' . $modalContent->lastname }}</span>
                    </div>
                </div>

                <div class="row mb-1">
                    <label class="col-form-label col-sm-3 ">กิจกรรม :</label>
                    <div class="col-sm-7 col-form-label">
                        <span>{{ $modalContent->history_activity }}</span>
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
