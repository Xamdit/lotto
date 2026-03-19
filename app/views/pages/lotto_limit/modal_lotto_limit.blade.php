@php
$userId = $_SESSION['users']['user_id'];
$actionUrl = empty($actionUrl) ? 'lotto_limit' : $actionUrl;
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
        break;
    default:
        $modelTitle = 'แก้ไขข้อมูล';

        break;
}

$modalContent = empty($modalContent) ? new stdClass() : $modalContent;
@endphp
<input type="hidden" id="temp-lotto-date-{{ $id }}"
    value="{{ $mode == 'edit' ? $modalContent->lotto_date : 0 }}">
<!-- Modal -->
<div class="modal fade" id="{{ $modalId }}" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="staticBackdropLabel" aria-hidden="true">

    <div class="modal-dialog">
        <form action="{{ url($actionUrl) }}" method="POST">
            <input type="hidden" name="{{ $csrf['name'] }}" value="{{ $csrf['hash'] }}" />
            <input type="hidden" name="id" id="id-modal" value="{{ $id }}">
            <input type="hidden" name="data[user_id]" value="{{ $userId }}">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ $modelTitle }}</h5>
                </div>
                <div class="modal-body text-start">

                    <div class="row mb-2">
                        <label class="col-form-label col-sm-4 text-sm-start">ประเภทหวย
                            *:</label>
                        <div class="col-sm-8 text-start">
                            @include('/components/select/status_lotto_type', [
                                'name' => 'data[lotto_type]',
                                'id' => 'select-lotto-type',
                                'onEvent' => "handleSelectLottoDate(this,'#lotto-date-modal')",
                            ])
                        </div>
                    </div>

                    <div class="row mb-2">
                        <label class="col-form-label col-sm-4 text-sm-start">งวด
                            *:</label>
                        <div class="col-sm-8 text-start">
                            <select name="data[lotto_date]" id="lotto-date-modal" class="form-control form-select">
                            </select>
                        </div>
                    </div>

                    <div class="row mb-2">
                        <label class="col-form-label col-sm-4 text-sm-start">ชื่อหวย
                            *:</label>
                        <div class="col-sm-8 text-start">
                            @include(
                                '/components/select/status_lotto_reward_type',
                                [
                                    'name' => 'data[lotto_reward_type]',
                                    'val' => $mode == 'edit' ? $modalContent->lotto_reward_type : 0,
                                ]
                            )
                        </div>
                    </div>

                    <div class="row mb-2">
                        <label class="col-form-label col-sm-4 text-sm-start">เลขอั้น
                            *:</label>
                        <div class="col-sm-8 text-start">
                            <input type="text" class="form-control" name="data[number]" id="lotto-number" value="">
                        </div>
                    </div>

                    <div class="row mb-2">
                        <label class="col-form-label col-sm-4 text-sm-start">ราคาที่จ่าย
                            *:</label>
                        <div class="col-sm-8 text-start">
                            <input type="text" class="form-control" name="data[reward]" id="lotto-reward" value="">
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

<script src="{{ asset_url('/js/plugin_custom/lotto_select_type/select_lottotype.js') }}"></script>
<script>
    $(function() {
        handleSelectLottoDate('#statusLottoType')
    })
</script>

<script>
    function handleModalLottoLimit(obj) {
        console.log('handleModalLottoLimit', obj);
        $('#id-modal').val(obj.id)
        $('#select-lotto-type option[value=' + obj.lotto_type + ']').attr('selected', 'selected')
        $('#lotto-date-modal option[value=' + obj.lotto_date + ']').attr('selected', 'selected')
        $('#statusLottoRewardType option[value=' + obj.lotto_date + ']').attr('selected', 'selected')
        $('#lotto-number').val(obj.number)
        $('#lotto-reward').val(obj.reward)
        $('#lotto-user-type option[value=' + obj.lotto_date + ']').attr('selected', 'selected')
    }
</script>
<!-- End Modal -->
