function LoadEmployees() {

    $.ajax({
        url: 'json.php?json_id=get_all_employees',
        type: 'GET',
        success: function (oData) {

            let sHtml = "";

            for (let i = 0; i < oData.length; i++) {

                sHtml += `
                    <tr>
                        <td>${oData[i].emp_no}</td>
                        <td>${oData[i].birth_date}</td>
                        <td>${oData[i].first_name}</td>
                        <td>${oData[i].last_name}</td>
                        <td>${oData[i].gender}</td>
                        <td>${oData[i].hire_date}</td>

                        <td>
                            <i class="fa fa-pencil text-primary"
                            style="cursor:pointer"
                            onclick="GetModal('modals.php?modal_id=edit_employee&emp_no=${oData[i].emp_no}')"></i>
                        </td>

                        <td>
                            <i class="fa fa-trash text-danger"
                            style="cursor:pointer"
                            onclick="GetModal('modals.php?modal_id=delete_employee&emp_no=${oData[i].emp_no}')"></i>
                        </td>
                    </tr>
                `;
            }

            $("tbody").html(sHtml);
        }
    });
}

$(document).ready(function () {
    LoadEmployees();
});

function AddNewEmployee() {

    $.ajax({
        url: 'actions.php',
        type: 'POST',
        dataType: 'html',
        data: {
            action_id: 'dodaj_employee',
            emp_no: $('#emp_no').val(),
            birth_date: $('#birth_date').val(),
            first_name: $('#first_name').val(),
            last_name: $('#last_name').val(),
            gender: $('#gender').val(),
            hire_date: $('#hire_date').val()
        },
        success: function (oData) {
            $('#modals').modal('hide');
            LoadEmployees();
        },
        error: function () {
            console.log("Ajax failure (add)");
        },
        async: true
    });
}

function UpdateEmployee(nEmployeeID) {

    $.ajax({
        url: 'actions.php',
        type: 'POST',
        dataType: 'html',
        data: {
            action_id: 'update_employee',
            emp_no: nEmployeeID,
            birth_date: $('#birth_date').val(),
            first_name: $('#first_name').val(),
            last_name: $('#last_name').val(),
            gender: $('#gender').val(),
            hire_date: $('#hire_date').val()
        },
        success: function () {
            $('#modals').modal('hide');
            LoadEmployees();
        },
        error: function () {
            console.log("Ajax failure (update)");
        },
        async: true
    });
}

function DeleteEmployee(nEmployeeID) {

    $.ajax({
        url: 'actions.php',
        type: 'POST',
        dataType: 'html',
        data: {
            action_id: 'brisanje_employee',
            emp_no: nEmployeeID
        },
        success: function () {
            $('#modals').modal('hide');
            LoadEmployees();
        },
        error: function () {
            console.log("Ajax failure (delete)");
        },
        async: true
    });
}