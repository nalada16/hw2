<?php
$servername = "localhost";
$username = "root";
$password = "secure1234";
$dbname = "enrollments";

// 创建连接
$conn = new mysqli($servername, $username, $password, $dbname);

// 检查连接
if ($conn->connect_error) {
    die("連接失敗: " . $conn->connect_error);
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>The First Webpage</title>
    <script src="jquery.js"></script>
</head>
<body>
    <div class="container">
        <h1>The First Webpage</h1>
        
        <div class="search-box">
            <input type="text" id="searchInput" placeholder="input id or name" onkeypress="if(event.key=='Enter') $('#findBtn').click()">
            <button id="findBtn">Find</button>
        </div>

        <div id="result"></div>
    </div>

    <script>
        $(document).ready(function() {
            $("#findBtn").click(function() {
                var searchValue = $("#searchInput").val();
                
                if (searchValue.trim() === "") {
                    alert("請輸入搜索內容");
                    return;
                }

                $.ajax({
                    url: "ajax_page.php",
                    type: "POST",
                    data: { search: searchValue },
                    success: function(response) {
                        $("#result").html(response);
                    },
                    error: function() {
                        alert("搜索出錯，請重試");
                    }
                });
            });
        });
    </script>
</body>
</html>
