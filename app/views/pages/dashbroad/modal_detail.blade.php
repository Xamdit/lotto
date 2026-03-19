@php
$actionUrl = empty($actionUrl) ? '#' : $actionUrl;
$id = empty($id) ? 0 : $id;
$modalId = empty($modalId) ? 'modal-dahbroad-detail' : $modalId;
$modelTitle = 'แสดงรายการ';
$strRequired = '*';
$classBorderBottom = '';

@endphp

<!-- Modal -->
<div class="modal fade" id="{{ $modalId }}" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="staticBackdropLabel" aria-hidden="true">

    <div class="modal-dialog modal-lg">

        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ $modelTitle }}</h5>
            </div>
            <div class="modal-body text-start">
                <div class="text-center">
                    <div class="spinner-border" role="status" id="lotto-detail-spinner">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
                <div class="table-responsive-sm mt-2" style="overflow-x: auto;">
                    <table id="table-dashbroad" class="table table-bordered text-center">
                        <thead class="text-white" style="background-color: #746d94 !important;">
                            <th>ลำดับ</th>
                            <th>หมายเลขโพย</th>
                            <th>งวดวันที่</th>
                            <th>ตัวเลข</th>
                            <th>ยอดแทง</th>
                            <th>รางวัล</th>
                            <th>คอมมิชชัน</th>
                            <th>ยอดถูกรางวัล</th>
                        </thead>
                        <tbody id="tbody-dashbroad-detail">

                        </tbody>
                    </table>
                </div>

            </div>
            <div class="modal-footer">
                @include('/components/buttons/btn_close_modal')
            </div>
        </div>

    </div>
</div>
<!-- End Modal -->
