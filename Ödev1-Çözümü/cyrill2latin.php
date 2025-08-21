<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cyrillic to Latin Converter</title>
        <style>
        body {
            font-family: Arial, sans-serif; 
            background-color: #f4f4f4; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            min-height: 100vh; 
            margin: 0;
        }

        .container {
            background-color: #ffffff; 
            padding: 40px; 
            border-radius: 8px; 
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); 
            text-align: center; 
            width: 90%; 
            max-width: 500px; 
        }

        h1 {
            color: #333; 
            margin-bottom: 30px; 
            font-size: 2em; 
        }

        label {
            display: block; 
            margin-bottom: 10px; 
            color: #555;
            font-size: 1.1em;
        }

        input[type="file"] {
            display: block;
            width: 100%;
            margin: 0 auto 20px auto; 
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        input[type="submit"] {
            background-color: #007bff; 
            color: white; 
            padding: 12px 25px; 
            border: none; 
            border-radius: 5px; 
            cursor: pointer; 
            font-size: 1.1em; 
            transition: background-color 0.3s ease; 
        }

        input[type="submit"]:hover {
            background-color: #0056b3; 
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Upload MS Word Document for Conversion</h1>
        <form action="cyrill2latin.php" method="POST" enctype="multipart/form-data">
            <label for="documentFile">Select a MS Word Document:</label>
            <input type="file" name="documentFile" id="documentFile" accept=".doc,.docx">
            <input type="submit" value="Convert and Download">
        </form>
    </div>

    <?php
        // This part of the code will be placed inside cyrill2latin.php
        // It should be executed after a file has been successfully uploaded via the HTML form.

        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["documentFile"])) {
            $uploadedFile = $_FILES["documentFile"];

            // Check for upload errors
            if ($uploadedFile["error"] !== UPLOAD_ERR_OK) {
                echo "File upload failed with error code: " . $uploadedFile["error"];
            } else {
                // Define a temporary path to save the uploaded file on the server
                $tempDir = 'C:\\xampp\\tmp\\'; // Or any other suitable temporary directory
                if (!file_exists($tempDir)) {
                    mkdir($tempDir, 0777, true);
                }
                $destinationPath = $tempDir . basename($uploadedFile["name"]);

                // Move the uploaded file to the temporary directory
                if (move_uploaded_file($uploadedFile["tmp_name"], $destinationPath)) {
                    echo "File uploaded successfully. Processing...<br>";

                    // --- Command to run MS Word macro ---
                    // Define the path to MS Word executable
                    // You might need to adjust this path based on your Office installation (e.g., Office16, Office15, etc.)
                    $msWordPath = "C:\\Program Files\\Microsoft Office\\root\\Office16\\WINWORD.EXE";

                    // Define the name of your VBA macro
                    // This should be the full path to your macro, e.g., "Normal.NewMacros.Convert"
                    // assuming your macro is named "Convert" and is in a module called "NewMacros" within Normal.dotm
                    $macroName = "Normal.Module1.Convert"; // [cite: 4, 22]

                    // Construct the command to execute
                    // The /m switch tells Word to run a macro upon startup
                    // The file path should be enclosed in double quotes in case it contains spaces
                    $command = "\"$msWordPath\" /m\"$macroName\" \"$destinationPath\""; // 

                    // Execute the command
                    // exec() returns the last line of the command's output, and populates $output array with all lines.
                    // $return_var holds the return status of the command.
                    echo "Attempting to process file: " . $destinationPath . "<br>";
                    echo "Command to be executed: " . $command . "<br>";
                    exec($command, $output, $return_var); // 
                    sleep(5); // Optional: Sleep for a short time to ensure Word has time to process the command

                    // Check the return status to see if the command was successful
                    if ($return_var === 0) {
                        echo "Macro executed successfully. Preparing file for download.<br>";
                        // --- File download part --- 
                        if (file_exists($destinationPath)) {
                            header('Content-Description: File Transfer');
                            header('Content-Type: application/octet-stream');
                            header('Content-Disposition: attachment; filename="' . basename($destinationPath) . '"');
                            header('Expires: 0');
                            header('Cache-Control: must-revalidate');
                            header('Pragma: public');
                            header('Content-Length: ' . filesize($destinationPath));
                            readfile($destinationPath);

                            // Optional: Delete the temporary file after download
                            unlink($destinationPath);
                            exit;
                        } else {
                            echo "Error: Processed file not found.<br>";
                        }
                    } else {
                        echo "Error executing Word macro. Return code: $return_var<br>";
                        echo "Output: <pre>" . implode("\n", $output) . "</pre><br>";
                    }

                    // Optional: Delete the temporary uploaded file if it wasn't processed or downloaded
                    // if (file_exists($destinationPath)) {
                    //     unlink($destinationPath);
                    // }

                } else {
                    echo "Error moving uploaded file.<br>";
                }
            }
        }
    ?>
</body>
</html>