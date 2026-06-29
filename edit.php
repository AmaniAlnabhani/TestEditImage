<?php

    session_start();
    include "./config/connection.php";

    $id = $_GET['id'];

    $query  = " SELECT * FROM books WHERE id = $id ";
    $result = mysqli_query($connection, $query);
    $books  = mysqli_fetch_assoc($result);

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $bookName    = $_POST['book_name'];
    $authorName  = $_POST['author_name'];
    $description = $_POST['description'];

    // get image

    $image_name = $_FILES['image']['name'];
    $tmp_name   = $_FILES['image']['tmp_name'];
    $size       = $_FILES['image']['size'];

    $exploded_string = explode(".", $image_name);
    $extension       = end($exploded_string);
    $extension2      = strtolower($extension);

    $path      = 'uploads/';
    $full_path = $path . time() . '.' . $extension2;

    if (file_exists($path)) {
        move_uploaded_file($tmp_name, $full_path);

    }
    

    // حذف الصورة القديمة
    if (file_exists($books['image'])) {
        unlink($books['image']);
    }

    // رفع الصورة الجديدة
    if (move_uploaded_file($tmp_name, $full_path)) {
        // تحديث قاعدة البيانات - فقط الصورة
        $update = mysqli_query($connection, "UPDATE books SET image = '$full_path' WHERE id = $id");
    }
    // INSERT TO DATABASE
    
    $update_query = "UPDATE books SET
                     book_name = '$bookName',
                     author = '$authorName',
                     description = '$description',
                     image = '$full_path'
                     WHERE id = $id";

    $update = mysqli_query($connection, $update_query);

    if ($update) {
        $_SESSION['success'] = 'Book updated successfully!';
        header("location: index.php");
        exit;
    }

    }

?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Book</title>
   <link rel="stylesheet" href="./includes/style.css">

</head>
<body>
    <div class="container">
        <h1>Add New Book</h1>

        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="bookName">Book Name:</label>
                <input type="text" id="bookName" name="book_name" value="<?php echo $books['id'] ?>" required>
            </div>

            <div class="form-group">
                <label for="authorName">Author Name:</label>
                <input type="text" id="authorName" name="author_name"  value="<?php echo $books['book_name'] ?>" required>
            </div>

            <div class="form-group">
                <label for="description">Description:</label>
                <textarea id="description" name="description" value="<?php echo $books['description'] ?>"  required></textarea>
            </div>

            <div class="form-group">

                        <?php

                            if (file_exists($books['image'])):

                                echo "<img src='$books[image]' width=90px;/>";

                            endif;

                        ?>
            </div>
            <div class="form-group">
                <label for="image">Upload New Image (Optional):</label>
                <input type="file" id="image" name="image" accept="image/*">
                <small>Leave empty to keep current image. Max size: 5MB</small>
            </div>

            <div class="button-group">
                <button type="submit" class="btn-submit">Add Book</button>
                <button type="reset" class="btn-reset">Clear</button>
            </div>
        </form>
    </div>
</body>
</html>
