<?php
$servername = "localhost";
$username = "root";
$password = "secure1234";
$dbname = "enrollments";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("連接失敗: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $search = $_POST['search'];
    
    // 防止SQL注入 - 使用prepared statement
    $search = $conn->real_escape_string($search);
    
    // 搜索學生
    $sql = "SELECT DISTINCT student_id, student_name FROM students 
            WHERE student_id LIKE '%$search%' OR student_name LIKE '%$search%'";
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        echo "<table border='1'>";
        echo "<tr>";
        echo "<th>Semester</th>";
        echo "<th>ID/name</th>";
        echo "</tr>";
        
        while ($student = $result->fetch_assoc()) {
            $sid = $student['student_id'];
            $sname = $student['student_name'];
            
            // 獲取該學生的所有學期
            $sem_sql = "SELECT DISTINCT semester FROM enrollments WHERE student_id = '" . $conn->real_escape_string($sid) . "' ORDER BY semester";
            $sem_result = $conn->query($sem_sql);
            
            if ($sem_result && $sem_result->num_rows > 0) {
                while ($sem_row = $sem_result->fetch_assoc()) {
                    $semester = $sem_row['semester'];
                    echo "<tr>";
                    echo "<td><a href='second_page.php?student_id=$sid&semester=$semester';>$semester</a></td>";
                    echo "<td>$sid/$sname</td>";
                    echo "</tr>";
                }
            }
        }
        echo "</table>";
    } else {
        echo "<p>No Entry</p>";
    }
}

$conn->close();
?>
