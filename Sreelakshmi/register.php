
<?php
$name = $email = $pwd = $mobile = $gender = $course = "";
$errors = array();
$success = "";

function clean($d) {
    return htmlspecialchars(stripslashes(trim($d)));
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = clean($_POST["name"] ?? "");
    $email = clean($_POST["email"] ?? "");
    $pwd = $_POST["pwd"] ?? "";
    $mobile = clean($_POST["mobile"] ?? "");
    $gender = clean($_POST["gender"] ?? "");
    $course = clean($_POST["course"] ?? "");

    if ($name == "")
        $errors[] = "Name is required.";
    elseif (!preg_match("/^[A-Za-z ]{3,}$/", $name))
        $errors[] = "Name must contain only letters and spaces (min 3).";

    if ($email == "")
        $errors[] = "Email is required.";
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL))
        $errors[] = "Invalid email format.";

    if (strlen($pwd) < 6)
        $errors[] = "Password must be at least 6 characters.";
    elseif (!preg_match("/[0-9]/", $pwd))
        $errors[] = "Password must contain at least one digit.";

    if (!preg_match("/^[6-9][0-9]{9}$/", $mobile))
        $errors[] = "Mobile number must be 10 digits.";

    if ($gender == "")
        $errors[] = "Select a gender.";

    if ($course == "")
        $errors[] = "Select a course.";

    if (count($errors) == 0) {
        $success = "Registration successful for $name ($email).";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>EduPortal | Student Registration</title>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Arial, sans-serif;
    background: #f1f4f9;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 30px 15px;
}

/* Main Container */

.container {
    width: 100%;
    max-width: 480px;
    background: white;
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 12px 40px rgba(20,40,80,0.12);
}

/* Header */

.header {
    background: #142744;
    color: white;
    padding: 25px 30px;
}

.brand {
    font-size: 21px;
    font-weight: 700;
    letter-spacing: 1px;
}

.brand span {
    color: #5d91ff;
}

.tagline {
    color: #b6c4d9;
    font-size: 11px;
    margin-top: 5px;
    letter-spacing: 1px;
}

.content {
    padding: 30px;
}

h2 {
    color: #172b4d;
    font-size: 25px;
    margin-bottom: 7px;
}

.subtitle {
    color: #7b8798;
    font-size: 14px;
    margin-bottom: 25px;
}

/* Input Fields */

.form-group {
    margin-bottom: 19px;
}

label {
    display: block;
    color: #26364d;
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 8px;
}

input[type="text"],
input[type="password"],
select {
    width: 100%;
    height: 45px;
    padding: 0 13px;
    border: 1px solid #dce2eb;
    border-radius: 7px;
    font-size: 14px;
    color: #27364b;
    background: #fff;
    transition: 0.3s;
}

input:focus, select:focus {
    outline: none;
    border-color: #3269df;
    box-shadow: 0 0 0 3px rgba(50,105,223,0.1);
}

/* Gender */

.radio-group {
    display: flex;
    gap: 25px;
    align-items: center;
    padding: 8px 0;
}

.radio-group label {
    font-weight: 400;
    margin: 0;
    cursor: pointer;
}

.radio-group input {
    accent-color: #3269df;
    margin-right: 5px;
}

/* Button */

button {
    width: 100%;
    height: 48px;
    background: #285fd3;
    color: white;
    border: none;
    border-radius: 7px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    margin-top: 5px;
    transition: 0.3s;
}

button:hover {
    background: #1949ae;
    box-shadow: 0 5px 15px rgba(40,95,211,0.2);
}

/* Messages */

.error {
    background: #fff0f0;
    border-left: 4px solid #dc3545;
    color: #c62828;
    padding: 13px 18px;
    border-radius: 5px;
    margin-bottom: 20px;
    font-size: 13px;
}

.error ul {
    padding-left: 18px;
}

.success {
    background: #e8f7ee;
    border-left: 4px solid #198754;
    color: #167344;
    padding: 13px;
    margin-bottom: 20px;
    border-radius: 5px;
    font-size: 14px;
}

/* Footer */

.footer {
    text-align: center;
    color: #7b8798;
    font-size: 13px;
    margin-top: 22px;
}

.footer span {
    color: #285fd3;
    font-weight: 600;
    cursor: pointer;
}

.bottom {
    background: #f8f9fc;
    text-align: center;
    color: #929dad;
    padding: 15px;
    font-size: 11px;
    border-top: 1px solid #edf0f5;
}

@media(max-width: 500px) {
    .content {
        padding: 22px;
    }

    .header {
        padding: 22px;
    }
}
</style>
</head>

<body>

<div class="container">

    <div class="header">
        <div class="brand">EDU<span>PORTAL</span></div>
        <div class="tagline">STUDENT MANAGEMENT SYSTEM</div>
    </div>

    <div class="content">

        <h2>Create Account</h2>
        <p class="subtitle">
            Join our student community today.
        </p>

        <?php if (count($errors) > 0) { ?>
            <div class="error">
                <ul>
                <?php
                foreach ($errors as $e) {
                    echo "<li>$e</li>";
                }
                ?>
                </ul>
            </div>
        <?php } ?>

        <?php if ($success != "") { ?>
            <div class="success">
                <b><?php echo $success; ?></b>
            </div>
        <?php } ?>

        <form method="post"
        action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">

            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name"
                placeholder="Enter your full name"
                value="<?php echo $name; ?>">
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <input type="text" name="email"
                placeholder="Enter your email"
                value="<?php echo $email; ?>">
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="pwd"
                placeholder="Enter your password">
            </div>

            <div class="form-group">
                <label>Mobile Number</label>
                <input type="text" name="mobile"
                placeholder="Enter mobile number"
                value="<?php echo $mobile; ?>">
            </div>

            <div class="form-group">
                <label>Gender</label>

                <div class="radio-group">
                    <label>
                        <input type="radio" name="gender"
                        value="Male"
                        <?php if ($gender=="Male") echo "checked"; ?>>
                        Male
                    </label>

                    <label>
                        <input type="radio" name="gender"
                        value="Female"
                        <?php if ($gender=="Female") echo "checked"; ?>>
                        Female
                    </label>
                </div>
            </div>

            <div class="form-group">
                <label>Course</label>

                <select name="course">
                    <option value="">Select your course</option>

                    <option value="MCA"
                    <?php if ($course=="MCA") echo "selected"; ?>>
                        MCA
                    </option>

                    <option value="MBA"
                    <?php if ($course=="MBA") echo "selected"; ?>>
                        MBA
                    </option>
                </select>
            </div>

            <button type="submit">CREATE ACCOUNT →</button>

        </form>

        <div class="footer">
            Already have an account? <span>Sign In</span>
        </div>

    </div>

    <div class="bottom">
        © 2026 EduPortal. All rights reserved.
    </div>

</div>

</body>
</html>
