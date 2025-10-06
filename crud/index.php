<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" rel="stylesheet">
</head>
<body>
    
    

    <!-- fetch data -->
     <div class="container ">
     <b>ADD ITEMS <a href="upload.php" style="color:inherit ; text-decoration : none" ><i class="fa-solid fa-circle-plus"></i></a> </b>
     <table class="table">
        <thead>
            <tr>
            <th scope="col">Id</th>
            <th scope="col">Name</th>
            <th scope="col">Price</th>
            <th scope="col">Image</th>
            <th scope="col">Delete</th>
            <th scope="col">Update</th>
            </tr>
        </thead>
        <tbody>
            <?php
                include 'config.php';
                $pic = mysqli_query($con , "SELECT * FROM `tblcard`");
                //using loop to show data from database for each row
                while($row = mysqli_fetch_array($pic)){
                    echo"
                    <tr>
                        <td text-align='center'>$row[Id]</td>
                        <td text-align='center'>$row[Name]</td>
                        <td>$row[Price]</td>
                        <td ><img src='$row[Image]' width='150' height='90px'></td>
                        <td><a href='delete.php?Id=$row[Id]' class='btn btn-danger' onclick=\"return confirm('Are you sure you want to delete this record?');\" >Delete</a></td>
                        <td><a href='update.php?Id=$row[Id]' class='btn btn-danger'>Update</a></td>
                    </tr>
                    ";
                }
            ?>
        </tbody>
     </table>
     </div>


</body>
</html>