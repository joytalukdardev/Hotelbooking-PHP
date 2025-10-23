<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login Panel</title>
    <?php require("../admin/inc/link.php")?>
</head>
<body class="bg-light">
    <!-- Admin Login Page Area Start Here  -->
    <section class="admin-page-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12">
                   <div class="login-form text-center shadow overflow-hidden rounded bg-white">
                        <form>
                             <h4 class="text-uppercase pb-2 bg-dark text-white py-4">admin login panel</h4>
                            <div class="admin-form p-4">
                                <div class="mb-3">
                                    <input name="admin_name" type="text" class="form-control shadow-none text-center" placeholder="Admin Name">
                                </div>
                                <div class="mb-3">
                                    <input name="admin_pass" type="password" class="form-control shadow-none text-center" placeholder="Password">
                                </div>
                                <button name="login" type="submit" class="text-uppercase custom-bg btn text-white">login</button>
                            </div>
                        </form>
                   </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Admin Login Page Area Start Here  -->


    <?php require("../admin/inc/bootstrap.php")?>
</body>
</html>