@extends('layouts.main_layout', ['classPaddingContent' => 'ps-2 pe-2'])

@section('content')
    @php
    if (!empty($lottoTypeId)) {
        echo '<script>
            $(function() {
                $("#lotto-type-'.$lottoTypeId.'").prop("checked", true)
                handleSearch2()
            })
        </script>';
    }
    @endphp


    <h1 class="h3 mb-3">{{ $title }}</h1>
    <input type="hidden" id="user-id-dashbroad" value="{{ $userIdLotto }}">
    <input type="hidden" id="user-type-dashbroad" value="{{ $userType }}">
    <input type="hidden" id="lottotype-id" value="{{ $lottoTypeId }}">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">

                    <div class="row">
                        <label class="col-form-label col-12 col-md-1 text-sm-end">ข้อมูลวันที่</label>
                        <div class="col-sm-4">
                            <div class="input-group ">
                                <input type="text" name="startDate" id="startDate" class="form-control datepicker-notime"
                                    value="{{ $search['startDate'] }}">
                                <span class="input-group-text"><i class="far fa-calendar-alt"></i></span>
                                <input type="text" name="endDate" id="endDate" class="form-control datepicker-notime"
                                    value="{{ $search['endDate'] }}">
                            </div>
                        </div>
                        <div class="col-sm-2">
                            @include('/components/buttons/btn_search', [
                                'onEvent' => 'handleSearch2()',
                            ])
                        </div>
                    </div>


                    <div class="row mt-5">
                        <div class="col-2">
                            <div class="form-check">
                                <input class="form-check-input lotto-type-all" type="checkbox" value="all"
                                    onchange="handleCheckAll(this)">
                                <label class="form-check-label" for="flexCheckDefault">
                                    ทั้งหมด
                                </label>
                            </div>
                        </div>
                        @foreach ($lottoType as $item)
                            <div class="col-2">
                                <div class="form-check">
                                    <input class="form-check-input lotto-type" type="checkbox" value="{{ $item->id }}"
                                        id="lotto-type-{{ $item->id }}" onchange="handleSearch2()">
                                    <label class="form-check-label" for="flexCheckDefault">
                                        {{ $item->lotto_name }}
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <hr>

                    <div class="row">
                        <div class="col-12 text-center">
                            <div class="spinner-border text-primary" role="status" id="lotto-calculate-spinner"
                                style="display: none;">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                    </div>

                    @if (!empty($lottoTypeId))
                        <div class="mb-3 row">
                            <label class="col-sm-1 col-form-label"><button class="btn btn-primary btn-sm"
                                    onclick="history.back()">ย้อนกลับ</button></label>
                        </div>
                        <hr>
                    @endif

                    <div class="table-responsive-sm mt-2" style="overflow-x: auto;">
                        <table id="table-dashbroad" class="table table-bordered text-center"
                            style="width: 140%;font-size: 12px;">
                            <thead style="background-color: #746d94 !important;">
                                <tr>
                                    <th rowspan="2" class="border-table" style="width: 10%;">ผู้ใช้งาน</th>
                                    <th rowspan="2" class="border-table" style="width: 10%;">ระดับชั้น</th>
                                    <th rowspan="2" class="border-table" style="width: 8%%;">ยอดทั้งหมด</th>
                                    <th colspan="4" class="border-table col-agent" style="width: 18%;">
                                        agent</th>
                                    <th colspan="5" class="border-table col-master" id="th-master" style="width: 18%;">
                                        master
                                    </th>
                                    <th colspan="5" class="border-table col-senior" id="th-senior" style="width: 18%;">
                                        senior
                                    </th>
                                    <th colspan="4" class="border-table col-company" style="width: 18%;">
                                        company</th>
                                </tr>
                                <tr>
                                    <th class="col-agent border-table">ยอดส่งออก</th>
                                    <th class="col-agent border-table">ถูกรางวัล</th>
                                    <th class="col-agent border-table">ค่าคอม</th>
                                    <th class="col-agent border-table">รวม</th>
                                    <th class="col-master border-table">ยอดเงินรับ</th>
                                    <th class="col-master col-master-send border-table">ยอดส่งออก</th>
                                    <th class="col-master border-table">ถูกรางวัล</th>
                                    <th class="col-master border-table">ค่าคอม</th>
                                    <th class="col-master border-table">รวม</th>
                                    <th class="col-senior border-table">ยอดเงินรับ</th>
                                    <th class="col-senior col-senior-send border-table">ยอดส่งออก</th>
                                    <th class="col-senior border-table">ถูกรางวัล</th>
                                    <th class="col-senior border-table">ค่าคอม</th>
                                    <th class="col-senior border-table">รวม</th>
                                    <th class="col-company border-table">ยอดเงินรับ</th>
                                    <th class="col-company border-table">ถูกรางวัล</th>
                                    <th class="col-company border-table">ค่าคอม</th>
                                    <th class="col-company border-table">รวม</th>
                                </tr>
                            </thead>
                            <tbody id="tbody-dashbroad">

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('/pages/dashbroad/modal_detail')
@endsection


@push('scripts')
    <script>
        var csrf_name = '{{ $csrf['name'] }}'
        var csrf_hash = '{{ $csrf['hash'] }}'
        var urlApiGetbalance = '{{ $urlApiGetBalance }}'
        var urlApiGetDeatilBalance = '{{ $urlApiGetDetailBalance }}'
    </script>

    <script src="{{ asset_url('/js/plugin_custom/lotto_dashbroad.js') }}"></script>

    <script>
        $(function() {

            if ($.cookie('startDate')) {
                $('#startDate').val($.cookie('startDate'))

            }

            if ($.cookie('dateEnd')) {
                $('#dateEnd').val($.cookie('dateEnd'))
            }

            if ($('#lottotype-id').val() == 0) {

                if ($.cookie('checkbox_lottotype')) {
                    const cheLottoType = $.cookie('checkbox_lottotype').split('_')

                    if ($.cookie('check_all') != undefined && $.cookie('check_all') !== 'all') {
                        cheLottoType.forEach(element => {

                            if (element) {
                                $(`#lotto-type-${element}`).prop('checked', true)
                            }
                        });
                        handleSearch2()
                    }
                }

                if ($.cookie('check_all') != undefined && $.cookie('check_all') === 'all') {
                    $('.lotto-type-all').prop('checked', true)
                    $('.lotto-type').prop('checked', true)
                    handleSearch2()
                }

            }

            checkShowHideTrByUserType()
        })
    </script>
@endpush
