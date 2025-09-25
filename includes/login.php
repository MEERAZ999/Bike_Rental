<?php
session_start(); // Ensure session is started

if (isset($_POST['login'])) {
    // Fetch POST data
    $email = $_POST['email'];
    $password = $_POST['password']; // Do not hash the password here

    // Prepare SQL query
    $sql = "SELECT EmailId, Password, FullName FROM tblusers WHERE EmailId = :email AND status = 1";
    $query = $dbh->prepare($sql);
    $query->bindParam(':email', $email, PDO::PARAM_STR);
    $query->execute();
    
    // Fetch the result
    $result = $query->fetch(PDO::FETCH_OBJ);

    if ($result && password_verify($password, $result->Password)) {
        // If user exists and password is correct, set session variables
        $_SESSION['login'] = $email;
        $_SESSION['fname'] = $result->FullName;

        // Redirect to the desired page
        header('Location: index.php'); // Change this to the page you want to redirect to
        exit(); // Ensure no further code is executed
    } else {
        // Invalid login details or email not verified
        echo "<script>alert('Invalid Details or Email not verified.');</script>";
    }
}
?>
 

<div class="modal fade" id="loginform">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h3 class="modal-title">Login</h3>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="login_wrap">
            <div class="col-md-12 col-sm-6">
              <form method="post">
                <div class="form-group">
                  <input type="email" class="form-control" name="email" placeholder="Email address*">
                </div>
                <div class="form-group">
                  <input type="password" class="form-control" name="password" placeholder="Password*">
                </div>
                <div class="form-group checkbox">
                  <input type="checkbox" id="remember">
               
                </div>
                <div class="form-group">
                  <input type="submit" name="login" value="Login" class="btn btn-block">
                </div>
              </form>
            </div>
           
          </div>
        </div>
      </div>
      <div class="modal-footer text-center">
        <p>Don't have an account? <a href="#signupform" data-toggle="modal" data-dismiss="modal">Signup Here</a></p>
        <p><a href="#forgotpassword" data-toggle="modal" data-dismiss="modal">Forgot Password ?</a></p>
      </div>
    </div>
  </div>
</div>