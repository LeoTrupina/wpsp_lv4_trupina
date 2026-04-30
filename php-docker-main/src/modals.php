<?php

if (!isset($_GET["modal_id"])) {
    exit;
}

$modalId = $_GET["modal_id"];

switch ($modalId) {
    case "new_employee":
?>

<div class="modal-header">
    <h5 class="modal-title">Novi zaposlenik</h5>
    <button type="button" class="close" data-dismiss="modal">
        <span>&times;</span>
    </button>
</div>

<div class="modal-body">

    <div class="form-group">
        <label>Emp No</label>
        <input type="number" class="form-control" id="emp_no">
    </div>

    <div class="form-group">
        <label>Birth Date</label>
        <input type="date" class="form-control" id="birth_date">
    </div>

    <div class="form-group">
        <label>First Name</label>
        <input type="text" class="form-control" id="first_name">
    </div>

    <div class="form-group">
        <label>Last Name</label>
        <input type="text" class="form-control" id="last_name">
    </div>

    <div class="form-group">
        <label>Gender</label>
        <input type="text" class="form-control" id="gender">
    </div>

    <div class="form-group">
        <label>Hire Date</label>
        <input type="date" class="form-control" id="hire_date">
    </div>

</div>

<div class="modal-footer">
    <button class="btn btn-secondary" data-dismiss="modal">Odustani</button>
    <button class="btn btn-success" onclick="AddNewEmployee()">Spremi</button>
</div>

<?php
    break;
    case "edit_employee":

        $emp_no = $_GET["emp_no"] ?? "";
?>

<div class="modal-header">
    <h5 class="modal-title">Uredi zaposlenika</h5>
    <button type="button" class="close" data-dismiss="modal">
        <span>&times;</span>
    </button>
</div>

<div class="modal-body">

    <input type="hidden" id="emp_no" value="<?= $emp_no ?>">

    <div class="form-group">
        <label>Birth Date</label>
        <input type="date" class="form-control" id="birth_date">
    </div>

    <div class="form-group">
        <label>First Name</label>
        <input type="text" class="form-control" id="first_name">
    </div>

    <div class="form-group">
        <label>Last Name</label>
        <input type="text" class="form-control" id="last_name">
    </div>

    <div class="form-group">
        <label>Gender</label>
        <input type="text" class="form-control" id="gender">
    </div>

    <div class="form-group">
        <label>Hire Date</label>
        <input type="date" class="form-control" id="hire_date">
    </div>

</div>

<div class="modal-footer">
    <button class="btn btn-secondary" data-dismiss="modal">Odustani</button>
    <button class="btn btn-primary" onclick="UpdateEmployee(<?= $emp_no ?>)">Spremi izmjene</button>
</div>

<?php
    break;
    case "delete_employee":

        $emp_no = $_GET["emp_no"] ?? "";
?>

<div class="modal-header">
    <h5 class="modal-title">Brisanje zaposlenika</h5>
    <button type="button" class="close" data-dismiss="modal">
        <span>&times;</span>
    </button>
</div>

<div class="modal-body">
    <p>Jeste li sigurni da želite obrisati zaposlenika <b><?= $emp_no ?></b>?</p>
    <input type="hidden" id="emp_no" value="<?= $emp_no ?>">
</div>

<div class="modal-footer">
    <button class="btn btn-secondary" data-dismiss="modal">Odustani</button>
    <button class="btn btn-danger" onclick="DeleteEmployee(<?= $emp_no ?>)">Obriši</button>
</div>

<?php
    break;
}

?>