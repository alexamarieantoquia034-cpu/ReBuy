<?php
session_start();
include 'db.php';

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = $_POST['first_name'] ?? '';
    $middle_name = $_POST['middle_name'] ?? '';
    $last_name = $_POST['last_name'] ?? '';
    $name_extension = $_POST['name_extension'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $birthdate = $_POST['birthdate'] ?? '';
    $age = $_POST['age'] ?? '';
    $purok_street = $_POST['purok_street'] ?? '';
    $barangay = $_POST['barangay'] ?? '';
    $municipality_city = $_POST['municipality_city'] ?? '';
    $province = $_POST['province'] ?? '';
    $country = $_POST['country'] ?? '';
    $zip_code = $_POST['zip_code'] ?? '';
    $username = $_POST['username'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (empty($first_name) || empty($last_name) || empty($username) || empty($email) || empty($password)) {
        $error = "All required fields must be filled!";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match!";
    } elseif (strlen($password) < 8) {
        $error = "Password must be at least 8 characters!";
    } else {
        // Check if username exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        if ($stmt === false) {
            $error = "Database error: " . $conn->error;
        } else {
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $error = "Username already exists!";
            } else {
                // Check if email exists
                $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
                if ($stmt === false) {
                    $error = "Database error: " . $conn->error;
                } else {
                    $stmt->bind_param("s", $email);
                    $stmt->execute();
                    $result = $stmt->get_result();

                    if ($result->num_rows > 0) {
                        $error = "Email already exists!";
                    } else {
                        // Insert new user
                        $hashed_password = password_hash($password, PASSWORD_BCRYPT);
                        $stmt = $conn->prepare("INSERT INTO users (first_name, middle_name, last_name, name_extension, gender, birthdate, age, purok_street, barangay, municipality_city, province, country, zip_code, username, email, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                        
                        if ($stmt === false) {
                            $error = "Database error: " . $conn->error;
                        } else {
                            $stmt->bind_param("ssssssssssssssss", $first_name, $middle_name, $last_name, $name_extension, $gender, $birthdate, $age, $purok_street, $barangay, $municipality_city, $province, $country, $zip_code, $username, $email, $hashed_password);
                            
                            if ($stmt->execute()) {
                                $success = "Account created successfully!";
                                header("refresh:2;url=index.php");
                            } else {
                                $error = "Error creating account: " . $stmt->error;
                            }
                            $stmt->close();
                        }
                    }
                    $stmt->close();
                }
            }
            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/register.css">
</head>
<body>
    <div class="register-container">
        <form method="POST" action="" class="register-form" id="registerForm">
            <?php if (!empty($error)) echo "<div class='alert alert-error'>$error</div>"; ?>
            <?php if (!empty($success)) echo "<div class='alert alert-success'>$success</div>"; ?>

            <!-- Step 1: Personal Information -->
            <div class="form-step active" id="step1">
                <h2><span class="step-number">①</span> Personal Information</h2>
                <p class="step-desc">Please fill out your basic details accurately.</p>

                <div class="form-row">
                    <div class="form-group">
                        <label>First Name <span class="req">*</span></label>
                        <input type="text" name="first_name" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label>Middle Name</label>
                        <input type="text" name="middle_name" class="form-input">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Last Name <span class="req">*</span></label>
                        <input type="text" name="last_name" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label>Name Extension</label>
                        <select name="name_extension" class="form-input">
                            <option value="">Select Extension</option>
                            <option value="I">I</option>
                            <option value="II">II</option>
                            <option value="III">III</option>
                            <option value="Jr.">Jr.</option>
                            <option value="Sr.">Sr.</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Gender <span class="req">*</span></label>
                        <select name="gender" class="form-input" required>
                            <option value="">Select Gender</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">I Prefer not to say</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Birthdate <span class="req">*</span></label>
                        <input type="date" id="birthdate" name="birthdate" class="form-input" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Age <span class="req">*</span></label>
                        <input type="number" id="age" name="age" class="form-input" readonly required>
                    </div>
                </div>

                <h3 style="margin-top: 30px;"><span class="step-number">②</span> Address Information</h3>
                <p class="step-desc">Provide your current residential address.</p>

                <div class="form-row">
                    <div class="form-group">
                        <label>Street <span class="req">*</span></label>
                        <input type="text" name="purok_street" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label>Barangay <span class="req">*</span></label>
                        <input type="text" name="barangay" class="form-input" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Municipality/City <span class="req">*</span></label>
                        <input type="text" name="municipality_city" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label>Province <span class="req">*</span></label>
                        <input type="text" name="province" class="form-input" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Country <span class="req">*</span></label>
                        <input type="text" name="country" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label>Zip Code <span class="req">*</span></label>
                        <input type="text" name="zip_code" class="form-input" pattern="[0-9]{4,5}" required>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="button" class="btn btn-next" id="nextBtn">Next</button>
                </div>
            </div>

            <!-- Step 2: Security Information -->
            <div class="form-step" id="step2">
                <h2><span class="step-number">③</span> Security Information</h2>
                <p class="step-desc">Create a unique username and strong password.</p>

                <div class="form-row">
                    <div class="form-group">
                        <label>Username <span class="req">*</span></label>
                        <input type="text" name="username" class="form-input" minlength="3" maxlength="20" required>
                    </div>
                    <div class="form-group">
                        <label>Email <span class="req">*</span></label>
                        <input type="email" name="email" class="form-input" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Password <span class="req">*</span></label>
                        <div class="password-input">
                            <input type="password" id="password" name="password" class="form-input" minlength="8" required>
                            <button type="button" class="toggle-password" data-target="password"><i class="fa-regular fa-eye"></i></button>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Confirm Password <span class="req">*</span></label>
                        <div class="password-input">
                            <input type="password" id="confirm_password" name="confirm_password" class="form-input" minlength="8" required>
                            <button type="button" class="toggle-password" data-target="confirm_password"><i class="fa-regular fa-eye"></i></button>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="button" class="btn btn-back" id="backBtn">Back</button>
                    <button type="submit" class="btn btn-submit">Register</button>
                </div>
            </div>
        </form>
    </div>

    <script src="../js/register.js"></script>
</body>
</html>