<?php include("includes/header.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? ''); 
    $password = $_POST['password'] ?? '';
    $chk = mysqli_query($con, "SELECT id FROM users WHERE username = '$username'");


    if (empty($username) || empty($password)) {
        $error = "Please fill everything!";
    } else {

        if (mysqli_num_rows($chk) > 0) {
            $error = "Username already exists!";
        } else {
            $sql = "INSERT INTO users (username, password) VALUES ('$username', '$password')";
            if (mysqli_query($con, $sql)) {
                header("Location: login.php");
                exit();
            } else {
                $error = "Something went wrong. Try again.";
            }
        }
    }
}

?>



<div class="container">

    <div class="row justify-content-center mt-5">

        <div class="col-md-4">
            <div class="card rounded-4 shadow-sm  overflow-hidden">
                <div class="card-body" style="background-color: #1e1e1e; color: #f0f0f0;">
                    <h4 class="card-title text-center mb-4">Register</h4>
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                    <?php endif; ?>
                    <form action="register.php" method="post">
                        <div class="mb-3">
                            <label for="username" class="form-label">USERNAME</label>
                            <input type="text" name="username" id="username" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">PASSWORD</label>
                            <input type="password" name="password" class="form-control" id="password">
                        </div>
                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-primary btn-lg fw-bold">
                                <i class="fa fa-user-plus me-2"></i> Register
                            </button>
                        </div>
                    </form>
                    <p class="text-center mt-3 text-secondary">
                        Already have an account? <a href="login.php" class="text-light fw-bold">Login</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

</body>

</html>