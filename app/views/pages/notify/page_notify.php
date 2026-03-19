<h1 class="h3 mb-3">ข้อความแจ้งเตือน</h1>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">ค้นหา</h5>
            </div>
            <div class="card-body">

                <form>
                    <div class="mb-2 row">
                        <label class="col-form-label col-sm-2 text-sm-end">ค้นหา :</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" placeholder="">
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label class="col-form-label col-sm-2 text-sm-end">สภานะ :</label>
                        <div class="col-sm-2">
                            <select name="" class="form-control form-select">
                                <option value="0">ทั้งหมด</option>
                                <option value="1">อ่านแล้ว</option>
                                <option value="2">ยังไม่ได้อ่าน</option>
                            </select>
                        </div>
                        <label class="col-form-label col-sm-2 text-sm-end">ข้อความแจ้งเตือน :</label>
                        <div class="col-sm-2">
                            <select name="" class="form-control form-select">
                                <option value="0">ทั้งหมด</option>
                                <option value="1">รายการ ฝาก</option>
                                <option value="2">รายการ ถอน</option>
                            </select>
                        </div>

                    </div>

                    <div class="row mt-3">
                        <div class="col-12 text-center">
                            <button class="btn btn-pill btn-primary me-2">ค้นหา</button>
                            <button class="btn btn-pill btn-secondary">รีเซ็ต</button>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">รายการ</h5>
            </div>
            <div class="card-body">

                <div class="table-responsive-sm">
                    <table class="table table-striped text-center ">
                        <thead>
                            <tr class="text-center">
                                <th style="width: 7%;"><input type="checkbox" name="" id=""
                                        onclick="handleCheckAll(this)">
                                    เลือก</th>
                                <th style="width: 10%;">วันที่แจ้งเตือน</th>
                                <th style="width: 20%;">ข้อความแจ้งเตือน</th>
                                <th style="width: 30%;">รายเอียด</th>
                                <th style="width: 10%;">สถานะ</th>
                                <th style="width: 10%;">เครื่องมือ</th>
                            </tr>
                        </thead>
                        <tbody class="text-center">
                            <tr class="table-primary">
                                <td><input type="checkbox" class="check-all" name="" id=""></td>
                                <td>01/01/2565 09:00:00</td>
                                <td>รายการ ฝาก</td>
                                <td class="text-start">มีรายการฝาก เลขที่บัญชี 987-654321-0 ชื่อบัญชี นาย มานะ ใจสะอาด
                                    บัญชีธนาคาร ไทยพานิชย์
                                    สาขา ช้างเผือก จำนวนเงิน 10,000.00 บาท วันที่ 01/01/2565 09:00:00
                                </td>
                                <td><span class="badge btn-warning">ยังไม่ได้อ่าน</span></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button type="button" class="btn" data-bs-toggle="dropdown" aria-haspopup="true"
                                            aria-expanded="false">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <button class="dropdown-item">เปลี่ยนเป็นอ่านแล้ว</button>
                                            <button class="dropdown-item" data-bs-toggle="modal"
                                                data-bs-target="#staticBackdrop">ดูรายละเอียด</button>
                                            <button class="dropdown-item" data-bs-toggle="modal"
                                                data-bs-target="#changeDelete">ลบ</button>
                                        </div>
                                    </div>
                                </td>
                            </tr>

                            <tr>
                                <td><input type="checkbox" class="check-all" name="" id=""></td>
                                <td>31/12/2564 09:00:00</td>
                                <td>รายการ ฝาก</td>
                                <td class="text-start">มีรายการฝาก เลขที่บัญชี 987-654321-0 ชื่อบัญชี นาย มานะ ใจสะอาด
                                    บัญชีธนาคาร ไทยพานิชย์
                                    สาขา ช้างเผือก จำนวนเงิน 9,000.00 บาท วันที่ 31/12/2564 09:00:00
                                </td>
                                <td><span class="badge btn-secondary">อ่านแล้ว</span></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button type="button" class="btn" data-bs-toggle="dropdown" aria-haspopup="true"
                                            aria-expanded="false">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <button class="dropdown-item">เปลี่ยนเป็นอ่านแล้ว</button>
                                            <button class="dropdown-item" data-bs-toggle="modal"
                                                data-bs-target="#staticBackdrop">ดูรายละเอียด</button>
                                            <button class="dropdown-item" data-bs-toggle="modal"
                                                data-bs-target="#changeDelete">ลบ</button>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <nav aria-label="Page navigation example">
                    <ul class="pagination">
                        <li class="page-item">
                            <a class="page-link" href="#" aria-label="Previous">
                                <span aria-hidden="true">&laquo;</span>
                            </a>
                        </li>
                        <li class="page-item"><a class="page-link" href="#">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item">
                            <a class="page-link" href="#" aria-label="Next">
                                <span aria-hidden="true">&raquo;</span>
                            </a>
                        </li>
                    </ul>
                </nav>

                <!-- Modal -->
                <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false"
                    tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="staticBackdropLabel">ดูรายละเอียด</h5>
                            </div>
                            <div class="modal-body">

                                <div class="row">
                                    <label class="col-form-label col-sm-3 text-sm-start">วันที่แจ้งเตือน :</label>
                                    <div class="col-sm-9">
                                        <label class="col-form-label">01/01/2565 09:00:00</label>
                                    </div>
                                </div>

                                <div class="row">
                                    <label class="col-form-label col-sm-3 text-sm-start">ข้อความแจ้งเตือน :</label>
                                    <div class="col-sm-9">
                                        <label class="col-form-label">รายการ ฝาก</label>
                                    </div>
                                </div>

                                <div class="row">
                                    <label class="col-form-label col-sm-3 text-sm-start">รายเอียด :</label>
                                    <div class="col-sm-9">
                                        <label class="col-form-label">มีรายการฝาก เลขที่บัญชี 987-654321-0 ชื่อบัญชี นาย
                                            มานะ ใจสะอาด บัญชีธนาคาร ไทยพานิชย์ สาขา ช้างเผือก จำนวนเงิน 10,000.00 บาท
                                            วันที่ 01/01/2565 09:00:00</label>
                                    </div>
                                </div>

                                <div class="row">
                                    <label class="col-form-label col-sm-3 text-sm-start">รายเอียด :</label>
                                    <div class="col-sm-9 col-form-label">
                                        <span class="badge btn-warning">ยังไม่ได้อ่าน</span>
                                    </div>
                                </div>

                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                    <i class="fas fa-times-circle"></i> ปิด
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End Modal -->

                <!-- Modal -->
                <div class="modal fade" id="changeDelete" data-bs-backdrop="static" data-bs-keyboard="false"
                    tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="staticBackdropLabel">แจ้งเตือน</h5>
                            </div>
                            <div class="modal-body bg-card-bgray">
                                <span>ท่านต้องลบข้อมูลนี้ใช่หรือไม่</span>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">
                                    <i class="fas fa-check-circle"></i> ใช่
                                </button>
                                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">
                                    <i class="fas fa-times-circle"></i> ไม่ใช่
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End Modal -->
            </div>
        </div>
    </div>
</div>

<script>
function handleCheckAll(node) {
    let statusCheckAll = $(node).is(':checked')
    if (statusCheckAll) {
        $('.check-all').prop('checked', true);
    } else {
        $('.check-all').prop('checked', false);
    }
}
</script>