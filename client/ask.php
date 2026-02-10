<div class="container">
<h1 class="heading">Ask A Question </h1>

<form action="./server/requests.php" method="post">

  <div class="col-6 offset-sm-3 margin-bottom-15">
    <label for="title" class="form-label">Title</label>
    <input type="text" name="title" class="form-control" id="title" placeholder="Enter question">
  </div>

  <div class="col-6 offset-sm-3 margin-bottom-15">
    <label for="description" class="form-label">Description</label>
    <textarea name="description" class="form-control" id="description" placeholder="Enter question"></textarea>
  </div>

  <div class="col-6 offset-sm-3 margin-bottom-15">
    <label for="category" class="form-label">Category</label>
    <?php
    include("category.php");
    ?>
  </div>
  
  <?php
echo '
<form method="post action="post_question.php">
    <div class="col-6 offset-sm-3 margin-bottom-15">
    <input type="submit" name="ask" value="Post Question"
    style="background-color: blueviolet; color: white; padding: 10px 20px; border: white;">
    </div>
</form>
';
?>
</form>

</div>