<?php
include "connection.php";

$sQuery = "SELECT * FROM employees";
$oRecord = $oConnection->query($sQuery);
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
        crossorigin="anonymous">

  <title>Zaposlenici</title>
</head>
<body>

<div class="container mt-5">
  <h3 class="mb-4">Zaposlenici</h3>

  <button class="btn btn-success mb-3" onclick="GetModal('modals.php?modal_id=new_employee')">
  <i class="fa fa-plus"></i> Novi zaposlenik
  </button>

  <table class="table table-bordered table-striped">
    <thead class="thead-dark">
      <tr>
        <th>Emp No</th>
        <th>Birth Date</th>
        <th>First Name</th>
        <th>Last Name</th>
        <th>Gender</th>
        <th>Hire Date</th>

        
        <th>Edit</th>
        <th>Delete</th>
      </tr>
    </thead>

    <tbody>
      
    </tbody>
  </table>
</div>

<div class="modal fade" id="modals" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/zaposlenici.js"></script>
<script src="js/globals.js"></script>
<script src="js/zaposlenici.js"></script>


</body>
</html>