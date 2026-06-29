
<?php 
session_start();
$title = 'books';

include "./config/connection.php";


$query = " SELECT * FROM books ";
$result = mysqli_query($connection , $query);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="./includes/style.css">
</head>
<body>
    <div class="container">


<h2 class="text-center mt-3">Books</h2>

<a href="create.php" class="btn btn-info btn-sm">Add New</a>

 <table class="table table-bordered mt-3 text-center">
    <thead>
        <tr>
            <th>ID</th>
            <th>book Name</th>
            <th>Author Name</th>
            <th>Description</th>
             <th>Image</th>
                <th>Action</th>
            
        </tr>
    </thead>

    <tbody>
        <?php 

while($books = mysqli_fetch_assoc($result)):
?>

<tr>
    <td><?= $books['id'] ?></td>
    <td><?= $books['book_name'] ?></td>
        <td><?= $books['author'] ?></td>
    <td><?= $books['description'] ?></td>
    
    <td><img src="<?=$books['image']?>" width='90px'></td>


    <td>
        <a href="edit.php?id=<?=  $books['id']?> " class="btn btn-primary btn-sm">Edit</a>

        <form action="" method="post" class="d-inline-block">
            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
        </form>
    </td>

</tr>


<?php
endwhile;



       ?>
    </tbody>
 </table>




</div>



</body>
</html>

