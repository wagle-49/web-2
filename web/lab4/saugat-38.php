<?php
class DatabaseConnection {
    private $db_name;

    public function __construct($db_name) {
        $this->db_name = (string)$db_name;
        echo "Successfully connected to the database: <b>" . htmlspecialchars($this->db_name, ENT_QUOTES, 'UTF-8') . "</b>.<br>";
    }

    public function queryData() {
        echo "Executing query and fetching records from <b>" . htmlspecialchars($this->db_name, ENT_QUOTES, 'UTF-8') . "</b>...<br>";
    }

    public function __destruct() {
        echo "Connection to database <b>" . htmlspecialchars($this->db_name, ENT_QUOTES, 'UTF-8') . "</b> closed successfully.<br>";
    }
}

echo "<h3>PHP Constructor and Destructor Demonstration</h3>";

$db = new DatabaseConnection("StudentRecordsDB");

echo "<br>";

$db->queryData();

echo "<br>";
echo "Script is finishing up...<br>";
?>