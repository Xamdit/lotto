@php
$actionUrl = empty($actionUrl) ? 'lotto_award_result' : $actionUrl;
$id = empty($id) ? 0 : $id;
$modalId = empty($modalId) ? 'modal-award-result' : $modalId;
$modelTitle = 'รายการ';
@endphp

<!-- Modal -->
<div class="modal fade" id="{{ $modalId }}" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="staticBackdropLabel" aria-hidden="true">

    <div class="modal-dialog modal-xl">

        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ $modelTitle }}</h5>
            </div>
            <div class="modal-body text-start">
                <div class="row">
                    <div class="col-12">
                        <h2 id="title">หวยรัฐบาล <div id="spinner-lotto-reward" class="spinner-border text-primary"
                                role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </h2>

                    </div>
                    <div class="col-12">
                        <div class="table-responsive-sm">
                            <table class="table table-striped  text-center">
                                <thead class="table-primary">
                                    <tr>
                                        <th style="width: 15%;">งวดประจำวันที่</th>
                                        <th style="width: 15%;">3 ตัวบน</th>
                                        <th style="width: 15%;">2 ตัวบน</th>
                                        <th style="width: 15%;">2 ตัวล่าง</th>
                                        <th style="width: 15%;">3 ตัวล่าง</th>
                                    </tr>
                                </thead>
                                <tbody id="tbody-lotto-thai">
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="table-responsive-sm">
                    <table class="table table-striped  text-center">
                        <thead class="table-primary">
                            <tr>
                                <th style="width: 15%;">ประเภทหวย</th>
                                <th style="width: 15%;">หมายเลข</th>
                                <th style="width: 15%;">จำนวนถูกรางวัล</th>
                                <th style="width: 15%;">จำนวนได้/เสีย</th>
                            </tr>
                        </thead>
                        <tbody id="tbody-lotto-reward-result">
                        </tbody>
                    </table>
                </div>

            </div>
            <div class="modal-footer">
                @include('/components/buttons/btn_save', [
                    'id' => 'modal-submit',
                    'onEvent' => 'handleSave(this)',
                ])
                @include('/components/buttons/btn_close_modal', [
                    'id' => 'modal-lotto-close',
                ])
            </div>
        </div>

    </div>
</div>
<!-- End Modal -->
