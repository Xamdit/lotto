async function handleSelectLottoDate(node, idSelectUserType = '#lotto-date') {
    const hostName = window.location.hostname
    const urlOrigin = window.location.origin
    const urlPath = window.location.pathname
    const urlPathArr = urlPath.split('/')
    const urlFull = hostName === 'localhost' ? urlOrigin + '/' + urlPathArr[1] : urlOrigin
    const selectVal = $(node).val()
    await $.ajax({
        type: "POST",
        url: urlFull + '/api/get-lottodate',
        data: {
            csrf_test_name: csrf_hash,
            lottoType: selectVal,
        },
        dataType: "json",
        beforeSend: function () { },
        complete: function () { },
        success: function (data) {
            $(idSelectUserType).children().remove();
            if (data.length > 0) {
                let textOpt =
                    `<option value="">--เลือกข้อมูล--</option>`;
                $(idSelectUserType).append(textOpt)
                data.forEach((item, key) => {
                    textOpt =
                        `<option value="${item.date_closed}">${convertDateNoTime(item.date_closed)}</option>`
                    $(idSelectUserType).append(textOpt)
                })
            } else {
                let textOpt =
                    `<option value="0">--ไม่พบข้อมูล--</option>`
                $(idSelectUserType).append(textOpt)
            }
        },
        error: function (data) {
            console.log(data);
        }
    })
}

function convertDateNoTime(dateVal) {
    const dateArray = dateVal.split("-")
    return `${dateArray[2]}/${dateArray[1]}/${dateArray[0]}`
}
async function handleSelectLottoDateValue(node, idSelectUserType = '#lotto-date') {
    const hostName = window.location.hostname
    const urlOrigin = window.location.origin
    const urlPath = window.location.pathname
    const urlPathArr = urlPath.split('/')
    const urlFull = hostName === 'localhost' ? urlOrigin + '/' + urlPathArr[1] : urlOrigin
    const selectVal = $(node).val()
    await $.ajax({
        type: "POST",
        url: urlFull + '/api/get-lottodate',
        data: {
            csrf_test_name: csrf_hash,
            lottoType: selectVal,
        },
        dataType: "json",
        beforeSend: function () { },
        complete: function () { },
        success: function (data) {
            $(idSelectUserType).children().remove();
            if (data.length > 0) {
                data.forEach((item, key) => {
                    let textOpt =
                        `<option value="${item.date_closed}">${convertDateNoTime(item.date_closed)}</option>`
                    $(idSelectUserType).append(textOpt)
                })
            } else {
                let textOpt =
                    `<option value="0">--ไม่พบข้อมูล--</option>`
                $(idSelectUserType).append(textOpt)
            }
        },
        error: function (data) {
            console.log(data);
        }
    })
}