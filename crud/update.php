<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <style>
        input{
            margin :10px;
        }
    </style>
</head>
<body>
    <?php
    include 'config.php';
    $ID = $_GET['Id'];

    $Record = mysqli_query($con ,"SELECT * FROM `tblcard` WHERE Id = $ID ");
    $data = mysqli_fetch_array($Record);


    ?>
    <center>
        <div class="main mt-5">
        <form action="update1.php" method="POST" enctype="multipart/form-data" >
            <label for="">Name :</label>
            <input type="text" value="<?php echo $data['Name'] ?>" name="name"><br>
            <label for="">Price :</label>
            <input type="text" value="<?php echo $data['Price'] ?>" name="price"><br>
            <label for="">Image</label>
            <input type="file" value="<?php echo $data['Image'] ?>" name="image"><img src="<?php echo $data['Image'] ?>" width="150px" height="70px"><br>
            <input type="hidden" name="Id" value="<?php echo $data['Id'] ?>">
            <button type="submit" name="update" class = "btn btn-danger m-2">Update</button><br>
        </form>
        </div>
    </center>


</body>
</html>


