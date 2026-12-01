<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "testDB";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
echo "Connected successfully \n";

// adds a row to the table; name = jame; age = 20; number = 4
// u can change these values if u want novelty

$sql = "INSERT INTO test_table (Name, Age, number)
VALUES ('jame', 20, 4)";

if ($conn->query($sql) === TRUE) {
  echo "Done";
} else {
  echo "error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
