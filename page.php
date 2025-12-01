<?php include("inc_header.php") ?>
<?php
$success = "";
$error = "";
$keyword = isset($_GET['keyword']) ? mysqli_real_escape_string($connection, $_GET['keyword']) : "";
if (isset($_GET['op'])) {
    $op = $_GET['op'];
} else {
    $op = "";
}
if ($op == "delete") {
    $id = isset($_GET['id']) ? mysqli_real_escape_string($connection, $_GET['id']) : "";
    if ($id != "") {
        $sql = "DELETE FROM page WHERE id = '$id'";
        $result = mysqli_query($connection, $sql);
        if ($result && mysqli_affected_rows($connection) > 0) {
            $success = "Data Deleted Successfully";
        } else {
            $error = "Delete failed. The page may not exist or an error occurred.";
        }
    } else {
        $error = "Invalid ID for delete.";
    }
}
?>
<h1>Admin Page</h1>
<p>
    <a href="page_input.php">
        <input type="button" class="btn btn-primary" value="New Page">
    </a>
</p>
<?php
if ($success) {
    ?>
    <div class="alert alert-success" role="alert">
        <?php echo htmlspecialchars($success); ?>
    </div>
    <?php
}
if ($error) {
    ?>
    <div class="alert alert-danger" role="alert">
        <?php echo htmlspecialchars($error); ?>
    </div>
    <?php
}
?>
<form class="row g-3" method="get">
    <div class="col-auto">
        <input type="text" class="form-control" placeholder="Type A Keyword" name="keyword"
            value="<?php echo htmlspecialchars($keyword); ?>">
    </div>
    <div class="col-auto">
        <input type="submit" name="search" value="Find A Text" class="btn btn-secondary">
    </div>
</form>
<table class="table table-striped">
    <thead>
        <tr>
            <th class="col-1">#</th>
            <th>Title</th>
            <th>Quote</th>
            <th class="col-2">Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $sqltambahan = "";
        $per_page = "2";
        if ($keyword != "") {
            $array_keyword = explode(" ", $keyword);
            $sqlsearch = [];
            for ($x = 0; $x < count($array_keyword); $x++) {
                $escaped_keyword = mysqli_real_escape_string($connection, $array_keyword[$x]);
                $sqlsearch[] = "(title LIKE '%$escaped_keyword%' OR quote LIKE '%$escaped_keyword%' OR content LIKE '%$escaped_keyword%')";
            }
            $sqltambahan = " WHERE " . implode(" OR ", $sqlsearch);
        }

        $sql1 = "SELECT * FROM page $sqltambahan";
        $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
        $start = ($page > 1) ? ($page * $per_page) - $per_page : 0;
        $result = mysqli_query($connection, $sql1);
        $total = mysqli_num_rows($result);
        $pages = ceil($total / $per_page);
        $number = $start + 1;
        $sql1 = $sql1 . " ORDER BY id DESC LIMIT $start, $per_page ";

        if (!$result) {
            echo "<tr><td colspan='4'>Error: " . htmlspecialchars(mysqli_error($connection)) . "</td></tr>";
        } else {
            $hasRows = false;
            while ($row = mysqli_fetch_array($result)) {
                $hasRows = true;
                ?>
                <tr>
                    <td><?php echo $number++; ?></td>
                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                    <td><?php echo htmlspecialchars($row['quote']); ?></td>
                    <td>
                        <a href="page.php?op=delete&id=<?php echo $row['id']; ?>"
                            onclick="return confirm('Are you sure you want to delete this page?')"
                            class="badge bg-danger text-decoration-none">Delete</a>
                        <a href="page_input.php?id=<?php echo $row['id']; ?>"
                            class="badge bg-warning text-dark text-decoration-none">Edit</a>
                    </td>
                </tr>
                <?php
            }
            if (!$hasRows) {
                echo "<tr><td colspan='4'>No pages found matching your search.</td></tr>";
            }
        }
        ?>
    </tbody>
</table>
<nav aria-label="Page navigation">
    <ul class="pagination">
        <?php
        $search = (isset($_GET['search'])) ? $_GET['search'] : "";
        for ($i = 1; $i <= $pages; $i++) {
            ?>
            <li class="page-item">
                <a class="page-link"
                    href="page.php?keyword=<?php echo $keyword ?>&search=<?php echo $search ?>&page=<?php echo $i ?>"><?php echo $i ?></a>
            </li>
            <?php
        }
        ?>
    </ul>

</nav>
<?php include("inc_footer.php") ?>