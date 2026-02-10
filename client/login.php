
<div class="container">
<h1 class="heading">Login</h1>
<form action="./server/requests.php" method="post">
  
  
  <div class="col-6 offset-sm-3 margin-bottom-15">
    <label for="email" class="form-label"> User Email</label>
    <input type="text" name="email" class="form-control" id="email" placeholder="Enter user email ">
  </div>

  <div class="col-6 offset-sm-3 margin-bottom-15">
    <label for="pass" class="form-label"> User Password</label>
    <input type="password" name="password" class="form-control" id="pass" placeholder="Enter user password ">
  </div>

  
<?php
echo '
<form method="post">
    <div class="col-6 offset-sm-3 margin-bottom-15">
    <input type="submit" name="login" value="Login"
    style="background-color: blueviolet; color: white; padding: 10px 20px; border: white;">
    </div>
</form>
';
?>

</form>
</div>
