<?php 
include 'db.php';

$result=$conn->query('select * from menu');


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
             <nav
                class="navbar navbar-expand-sm navbar-light bg-light"
             >
                <div class="container">
                    <h5>Restaurant Menu Management</h5>
                    <h3><?= $_SESSION['name']?></h3>
                    <button
                        class="navbar-toggler d-lg-none"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#collapsibleNavId"
                        aria-controls="collapsibleNavId"
                        aria-expanded="false"
                        aria-label="Toggle navigation"
                    >
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="collapsibleNavId">
                        <ul class="navbar-nav me-auto mt-2 mt-lg-0">
                            <li class="nav-item">
                                <a class="nav-link active" href="#" aria-current="page"
                                    >Add Menu
                                    <span class="visually-hidden">(current)</span></a
                                >
                            </li>
                            
                            
                        </ul>

                        <form class="d-flex my-2 my-lg-0" action="csv.php">
                            
                            <button
                                class="btn btn-outline-success my-2 my-sm-0"
                                type="submit"
                            >
                                Excel
                            </button>
                        </form>
                        <form class="d-flex my-2 my-lg-0" action="logout.php">
                            
                            <button
                                class="btn btn-outline-success my-2 my-sm-0"
                                type="submit"
                            >
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
             </nav>
             
        </header>
        <main>
            <h3 class="text-center">WOW Restaurant</h3>
            <div
                class="container m-6"
            >
                <div id="carouselId" class="carousel slide" data-bs-ride="carousel">
                    <ol class="carousel-indicators">
                        <li
                            data-bs-target="#carouselId"
                            data-bs-slide-to="0"
                            class="active"
                            aria-current="true"
                            aria-label="First slide"
                        ></li>
                        <li
                            data-bs-target="#carouselId"
                            data-bs-slide-to="1"
                            aria-label="Second slide"
                        ></li>
                        <li
                            data-bs-target="#carouselId"
                            data-bs-slide-to="2"
                            aria-label="Third slide"
                        ></li>
                    </ol>
                    <div class="carousel-inner" role="listbox">
                        <div class="carousel-item active">
                            <img
                                src="https://blog.bigbasket.com/wp-content/uploads/2023/04/South-Indian-main_584509564.jpeg"
                                class="w-100 d-block"
                                alt="First slide"
                                
                                
                            />
                        </div>
                        <div class="carousel-item">
                            <img
                                src="https://wallpapers.com/images/featured/1pf6px6ryqfjtnyr.jpg"
                                class="w-100 d-block"
                                alt="Second slide"
                            />
                        </div>
                        <div class="carousel-item">
                            <img
                                src="https://amazingfoodanddrink.com/wp-content/uploads/2024/05/Festive-Foods-of-the-Caribbean_-258472542.jpg"
                                class="w-100 d-block"
                                alt="Third slide"
                            />
                        </div>
                    </div>
                    <button
                        class="carousel-control-prev"
                        type="button"
                        data-bs-target="#carouselId"
                        data-bs-slide="prev"
                    >
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button
                        class="carousel-control-next"
                        type="button"
                        data-bs-target="#carouselId"
                        data-bs-slide="next"
                    >
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
                
            </div>




            <h3 class="text-center m-4">Menu Dashboard</h3>
            <div
                class="container"
            >
                <div
                    class="table-responsive"
                >
                    <table
                        class="table table-primary"
                    >
                        <thead>
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Dish Name</th>
                                <th scope="col">Category</th>
                                <th scope="col">Food Type</th>
                                <th scope="col">Price</th>
                                <th scope="col">Available Date</th>
                                <th scope="col">Description</th>
                                <th scope="col">Action</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                           <?php while($row=$result->fetch_assoc()){ ?>
                           <tr>
                            <th value="row"><?=$row['id'] ?></th>
                            <th value="row"><?=$row['dish_name'] ?></th>
                            <th value="row"><?=$row['category'] ?></th>
                            <th value="row"><?=$row['food_type'] ?></th>
                            <th value="row"><?=$row['price'] ?></th>
                            <th value="row"><?=$row['available_date'] ?></th>
                            <th value="row"><?=$row['description'] ?></th>
                            <th><a
                                name=""
                                id=""
                                class="btn btn-primary"
                                href="update.php?id=<?=$row['id']?>"
                                role="button"
                                >Update</a
                            >
                            </th>
                            <th><a
                                name=""
                                id=""
                                class="btn btn-primary"
                                href="delete.php?id=<?=$row['id']?>"
                                role="button"

                                >Delete</a
                            >
                            </th>
                            
                           </tr>
                           <?php } ?>
                        </tbody>
                    </table>
                </div>
                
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
