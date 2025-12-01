<?php include("inc_header.php") ?>
<?php
$title = "";  
$quote = "";
$content = "";
$error = "";
$success = "";

$id = isset($_GET['id']) ? mysqli_real_escape_string($connection, $_GET['id']) : "";  

if ($id != "") {
    $sql1 = "SELECT * FROM page WHERE id = '$id'";
    $q1 = mysqli_query($connection, $sql1);
    if ($q1 && $r1 = mysqli_fetch_array($q1)) {  
        $title = $r1['title'];
        $quote = $r1['quote'];
        $content = $r1['content'];
    } else {
        $error = "Data not found or query failed";
    }
}

if (isset($_POST['save'])) {
    $title = mysqli_real_escape_string($connection, $_POST['title']);
    $quote = mysqli_real_escape_string($connection, $_POST['quote']);
    $content = mysqli_real_escape_string($connection, $_POST['content']);

    if ($title == "" || $content == "") { 
        $error = "Please enter all data, including title and content";
    }

    if (empty($error)) {
        if ($id != "") {
            $sql1 = "UPDATE page SET title = '$title', quote = '$quote', content = '$content' WHERE id = '$id'";
        } else {
            $sql1 = "INSERT INTO page (title, quote, content) VALUES ('$title', '$quote', '$content')";
        }

        $q1 = mysqli_query($connection, $sql1);
        if ($q1) {
            $success = "Data saved successfully";
        } else {
            $error = "Failed to save data: " . mysqli_error($connection);
        }
    }
}
?>

<h1>Admin Page Input Data</h1>
<div class="mb-3 row">
    <a href="page.php">&lt;&lt; Back to Admin Page</a>
</div>

<?php if ($error) { ?>
    <div class="alert alert-danger" role="alert">
        <?php echo htmlspecialchars($error); ?> 
    </div>
<?php } ?>

<?php if ($success) { ?>
    <div class="alert alert-success" role="alert">
        <?php echo htmlspecialchars($success); ?>
    </div>
<?php } ?>

<form action="" method="post">
    <div class="mb-3 row">
        <label for="title" class="col-sm-2 col-form-label">Title</label>
        <div class="col-sm-10">
            <input type="text" class="form-control" id="title" value="<?php echo htmlspecialchars($title); ?>" name="title">
        </div>
    </div>

    <div class="mb-3 row">
        <label for="quote" class="col-sm-2 col-form-label">Quote</label>
        <div class="col-sm-10">
            <input type="text" class="form-control" id="quote" value="<?php echo htmlspecialchars($quote); ?>" name="quote">
        </div>
    </div>

    <div class="mb-3 row">
        <label for="content" class="col-sm-2 col-form-label">Content</label>
        <div class="col-sm-10">
            <textarea name="content" class="form-control" id="summernote"><?php echo htmlspecialchars($content); ?></textarea>
        </div>
    </div>

    <div class="mb-3 row">
        <div class="col-sm-2"></div>
        <div class="col-sm-10">
            <input type="submit" name="save" value="Save Data" class="btn btn-primary" />
        </div>
    </div>
</form>

<?php include("inc_footer.php") ?>