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

    <div class="modal-dialog modal-xl">
        <form action="{{ url($actionUrl) }}" method="POST">
            <input type="hidden" name="{{ $csrf['name'] }}" value="{{ $csrf['hash'] }}" />
            <input type="hidden" name="id" value="{{ $id }}">
            <input type="hidden" name="data[label]" value="general">
            <input type="hidden" name="mode" value="{{ $mode }}">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ $modelTitle }}</h5>
                </div>
                <div class="modal-body text-start">

                    <div class="mb-3 row">
                        <label class="col-form-label col-sm-2 text-sm-end">ประเภทหวย :</label>
                        <div class="col-sm-2">
                            @include('/components/select/status_lotto_type', [
                                'val' => empty($modalContent->lotto_type) ? 0 : $modalContent->lotto_type,
                                'onEvent' => 'handleSelectLottoDateValue(this,"#modal-lotto-date")',
                                'name' => 'data[lotto_type]',
                                'id' => 'modalLottoType',
                            ])
                        </div>
                        <label class="col-form-label col-sm-2 text-sm-end">งวดวันที่ :</label>
                        <div class="col-sm-2">
                            <select name="data[result_date]" id="modal-lotto-date" class="form-control form-select"
                                onchange="calculateLottoRisk('#modalLottoType', '#modal-lotto-date')">
                            </select>
                        </div>
                        <label class="col-form-label col-sm-2 text-sm-end">ผลรางวัลที่ 1 :</label>
                        <div class="col-sm-2">
                            <input type="text" class="form-control" name="data[special]" maxlength="6"
                                value="{{ empty($modalContent->special) ? '000000' : $modalContent->special }}">
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label class="col-form-label col-sm-2 text-sm-end">3 ตัวบน/ตรง :</label>
                        <div class="col-sm-2">
                            <input type="text" class="form-control" name="data[three_tong]" maxlength="3"
                                value="{{ empty($modalContent->three_tong) ? '000' : $modalContent->three_tong }}">
                        </div>
                        <label class="col-form-label col-sm-2 text-sm-end">3 ตัวโต๊ด :</label>
                        <div class="col-sm-2">
                            <input type="text" class="form-control" name="data[three_tod]" maxlength="3"
                                value="{{ empty($modalContent->three_tod) ? '000' : $modalContent->three_tod }}">
                        </div>
                        <label class="col-form-label col-sm-2 text-sm-end">3 ตัวหน้า 2 เบอร์ ขั้นด้วย , :</label>
                        <div class="col-sm-2">
                            <input type="text" class="form-control" name="data[three_up]"
                                value="{{ empty($modalContent->three_up) ? '000' : $modalContent->three_up }}">
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label class="col-form-label col-sm-2 text-sm-end">3 ตัวล่าง 2 เบอร์ ขั้นด้วย , :</label>
                        <div class="col-sm-2">
                            <input type="text" class="form-control" name="data[three_back]"
                                value="{{ empty($modalContent->three_back) ? '000' : $modalContent->three_back }}">
                        </div>
                        <label class="col-form-label col-sm-2 text-sm-end">2 ตัวบน :</label>
                        <div class="col-sm-2">
                            <input type="text" class="form-control" name="data[two_up]" maxlength="2"
                                value="{{ empty($modalContent->two_up) ? '00' : $modalContent->two_up }}">
                        </div>
                        <label class="col-form-label col-sm-2 text-sm-end">2 ตัวล่าง :</label>
                        <div class="col-sm-2">
                            <input type="text" class="form-control" name="data[two_down]" maxlength="2"
                                value="{{ empty($modalContent->two_down) ? '00' : $modalContent->two_down }}">
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label class="col-form-label col-sm-2 text-sm-end">วิ่งบน :</label>
                        <div class="col-sm-2">
                            <input type="text" class="form-control" name="data[run_up]"
                                value="{{ empty($modalContent->run_up) ? '0' : $modalContent->run_up }}">
                        </div>
                        <label class="col-form-label col-sm-2 text-sm-end">วิ่งล่าง :</label>
                        <div class="col-sm-2">
                            <input type="text" class="form-control" name="data[run_down]"
                                value="{{ empty($modalContent->run_down) ? '0' : $modalContent->run_down }}">
                        </div>
                        <label class="col-form-label col-sm-2 text-sm-end">เวลาปิด :</label>
                        <div class="col-sm-2">
                            <input type="time" class="form-control" name="data[time]"
                                value="{{ empty($modalContent->time) ? '0' : $modalContent->time }}">
                        </div>
                    </div>

                    <hr>

                    <div class="accordion" id="accordionExample">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingOne">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                    คำนวณความเสี่ยง &nbsp;&nbsp;&nbsp;<div class="spinner-border text-primary"
                                        id="modal-lotto-calculate-spinner" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                </button>

                            </h2>
                            <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">

                                    <div class="table-responsive-sm">
                                        <table class="table table-striped text-center">
                                            <thead class="fw-bold">
                                                <tr>
                                                    <th style="width: 10%;">หวย</th>
                                                    <th style="width: 20%;">จำนวนเบอร์</th>
                                                    <th style="width: 20%;">รวม</th>
                                                    <th style="width: 20%;">ส่วนลด %</th>
                                                    <th style="width: 10%;">คงเหลือ</th>
                                                </tr>
                                            </thead>
                                            <tbody id="modal-tbody-calculate-risk">
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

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
<script src="{{ asset_url('/js/plugin_custom/lotto_select_type/select_lottotype.js') }}"></script>
<script src="{{ asset_url('/js/plugin_custom/lotto_calculate_risk.js') }}"></script>

<script>
    $(async function() {
        await handleSelectLottoDateValue('#modalLottoType', '#modal-lotto-date')
        await calculateLottoRisk('#modalLottoType', '#modal-lotto-date')
    })
</script>
