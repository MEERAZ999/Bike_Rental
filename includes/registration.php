<?php
// Uncomment this during development
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (isset($_POST['signup'])) {
    $fname = htmlspecialchars($_POST['fullname']);
    $email = htmlspecialchars($_POST['emailid']);
    $mobile = htmlspecialchars($_POST['mobileno']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $status = 0;
    $code = rand(100000, 999999);

    // Insert the user data
    $sql = "INSERT INTO tblusers (FullName, EmailId, ContactNo, Password, code, status) VALUES (:fname, :email, :mobile, :password, :code, :status)";
    $query = $dbh->prepare($sql);
    $query->bindParam(':fname', $fname, PDO::PARAM_STR);
    $query->bindParam(':email', $email, PDO::PARAM_STR);
    $query->bindParam(':mobile', $mobile, PDO::PARAM_STR);
    $query->bindParam(':password', $password, PDO::PARAM_STR);
    $query->bindParam(':code', $code, PDO::PARAM_STR);
    $query->bindParam(':status', $status, PDO::PARAM_STR);

    if ($query->execute()) {
        $lastInsertId = $dbh->lastInsertId();
        if ($lastInsertId) {
            echo "<script>alert('Registration successful. Now you can login');</script>";

            // Check if sendemail.php exists
            if (file_exists('includes/abcd.php')) {
                echo "<script>console.log('sendemail.php found and included');</script>";
                include_once('includes/abcd.php');
            } else {
                echo "<script>console.log('sendemail.php not found');</script>";
            }
        } else {
            echo "<script>alert('Something went wrong. Please try again');</script>";
        }
    } else {
        $errorInfo = $query->errorInfo();
        echo "<script>alert('Query error: " . $errorInfo[2] . "');</script>";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script>
    function checkAvailability() {
        $("#loaderIcon").show();
        jQuery.ajax({
            url: "check_availability.php",
            data: 'emailid=' + $("#emailid").val(),
            type: "POST",
            success: function(data) {
                $("#user-availability-status").html(data);
                $("#loaderIcon").hide();
            },
            error: function() {}
        });
    }

    function valid() {
        if (document.signup.password.value != document.signup.confirmpassword.value) {
            alert("Password and Confirm Password Field do not match!!");
            document.signup.confirmpassword.focus();
            return false;
        }
        return true;
    }
    </script>
</head>
<body>
    <div class="modal fade" id="signupform">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
            <h3 class="modal-title">Sign Up</h3>
          </div>
          <div class="modal-body">
            <div class="row">
              <div class="signup_wrap">
                <div class="col-md-12 col-sm-6">
                  <form method="post" name="signup" onSubmit="return valid();">
                    <div class="form-group">
                      <input type="text" class="form-control" name="fullname" placeholder="Full Name" required>
                    </div>
                    <div class="form-group">
                      <input type="text" class="form-control" name="mobileno" placeholder="Mobile Number" maxlength="10" required>
                    </div>
                    <div class="form-group">
                      <input type="email" class="form-control" name="emailid" id="emailid" onBlur="checkAvailability()" placeholder="Email Address" required>
                      <span id="user-availability-status" style="font-size:12px;"></span> 
                    </div>
                    <div class="form-group">
                      <input type="password" class="form-control" name="password" placeholder="Password" required>
                    </div>
                    <div class="form-group">
                      <input type="password" class="form-control" name="confirmpassword" placeholder="Confirm Password" required>
                    </div>
                    <div class="form-group checkbox">
                      <input type="checkbox" id="terms_agree" required checked>
                      <label for="terms_agree">I Agree with <a href="#">Terms and Conditions</a></label>
                    </div>
                    <div class="form-group">
                      <input type="submit" value="Sign Up" name="signup" id="submit" class="btn btn-block">
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer text-center">
            <p>Already got an account? <a href="#loginform" data-toggle="modal" data-dismiss="modal">Login Here</a></p>
          </div>
        </div>
      </div>
    </div>
</body>
</html>
