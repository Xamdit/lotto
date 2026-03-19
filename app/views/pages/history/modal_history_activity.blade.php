@php

$modalId = empty($modalId) ? 'modal-history-activity' : $modalId;
$modalDate = empty($modalDate) ? '' : $modalDate;
$modalUserId = empty($modalUserId) ? 0 : $modalUserId;
$modalContent = empty($modalContent) ? new stdClass() : $modalContent;
$modalContentList = getContentHistory($modalUserId, $modalDate);
@endphp
<!-- Modal -->
<div class="modal fade" id="{{ $modalId }}" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered ">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="staticBackdropLabel">มุมมองกิจกรรม</h5>
            </div>
            <div class="modal-body text-start">

                <div class="row mb-1">
                    <label class="col-form-label col-sm-3 text-sm-start">วันที่ทำรายการ :</label>
                    <div class="col-sm-7 col-form-label">
                        <span>{{ convertDateThaiTime($modalContent->created_at->getTimestamp()) }}</span>
                    </div>
                </div>

                <div class="row mb-1">
                    <label class="col-form-label col-sm-3 text-sm-start">username :</label>
                    <div class="col-sm-7 col-form-label">
                        <span>{{ $modalContent->username }}</span>
                    </div>
                </div>

                <div class="row mb-1">
                    <label class="col-form-label col-sm-3 text-sm-start">ชื่อสมาชิก :</label>
                    <div class="col-sm-7 col-form-label">
                        <span>{{ $modalContent->firstname . ' ' . $modalContent->lastname }}</span>
                    </div>
                </div>

                <hr>

                <div class="row">
                    <div class="col-12">
                        <ul class="timeline mt-2 mb-0">

                            @foreach ($modalContentList as $item)
                                <li class="timeline-item">
                                    <strong>{{ $item->historyAction->action_name }}</strong>
                                    <span
                                        class="float-end text-muted text-sm">{{ date('H:i', strtotime($item->created_at)) }}</span>
                                    <p>{{ $item->history_activity }}</p>
                                </li>
                            @endforeach

                        </ul>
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
