<?php

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'sistem_login');

class Database
{
    protected $mysqli;
    protected $query;

    public function __construct()
    {
        $this->mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if($this->mysqli->connect_errno) {
            echo "Failed to connect to MySql ". $this->mysqli->connect_error;
        }
    }

    public function table($table)
    {
        $this->query = "SELECT * FROM $table";
        return $this;
    }

    public function where($arr = array())
    {
        $sql = ' WHERE ';

        if(count($arr) == 1) {
            foreach($arr as $key => $value) {
                $sql .= $key ." = '" . $value ."'";
            }
        } else {
            foreach($arr as $key => $value) {
                $sql .= $key ." = '". $value. "' AND ";
            }
            $sql = substr($sql, 0, -5);
        }

        $this->query .= $sql;
        return $this;
    }

    public function select(...$arr)
    {
        $sql = '';
       
        foreach($arr as $value) {
            $sql .= $value.", ";
        }
        $sql = substr($sql, 0, -2);

        $this->query = str_replace('*', $sql, $this->query);
        return $this;
    }

    public function orderBy($arr = array())
    {
        $sql = ' ORDER BY ';
        
        foreach($arr as $key => $value) {
            $sql .= $key .' '. $value. ', ';
        }
        $sql = substr($sql, 0, -2);

        $this->query .= $sql;
        return $this;
    }

    public function get()
    {
        $result = $this->mysqli->query($this->query);

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function first()
    {
        $this->query .= ' LIMIT 1 ';

         // DEBUG (sementara)
    // echo $this->query; die;

        $result = $this->mysqli->query($this->query);
        
        return $result->fetch_assoc();
    }

    public function insert($arr = array())
    {
        $this->query = str_replace('SELECT * FROM', 'INSERT INTO', $this->query);

        $columns = '';
        $vals = '';

        foreach($arr as $key => $value)
        {
            $columns .= $key.", ";
            $vals .= "'".$value."', ";
        }

        $this->query .= " (".substr($columns,0, -2).") VALUES (".substr($vals,0, -2).")";

        // prepare query
        $q = $this->mysqli->prepare($this->query) or die($this->mysqli->error);

        // eksekusi query
        if ($q->execute()){
            return true;
        }

    }

    public function insert_batch($arr = array())
    {
        $this->query = str_replace('SELECT * FROM', 'INSERT INTO', $this->query);

        $columns = '';
        $vals = '';

        // create columns
        foreach($arr[0] as $key => $value)
        {
            $columns .= $key.", ";
        }

        // create values
        foreach($arr as $value)
        {
            $vals .= "(";

            foreach($value as $val)
            {
                $vals .= "'".$val."', "; 
            }

            $vals = substr($vals, 0, -2);
            $vals .= "), ";
        }

        // create query
        $this->query .= " (".substr($columns,0, -2).") VALUES ".substr($vals, 0, -2);

        // prepare query
        $q = $this->mysqli->prepare($this->query) or die($this->mysqli->error);

        // eksekusi query
        $q->execute();

    }

    public function update($arr = array())
    {
        $this->query = str_replace('SELECT * FROM', 'UPDATE', $this->query);
        // EXPLODE QUERY STATEMENT TO MOVE 'WHERE' TO END OF THE STATEMENT
        $part = explode('WHERE', $this->query);
        
        $val = null;
        // CREATE FOR SET DATA TO UPDATE
        foreach ($arr as $key => $value) {
            $val .= $key."='".$value."', ";
        }

        // CHECK IF QUERY HAS WHERE STATEMENT
        if(count($part) == 1) {
            $this->query = $part[0]." SET ".substr($val, 0, -2);
        } else {
            $this->query = $part[0]." SET ".substr($val, 0, -2)." WHERE ".$part[1];
        }
        
        // prepare query
        $q = $this->mysqli->prepare($this->query) or die($this->mysqli->error);

        // eksekusi query
        if($q->execute()){
            return true;
        }
    }

    public function delete()
    {
        $this->query = str_replace('SELECT *', 'DELETE', $this->query);

        // prepare query
        $q = $this->mysqli->prepare($this->query) or die($this->mysqli->error);

        // eksekusi query
        $q->execute();
    }

    function __destruct()
    {
        $this->mysqli->close();
    }
}
