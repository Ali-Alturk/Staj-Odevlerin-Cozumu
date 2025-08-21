<?php

// Function to establish a database connection
function connect() {
    $servername = "localhost";
    $username = "root";
    $password = "your_password_here"; // Make sure this is correct. Example: "" or "your_actual_password"
    $dbname = "university_db";
    $port = 3307; // Your MySQL port. Example: 3306 or 3307

    $conn = mysqli_connect($servername, $username, $password, $dbname, $port);
    if (!$conn) {
        // It's better to log the error in production, but for development, dying is acceptable.
        die("Connection failed: " . mysqli_connect_error());
    }
    return $conn; // This return statement must be inside the function.
}

// Helper function to sanitize input
function sanitizeInput($conn, $data) {
    return mysqli_real_escape_string($conn, $data);
}

// --- PHP functions to handle database operations for AJAX requests ---

function addNewStudent($fname, $lname, $birthplace, $birthDate) {
    $conn = connect();
    $fname = sanitizeInput($conn, $fname);
    $lname = sanitizeInput($conn, $lname);
    $birthplace = sanitizeInput($conn, $birthplace);
    $birthDate = sanitizeInput($conn, $birthDate);

    $sql = "INSERT INTO student (fname, lname, birthplace, birthDate) VALUES ('$fname', '$lname', '$birthplace', '$birthDate')";
    if (mysqli_query($conn, $sql)) {
        $new_sid = mysqli_insert_id($conn); // Get the newly inserted ID
        mysqli_close($conn);
        echo json_encode(['status' => 'success', 'sid' => $new_sid]);
    } else {
        echo json_encode(['status' => 'error', 'message' => mysqli_error($conn)]);
    }
}

function deleteStudentById($sid) {
    $conn = connect();
    $sid = sanitizeInput($conn, $sid);

    $sql = "DELETE FROM student WHERE sid='$sid'";
    if (mysqli_query($conn, $sql)) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => mysqli_error($conn)]);
    }
    mysqli_close($conn);
}

function updateStudentData($sid, $fname, $lname, $birthplace, $birthDate) {
    $conn = connect();
    $sid = sanitizeInput($conn, $sid);
    $fname = sanitizeInput($conn, $fname);
    $lname = sanitizeInput($conn, $lname);
    $birthplace = sanitizeInput($conn, $birthplace);
    $birthDate = sanitizeInput($conn, $birthDate);

    $sql = "UPDATE student SET fname='$fname', lname='$lname', birthplace='$birthplace', birthDate='$birthDate' WHERE sid='$sid'";
    if (mysqli_query($conn, $sql)) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => mysqli_error($conn)]);
    }
    mysqli_close($conn);
}

// Function to fetch students data (for initial load and AJAX sorting/pagination)
function getStudentsData($page, $column, $ascending, $search_term = '') {
    $conn = connect();
    $records_per_page = 5;
    $offset = ($page - 1) * $records_per_page;

    $order_by = sanitizeInput($conn, $column);
    $order_direction = ($ascending === 'true' || $ascending === true) ? 'ASC' : 'DESC';

    $where_clause = "";
    // Optional search functionality (not explicitly in prompt but common for tables)
    if (!empty($search_term)) {
        $search_term = sanitizeInput($conn, '%' . $search_term . '%');
        $where_clause = " WHERE fname LIKE '$search_term' OR lname LIKE '$search_term' OR birthplace LIKE '$search_term'";
    }

    // Count total records
    $count_query = "SELECT COUNT(*) AS total FROM student" . $where_clause;
    $count_result = mysqli_query($conn, $count_query);
    $total_records = mysqli_fetch_assoc($count_result)['total'];
    $total_pages = ceil($total_records / $records_per_page);

    // Fetch paginated and sorted data
    $sql = "SELECT sid, fname, lname, birthplace, birthDate FROM student" . $where_clause . " ORDER BY $order_by $order_direction LIMIT $records_per_page OFFSET $offset";
    $result = mysqli_query($conn, $sql);

    $students = [];
    while($row = mysqli_fetch_assoc($result)) {
        $students[] = $row;
    }

    mysqli_close($conn);
    echo json_encode(['students' => $students, 'total_pages' => $total_pages, 'current_page' => $page]);
}

// --- Main PHP Switch for handling AJAX requests ---
// This block must be at the very top of your PHP file, before any HTML output.
if (isset($_GET['op'])) {
    header('Content-Type: application/json'); // Respond with JSON for AJAX requests

    $op = $_GET['op'];
    switch($op) {
        case 'new': // Add new student
            if (isset($_GET['fname'], $_GET['lname'], $_GET['birthplace'], $_GET['birthDate'])) {
                addNewStudent($_GET['fname'], $_GET['lname'], $_GET['birthplace'], $_GET['birthDate']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Missing new student data.']);
            }
            break;
        case 'delete': // Delete student
            if (isset($_GET['sid'])) {
                deleteStudentById($_GET['sid']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Missing student ID for deletion.']);
            }
            break;
        case 'update': // Update student
            if (isset($_GET['sid'], $_GET['fname'], $_GET['lname'], $_GET['birthplace'], $_GET['birthDate'])) {
                updateStudentData($_GET['sid'], $_GET['fname'], $_GET['lname'], $_GET['birthplace'], $_GET['birthDate']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Missing update student data.']);
            }
            break;
        case 'get_students': // Fetch students data for initial load and AJAX
            getStudentsData(
                isset($_GET['page']) ? $_GET['page'] : 1,
                isset($_GET['column']) ? $_GET['column'] : 'sid',
                isset($_GET['ascending']) ? $_GET['ascending'] : 'true', // Default to true for sorting
                isset($_GET['search']) ? $_GET['search'] : '' // Optional search term
            );
            break;
        default:
            echo json_encode(['status' => 'error', 'message' => 'Invalid operation.']);
            break;
    }
    exit(); // IMPORTANT: Stop script execution after handling AJAX request and echoing JSON
}
// If not an AJAX request, proceed to display the HTML page below
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management (AJAX)</title>
    <style>

        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center; /* Align to center vertically */
            min-height: 100vh;
            margin: 0;
            padding: 10px;
            box-sizing: border-box;
            
        }

        .container {
            background-color: #ffffff;
            padding: 15px 40px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
            width: 90%;
            max-width: 800px; /* Increased max-width for more columns */
            
        }

        #pagination {
            margin-top: 15px;
        }

        h1 {
            color: #333;
            margin-bottom: 30px;
            font-size: 2em;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
            vertical-align: middle; 
        }

        th {
            background-color: #f2f2f2;
            color: #333;
            cursor: pointer; /* Indicate sortable columns */
        }

        input[type="text"],
        input[type="date"] {
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            width: calc(100% - 18px); /* Adjust width to fit with padding and border, previously 10px */
            box-sizing: border-box; 
        }

        .add-form-row td {
            padding: 5px 12px; 
        }

        .add-form-row input[type="text"],
        .add-form-row input[type="date"] {
            width: 100%; 
            margin: 0; 
        }

        .add-form-row button {
            padding: 10px 15px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            width: 100%; 
            box-sizing: border-box;
        }
        .add-form-row button:hover {
            background-color: #218838;
        }

        button {
            padding: 8px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.9em; 
            transition: background-color 0.3s ease;
            width: 100%; 
            box-sizing: border-box;
            margin-bottom: 5px; 
        }

        .delete-btn {
            background-color: #dc3545;
            color: white;
        }
        .delete-btn:hover {
            background-color: #c82333;
        }
        .update-btn {
            background-color: #ffc107;
            color: #333;
        }
        .update-btn:hover {
            background-color: #e0a800;
        }
        .save-btn {
            background-color: #17a2b8;
        }
        .save-btn:hover {
            background-color: #138496;
        }
        .pagination {
            margin-top: 20px;
            text-align: center;
        }
        .pagination a, .pagination span {
            display: inline-block;
            padding: 8px 12px;
            margin: 0 4px;
            border: 1px solid #ddd;
            text-decoration: none;
            color: #007bff;
            border-radius: 4px;
        }
        .pagination span {
            background-color: #007bff;
            color: white;
            border-color: #007bff;
        }
        .pagination a:hover {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Student Management (AJAX)</h1>

        <table id="studentTable">
            <thead>
                <tr>
                    <th data-column="sid">No</th>
                    <th data-column="fname">Ad</th>
                    <th data-column="lname">Soyad</th>
                    <th data-column="birthplace">Doğum yeri</th>
                    <th data-column="birthDate">Doğum tarihi</th>
                    <th colspan="2">Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr class="add-form-row">
                    <td></td> <td><input type="text" id="new_fname" placeholder="First Name"></td>
                    <td><input type="text" id="new_lname" placeholder="Last Name"></td>
                    <td><input type="text" id="new_birthplace" placeholder="Birthplace"></td>
                    <td><input type="date" id="new_birthDate"></td>
                    <td colspan="2"><button onclick="addNewStudent()">OLUŞTUR</button></td>
                </tr>
                </tbody>
        </table>

        <div id="pagination"></div>
    </div>

    <script>
        // Global variables for pagination and sorting
        let currentPage = 1;
        let currentColumn = 'sid';
        let currentAscending = true; // true for ASC, false for DESC

        // Function to fetch and display students
        function fetchAndDisplayStudents() {
            const xhr = new XMLHttpRequest();
            // Construct URL with current page, column, and sorting direction
            const url = `studentJS.php?op=get_students&page=${currentPage}&column=${currentColumn}&ascending=${currentAscending}`;
            xhr.open('GET', url, true);
            xhr.onload = function() {
                if (xhr.status === 200) {
                    const response = JSON.parse(xhr.responseText);
                    const students = response.students;
                    const totalPages = response.total_pages;

                    const tableBody = document.querySelector('#studentTable tbody');
                    // Clear existing rows, except the add new student row
                    while (tableBody.rows.length > 1) { // Keep the first row (add form)
                        tableBody.deleteRow(1);
                    }

                    students.forEach(student => {
                        const newRow = tableBody.insertRow(-1); // Insert at the end
                        newRow.id = `student-${student.sid}`; // Give row an ID for easy access

                        newRow.innerHTML = `
                            <td>${student.sid}</td>
                            <td>${student.fname}</td>
                            <td>${student.lname}</td>
                            <td>${student.birthplace}</td>
                            <td>${student.birthDate}</td>
                            <td><button class="delete-btn" onclick="deleteStudent(${student.sid})">SİL</button></td>
                            <td><button class="update-btn" onclick="toggleUpdateForm(${student.sid}, this)">GÜNCELLE</button></td>
                        `;
                    });
                    updatePagination(totalPages);
                } else {
                    console.error('Failed to fetch students:', xhr.statusText);
                }
            };
            xhr.send();
        }

        // Function to handle adding a new student
        function addNewStudent() {
            const fname = document.getElementById('new_fname').value;
            const lname = document.getElementById('new_lname').value; // Corrected ID: new_lname
            const birthplace = document.getElementById('new_birthplace').value;
            const birthDate = document.getElementById('new_birthDate').value;

            if (!fname || !lname || !birthplace || !birthDate) {
                alert('Please fill all fields for new student.');
                return;
            }

            const xhr = new XMLHttpRequest();
            // Construct URL as per spec: yeni.php?no=xxx&ad=yyy&soyad=zzz&dtarih=ddd&dyer=hhhh
            // Adapted to studentJS.php?op=new&...
            const url = `studentJS.php?op=new&fname=${encodeURIComponent(fname)}&lname=${encodeURIComponent(lname)}&birthplace=${encodeURIComponent(birthplace)}&birthDate=${encodeURIComponent(birthDate)}`;
            xhr.open('GET', url, true); // Using GET as per spec, but POST is generally better for inserts
            xhr.onload = function() {
                if (xhr.status === 200) {
                    const response = JSON.parse(xhr.responseText);
                    if (response.status === 'success') {
                        //alert('Student added successfully! New SID: ' + response.sid);
                        // Clear form fields
                        document.getElementById('new_fname').value = '';
                        document.getElementById('new_lname').value = '';
                        document.getElementById('new_birthplace').value = '';
                        document.getElementById('new_birthDate').value = '';
                        // Refresh student list (go to last page to see new record if needed, or just refresh current page)
                        fetchAndDisplayStudents();
                    } else {
                        alert('Error adding student: ' + response.message);
                    }
                } else {
                    alert('Error adding student: Server error ' + xhr.statusText);
                }
            };
            xhr.send();
        }

        // Function to handle deleting a student
        function deleteStudent(sid) {
            if (!confirm('Are you sure you want to delete student with SID: ' + sid + '?')) {
                return;
            }
            const xhr = new XMLHttpRequest();
            // Construct URL as per spec: sil.php?no=33
            // Adapted to studentJS.php?op=delete&sid=...
            const url = `studentJS.php?op=delete&sid=${sid}`;
            xhr.open('GET', url, true);
            xhr.onload = function() {
                if (xhr.status === 200) {
                    const response = JSON.parse(xhr.responseText);
                    if (response.status === 'success') {
                        //alert('Student deleted successfully!');
                        // Remove the row from the table
                        const rowToRemove = document.getElementById(`student-${sid}`);
                        if (rowToRemove) {
                            rowToRemove.remove();
                        }
                        fetchAndDisplayStudents(); // Re-fetch to handle pagination changes
                    } else {
                        alert('Error deleting student: ' + response.message);
                    }
                } else {
                    alert('Error deleting student: Server error ' + xhr.statusText);
                }
            };
            xhr.send();
        }

        // Function to toggle update form/display
        function toggleUpdateForm(sid, buttonElement) {
            const row = document.getElementById(`student-${sid}`);
            const cells = row.querySelectorAll('td');

            if (buttonElement.innerText === 'GÜNCELLE') {
                // Switch to input fields
                // Skip the first cell (SID) as it's not editable
                cells[1].innerHTML = `<input type="text" id="edit_fname_${sid}" value="${cells[1].innerText}">`;
                cells[2].innerHTML = `<input type="text" id="edit_lname_${sid}" value="${cells[2].innerText}">`;
                cells[3].innerHTML = `<input type="text" id="edit_birthplace_${sid}" value="${cells[3].innerText}">`;
                cells[4].innerHTML = `<input type="date" id="edit_birthDate_${sid}" value="${cells[4].innerText}">`;
                buttonElement.innerText = 'SAKLA';
                buttonElement.classList.remove('update-btn');
                buttonElement.classList.add('save-btn');
                buttonElement.onclick = function() { saveUpdatedStudent(sid, this); };
            } else {
                // This case should be handled by saveUpdatedStudent, but as a fallback
                // You might want to revert if save fails or is cancelled
                fetchAndDisplayStudents(); // Just refresh if somehow toggled back
            }
        }

        // Function to save updated student
        function saveUpdatedStudent(sid, buttonElement) {
            const fname = document.getElementById(`edit_fname_${sid}`).value;
            const lname = document.getElementById(`edit_lname_${sid}`).value;
            const birthplace = document.getElementById(`edit_birthplace_${sid}`).value;
            const birthDate = document.getElementById(`edit_birthDate_${sid}`).value;

            const xhr = new XMLHttpRequest();
            // Construct URL as per spec: guncelle.php?sid=xxx&ad=ttt&soyad=eee,dtarih=rrr&dyer=qqq
            // Adapted to studentJS.php?op=update&sid=...
            const url = `studentJS.php?op=update&sid=${sid}&fname=${encodeURIComponent(fname)}&lname=${encodeURIComponent(lname)}&birthplace=${encodeURIComponent(birthplace)}&birthDate=${encodeURIComponent(birthDate)}`;
            xhr.open('GET', url, true); // Using GET as per spec
            xhr.onload = function() {
                if (xhr.status === 200) {
                    const response = JSON.parse(xhr.responseText);
                    if (response.status === 'success') {
                        //alert('Student updated successfully!');
                        // Refresh the specific row or the whole table
                        fetchAndDisplayStudents();
                    } else {
                        alert('Error updating student: ' + response.message);
                    }
                } else {
                    alert('Error updating student: Server error ' + xhr.statusText);
                }
            };
            xhr.send();
        }

        // Function to update pagination links
        function updatePagination(totalPages) {
            const paginationDiv = document.getElementById('pagination');
            paginationDiv.innerHTML = ''; // Clear previous links

            // First page
            if (currentPage > 1) {
                paginationDiv.innerHTML += `<a href="#" onclick="changePage(1)"><<</a> `;
                paginationDiv.innerHTML += `<a href="#" onclick="changePage(${currentPage - 1})"><</a> `; // Previous page
            }

            // Previous 3 pages, current, next 3 pages
            for (let i = Math.max(1, currentPage - 3); i <= Math.min(totalPages, currentPage + 3); i++) {
                if (i === currentPage) {
                    paginationDiv.innerHTML += `<span>${i}</span> `; // Current page
                } else {
                    paginationDiv.innerHTML += `<a href="#" onclick="changePage(${i})">${i}</a> `;
                }
            }

            // Next page
            if (currentPage < totalPages) {
                paginationDiv.innerHTML += `<a href="#" onclick="changePage(${currentPage + 1})">></a> `;
                paginationDiv.innerHTML += `<a href="#" onclick="changePage(${totalPages})">>></a> `; // Last page
            }
        }

        // Function to change page
        function changePage(page) {
            currentPage = page;
            fetchAndDisplayStudents();
            return false; // Prevent default link behavior
        }

        // Event listeners for sorting (on table headers)
        document.querySelectorAll('#studentTable th[data-column]').forEach(header => {
            header.addEventListener('click', function() {
                const column = this.getAttribute('data-column');
                if (column === currentColumn) {
                    currentAscending = !currentAscending; // Toggle sort direction
                } else {
                    currentColumn = column;
                    currentAscending = true; // Default to ascending for new column
                }
                currentPage = 1; // Reset to first page on new sort
                fetchAndDisplayStudents();
            });
        });

        // Initial load of students when the page loads
        document.addEventListener('DOMContentLoaded', fetchAndDisplayStudents);
    </script>
</body>
</html>