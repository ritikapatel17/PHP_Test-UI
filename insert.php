<?php 
include 'db.php';

if($_SERVER['REQUEST_METHOD']==='POST'){
    $dname=$_POST['dname'];
    $category=$_POST['category'];
    $foodt=$_POST['foodt'];
    $price=$_POST['price'];
    $adob=$_POST['adob'];
    $des=$_POST['des'];

     $sql=$conn->prepare('insert into menu(dish_name,category,food_type,price, available_date,description) values(?,?,?,?,?,?)');

      $sql->bind_param('sssdss',$dname,$category,$foodt,$price,$adob,$des);

      if($sql->execute()){
        header('Location:dashboard.php');
      }

}
?>

<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Title</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />

        <!-- Bootstrap CSS v5.3.8 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
            crossorigin="anonymous"
        />
    </head>

    <body>
        <header>
            <!-- place navbar here -->
        </header>
        <main>
            <h3 class="text-center m-4">Insert Menu</h3>
            <div
                class="container col-4 p-4 border rounded shadow"
            >
    
            <form action="" method="post">

            <div class="mb-3">
                <label for="" class="form-label">Dish Name</label>
                <input
                    type="text"
                    class="form-control"
                    name="dname"
                    id=""
                    aria-describedby="helpId"
                    placeholder=""
                />
            </div>
            <div class="mb-3">
                <label for="" class="form-label">Category</label>
                <input
                    type="text"
                    class="form-control"
                    name="category"
                    id=""
                    aria-describedby="helpId"
                    placeholder=""
                />
            </div>
            <div class="mb-3">
                <label for="" class="form-label">Food Type</label>
                <input
                    type="text"
                    class="form-control"
                    name="foodt"
                    id=""
                    aria-describedby="helpId"
                    placeholder=""
                />
            </div>
            <div class="mb-3">
                <label for="" class="form-label">Price</label>
                <input
                    type="text"
                    class="form-control"
                    name="price"
                    id=""
                    aria-describedby="helpId"
                    placeholder=""
                />
            </div>
            <div class="mb-3">
                <label for="" class="form-label">Available Date</label>
                <input
                    type="date"
                    class="form-control"
                    name="adob"
                    id=""
                    aria-describedby="helpId"
                    placeholder=""
                />
            </div>
            <div class="mb-3">
                <label for="" class="form-label">Description</label>
                <input
                    type="text-area"
                    class="form-control"
                    name="des"
                    id=""
                    aria-describedby="helpId"
                    placeholder=""
                />
            </div>
            <button
                type="submit"
                class="btn btn-primary"
            >
                Submit
            </button>
            
            
            
            
            
            
            




            </form>
            </div>
            
        </main>
        <footer>
            <!-- place footer here -->
        </footer>
        <!-- Bootstrap JavaScript Bundle (includes Popper) -->
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
