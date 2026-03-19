
function numberFormat(val) {
    return new Intl.NumberFormat('en-US', { minimumFractionDigits: 2 }).format(parseFloat(val).toFixed(2))
}

function spanGreenRed(val) {
    const res = numberFormat(val)
    if (val < 0) {
        return `<span class="text-danger">${res}</span>`
    } else {
        return `<span class="text-success">${res}</span>`
    }
}
async function calculateLottoRisk(idLottoType = '#lotto-type', node,) {
    const hostName = window.location.hostname
    const urlOrigin = window.location.origin
    const urlPath = window.location.pathname
    const urlPathArr = urlPath.split('/')
    const urlFull = hostName === 'localhost' ? urlOrigin + '/' + urlPathArr[1] : urlOrigin

    const lottoType = $(idLottoType).val()
    const lottoDate = $(node).val()

    const idTbody1 = '#modal-tbody-calculate-risk'
    const isSpinner = '#modal-lotto-calculate-spinner'
    const idNavTabTitle = '#nav-tab'
    const idNavTabContent = '#nav-tabContent'
    const idTbodyLottoGainLose = '#tbody-lotto-gain-lose'

    const valSpecial = $('#cal-special').val()
    const valThreeTong = $('#cal-three-tong').val()
    const valThreeTod = $('#cal-three-tod').val()
    const valThreeUp = $('#cal-three-up').val()
    const valThreeBack = $('#cal-three-back').val()
    const valTwoUp = $('#cal-two-up').val()
    const valTwoDown = $('#cal-two-down').val()
    const valRunUp = $('#cal-run-up').val()
    const valRunDown = $('#cal-run-down').val()

    await $.ajax({
        type: "POST",
        url: urlFull + '/api/cal-lotto-risk',
        data: {
            csrf_test_name: csrf_hash,
            lottoType,
            lottoDate,
            valSpecial,
            valThreeTong,
            valThreeTod,
            valThreeUp,
            valThreeBack,
            valTwoUp,
            valTwoDown,
            valRunUp,
            valRunDown
        },
        dataType: "json",
        beforeSend: function () {
            $(isSpinner).css('display', 'block')
        },
        complete: function () {
            $(isSpinner).css('display', 'none')
        },
        success: function (data) {
            $(idTbody1).children().remove()
            $(idNavTabTitle).children().remove()
            $(idNavTabContent).children().remove()
            let sumCountLotto = 0;
            let sumAmount = 0;

            data.lotto_risk.forEach((item, key) => {
                const txt = `<tr>
                <td>${item.description}</td>
                <td>${item.count_lotto}</td>
                <td>${numberFormat(item.amount)}</td>
                </tr>`
                $(idTbody1).append(txt)
                sumCountLotto += item.count_lotto
                sumAmount += item.amount

                const classBtnActive = key === 0 ? 'active' : ''
                const classTabContentActive = key === 0 ? 'show active' : ''

                // รายการแทง
                const txt2 = `<button class="nav-link ${classBtnActive}" data-bs-toggle="tab"
            data-bs-target="#nav-${item.id}" type="button" role="tab" aria-controls="nav-home"
            aria-selected="true">${item.description}</button>`
                $(idNavTabTitle).append(txt2)

                const idTbodyGainLose = `tbody-lotto-gain-lose-${item.id}`

                const txtTabContent = `<div class="tab-pane fade ${classTabContentActive}" id="nav-${item.id}" role="tabpanel"
                aria-labelledby="nav-home-tab">
                <div class="table-responsive-sm" style="overflow-x: auto;">
                        <table class="table table-bordered text-center">
                            <thead class="fs-6 table-light">
                                <tr>
                                    <th rowspan="2" style="width: 5%;">หมายเลข</th>
                                    <th rowspan="2" style="width: 15%%;">ยอดทั้งหมด</th>
                                    <th colspan="4" style="width: 30%;">สมาชิก</th>
                                    <th colspan="4" style="width: 40%;">master</th>
                                    <th colspan="4" style="width: 40%;">company</th>
                                </tr>
                                <tr>
                                    <th>ยอดส่งออก</th>
                                    <th>ถูกรางวัล</th>
                                    <th>ค่าคอม</th>
                                    <th>รวม</th>
                                    <th>ถือหุ้น</th>
                                    <th>ถูกรางวัล</th>
                                    <th>ค่าคอม</th>
                                    <th>รวม</th>
                                    <th>ถือหุ้น</th>
                                    <th>ถูกรางวัล</th>
                                    <th>ค่าคอม</th>
                                    <th>รวม</th>
                                </tr>
                            </thead>
                            <tbody id="${idTbodyGainLose}">
                            </tbody>
                        </table>
                    </div>
                </div>`
                $(idNavTabContent).append(txtTabContent)

                item.result_lotto_number_risk.forEach((item2, key2) => {
                    const valExport = (item2.amount - item2.lotto_comm) * -1
                    const sumUser = parseFloat(item2.amount) + parseFloat(valExport) + parseFloat(item2.lotto_comm)
                    const masterPartner = (valExport * -1) * (item2.master_partner_rate / 100)
                    const masterPartnerWinnerAmount = (item2.winner_amount * -1) * (item2.master_partner_rate / 100)
                    const masterPartnerComm = item2.lotto_comm * (item2.master_partner_rate / 100) * -1
                    const masterPartnerSum = masterPartner + masterPartnerComm
                    const companyPartner = (valExport * -1) * (item2.company_partner_rate / 100)
                    const companyPartnerWinnerAmount = (item2.winner_amount * -1) * (item2.company_partner_rate / 100)

                    const companyPartnerComm = item2.lotto_comm * (item2.company_partner_rate / 100) * -1
                    const companyPartnerSum = companyPartner + companyPartnerComm
                    const txtTr2 = `<tr>
                    <td>${item2.numbers}</td>
                    <td class="text-end">${numberFormat(item2.amount)}</td>
                    <td>${numberFormat(valExport)}</td>
                    <td>${numberFormat(item2.winner_amount)}</td>
                    <td>${numberFormat(item2.lotto_comm)}</td>
                    <td>${numberFormat(item2.lotto_comm)}</td>
                    <td>${numberFormat(masterPartner)}</td>
                    <td>${numberFormat(masterPartnerWinnerAmount)}</td>
                    <td>${numberFormat(masterPartnerComm)}</td>
                    <td>${numberFormat(masterPartnerSum)}</td>
                    <td>${numberFormat(companyPartner)}</td>
                    <td>${numberFormat(companyPartnerWinnerAmount)}</td>
                    <td>${numberFormat(companyPartnerComm)}</td>
                    <td>${numberFormat(companyPartnerSum)}</td>
                    </tr>`
                    $('#' + idTbodyGainLose).append(txtTr2)
                })

            })
            const txtSum = `<tr>
                <td class="fw-bold">รวม</td>
                <td>${sumCountLotto}</td>
                <td>${numberFormat(sumAmount)}</td>
                </tr>`
            $(idTbody1).append(txtSum)
        },
        error: function (data) {
            console.log(data);
        }
    })
}

async function calculateLottoRisk2(idLottoType = '#lotto-type', node,) {
    const hostName = window.location.hostname
    const urlOrigin = window.location.origin
    const urlPath = window.location.pathname
    const urlPathArr = urlPath.split('/')
    const urlFull = hostName === 'localhost' ? urlOrigin + '/' + urlPathArr[1] : urlOrigin

    const lottoType = $(idLottoType).val()
    const lottoDate = $(node).val()

    const idSpinner = '#modal-lotto-calculate-spinner'
    const idTbodyUp = '#tbody-lotto-up'
    const idTbodyDown = '#tbody-lotto-down'
    const idTbodyRisk = '#tbody-lotto-risk'

    const valSpecial = $('#cal-special').val()
    const valThreeTong = $('#cal-three-tong').val()
    const valThreeTod = $('#cal-three-tod').val()
    const valThreeUp = $('#cal-three-up').val()
    const valThreeBack = $('#cal-three-back').val()
    const valTwoUp = $('#cal-two-up').val()
    const valTwoDown = $('#cal-two-down').val()
    const valRunUp = $('#cal-run-up').val()
    const valRunDown = $('#cal-run-down').val()

    await $.ajax({
        type: "POST",
        url: urlFull + '/api/cal-lotto-risk2',
        data: {
            csrf_test_name: csrf_hash,
            lottoType,
            lottoDate,
            valSpecial,
            valThreeTong,
            valThreeTod,
            valThreeUp,
            valThreeBack,
            valTwoUp,
            valTwoDown,
            valRunUp,
            valRunDown
        },
        dataType: "json",
        beforeSend: function () {
            $(idSpinner).css('display', 'block')
        },
        complete: function () {
            $(idSpinner).css('display', 'none')
        },
        success: function (data) {
            const { lotto_up: lottoUp, lotto_down: lottoDown, lotto_risk: lottoRisk } = data

            genTbody(idTbodyUp, lottoUp)
            genTbody(idTbodyDown, lottoDown)
            genTbodyLottoRisk(idTbodyRisk, lottoRisk)
        },
        error: function (data) {
            console.log(data);
        }
    })
}

function genTbody(idTbody, data) {
    if (data.length > 0) {
        $(idTbody).children().remove()
        let sumAmount = 0;
        let sumWinnerAmount = 0;
        let sumComm = 0;
        data.forEach((item, key) => {
            sumAmount = parseFloat(item.received_all_type)
            sumWinnerAmount += parseFloat(item.winner_amount)
            sumComm += parseFloat(item.comm_all_type)
        })
        data.forEach((item, key) => {
            const txtTrBody = `<tr>
            <td>${++key}</td>
            <td>${item.numbers}</td>
            <td>${spanGreenRed(item.received)}</td>
            <td>${spanGreenRed(item.winner_amount)}</td>
            <td>${spanGreenRed(item.comm)}</td>
            <td>${spanGreenRed(item.profit_lose)}</td>
            <td>${spanGreenRed(item.persen_profit_lose)}</td>
            </tr>`

            $(idTbody).append(txtTrBody)
        })
        const txtSumaryTbody = `<tr>
        <td colspan="2" class="text-center"><b>รวม</b></td>
        <td>${spanGreenRed(sumAmount)}</td>
        <td></td>
        <td>${spanGreenRed(sumComm)}</td>
        <td></td>
        <td></td>
        </tr>`
        $(idTbody).append(txtSumaryTbody)

    } else {
        $(idTbody).children().remove()
        const txtSumaryTbody = `<tr>
        <td colspan="7">--ไม่พบข้อมูล--</td>
        </tr>`
        $(idTbody).append(txtSumaryTbody)
    }
}

function genTbodyLottoRisk(idTbody, data) {
    if (data != '') {
        $(idTbody).children().remove()
        let sumAmount = 0;

        const summaryComp = data.summary_comm[0]
        let i = 1;
        data.summary_master.forEach((item, key) => {
            if (item.username) {

                if (i === 1) {
                    const txtTrBody = `<tr>
                    <td>${item.username}</td>
                    <td>${spanGreenRed(item.received)}</td>
                    <td>${spanGreenRed(item.winner_amount)}</td>
                    <td>${spanGreenRed(item.profit_lose)}</td>
                    <td>${spanGreenRed(summaryComp.received)}</td>
                    <td>${spanGreenRed(summaryComp.winner_amount)}</td>
                    <td>${spanGreenRed(summaryComp.amount)}</td>
                    <td>${spanGreenRed(summaryComp.profit_lose)}</td>
                    </tr>`
                    $(idTbody).append(txtTrBody)
                } else {
                    const txtTrBody = `<tr>
                    <td>${item.username}</td>
                    <td>${spanGreenRed(item.received)}</td>
                    <td>${spanGreenRed(item.winner_amount)}</td>
                    <td>${spanGreenRed(item.profit_lose)}</td>
                    <td colspan="4"></td>
                    </tr>`
                    $(idTbody).append(txtTrBody)
                }


                i++
            }
        })

    } else {
        $(idTbody).children().remove()
        const txtSumaryTbody = `<tr>
        <td colspan="8">--ไม่พบข้อมูล--</td>
        </tr>`
        $(idTbody).append(txtSumaryTbody)
    }
}

function autoSetLottoUpDown(node) {
    const threeUp = $(node).val()
    let strTod = `${threeUp},${threeUp[0]}${threeUp[2]}${threeUp[1]},${threeUp[1]}${threeUp[0]}${threeUp[2]},${threeUp[1]}${threeUp[2]}${threeUp[0]},${threeUp[2]}${threeUp[1]}${threeUp[0]},${threeUp[2]}${threeUp[0]}${threeUp[1]}`
    strTod = Array.from(new Set(strTod.split(','))).toString()
    const idCalThreeTod = '#cal-three-tod'
    const idCalTwoUp = '#cal-two-up'
    const idCalTwoDown = '#cal-two-down'
    const idCalRunUp = '#cal-run-up'
    const idCalRunDown = '#cal-run-down'
    let valCalRunUp = `${threeUp[0]},${threeUp[1]},${threeUp[2]}`
    valCalRunUp = Array.from(new Set(valCalRunUp.split(','))).toString()

    $(idCalThreeTod).val(strTod)
    $(idCalTwoUp).val(`${threeUp[1]}${threeUp[2]}`)
    // $(idCalTwoDown).val(`${threeUp[1]}${threeUp[2]}`)
    $(idCalRunUp).val(valCalRunUp)
    // $(idCalRunDown).val(`${threeUp[2]}`)
}

function autoSetLottoDown(node) {
    const twoDown = $(node).val()
    const idCalRunDown = '#cal-run-down'
    let valTwoDown = `${twoDown[0]},${twoDown[1]}`
    valTwoDown = Array.from(new Set(valTwoDown.split(','))).toString()
    $(idCalRunDown).val(valTwoDown)

}

function autoSetLottoManual(node) {
    const LottoSpecial = $(node).val()
    const threeUp = `${LottoSpecial[3]}${LottoSpecial[4]}${LottoSpecial[5]}`
    let strTod = `${threeUp},${threeUp[0]}${threeUp[2]}${threeUp[1]},${threeUp[1]}${threeUp[0]}${threeUp[2]},${threeUp[1]}${threeUp[2]}${threeUp[0]},${threeUp[2]}${threeUp[1]}${threeUp[0]},${threeUp[2]}${threeUp[0]}${threeUp[1]}`
    strTod = Array.from(new Set(strTod.split(','))).toString()
    const idCalThreeTod = '#cal-three-tod'
    const idCalTwoUp = '#cal-two-up'
    const idThreeUp = '#cal-three-up'
    const idCalRunUp = '#cal-run-up'

    let valCalRunUp = `${threeUp[0]},${threeUp[1]},${threeUp[2]}`
    valCalRunUp = Array.from(new Set(valCalRunUp.split(','))).toString()
    $(idCalThreeTod).val(strTod)
    $(idCalTwoUp).val(`${threeUp[1]}${threeUp[2]}`)
    $(idThreeUp).val(`${threeUp}`)
    $(idCalRunUp).val(valCalRunUp)

}
