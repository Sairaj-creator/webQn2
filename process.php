<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Successful</title>
    <style>
        /* Reusing the same CSS for consistency */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
        }
        .container {
            background: white;
            padding: 2.5rem;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 500px;
        }
        h2 { text-align: center; color: #28a745; margin-bottom: 20px; }
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #eee;
        }
        .detail-label { font-weight: 600; color: #666; }
        .detail-value { color: #333; text-align: right; font-weight: 500; }
        .btn {
            display: block;
            width: 100%;
            text-align: center;
            padding: 15px;
            background: #764ba2;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>✔ Application Received</h2>
        
        <?php
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                // collect value of input field
                $fullname = htmlspecialchars($_POST['firstname']) . " " . htmlspecialchars($_POST['lastname']);
                $email = htmlspecialchars($_POST['email']);
                $phone = htmlspecialchars($_POST['phone']);
                $dob = htmlspecialchars($_POST['dob']);
                $gender = htmlspecialchars($_POST['gender']);
                $course = htmlspecialchars($_POST['course']);
                $address = htmlspecialchars($_POST['address']);

                // Helper function to create rows
                function displayRow($label, $value) {
                    echo "<div class='detail-row'>
                            <span class='detail-label'>$label</span>
                            <span class='detail-value'>$value</span>
                          </div>";
                }

                displayRow("Full Name", $fullname);
                displayRow("Email", $email);
                displayRow("Phone Number", $phone);
                displayRow("Date of Birth", $dob);
                displayRow("Gender", $gender);
                displayRow("Selected Course", $course);
                displayRow("Address", $address);
            } else {
                echo "<p style='text-align:center; color:red;'>No data submitted.</p>";
            }
        ?>

        <a href="index.html" class="btn">Go Back</a>
    </div>
</body>
</html>