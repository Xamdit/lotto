@php
$placeholder = empty($placeholder) ? 'พิมพ์คำค้นหา' : $placeholder;
@endphp

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">ค้นหา</h5>
            </div>
            <div class="card-body">
                <form action="{{ url($actionUrl) }}" method="get">
                    <div class="mb-3 row">
                        <label class="col-form-label col-sm-2 text-sm-end">ค้นหา :</label>
                        <div class="col-sm-9">
                            <input type="text" name="keyword" class="form-control" placeholder="{{ $placeholder }}"
                                value="{{ $searchData['keyword'] }}">
                        </div>
                    </div>

                    <div class="mb-2 row">
                        <label class="col-form-label col-sm-2 text-sm-end">วันที่ทำรายการ :</label>
                        <div class="col-sm-4">

                            <div class="input-group mb-3">
                                <input type="text" name="startDate" class="form-control datepicker"
                                    value="{{ $search['startDate'] }}">
                                <span class="input-group-text"><i class="far fa-calendar-alt"></i></span>
                                <input type="text" name="endDate" class="form-control datepicker"
                                    value="{{ $search['endDate'] }}">
                            </div>

                        </div>

                        <label class="col-form-label col-sm-2 text-sm-end">ประเภทประวัติ :</label>
                        <div class="col-sm-3">
                            @include('/components/select/status_action_history',['value'=>$searchData['statusHistory']])
                        </div>

                    </div>

                    <div class="mb-2 row">
                        <label class="col-form-label col-sm-2 text-sm-end">สภานะ :</label>
                        <div class="col-sm-2">
                            @include('/components/select/status_notify',['value'=>$searchData['status']])
                        </div>
                    </div>


                    <div class="row">
                        <div class="col-12 text-center">
                            @include('/components/buttons/btn_search',['classStyle'=>'me-2'])
                            @include('/components/buttons/btn_reset',['actionUrl'=>$actionUrl])
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
