@php
$actionUrl = empty($actionUrl) ? 'award_period' : $actionUrl;
$id = empty($id) ? 0 : $id;
$modalId = empty($modalId) ? 'modal-lottolimit' : $modalId;
$modelTitle = '';
$strRequired = '*';
$classBorderBottom = '';
switch ($mode) {
    case 'detail':
        $modelTitle = 'ดูรายละเอียด';
        $strRequired = '';
        $classBorderBottom = 'border-bottom';
        break;
    case 'create':
        $modelTitle = 'เพิ่มข้อมูล';
        $id = -1;
        break;
    default:
        $modelTitle = 'แก้ไขข้อมูล';

        break;
}

echo '<script>
    $(function() {
                handleSelectLottoDateModal(\'#select-lotto-type\', \'lotto-date-modal\')
                })
</script>';
$modalContent = empty($modalContent) ? new stdClass() : $modalContent;
@endphp
<input type="hidden" id="temp-lotto-date-{{ $id }}" value="{{ $mode == 'edit' ? $id : 0 }}">
<!-- Modal -->
@if ($id != 0)
    <div class="modal fade" id="{{ $modalId }}" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">

        <div class="modal-dialog">
            <form action="{{ url($actionUrl) }}" method="POST">
                <input type="hidden" name="{{ $csrf['name'] }}" value="{{ $csrf['hash'] }}" />
                <input type="hidden" name="id" value="{{ $id }}">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">{{ $modelTitle }}</h5>
                    </div>
                    <div class="modal-body text-start">

                        <div class="row mb-2">
                            <label class="col-form-label col-sm-4 text-sm-start">ประเภทหวย
                                *: </label>
                            <div class="col-sm-8 text-start">
                                @include(
                                    '/components/select/status_lotto_type',
                                    [
                                        'groupLotto' => 1,
                                        'val' => $mode == 'edit' ? $modalContent->lotto_type : 1,
                                    ]
                                )
                            </div>
                        </div>

                        <div class="row mb-2">
                            <label class="col-form-label col-sm-4 text-sm-start">วันที่ออกรางวัล
                                *:</label>
                            <div class="col-sm-8 text-start">
                                <input type="text" class="form-control datepicker-notime" name="date_closed"
                                    value="{{ empty($date) ? '' : convertDateThaiNoTime2($date) }}">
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
@endif
<script>
    function handleSelectLottoDateModal(node, idSelect) {
        const hostName = window.location.hostname
        const urlOrigin = window.location.origin
        const urlPath = window.location.pathname
        const urlPathArr = urlPath.split('/')
        const urlFull = hostName === 'localhost' ? urlOrigin + '/' + urlPathArr[1] : urlOrigin

        const selectVal = $(node).val()
        const idSelectUserType = `#${idSelect}`
        $.ajax({
            type: "POST",
            url: urlFull + '/api/get-lottodate',
            data: {
                csrf_test_name: csrf_hash,
                lottoType: selectVal,
            },
            dataType: "json",
            beforeSend: function() {},
            complete: function() {},
            success: function(data) {
                $(idSelectUserType).children().remove();
                if (data.length > 0) {
                    data.forEach((item, key) => {
                        let textOpt =
                            `<option value="${item.id}">${item.date_closed}</option>`
                        $(idSelectUserType).append(textOpt)
                    })
                } else {
                    let textOpt =
                        `<option value="0">--ไม่พบข้อมูล--</option>`
                    $(idSelectUserType).append(textOpt)
                }
            },
            error: function(data) {
                console.log(data);
            }
        })
    }

    function handleModalLottoLimit(obj) {
        console.log('handleModalLottoLimit', obj);
        $('#id').val(obj.id)
        $('#select-lotto-type option[value=' + obj.lotto_type + ']').attr('selected', 'selected')
        $('#otto-date-modal option[value=' + obj.lotto_date + ']').attr('selected', 'selected')
        $('#lotto-number').val(obj.number)
        $('#otto-date-modal option[value=' + obj.lotto_date + ']').attr('selected', 'selected')
        $('#otto-date-modal option[value=' + obj.lotto_date + ']').attr('selected', 'selected')


    }
</script>
<!-- End Modal -->
