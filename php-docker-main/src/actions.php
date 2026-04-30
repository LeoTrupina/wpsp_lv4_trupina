<?php

include "connection.php";

header('Content-type: text/json');
header('Content-type: application/json; charset=utf-8');

if(isset($_POST["action_id"]))
    {
        $sActionId = $_POST["action_id"];
    

    switch($sActionId)
    {
        case "dodaj_employee":
            $sQuery = "Insert INTO employees (emp_no, birth_date, first_name, last_name, gender, hire_date) VALUES (:emp_no, :birth_date, :first_name, :last_name, :gender, :hire_date)";
            $oStatement = $oConnection->prepare($sQuery);
            $oData = array(
                ":emp_no" => $_POST["emp_no"],
                ":birth_date" => $_POST["birth_date"],
                ":first_name" => $_POST["first_name"],
                ":last_name" => $_POST["last_name"],
                ":gender" => $_POST["gender"],
                ":hire_date" => $_POST["hire_date"]
            );
            $oStatement->execute($oData);
            break;

        case "update_employee":
            $sQuery = "UPDATE employees 
                    SET birth_date = :birth_date,
                        first_name = :first_name,
                        last_name = :last_name,
                        gender = :gender,
                        hire_date = :hire_date
                    WHERE emp_no = :emp_no";

            $oStatement = $oConnection->prepare($sQuery);

            $oData = array(
                ":emp_no" => $_POST["emp_no"],
                ":birth_date" => $_POST["birth_date"],
                ":first_name" => $_POST["first_name"],
                ":last_name" => $_POST["last_name"],
                ":gender" => $_POST["gender"],
                ":hire_date" => $_POST["hire_date"]
            );

            $oStatement->execute($oData);
            break;


        case "brisanje_employee":
            $sQuery = "DELETE FROM employees WHERE emp_no = :emp_no";
            $oStatement = $oConnection->prepare($sQuery);
            $oData = array(
                ":emp_no" => $_POST["emp_no"]
            );
            $oStatement->execute($oData);
            break;
    }
    }
?>