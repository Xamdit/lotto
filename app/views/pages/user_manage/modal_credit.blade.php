@php
$userId = $_SESSION['users']['user_id'];
$userTypeName = $_SESSION['users']['type_name'];
$balanceUser = getBalanceByUserId($userId);
$actionUrl = empty($actionUrl) ? 'lotto_blank' : $actionUrl;
$id = empty($id) ? 0 : $id;
$modalId = empty($modalId) ? 'modal-user-credit' : $modalId;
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
$idFormCredit = "form-credit-$modalContent->id";
$idBalanceWithdraw = "user-balnce-withdraw-$modalContent->id";
$idValDeposit = "value-deposit-$modalContent->id";
@endphp

<!-- Modal -->
<div class="modal fade" id="{{ $modalId }}" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="staticBackdropLabel" aria-hidden="true">

    <div class="modal-dialog ">
        <form action="{{ url($actionUrl) }}" method="POST" id="{{ $idFormCredit }}"
            onsubmit="return handleSubmit(event,'#{{ $idBalanceWithdraw }}','#{{ $idValDeposit }}')">
            <input type="hidden" name="{{ $csrf['name'] }}" value="{{ $csrf['hash'] }}" />
            <input type="hidden" name="id" value="{{ $id }}">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ $modelTitle }}</h5>
                </div>
                <div class="modal-body text-start">
                    <input type="hidden" class="form-control" name="data[userid_withdraw]" value="{{ $userId }}">
                    <input type="hidden" class="form-control" name="user_typename" value="{{ $userTypeName }}">

                    <input type="hidden" class="form-control" name="data[userid_deposit]"
                        value="{{ $modalContent->id }}">
                    <input type="hidden" class="form-control" id="{{ $idBalanceWithdraw }}"
                        name="data[balance_withdraw]" value="{{ $balanceUser }}" readonly>

                    <div class="mb-3 row">
                        <label class="col-sm-4 col-form-label">เติม เครดิต ให้กับ:</label>
                        <label
                            class="col-sm-8 col-form-label">{{ $modalContent->firstname . ' ' . $modalContent->lastname }}
                            {!! statusTypeUser($modalContent->type_user) !!}</label>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-4 col-form-label">เครดิต คงเหลือ:</label>
                        <div class="col-sm-8">
                            <input type="number" class="form-control" name="data[balance_deposit]"
                                value="{{ $modalContent->credit_balance }}" readonly>
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label class="col-sm-4 col-form-label">จำนวน เครดิต :</label>
                        <div class="col-sm-8">
                            <input type="number" id="{{ $idValDeposit }}" class="form-control"
                                name="data[amount_deposit]" value="">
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

<script>
    function handleSubmit(e, idBalnceWith, idDeposit) {

        const userTypeName = $('input[name="user_typename"]').val()
        const valBlanceWithdraw = parseFloat($(idBalnceWith).val())
        const valDeposit = parseFloat($(idDeposit).val())
        if (valDeposit > valBlanceWithdraw && userTypeName !== 'Company') {
            e.preventDefault()
            alert(`จำนวนเครดิต ของคุณมี ${valBlanceWithdraw} เครดิตไม่เพียงพอ`)
            return false
        } else {

            return true
        }


    }
</script>
