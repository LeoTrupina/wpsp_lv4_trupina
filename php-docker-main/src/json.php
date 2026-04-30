<?php

include "connection.php";

header('Content-type: text/json');
header('Content-type: application/json; charset=utf-8');

$oJson = array();
if(isset($_GET["json_id"]))
    {
        $sJsonId = $_GET["json_id"];
    }

switch($sJsonId){
    //http://localhost:8086/json.php?json_id=get_all_employees
   case "get_all_employees":
    $sQuery = "SELECT * FROM employees";
    $oRecord = $oConnection->query($sQuery);
    while($oRow = $oRecord->fetch(PDO::FETCH_BOTH))
        {
            $sEmpNo = $oRow["emp_no"];
            $sBirthDate = $oRow["birth_date"];
            $sFirstName = $oRow["first_name"];
            $sLastName = $oRow["last_name"];
            $sGender = $oRow["gender"];
            $sHireDate = $oRow["hire_date"];
            $oEmployee = new Employee($sEmpNo, $sBirthDate, $sFirstName, $sLastName, $sGender, $sHireDate);
            array_push($oJson, $oEmployee);
        }
        echo json_encode($oJson);
    break;

    case "get_employee_by_id":

    $sEmployeeId = $_GET["employee_id"];

    $sQuery = "SELECT * FROM employees WHERE emp_no = :emp_no";

    $oStatement = $oConnection->prepare($sQuery);

    $oStatement->execute(array(
        "emp_no" => $sEmployeeId
    ));

    while($oRow = $oStatement->fetch(PDO::FETCH_BOTH))
    {
        $sEmpNo = $oRow["emp_no"];
        $sBirthDate = $oRow["birth_date"];
        $sFirstName = $oRow["first_name"];
        $sLastName = $oRow["last_name"];
        $sGender = $oRow["gender"];
        $sHireDate = $oRow["hire_date"];

        $oEmployee = new Employee(
            $sEmpNo,
            $sBirthDate,
            $sFirstName,
            $sLastName,
            $sGender,
            $sHireDate
        );

        array_push($oJson, $oEmployee);
    }

    echo json_encode($oJson);

break;
}

?>