<?php 

try{
    
$connection = mysqli_connect("localhost","root","","books");
// echo"connect done";

}catch(Exception $e)
{
    echo $e->getMessage();
}
