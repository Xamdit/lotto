@extends('layouts.main_layout')

@section('content')
    <h1 class="h3 mb-3">{{ $title }}</h1>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">รายการ</h5>
                </div>
                <div class="card-body">

                    <div class="row">
                        <label class="col-form-label col-sm-2 text-sm-end">ประเภทหวย :</label>
                        <div class="col-sm-2">
                            @include('/components/select/status_lotto_type', [
                                'val' => '1',
                                'onEvent' => 'handleSelectLottoDate(this)',
                            ])
                        </div>
                        <label class="col-form-label col-sm-1 text-sm-end">งวดวันที่ :</label>
                        <div class="col-sm-2">
                            <input type="text" name="startDate" id="startDate" class="form-control datepicker-notime"
                                value="">
                        </div>
                    </div>

                    <hr>

                    <div class="table-responsive-sm mt-2" style="overflow-x: auto;">
                        <table id="table-dashbroad" class="table table-bordered text-center"
                            style="width: 140%;font-size: 12px;">
                            <thead style="background-color: #746d94 !important;">
                                <tr>
                                    <th rowspan="2" class="border-table" style="width: 10%;">ชนิดหวย</th>
                                    <th rowspan="2" class="border-table" style="width: 10%;">ยอดทั้งหมด</th>
                                    <th colspan="4" class="border-table col-subagent" style="width: 18%;">
                                        subagent</th>
                                    <th colspan="4" class="border-table col-agent" style="width: 18%;">agent
                                    </th>
                                    <th colspan="4" class="border-table col-master" style="width: 18%;">master
                                    </th>
                                    <th colspan="4" class="border-table col-company" style="width: 18%;">
                                        company</th>
                                </tr>
                                <tr>
                                    <th class="col-subagent border-table">ยอดส่งออก</th>
                                    <th class="col-subagent border-table">ถูกรางวัล</th>
                                    <th class="col-subagent border-table">ค่าคอม</th>
                                    <th class="col-subagent border-table">รวม</th>
                                    <th class="col-agent border-table">ยอดส่งออก</th>
                                    <th class="col-agent border-table">ถูกรางวัล</th>
                                    <th class="col-agent border-table">ค่าคอม</th>
                                    <th class="col-agent border-table">รวม</th>
                                    <th class="col-master border-table">ยอดส่งออก</th>
                                    <th class="col-master border-table">ถูกรางวัล</th>
                                    <th class="col-master border-table">ค่าคอม</th>
                                    <th class="col-master border-table">รวม</th>
                                    <th class="col-company border-table">ยอดส่งออก</th>
                                    <th class="col-company border-table">ถูกรางวัล</th>
                                    <th class="col-company border-table">ค่าคอม</th>
                                    <th class="col-company border-table">รวม</th>
                                </tr>
                            </thead>
                            <tbody id="tbody-dashbroad">
                                <tr>
                                    <td colspan="18">--ไม่พบข้อมูล--</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <h2 class="mt-4">รวมทั้งหมด</h2>
                    <div class="table-responsive-sm mt-2" style="overflow-x: auto;">
                        <table id="table-dashbroad" class="table table-bordered text-center"
                            style="width: 140%;font-size: 12px;">
                            <thead style="background-color: #746d94 !important;">
                                <tr>
                                    <th rowspan="2" class="border-table" style="width: 10%;">ชื่อผู้ใช้</th>
                                    <th rowspan="2" class="border-table" style="width: 10%;">ระดับ</th>
                                    <th rowspan="2" class="border-table" style="width: 10%;">ยอดทั้งหมด</th>
                                    <th colspan="4" class="border-table col-subagent" style="width: 18%;">
                                        subagent</th>
                                    <th colspan="4" class="border-table col-agent" style="width: 18%;">agent
                                    </th>
                                    <th colspan="4" class="border-table col-master" style="width: 18%;">master
                                    </th>
                                    <th colspan="4" class="border-table col-company" style="width: 18%;">
                                        company</th>
                                </tr>
                                <tr>
                                    <th class="col-subagent border-table">ยอดส่งออก</th>
                                    <th class="col-subagent border-table">ถูกรางวัล</th>
                                    <th class="col-subagent border-table">ค่าคอม</th>
                                    <th class="col-subagent border-table">รวม</th>
                                    <th class="col-agent border-table">ยอดส่งออก</th>
                                    <th class="col-agent border-table">ถูกรางวัล</th>
                                    <th class="col-agent border-table">ค่าคอม</th>
                                    <th class="col-agent border-table">รวม</th>
                                    <th class="col-master border-table">ยอดส่งออก</th>
                                    <th class="col-master border-table">ถูกรางวัล</th>
                                    <th class="col-master border-table">ค่าคอม</th>
                                    <th class="col-master border-table">รวม</th>
                                    <th class="col-company border-table">ยอดส่งออก</th>
                                    <th class="col-company border-table">ถูกรางวัล</th>
                                    <th class="col-company border-table">ค่าคอม</th>
                                    <th class="col-company border-table">รวม</th>
                                </tr>
                            </thead>
                            <tbody id="tbody-dashbroad">
                                <tr>
                                    <td colspan="2">รวม</td>
                                    <td>0.00</td>
                                    <td>0.00</td>
                                    <td>0.00</td>
                                    <td>0.00</td>
                                    <td>0.00</td>
                                    <td>0.00</td>
                                    <td>0.00</td>
                                    <td>0.00</td>
                                    <td>0.00</td>
                                    <td>0.00</td>
                                    <td>0.00</td>
                                    <td>0.00</td>
                                    <td>0.00</td>
                                    <td>0.00</td>
                                    <td>0.00</td>
                                    <td>0.00</td>
                                    <td>0.00</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
