<?php

class Configuration
{
    public $host = "N/A";
    public $dbname = "N/A";
    public $username = "N/A";
    public $password = "N/A";

    public function __construct($host = null, $dbname = null, $username = null, $password = null)
    {
        if($host) $this->host = $host;
        if($dbname) $this->dbname = $dbname;
        if($username) $this->username = $username;
        if($password) $this->password = $password;
    }
}

class Employee
{
    public $emp_no;
    public $birth_date;
    public $first_name;
    public $last_name;
    public $gender;
    public $hire_date;

    public function __construct($emp_no, $birth_date, $first_name, $last_name, $gender, $hire_date)
    {
        $this->emp_no = $emp_no;
        $this->birth_date = $birth_date;
        $this->first_name = $first_name;
        $this->last_name = $last_name;
        $this->gender = $gender;
        $this->hire_date = $hire_date;
    }
}

?>