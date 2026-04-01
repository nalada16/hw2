<?php
$servername = "localhost";
$username = "root";
$password = "secure1234";
$dbname = "enrollments";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("連接失敗: " . $conn->connect_error);
}

$student_id = isset($_GET['student_id']) ? $conn->real_escape_string($_GET['student_id']) : '';
$semester = isset($_GET['semester']) ? $conn->real_escape_string($_GET['semester']) : '';

$sql = "SELECT s.student_id, s.student_name, e.semester, c.course_id, c.course_name 
        FROM enrollments e 
        JOIN students s ON e.student_id = s.student_id 
        JOIN courses c ON e.course_id = c.course_id 
        WHERE e.student_id = '$student_id' AND e.semester = '$semester'
        ORDER BY c.course_id";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>The Second Webpage</title>

</head>
<body>
    <div class="container">
        <h1>The Second Webpage</h1>
        
        <?php
        if ($result && $result->num_rows > 0) {
            $first_row = $result->fetch_assoc();
            $semester = htmlspecialchars($first_row['semester']);
            $student_id = htmlspecialchars($first_row['student_id']);
            $student_name = htmlspecialchars($first_row['student_name']);
            echo "<table border='1'>";
            echo "<tr>";
            echo "<th>Semester</th>";
            echo "<th>$semester</th>";
            echo "</tr>";
            echo "<tr>";
            echo "<th>ID/name</th>";
            echo "<th>$student_id / $student_name</th>";
            echo "</tr>";
            echo "<tr>";
            echo "<th>Course</th>";
            echo "<th>";
            $result->data_seek(0);
            while ($row = $result->fetch_assoc()) {
                echo "<p>" . htmlspecialchars($row['course_id']) . "</p>";
                echo "<p>" . htmlspecialchars($row['course_name']) . "</p>";
                }
            echo "</th>";

            echo "</tr>";
            
        } else {
            echo "<div class='no-data'>❌ 未找到選課信息</div>";
        }
        
        $conn->close();
        ?>
        
        <br>
        <a href="first_page.php" class="back-link">return</a>
    </div>
</body>
</html>
