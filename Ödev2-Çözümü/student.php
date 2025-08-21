<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        th {
            padding: 0px 50px 0px 0px ;
        }
    </style>
</head>
<body>
    <?php
        // Function to establish a database connection
        function connect() {
            $servername = "localhost";
            $username = "root"; 
            $password = "";     
            $dbname = "university_db"; // database name
            $port = 3307; 
            
            // Create connection
            $conn = mysqli_connect($servername, $username, $password, $dbname, $port);

            // Check connection
            if (!$conn) {
                die("Connection failed: " . mysqli_connect_error());
            }
            return $conn;
        }

        // Main control flow based on 'op' GET parameter
        $op = isset($_GET['op']) ? $_GET['op'] : 'list'; // Default operation is 'list' (or 'listele')

        switch($op) {
            case 'add': // ekle
                // Code to display add form or process addition
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    addStudent($_POST['fname'], $_POST['lname'], $_POST['birthplace'], $_POST['birthDate']);
                    header("Location: student.php"); // Redirect back to list
                    exit();
                } else {
                    displayAddForm();
                }
                break;
            case 'delete': // sil
                deleteStudent($_GET['sid']);
                header("Location: student.php"); // Redirect back to list
                exit();
                break;
            case 'update': // guncelle (both show form and process update)
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    updateStudent($_POST['sid'], $_POST['fname'], $_POST['lname'], $_POST['birthplace'], $_POST['birthDate']);
                    header("Location: student.php"); // Redirect back to list
                    exit();
                } else {
                    displayUpdateForm($_GET['sid']);
                }
                break;
            case 'list': // Default, list students (listele)
            default:
                listStudents(
                    isset($_GET['page']) ? $_GET['page'] : 1,
                    isset($_GET['column']) ? $_GET['column'] : 'sid',
                    isset($_GET['ascending']) ? $_GET['ascending'] : true
                );
                break;
        }

        // Function to list students with pagination and sorting
        function listStudents($page, $column, $ascending) {
            $conn = connect();
            $records_per_page = 5; // As specified in the task 
            $offset = ($page - 1) * $records_per_page;

            $order_by = mysqli_real_escape_string($conn, $column);
            $order_direction = ($ascending === 'true' || $ascending === true) ? 'ASC' : 'DESC'; // Make sure it's boolean or string 'true'

            // Count total records for pagination links
            $count_query = "SELECT COUNT(*) AS total FROM student";
            $count_result = mysqli_query($conn, $count_query);
            $total_records = mysqli_fetch_assoc($count_result)['total'];
            $total_pages = ceil($total_records / $records_per_page);

            $sql = "SELECT sid, fname, lname, birthplace, birthDate FROM student ORDER BY $order_by $order_direction LIMIT $records_per_page OFFSET $offset";
            $result = mysqli_query($conn, $sql);

            if (mysqli_num_rows($result) > 0) {
                echo "<table border='1'>";
                echo "<tr>";
                // Column headers with sorting links
                echo "<th><a href='student.php?op=list&column=sid&ascending=" . (($column == 'sid' && $ascending == 'true') ? 'false' : 'true') . "'>No</a></th>"; // 
                echo "<th><a href='student.php?op=list&column=fname&ascending=" . (($column == 'fname' && $ascending == 'true') ? 'false' : 'true') . "'>Ad</a></th>"; // 
                echo "<th><a href='student.php?op=list&column=lname&ascending=" . (($column == 'lname' && $ascending == 'true') ? 'false' : 'true') . "'>Soyad</a></th>"; // 
                echo "<th><a href='student.php?op=list&column=birthplace&ascending=" . (($column == 'birthplace' && $ascending == 'true') ? 'false' : 'true') . "'>Doğum yeri</a></th>"; // 
                echo "<th><a href='student.php?op=list&column=birthDate&ascending=" . (($column == 'birthDate' && $ascending == 'true') ? 'false' : 'true') . "'>Doğum tarihi</a></th>"; // 
                echo "<th><a href='student.php?op=add'>Yeni</a></th>"; // 'Yeni' link [cite: 92]
                echo "</tr>";
                // Output data of each row
                while($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td>" . $row["sid"]. "</td>";
                    echo "<td>" . $row["fname"]. "</td>";
                    echo "<td>" . $row["lname"]. "</td>";
                    echo "<td>" . $row["birthplace"]. "</td>";
                    echo "<td>" . $row["birthDate"]. "</td>";
                    echo "<td><a href='student.php?op=delete&sid=" . $row["sid"] . "'>Sil</a></td>"; // 'Sil' link [cite: 92]
                    echo "<td><a href='student.php?op=update&sid=" . $row["sid"] . "'>Güncelle</a></td>"; // 'Güncelle' link [cite: 92]
                    echo "</tr>";
                }
                echo "</table>";

                // Pagination links [cite: 98]
                echo "<div class='pagination'>";
                if ($page > 1) {
                    echo "<a href='student.php?op=list&page=1&column=$column&ascending=$ascending'><<</a> "; // First page [cite: 98]
                    echo "<a href='student.php?op=list&page=" . ($page - 1) . "&column=$column&ascending=$ascending'><</a> "; // Previous page [cite: 98]
                }
                for ($i = max(1, $page - 3); $i <= min($total_pages, $page + 3); $i++) {
                    if ($i == $page) {
                        echo "<span>$i</span> "; // Current page [cite: 98]
                    } else {
                        echo "<a href='student.php?op=list&page=$i&column=$column&ascending=$ascending'>$i</a> "; // Other pages [cite: 98]
                    }
                }
                if ($page < $total_pages) {
                    echo "<a href='student.php?op=list&page=" . ($page + 1) . "&column=$column&ascending=$ascending'>></a> "; // Next page [cite: 98]
                    echo "<a href='student.php?op=list&page=$total_pages&column=$column&ascending=$ascending'>>></a> "; // Last page [cite: 98]
                }
                echo "</div>";

            } else {
                echo "0 results. <a href='student.php?op=add'>Add New Student</a>";
            }
            mysqli_close($conn);
        }

        // Function to display the form for adding a new student
        function displayAddForm() {
            echo "<h2>Yeni Öğrenci Ekle</h2>";
            echo "<form action='student.php?op=add' method='POST'>";
            echo "Ad: <input type='text' name='fname' required><br>";
            echo "Soyad: <input type='text' name='lname' required><br>";
            echo "Doğum Yeri: <input type='text' name='birthplace' required><br>";
            echo "Doğum Tarihi: <input type='date' name='birthDate' required><br>";
            echo "<input type='submit' value='OLUŞTUR'>"; // Create
            echo "</form>";
            echo "<br><a href='student.php'>Listeye Dön</a>";
        }

        // Function to add a new student
        function addStudent($fname, $lname, $birthplace, $birthDate) {
            $conn = connect();
            // Sanitize inputs to prevent SQL injection
            $fname = mysqli_real_escape_string($conn, $fname);
            $lname = mysqli_real_escape_string($conn, $lname);
            $birthplace = mysqli_real_escape_string($conn, $birthplace);
            $birthDate = mysqli_real_escape_string($conn, $birthDate);

            $sql = "INSERT INTO student (fname, lname, birthplace, birthDate) VALUES ('$fname', '$lname', '$birthplace', '$birthDate')";

            if (mysqli_query($conn, $sql)) {
                echo "Yeni kayıt başarıyla oluşturuldu<br>";
            } else {
                echo "Hata: " . $sql . "<br>" . mysqli_error($conn);
            }
            mysqli_close($conn);
        }

        // Function to delete a student
        function deleteStudent($sid) {
            $conn = connect();
            // Sanitize input
            $sid = mysqli_real_escape_string($conn, $sid);

            $sql = "DELETE FROM student WHERE sid='$sid'"; // 

            if (mysqli_query($conn, $sql)) {
                echo "Kayıt başarıyla silindi<br>";
            } else {
                echo "Kayıt silme hatası: " . mysqli_error($conn);
            }
            mysqli_close($conn);
        }

        // Function to display the update form
        function displayUpdateForm($sid) {
            $conn = connect();
            // Sanitize input
            $sid = mysqli_real_escape_string($conn, $sid);

            $sql = "SELECT sid, fname, lname, birthplace, birthDate FROM student WHERE sid='$sid'"; // 
            $result = mysqli_query($conn, $sql);

            if (mysqli_num_rows($result) > 0) {
                $row = mysqli_fetch_assoc($result);
                echo "<h2>Öğrenci Bilgilerini Güncelle</h2>";
                echo "<form action='student.php?op=update' method='POST'>";
                echo "<input type='hidden' name='sid' value='" . $row['sid'] . "'>"; // Hidden field for SID
                echo "Ad: <input type='text' name='fname' value='" . $row['fname'] . "' required><br>";
                echo "Soyad: <input type='text' name='lname' value='" . $row['lname'] . "' required><br>";
                echo "Doğum Yeri: <input type='text' name='birthplace' value='" . $row['birthplace'] . "' required><br>";
                echo "Doğum Tarihi: <input type='date' name='birthDate' value='" . $row['birthDate'] . "' required><br>";
                echo "<input type='submit' value='GÜNCELLE'>"; // Update
                echo "</form>";
                echo "<br><a href='student.php'>Listeye Dön</a>";
            } else {
                echo "Öğrenci bulunamadı.";
            }
            mysqli_close($conn);
        }
        
        // Function to update student information
        function updateStudent($sid, $fname, $lname, $birthplace, $birthDate) {
            $conn = connect();
            // Sanitize inputs
            $sid = mysqli_real_escape_string($conn, $sid);
            $fname = mysqli_real_escape_string($conn, $fname);
            $lname = mysqli_real_escape_string($conn, $lname);
            $birthplace = mysqli_real_escape_string($conn, $birthplace);
            $birthDate = mysqli_real_escape_string($conn, $birthDate);

            $sql = "UPDATE student SET fname='$fname', lname='$lname', birthplace='$birthplace', birthDate='$birthDate' WHERE sid='$sid'"; // 

            if (mysqli_query($conn, $sql)) {
                echo "Kayıt başarıyla güncellendi<br>";
            } else {
                echo "Kayıt güncelleme hatası: " . mysqli_error($conn);
            }
            mysqli_close($conn);
        }

    ?>
</body>
</html>