<!DOCTYPE html>
<html>
<head>
<title>Photo Gallery</title>
<link rel="stylesheet" href="css/bootstrap.min.css">
<link rel="stylesheet" href="css/lightbox.css">
<script src="js/jquery.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/lightbox.js"></script>

<style>
    .thumbnail img{
        width: 350px;
        height: 200px;
    }

    
body {
    background-image: url('images/bg-blue.jpg');
    background-size: cover;
    background-repeat: no-repeat;   
}

h3{
     color: black;
    font-size: 35px;
    font-weight: 500;
}

.navbar.navbar-default {
    background-color: #122536ff;   
    font-weight: 500;
    color: white;

}

.navbar.navbar-default .navbar-brand,
.navbar.navbar-default .nav > li > a {
    color: white ;
    font-size: 20px;
}

.navbar.navbar-fixed-bottom {
  background-color:  #122536ff; 
  color: white;
  font-size: 18px;
}

</style>

</head>

<body>
    <nav class="navbar navbar-default">
        <div class="container">
            <div class="navbar-header">
                <div class="navbar-brand">Photo Gallery</div>
            </div>

            <ul class="nav navbar-nav navbar-right">
                <li><a href="index.php">Home</a></li>
                <li><a href="food.php">Food</a></li>
                <li><a href="others.php">Others</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        

        <div class="page-header">
    <h3>Food</h3>
</div>

<div class="row">
    <div class="col-md-4">
        <a href="images/bicolexpress.jpg" data-lightbox="gallery" data-title="Bicol Express" class="thumbnail">
            <img src="images/bicolexpress.jpg" width="100%" height="auto">
        </a>
    </div>

    <div class="col-md-4">
        <a href="images/sinigang.jpg" data-lightbox="gallery" data-title="Sinigang" class="thumbnail">
            <img src="images/sinigang.jpg" width="100%" height="auto">
        </a>
    </div>

    <div class="col-md-4">
        <a href="images/kinilaw.jpg" data-lightbox="gallery" data-title="Kinilaw" class="thumbnail">
            <img src="images/kinilaw.jpg" width="100%" height="auto">
        </a>
    </div>

    <div class="col-md-4">
        <a href="images/adobo.jpg" data-lightbox="gallery" data-title="Adobo" class="thumbnail">
            <img src="images/adobo.jpg" width="100%" height="auto">
        </a>
    </div>

    <div class="col-md-4">
        <a href="images/sisig.jpg" data-lightbox="gallery" data-title="Sisig" class="thumbnail">
            <img src="images/sisig.jpg" width="100%" height="auto">
        </a>
    </div>

    <div class="col-md-4">
        <a href="images/balut.jpg" data-lightbox="gallery" data-title="Balut" class="thumbnail">
            <img src="images/balut.jpg" width="100%" height="auto">
        </a>
    </div>
</div>



        <footer class="navbar navbar-default navbar-fixed-bottom">
            <div class="container">
                <p class="text-center" style="padding:10px;">Created by Agustin, Princess Joy</p>
            </div>
        </footer>
    </div>

    
</body>

 

</html>