<!DOCTYPE html>
<html lang="en">

<head>
   <title>Discuss Project</title>
   <?php include('./client/commonFiles.php') ?>
</head>

<body>
   <?php
session_start();
include('./client/header.php');

$userLoggedIn = isset($_SESSION['user']['username']) && !empty($_SESSION['user']['username']);

if (isset($_GET['signup']) && !$userLoggedIn) {
    include('./client/signup.php');

} else if (isset($_GET['login']) && !$userLoggedIn) {
    include('./client/login.php');

} else if (isset($_GET['ask'])) {
    include('./client/ask.php');

} else if (isset($_GET['q-id'])) {
    $qid = htmlspecialchars($_GET['q-id']);
    include('./client/question-details.php');

} else if (isset($_GET['c-id'])) {
    $cid = htmlspecialchars($_GET['c-id']);
    include('./client/questions.php');

} else if (isset($_GET['u-id'])) {
    $uid = htmlspecialchars($_GET['u-id']);
    include('./client/questions.php');

} else if (isset($_GET['latest'])) {
    include('./client/questions.php');

} else if (isset($_GET['search'])) {
    $search = htmlspecialchars($_GET['search']);
    include('./client/questions.php');

} else {
    include('./client/questions.php');
}
?>

</body>

</html>