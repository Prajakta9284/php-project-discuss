<div class="container">
<h1 class="heading">Signup </h1>

<form method="post" action="./server/requests.php">
  <div class="col-6 offset-sm-3 margin-bottom-15">
    <label for="username" class="form-label"> User Name</label>
    <input type="text" name="username" class="form-control" id="username" placeholder="Enter user name">
  </div>
  
  <div class="col-6 offset-sm-3 margin-bottom-15">
    <label for="email" class="form-label"> User Email</label>
    <input type="text" name="email" class="form-control" id="email" placeholder="Enter user email ">
  </div>

  <div class="col-6 offset-sm-3 margin-bottom-15">
    <label for="pass" class="form-label"> User Password</label>
    <input type="password" name="password" class="form-control" id="pass" placeholder="Enter user password ">
  </div>

  <div class="col-6 offset-sm-3 margin-bottom-15">
    <label for="address" class="form-label"> User Address</label>
    <input type="text" name="address" class="form-control" id="address" placeholder="Enter user address ">
  </div>

<?php
echo '
<form method="post">
    <div class="col-6 offset-sm-3 margin-bottom-15">
    <input type="submit" name="signup" value="Signup"
    style="background-color: blueviolet; color: white; padding: 10px 20px; border: white;">
    </div>
</form>
';
?>

</form>
</div>
