<div class="container">
    <div class="row">
        <div class="col-8">
            <h1 class="heading">Questions</h1>
            <?php
            include("./common/db.php");
            if (session_status() === PHP_SESSION_NONE) {
            session_start();
            }
            
            // define variables safely
            $cid    = $_GET["c-id"] ?? null;
            $uid    = $_GET["u-id"] ?? ($_SESSION['user_id'] ?? null);
            $search = $_GET["search"] ?? null;

            if ($cid) {
                $query = "SELECT * FROM questions WHERE category_id = " . intval($cid);
            } else if ($uid && isset($_GET["u-id"])) {
                $query = "SELECT * FROM questions WHERE user_id = " . intval($uid);
            } else if (isset($_GET["latest"])) {
                $query = "SELECT * FROM questions ORDER BY id DESC";
            } else if ($search) {
                $query = "SELECT * FROM questions WHERE title LIKE '%" . $conn->real_escape_string($search) . "%'";
            } else {
                $query = "SELECT * FROM questions";
            }

            $result = $conn->query($query);

            foreach ($result as $row) {
                $title = htmlspecialchars($row['title']);
                $id    = $row['id'];
                echo "<div class='row question-list'>
                        <h4 class='my-question'>
                          <a href='?q-id=$id'>$title</a>";
                // show delete link only if user logged in
                if ($uid) {
                    echo " <a href='./server/requests.php?delete=$id'>Delete</a>";
                }
                echo "</h4></div>";
            }
            ?>
        </div>
        <div class="col-4">
            <?php include('categorylist.php'); ?>
        </div>
    </div>
</div>
