<?php
session_start();
?>
<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">

    <title>Hello, world!</title>
  </head>
  <body>
    <div class="container mt-5" >
    <div class="alert alert-warning alert-dismissible fade show" role="alert">
<strong>Hello!</strong>
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
        <div class="row">
            <div class="colmd12">
                <div class="card">
                    <div class="cardheader">
                        <h4>INSERT DATA 
                            <a href="index.php" class="btn btn-danger float-end">back</a>
                        </h4>
                    </div>
                    <div class="card-boday">
                        <form action="code.php" method="POST">
                           
                        <div class="mb-3">
                             <label>Username</label>
                             <input type="text" name="username" class="form-control">
                        </div>
                        <div class="mb-3">
                             <label>Email</label>
                             <input type="email" name="email" class="form-control">
                        </div>
                        <div class="mb-3">
                             <label>Mobileno</label>
                             <input type="number" name="mobileno" class="form-control">
                        </div>
                        <div class="mb-3">
                             <label>Password</label>
                             <input type="password" name="password" class="form-control">
                        </div>
                        <div class="mb-3">
                             <label>Address</label>
                             <input type="text" name="address" class="form-control">
                        </div>
                        <div class="mb-3">
                             <label>Pincode</label>
                             <input type="text" name="pincode" class="form-control">
                        </div>
                        <div class="mb-3">
                            <button type="submit" name="SAVE_DATA" class="btn btn-primary">INSERT DATA</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>

    
  </body>
</html>