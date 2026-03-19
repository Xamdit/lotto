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
                    <input type="hidden" id="userParentId" value="{{ $userParentId }}">
                    <div class="row">
                        <label class="col-form-label col-12 col-md-2 text-sm-end">ชื่อผู้ใช้</label>
                        <div class="col-sm-3">
                            <select id="user-child" class="form-control form-select"
                                onchange="handleGenTable('#user-child')">
                                @foreach ($selectUserChild as $item)
                                    <option value="{{ $item->UserId->id }}">{{ $item->UserId->username }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <hr>

                    <div class="d-flex justify-content-center">
                        <div class="spinner-border text-primary" role="status" id="spinner-partner" style="display: none">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button type="button" class="btn btn-success btn-sm"
                            onclick="handleSubmit('all')">บันทึกทั้งหมด</button>
                    </div>
                    <div class="table-responsive mt-2">
                        <table id="table-dashbroad" class="table table-bordered text-center">
                            <thead class="text-white" style="background-color: #746d94 !important;">
                                <tr>
                                    <td width="10%">ลำดับ</td>
                                    <td width="27%">ประเภทหวย</td>
                                    <td width="27%">หุ้นส่วน</td>
                                    <td width="26%">เก็บของ</td>
                                    <td width="10%">เครื่องมือ</td>
                                </tr>
                            </thead>
                            <tbody id="tbody-partner-store">

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function handleGenTable(node) {
            const hostName = window.location.hostname
            const urlOrigin = window.location.origin
            const urlPath = window.location.pathname
            const urlPathArr = urlPath.split('/')
            const urlFull = hostName === 'localhost' ? urlOrigin + '/' + urlPathArr[1] : urlOrigin
            const idSpinner = '#spinner-partner'

            const userId = $(node).val()
            const userParentId = $('#userParentId').val()
            const idTbody = '#tbody-partner-store'

            $.ajax({
                type: "POST",
                url: urlFull + '/api/partner_store',
                data: {
                    csrf_test_name: csrf_hash,
                    userId,
                    userParentId
                },
                dataType: "json",
                beforeSend: function() {
                    $(idSpinner).css('display', 'block')
                },
                complete: function() {
                    $(idSpinner).css('display', 'none')
                },
                success: function(data) {
                    $(idTbody).children().remove()
                    if (data.user.length > 0) {
                        data.user.forEach((item, key) => {
                            const lottoTypeId = item.lotto_type.id
                            const selectPartnerRate = genSelectPartnerRate(data.user_parent[key]
                                .partner_rate,
                                lottoTypeId,
                                data.user[key]
                                .partner_rate)
                            // const selectShareRate = genSelectShareRate(item.share_rate, lottoTypeId)
                            const valSelectShareRate = data.user_parent[key]
                                .partner_rate - data.user[key].partner_rate
                            const isChecked = (item.excess_flg) ? 'checked' : ''
                            const txtTr = `<tr>
                            <td>${++key}</td>
                            <td>${item.lotto_type.lotto_name}</td>
                            <td>${selectPartnerRate}</td>
                            <td>
                               <input type="text" name="" class="form-control w-25 d-inline" id="share-rate-${lottoTypeId}" value="${parseInt(valSelectShareRate)}%" readonly/>
                                <input type="checkbox" id="excess-flg-${lottoTypeId}" ${isChecked}> เก็บส่วนที่เหลือ
                            </td>
                            <td><button type="button" class="btn btn-success btn-sm" onclick="handleSubmit(${lottoTypeId})">บันทึก</button></td>
                            </tr>`
                            $(idTbody).append(txtTr)
                        })
                    } else {
                        const txtTr = `<tr>
                            <td colspan="5">--ไม่พบข้อมูล--</td>
                            </tr>`
                        $(idTbody).append(txtTr)
                    }
                },
                error: function(data) {
                    console.log(data);
                }
            })

        }

        function genSelectPartnerRate(val, lottoId, valChild) {
            let txt = `<select class="form-control form-select partner-rate" 
            data-max="${val}" data-lotto-id="${lottoId}" id="partner-rate-${lottoId}"
            onchange="handleChangePartner(this)">`
            for (let i = val; i >= 0; i--) {

                if (i == valChild) {
                    txt += `<option value="${i}" selected>${parseFloat(i).toFixed(2)}%</option>`
                } else {
                    txt += `<option value="${i}">${parseFloat(i).toFixed(2)}%</option>`
                }

            }
            txt += `</select>`
            return txt
        }

        function genSelectShareRate(val, lottoId) {
            let txt = `<select class="form-select form-control w-50 d-inline" id="share-rate-${lottoId}">`
            txt += `<option value="${val}">${parseFloat(val)}%</option>`
            // for (let i = val; i >= 0; i--) {
            //     txt += `<option value="${i}">${parseFloat(i).toFixed(2)}%</option>`
            // }
            txt += `</select>`
            return txt
        }

        function handleChangePartner(node) {
            const val = $(node).val()
            const lottoId = $(node).attr('data-lotto-id')
            const valMax = $(node).attr('data-max')
            const valShare = valMax - val
            const idShare = `#share-rate-${lottoId}`
            $(idShare).children().remove()
            // const txt = `<option value="${valShare}">${parseFloat(valShare)}%</option>`
            // $(idShare).append(txt)
            $(idShare).val(parseInt(valShare) + '%')
            // for (let i = valShare; i >= 0; i--) {
            //     const txt = `<option value="${i}">${parseFloat(i).toFixed(2)}%</option>`
            //     $(idShare).append(txt)
            // }
        }

        function handleSubmit(lottoId) {
            const userId = $('#user-child').val()
            let dataUpdate = []
            if (lottoId == 'all') {
                $('.partner-rate').each((key, item) => {
                    const lottoIdLoop = $(item).attr('data-lotto-id')
                    const partnerRate = $(`#partner-rate-${lottoIdLoop}`).val()
                    const shareRate = $(`#share-rate-${lottoIdLoop}`).val()
                    const excessFlg = $(`#excess-flg-${lottoIdLoop}`).is(':checked') ? 1 : 0
                    const obj = {
                        'lotto_type': lottoIdLoop,
                        'partner_rate': partnerRate,
                        'share_rate': shareRate.replace('%', ''),
                        'excess_flg': excessFlg
                    }
                    dataUpdate.push(obj)
                })
            } else {
                const partnerRate = $(`#partner-rate-${lottoId}`).val()
                const shareRate = $(`#share-rate-${lottoId}`).val()
                const excessFlg = $(`#excess-flg-${lottoId}`).is(':checked') ? 1 : 0
                const obj = {
                    'lotto_type': lottoId,
                    'partner_rate': partnerRate,
                    'share_rate': shareRate.replace('%', ''),
                    'excess_flg': excessFlg
                }
                dataUpdate.push(obj)

            }

            const hostName = window.location.hostname
            const urlOrigin = window.location.origin
            const urlPath = window.location.pathname
            const urlPathArr = urlPath.split('/')
            const urlFull = hostName === 'localhost' ? urlOrigin + '/' + urlPathArr[1] : urlOrigin
            const idSpinner = '#spinner-partner'

            $.ajax({
                type: "POST",
                url: urlFull + '/api/partner_store_update',
                data: {
                    csrf_test_name: csrf_hash,
                    dataUpdate,
                    userId,
                },
                dataType: "json",
                beforeSend: function() {
                    $(idSpinner).css('display', 'block')
                },
                complete: function() {
                    $(idSpinner).css('display', 'none')
                },
                success: function(data) {
                    if (data.status === 'success') {
                        alert('บันทึกข้อมูล สำเร็จ')
                    } else {
                        alert('บันทึกข้อมูล ไม่สำเร็จ')
                    }
                },
                error: function(data) {
                    console.log(data);
                    alert('บันทึกข้อมูล ไม่สำเร็จ')
                }
            })

        }

        $(function() {
            handleGenTable('#user-child')
        })
    </script>
@endsection
