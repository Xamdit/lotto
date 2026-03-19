@php
$actionUrl = empty($actionUrl) ? 'lotto_category' : $actionUrl;
$id = empty($id) ? 0 : $id;
$modalId = empty($modalId) ? 'modal-lottocategory' : $modalId;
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
                    <div class="row mb-2">
                        <label class="col-form-label col-sm-3 text-sm-start">ชื่อประเภท
                            {{ $strRequired }}:</label>
                        <div class="col-sm-8 {{ $classBorderBottom }}">
                            <input type="text" class="form-control" name="lotto_name"
                                value="{{ $mode == 'edit' ? trim($modalContent->lotto_name) : '' }}" id="" required>
                            <span class="text-danger" style="display:none;"></span>

                        </div>
                    </div>

                    <div class="row mb-2">
                        <label class="col-form-label col-sm-3 text-sm-start">รอบการออกรางวัล
                            {{ $strRequired }}:</label>
                        <div class="col-sm-8 {{ $classBorderBottom }}">
                            <input type="text" class="form-control" name="lotto_period"
                                value="{{ $mode == 'edit' ? trim($modalContent->lotto_period) : '' }}" id=""
                                required>
                            <span class="text-danger" style="display:none;"></span>

                        </div>
                    </div>

                    <div class="row mb-2">
                        <label class="col-form-label col-sm-3 text-sm-start">เวลาเปิดคีย์
                            {{ $strRequired }}:</label>
                        <div class="col-sm-8 {{ $classBorderBottom }}">
                            <input type="text" class="form-control datepick" name="lotto_date_open" id="lotto_date_open"
                                value="{{ $mode == 'edit' ? trim($modalContent->lotto_date_open) : '' }}" required>
                            <span class="text-danger" style="display:none;"></span>
                        </div>
                    </div>

                    <div class="row mb-2">
                        <label class="col-form-label col-sm-3 text-sm-start">กำหนดเวลาคีย์
                            {{ $strRequired }}:</label>
                        <div class="col-sm-8 {{ $classBorderBottom }}">
                            <input type="time" class="form-control" name="time_close" id="time_close"
                                value="{{ $mode == 'edit' ? trim($modalContent->time_close) : '' }}" id="" required>
                            <span class="text-danger" style="display:none;"></span>

                        </div>
                    </div>

                    <div class="row mb-2">
                        <label class="col-form-label col-sm-3 text-sm-start">เวลาออกรางวัล
                            {{ $strRequired }}:</label>
                        <div class="col-sm-8 {{ $classBorderBottom }}">
                            <input type="time" class="form-control" name="reward_time" id="reward_time"
                                value="{{ $mode == 'edit' ? trim($modalContent->reward_time) : '' }}" id="" required>
                            <span class="text-danger" style="display:none;"></span>

                        </div>
                    </div>

                    <div class="row mb-2">
                        <label class="col-form-label col-sm-3 text-sm-start">กลุ่มรางวัล
                            {{ $strRequired }}:</label>
                        <div class="col-sm-8 {{ $classBorderBottom }}">
                            @include('/components/select/status_lotto_group', [
                                'val' => $mode == 'edit' ? $modalContent->lotto_group_id : 1,
                            ])

                            <span class="text-danger" style="display:none;"></span>
                        </div>
                    </div>

                    {{-- <div class="row mb-2">
						<label class="col-form-label col-sm-3 text-sm-start">กำหนดรางวัล</label>
					</div>
					<div class="row mb-12">
						@foreach ($modalContent->items as $row)
						<div class="col-sm-3 {{ $classBorderBottom }}">
							<div class="form-check">
								<input class="form-check-input" type="checkbox" value="" name="menu-{{ $id }}" id="menu-{{ $id }}" checked>
								<label class="form-check-label" for="menu-{{ $id }}">
									{{ $row->description }}
								</label>
							</div>
						</div>
						@endforeach
					</div> --}}

                </div>
                <div class="modal-footer">
                    @if ($mode == 'create' || $mode == 'edit')
                        @include('/components/buttons/btn_save')
                    @endif
                    @include('/components/buttons/btn_close_modal')
                </div>
                <script type="text/javascript">
                    $(function() {
                        $('.datepick').datetimepicker({
                            format: 'yyyy-mm-dd hh:ii:ss',
                            autoclose: true,
                            language: 'th',
                            pickTime: true,
                            minView: 0,
                        });
                    });
                </script>
            </div>
        </form>
    </div>
</div>
<!-- End Modal -->
