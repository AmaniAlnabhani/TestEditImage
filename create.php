<?php 

session_start();
include"./config/connection.php";


$query = " SELECT * FROM books";
$result = mysqli_query($connection , $query);


if($_SERVER['REQUEST_METHOD'] == 'POST')
    {
        $bookName = $_POST['book_name'];
        $authorName = $_POST['author_name'];
        $description = $_POST['description'];
       
       

        // get image 

        $image_name = $_FILES['image']['name'];
        $tmp_name = $_FILES['image']['tmp_name'];
        $size = $_FILES['image']['size'];

        
        $exploded_string = explode(".", $image_name);
        $extension = end($exploded_string);
        $extension2 = strtolower($extension);
    
        $path = 'uploads/';
        $full_path = $path . time() . '.'. $extension2;
      
       if(file_exists($path))
        {
            move_uploaded_file($tmp_name , $full_path);

        }

        // INSERT TO DATABASE 

        $insert = mysqli_query($connection , 
             " INSERT INTO books VALUES(NOT NULL ,'$bookName','$authorName','$description','$full_path');"
        );

        if($insert)
            {
                $_SESSION['success'] = 'The book is add Successfully!';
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
                <input type="text" id="bookName" name="book_name" required>
            </div>
            
            <div class="form-group">
                <label for="authorName">Author Name:</label>
                <input type="text" id="authorName" name="author_name" required>
            </div>
            
            <div class="form-group">
                <label for="description">Description:</label>
                <textarea id="description" name="description" required></textarea>
            </div>
            
            <div class="form-group">
                <label for="bookImage">Upload Image:</label>
                <input type="file" id="bookImage" name="image"  required>
            </div>
            
            <div class="button-group">
                <button type="submit" class="btn-submit">Add Book</button>
                <button type="reset" class="btn-reset">Clear</button>
            </div>
        </form>
    </div>
</body>
</html>
