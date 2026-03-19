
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

function checkShowHideTrByUserType() {
    const userType = $('#user-type-dashbroad').val()
    const idTableDashbroad = '#table-dashbroad'

    switch (userType) {
        case 'Company':
            $(idTableDashbroad).width('100%')
            $('.col-senior,.col-company').width('19%')
            $('.col-agent,.col-master').remove()
            break;
        case 'Senior':
            $(idTableDashbroad).width('130%')
            $('.col-master,.col-senior,.col-company').width('19%')
            $('.col-agent').remove()
            break;
        case 'Master':
            $(idTableDashbroad).width('130%')
            $('.col-agent,.col-master,.col-senior').width('22%')
            $('.col-company').remove()
            break;

        case 'Agent':
            $(idTableDashbroad).width('100%')
            $('.col-agent,.col-master').width('30%')
            $('.col-senior,.col-company').remove()
            break;

        default:
            break;
    }
}

function handleSearch() {
    const hostName = window.location.hostname
    const urlOrigin = window.location.origin
    const urlPath = window.location.pathname
    const urlPathArr = urlPath.split('/')
    const urlFull = hostName === 'localhost' ? urlOrigin + '/' + urlPathArr[1] : urlOrigin
    const idSpinner = '#lotto-calculate-spinner'
    const dateStart = $('#startDate').val()
    const dateEnd = $('#endDate').val()


    const idTbody = '#tbody-dashbroad'
    let lottoTypeArr = []
    $('.lotto-type:checked').each((key, item) => {
        lottoTypeArr.push($(item).val())
    })
    $.ajax({
        type: "POST",
        url: urlFull + '/api/getbalance',
        data: {
            csrf_test_name: csrf_hash,
            lottoTypeArr,
            dateStart,
            dateEnd
        },
        dataType: "json",
        beforeSend: function () {
            $(idSpinner).css('display', 'block')
        },
        complete: function () {
            $(idSpinner).css('display', 'none')
        },
        success: function (data) {
            $(idTbody).children().remove()
            const { data_balance: dataBalance } = data

            if (dataBalance) {
                let lottoTypeId = 0;
                for (const key in dataBalance) {
                    const item = dataBalance[key]
                    if (lottoTypeId !== item.lotto_type) {
                        const txtTr = `<tr>
                        <td colspan="19" class="text-start table-info">${item.lotto_type_name}</td>
                        <tr>`
                        $(idTbody).append(txtTr)
                    }

                    for (const key2 in item.list) {
                        const item2 = item.list[key2]
                        const userData = item2.user
                        const subAgentData = item2.SubAgent
                        const agentData = item2.Agent
                        const masterData = item2.Master
                        const companyData = item2.Company
                        const sumSubAgentData = parseFloat(subAgentData.send) + parseFloat(subAgentData.winner_amount) + parseFloat(subAgentData.comm)
                        const sumAgentData = parseFloat(agentData.send) + parseFloat(agentData.winner_amount) + parseFloat(agentData.comm)
                        const sumMasterData = parseFloat(masterData.send) + parseFloat(masterData.winner_amount) + parseFloat(masterData.comm)
                        const sumCompanyData = parseFloat(companyData.send) + parseFloat(companyData.winner_amount) + parseFloat(companyData.comm)

                        const txtTr = `<tr>
                                            <td>${userData.username}</td>
                                            <td>${userData.type_user.type_name}</td>
                                            <td >${numberFormat(item2.amount)}</td>
                                            <td class="text-danger col-subagent">${numberFormat(subAgentData.send)}</td>
                                            <td class="col-subagent">${numberFormat(subAgentData.winner_amount)}</td>
                                            <td class="col-subagent">${numberFormat(subAgentData.comm)}</td>
                                            <td class="col-agent">${numberFormat(sumSubAgentData)}</td>
                                            <td class="text-danger col-agent">${numberFormat(agentData.send)}</td>
                                            <td class="col-agent">${numberFormat(agentData.winner_amount)}</td>
                                            <td class="col-agent">${numberFormat(agentData.comm)}</td>
                                            <td class="col-agent">${numberFormat(sumAgentData)}</td>
                                            <td class="text-danger col-master">${numberFormat(masterData.send)}</td>
                                            <td class="col-master">${numberFormat(masterData.winner_amount)}</td>
                                            <td class="col-master">${numberFormat(masterData.comm)}</td>
                                            <td class="col-master">${numberFormat(sumMasterData)}</td>
                                            <td class="col-company">${numberFormat(companyData.send)}</td>
                                            <td class="text-danger col-company">${numberFormat(companyData.winner_amount)}</td>
                                            <td class="text-danger col-company">${numberFormat(companyData.comm)}</td>
                                            <td class="col-company">${numberFormat(sumCompanyData)}</td>
                                        </tr>`
                        $(idTbody).append(txtTr)
                    }
                    lottoTypeId = item.lotto_type
                }
                checkShowHideTrByUserType()
            } else {
                const txtTr = `<tr>
                <td colspan="19">--ไม่พบข้อมูล--</td>
                </tr>`
                $(idTbody).append(txtTr)
            }

        },
        error: function (data) {
            console.log(data);
        }
    })
}

function genTagAUserId(userId, username, lottoType) {
    const hostName = window.location.hostname
    const urlOrigin = window.location.origin
    const urlPath = window.location.pathname
    const urlPathArr = urlPath.split('/')
    const urlFull = hostName === 'localhost' ? urlOrigin + '/' + urlPathArr[1] : urlOrigin
    return `<a href="${urlFull}/dashbroad?userId=${userId}&lottoTypeId=${lottoType}" >${username}</a>`
}
function genModalDetailUserId(userIdSelect) {

    const hostName = window.location.hostname
    const urlOrigin = window.location.origin
    const urlPath = window.location.pathname
    const urlPathArr = urlPath.split('/')
    const urlFull = hostName === 'localhost' ? urlOrigin + '/' + urlPathArr[1] : urlOrigin

    let dateStart = $('#startDate').val()
    let dateEnd = $('#endDate').val()
    let lottoTypeArr = []
    const idSpinner = '#lotto-detail-spinner'
    $('.lotto-type:checked').each((key, item) => {
        lottoTypeArr.push($(item).val())
    })

    var myModal = new bootstrap.Modal(document.getElementById('modal-dahbroad-detail'))
    myModal.show()
    $('#tbody-dashbroad-detail').children().remove()
    $.ajax({
        type: "POST",
        url: urlFull + '/' + urlApiGetDeatilBalance,
        data: {
            csrf_test_name: csrf_hash,
            lottoTypeArr,
            dateStart,
            dateEnd,
            userIdSelect
        },
        dataType: "json",
        beforeSend: function () {
            $(idSpinner).css('display', 'block')
        },
        complete: function () {
            $(idSpinner).css('display', 'none')
        },
        success: function (data) {

            const { data_balance: dataBalance } = data
            if (dataBalance.length > 0) {

                dataBalance.forEach((item, key) => {
                    let tr = `<tr>
                    <td>${++key}</td>
                    <td>${item.order_id}</td>
                    <td>${item.lotto_date}</td>
                    <td>${item.numbers}</td>
                    <td>${item.amount}</td>
                    <td>${item.reward}</td>
                    <td>${item.comm}</td>
                    <td>${item.winner_amount}</td>
                    </tr>`
                    $('#tbody-dashbroad-detail').append(tr)
                })
            } else {
                let tr = `<tr><td colspan="8">--ไม่พบข้อมูล--</td></tr>`
                $('#tbody-dashbroad-detail').append(tr)
            }
        },
        error: function (data) {
            console.log(data);
        }
    })

}
function handleSearch2() {
    const hostName = window.location.hostname
    const urlOrigin = window.location.origin
    const urlPath = window.location.pathname
    const urlPathArr = urlPath.split('/')
    const urlFull = hostName === 'localhost' ? urlOrigin + '/' + urlPathArr[1] : urlOrigin
    const idSpinner = '#lotto-calculate-spinner'
    let dateStart = $('#startDate').val()
    let dateEnd = $('#endDate').val()
    const userIdSelect = $('#user-id-dashbroad').val()

    if ($.cookie('startDate') === undefined) {
        $.cookie('startDate', dateStart, { expires: 1 })
    } else {
        dateStart = $.cookie('startDate')
    }
    if ($.cookie('dateEnd') === undefined) {
        $.cookie('dateEnd', dateEnd, { expires: 1 })
    } else {
        dateEnd = $.cookie('dateEnd')
    }
    const idTbody = '#tbody-dashbroad'
    let lottoTypeArr = []
    let txtLottotypeCheckBox = ''
    $('.lotto-type:checked').each((key, item) => {
        lottoTypeArr.push($(item).val())
        txtLottotypeCheckBox += `_${$(item).val()}`
    })
    $.cookie('checkbox_lottotype', txtLottotypeCheckBox, { expires: 1 })
    $.ajax({
        type: "POST",
        url: urlFull + '/' + urlApiGetbalance,
        data: {
            csrf_test_name: csrf_hash,
            lottoTypeArr,
            dateStart,
            dateEnd,
            userIdSelect
        },
        dataType: "json",
        beforeSend: function () {
            $(idSpinner).css('display', 'block')
        },
        complete: function () {
            $(idSpinner).css('display', 'none')
        },
        success: function (data) {
            $(idTbody).children().remove()
            const { data_balance: dataBalance } = data

            if (dataBalance) {
                let lottoTypeId = 0;
                const userType = $('#user-type-dashbroad').val()
                let valReceived = 0;
                let valSend = 0;
                let valWinner = 0;
                let valComm = 0;
                let valSummary = 0;
                let comp_summary = 0
                let mas_summary = 0
                let subagt_summary = 0
                let agt_summary = 0

                for (const key in dataBalance) {
                    const item = dataBalance[key]

                    if (lottoTypeId !== item.lotto_type.id) {
                        const txtTr = `<tr>
                        <td colspan="19" class="text-start table-info">${item.lotto_type.lotto_name}</td>
                        <tr>`
                        $(idTbody).append(txtTr)
                    }

                    switch (userType) {
                        case 'Company':
                            valReceived = parseFloat(item.subagt_received) + parseFloat(item.agt_received) + parseFloat(item.mas_received)
                            valSend = parseFloat(item.subagt_send) + parseFloat(item.agt_send) + parseFloat(item.mas_send)
                            valWinner = parseFloat(item.subagt_winner) + parseFloat(item.agt_winner) + parseFloat(item.mas_winner)
                            valComm = parseFloat(item.subagt_comm) + parseFloat(item.agt_comm) + parseFloat(item.mas_comm)
                            valSummary = parseFloat(valReceived) + parseFloat(valSend) + parseFloat(valWinner) + parseFloat(valComm)
                            comp_summary = parseFloat(item.comp_winner) + parseFloat(item.comp_comm) + parseFloat(item.comp_received)

                            txtTr = `<tr>
                            <td>${genTagAUserId(item.user_id_agent, item.username_agent, item.lotto_type.id)}</td>
                            <td>${item.type_agent}</td>
                            <td >${spanGreenRed(item.amount)}</td>
                            <td class="col-senior">${spanGreenRed(valReceived)}</td>
                            <td class="col-senior col-senior-send">${spanGreenRed(valSend)}</td>
                            <td class="col-senior">${spanGreenRed(valWinner)}</td>
                            <td class="col-senior">${spanGreenRed(valComm)}</td>
                            <td class="col-senior">${spanGreenRed(valSummary)}</td>
                            <td class="col-company">${spanGreenRed(item.comp_received)}</td>
                            <td class="col-company">${spanGreenRed(item.comp_winner)}</td>
                            <td class="col-company">${spanGreenRed(item.comp_comm)}</td>
                            <td class="col-company">${spanGreenRed(comp_summary)}</td>
                        </tr>`
                            $(idTbody).append(txtTr)

                            break;
                        case 'Senior':

                            valReceived = parseFloat(item.subagt_received) + parseFloat(item.agt_received)
                            valSend = parseFloat(item.subagt_send) + parseFloat(item.agt_send)
                            valWinner = parseFloat(item.subagt_winner) + parseFloat(item.agt_winner)
                            valComm = parseFloat(item.subagt_comm) + parseFloat(item.agt_comm)
                            valSummary = parseFloat(valReceived) + parseFloat(valSend) + parseFloat(valWinner) + parseFloat(valComm)
                            comp_summary = parseFloat(item.comp_winner) + parseFloat(item.comp_comm) + parseFloat(item.comp_received)
                            mas_summary = parseFloat(item.mas_winner) + parseFloat(item.mas_comm) + parseFloat(item.mas_received)

                            txtTr = `<tr>
                            <td>${genTagAUserId(item.user_id_agent, item.username_agent, item.lotto_type.id)}</td>
                            <td>${item.type_agent}</td>
                            <td >${spanGreenRed(item.amount)}</td>
                            <td class="col-master">${spanGreenRed(valReceived)}</td>
                            <td class="col-master col-master-send">${spanGreenRed(valSend)}</td>
                            <td class="col-master">${spanGreenRed(valWinner)}</td>
                            <td class="col-master">${spanGreenRed(valComm)}</td>
                            <td class="col-master">${spanGreenRed(valSummary)}</td>
                            <td class="col-senior">${spanGreenRed(item.mas_received)}</td>
                            <td class="col-senior col-senior-send">${spanGreenRed(item.mas_send)}</td>
                            <td class="col-senior">${spanGreenRed(item.mas_winner)}</td>
                            <td class="col-senior">${spanGreenRed(item.mas_comm)}</td>
                            <td class="col-senior">${spanGreenRed(mas_summary)}</td>
                            <td class="col-company">${spanGreenRed(item.comp_received)}</td>
                            <td class="col-company">${spanGreenRed(item.comp_winner)}</td>
                            <td class="col-company">${spanGreenRed(item.comp_comm)}</td>
                            <td class="col-company">${spanGreenRed(comp_summary)}</td>
                        </tr>`
                            $(idTbody).append(txtTr)

                            break;
                        case 'Master':

                            $('#th-senior').attr('colspan', 4)
                            $('.col-senior-send').remove()
                            valReceived = parseFloat(item.subagt_received) + parseFloat(item.agt_received)
                            valSend = parseFloat(item.subagt_send) + parseFloat(item.agt_send)
                            valWinner = parseFloat(item.subagt_winner) + parseFloat(item.agt_winner)
                            valComm = parseFloat(item.subagt_comm) + parseFloat(item.agt_comm)
                            valSummary = parseFloat(valReceived) + parseFloat(valSend) + parseFloat(valWinner) + parseFloat(valComm)
                            comp_summary = parseFloat(item.comp_winner) + parseFloat(item.comp_comm) + parseFloat(item.comp_received)
                            mas_summary = parseFloat(item.mas_winner) + parseFloat(item.mas_comm) + parseFloat(item.mas_received)
                            subagt_summary = parseFloat(item.subagt_winner) + parseFloat(item.subagt_comm) + parseFloat(item.subagt_received)
                            agt_summary = parseFloat(item.agt_winner) + parseFloat(item.agt_comm) + parseFloat(item.agt_received)

                            txtTr = `<tr>
                            <td><a href="#" onclick="genModalDetailUserId(${item.user_key})"> ${item.username}</a></td>
                            <td>${item.type_name}</td>
                            <td >${spanGreenRed(item.amount)}</td>
                            <td class="col-agent">${spanGreenRed(item.subagt_send)}</td>
                            <td class="col-agent">${spanGreenRed(item.subagt_winner)}</td>
                            <td class="col-agent">${spanGreenRed(item.subagt_comm)}</td>
                            <td class="col-agent">${spanGreenRed(subagt_summary)}</td>
                            <td class="col-master">${spanGreenRed(item.agt_received)}</td>
                            <td class="col-master col-master-send">${spanGreenRed(item.agt_send)}</td>
                            <td class="col-master">${spanGreenRed(item.agt_winner)}</td>
                            <td class="col-master">${spanGreenRed(item.agt_comm)}</td>
                            <td class="col-master">${spanGreenRed(agt_summary)}</td>
                            <td class="col-senior">${spanGreenRed(parseFloat(item.mas_received) + parseFloat(item.comp_received))}</td>
                            <td class="col-senior">${spanGreenRed(parseFloat(item.mas_winner) + parseFloat(item.comp_winner))}</td>
                            <td class="col-senior">${spanGreenRed(parseFloat(item.mas_comm) + parseFloat(item.comp_comm))}</td>
                            <td class="col-senior">${spanGreenRed(mas_summary + comp_summary)}</td>
                        </tr>`
                            $(idTbody).append(txtTr)

                            break;
                        case 'Agent':
                            $('#th-master').attr('colspan', 4)
                            $('.col-master-send').remove()
                            valReceived = parseFloat(item.agt_received) + parseFloat(item.mas_received) + parseFloat(item.comp_received)
                            valSend = parseFloat(item.agt_send) + parseFloat(item.mas_send) + parseFloat(item.comp_send)
                            valWinner = parseFloat(item.agt_winner) + parseFloat(item.mas_winner) + parseFloat(item.comp_winner)
                            valComm = parseFloat(item.agt_comm) + parseFloat(item.mas_comm) + parseFloat(item.comp_comm)
                            valSummary = parseFloat(valReceived) + parseFloat(valWinner) + parseFloat(valComm)
                            subagt_summary = parseFloat(item.subagt_winner) + parseFloat(item.subagt_comm) + parseFloat(item.subagt_received)

                            txtTr = `<tr>
                            <td>${genTagAUserId(item.user_key, item.username, item.lotto_type.id)}</td>
                            <td>${item.type_name}</td>
                            <td >${spanGreenRed(item.amount)}</td>
                            <td class="col-agent">${spanGreenRed(item.subagt_send)}</td>
                            <td class="col-agent">${spanGreenRed(item.subagt_winner)}</td>
                            <td class="col-agent">${spanGreenRed(item.subagt_comm)}</td>
                            <td class="col-agent">${spanGreenRed(subagt_summary)}</td>
                            <td class="col-master">${spanGreenRed(valReceived)}</td>
                            <td class="col-master">${spanGreenRed(valWinner)}</td>
                            <td class="col-master">${spanGreenRed(valComm)}</td>
                            <td class="col-master">${spanGreenRed(valSummary)}</td>
                        </tr>`
                            $(idTbody).append(txtTr)
                            break;
                        default:

                            subagt_summary = parseFloat(item.subagt_winner) + parseFloat(item.subagt_comm) + parseFloat(item.subagt_received)
                            agt_summary = parseFloat(item.agt_winner) + parseFloat(item.agt_comm) + parseFloat(item.agt_received)
                            mas_summary = parseFloat(item.mas_winner) + parseFloat(item.mas_comm) + parseFloat(item.mas_received)
                            comp_summary = parseFloat(item.comp_winner) + parseFloat(item.comp_comm) + parseFloat(item.comp_received)
                            txtTr = `<tr>
                                            <td>${genTagAUserId(item.user_key, item.username, item.lotto_type.id)}</td>
                                            <td>${item.type_name}</td>
                                            <td >${spanGreenRed(item.amount)}</td>
                                            <td class="col-agent">${spanGreenRed(item.subagt_send)}</td>
                                            <td class="col-agent">${spanGreenRed(item.subagt_winner)}</td>
                                            <td class="col-agent">${spanGreenRed(item.subagt_comm)}</td>
                                            <td class="col-agent">${spanGreenRed(subagt_summary)}</td>
                                            <td class="col-maaster">${spanGreenRed(item.agt_received)}</td>
                                            <td class="col-maaster col-maaster-send">${spanGreenRed(item.agt_send)}</td>
                                            <td class="col-maaster">${spanGreenRed(item.agt_winner)}</td>
                                            <td class="col-maaster">${spanGreenRed(item.agt_comm)}</td>
                                            <td class="col-maaster">${spanGreenRed(agt_summary)}</td>
                                            <td class="col-senior">${spanGreenRed(item.mas_received)}</td>
                                            <td class="col-senior col-senior-send">${spanGreenRed(item.mas_send)}</td>
                                            <td class="col-senior">${spanGreenRed(item.mas_winner)}</td>
                                            <td class="col-senior">${spanGreenRed(item.mas_comm)}</td>
                                            <td class="col-senior">${spanGreenRed(mas_summary)}</td>
                                            <td class="col-company">${spanGreenRed(item.comp_received)}</td>
                                            <td class="col-company">${spanGreenRed(item.comp_winner)}</td>
                                            <td class="col-company">${spanGreenRed(item.comp_comm)}</td>
                                            <td class="col-company">${spanGreenRed(comp_summary)}</td>
                                        </tr>`
                            $(idTbody).append(txtTr)


                            break;

                    }
                    lottoTypeId = item.lotto_type.id
                }
                checkShowHideTrByUserType()
            } else {
                const txtTr = `<tr>
                <td colspan="19">--ไม่พบข้อมูล--</td>
                </tr>`
                $(idTbody).append(txtTr)
            }

        },
        error: function (data) {
            console.log(data);
        }
    })
}

function handleCheckAll(node) {
    const idTbody = '#tbody-dashbroad'
    if ($(node).is(':checked')) {
        $.cookie('check_all', 'all', { expires: 1 })
        $('.lotto-type').prop('checked', true)
        handleSearch2()
    } else {
        $.cookie('check_all', 'unall', { expires: 1 })
        // $.cookie('checkbox_lottotype', '', { expires: 1 })
        $(idTbody).children().remove()
        $('.lotto-type').prop('checked', false)
    }
}