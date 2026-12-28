function GET_CITY_NAME() {
    let s_state_code = $("#state_or_province").val();
    if (s_state_code === '-1') {
        return;
    }

    $.ajax({
        url: '/community/ajax/ajax_business.php',
        type: 'GET',
        dataType: "text",
        data: {
            ac: "select_one_city_name",
            init_type: "one",
            s_state_code: s_state_code
        },
        timeout: 10000,
        success: function(data) {
            let json_data = JSON.parse(data);
            if (json_data.status === "success") {
                $("#city").html(json_data.items.item);
            }
        },
        error: function(request, status, error) {
            alert("code:" + request.status + "\n" + "message:" + request.responseText + "\n" + "error:" + error);
        }
    });
}

function GET_PROPERTY_TYPE_SUB() {
    let s_property_type = $("#property_type").val();
    if (s_property_type === '-1') {
        return;
    }

    $.ajax({
        url: '/realestate/ajax/ajax_realestate.php',
        type: 'GET',
        dataType: "text",
        data: {
            ac: "select_one_property_type_sub",
            s_property_type: s_property_type
        },
        timeout: 10000,
        success: function(data) {
            let json_data = JSON.parse(data);
            if (json_data.status === "success") {
                $("#property_sub_type").html(json_data.items.item);
            }
        },
        error: function(request, status, error) {
            alert("code:" + request.status + "\n" + "message:" + request.responseText + "\n" + "error:" + error);
        }
    });
}

function GET_PROPERTY_TYPE_SUB_NEW() {
    let s_property_type = $("#property_type").val();
    console.log ('s_property_type '+ s_property_type);
    if (s_property_type === '-1') {
        return;
    }
    // console.log ('s_property_type '+ s_property_type);

    $.ajax({
        url: '/realestate/ajax/ajax_realestate.php',
        type: 'GET',
        dataType: "text",
        data: {
            ac: "select_one_property_type_sub_new",
            s_property_type: s_property_type
        },
        timeout: 10000,
        success: function(data) {
            let json_data = JSON.parse(data);
            if (json_data.status === "success") {
                $("#property_sub_type").html(json_data.items.item);
            }
        },
        error: function(request, status, error) {
            alert("code:" + request.status + "\n" + "message:" + request.responseText + "\n" + "error:" + error);
        }
    });
}
$(document).ready(function() {

    var options = {
        dataType: 'text',
        beforeSubmit: showRequest,
        success: showResponse,
        error: showError
    };

    $('#formp').ajaxForm(options);

    $('#listing_contract_date, #on_market_date, #close_date').datepicker({
        dateFormat: 'mm/dd/yy', //Input Display Format 변경
        language: 'ko'        // 한글 출력 필요 시 설정
    });

    // 도로명 항목을 수정하면 전체 주소도 같이 변경
    $('#street_number, #street_name, #street_suffix').on('input', function() {
        let address = [$("#street_number").val(), $("#street_name").val(), $("#street_suffix").val()];
        $("#unparsed_address").val(address.map(v => v.trim()).filter(v => v !== '').join(' '));
    });
});

function showRequest(formData, jqForm, options) {

    if ($("#listing_contract_date").val() === '') {
        alert('Listing Date 를 입력해 주세요.');
        return false;
    }

    if (!/^\d+(\.\d+)?$/.test($("#list_price").val())) {
        alert('가격은 숫자만 입력해 주세요.');
        $("#list_price").focus();
        return false;
    }

    if ($("#property_type").val() === 'BusinessOpportunity' && $("#business_type").val() === '') {
        alert('Business Type 을 입력해 주세요.');
        $("#business_type").focus();
        return false;
    }

    // 이미지 형식, 용량 체크
    const MAX_SIZE = 2 * 1024 * 1024;
    const ALLOW_TYPES = ['image/jpeg', 'image/png', 'image/gif'];
    let msg = '';

    jqForm.find('input[type=file]').each(function() {
        let file = this.files[0];
        if (!file) return true;

        if (!ALLOW_TYPES.includes(file.type)) msg = '"' + file.name + '" : jpg, png, gif만 가능합니다.';
        else if (file.size > MAX_SIZE) msg = '"' + file.name + '" : 2 MB 이하만 가능합니다.';

        return msg === '';
    });

    if (msg !== '') {
        alert(msg);
        return false;
    }

    return true;
}

function showResponse(responseText, statusText, xhr, $form) {

    let json_data;

    try {
        json_data = JSON.parse(responseText);
    } catch (e) {
        alert('업데이트 중 오류가 발생했습니다.');
        console.log(responseText);
        return;
    }

    if (json_data.status === "success") {
        alert('업데이트가 정상적으로 수행되었습니다.');
        location.href = "/admin/realstate/realstate_list.php";
    } else {
        alert(json_data.msg);
    }
}

function showError(xhr) {
    alert('업데이트 중 오류가 발생했습니다.');
    console.log(xhr.responseText);
}
