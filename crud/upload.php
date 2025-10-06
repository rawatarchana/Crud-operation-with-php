<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
     <link rel="stylesheet" , href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" rel="stylesheet">

</head>
<body>
     <center>
        
        
        <div class="main mt-5 bg-white border border-primary d-flex align-items-center justify-content-center rounded">
        
        <form action="insert.php" method="POST" enctype="multipart/form-data" >

             <div class="form-group row mt-5">
                <label for="" class="col-sm-2 col-form-label ">Name</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" name="name">
                </div>
            </div>
            <div class="form-group row mt-4">
                <label for="" class="col-sm-2 col-form-label ">Price</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" name="price">
                </div>
            </div>
            <div class="form-group row mt-4  ">
                <label for="" class="col-sm-2 col-form-label" >Image</label> 
                <input type="file" class="form-control-file" name="image" style="width:80%">
                
            </div>
            
           
            <button type="submit" name="upload"  class="m-5 btn btn-primary">Upload</button><br>
        </form>
        </div>
    </center>
</body>
</html>