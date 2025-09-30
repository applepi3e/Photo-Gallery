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
    <h3>Something you would also like</h3>
</div>

<div class="row">
    <div class="col-md-4">
        <a href="images/jeep.jpg" data-lightbox="gallery" data-title="Jeepney" class="thumbnail">
            <img src="images/jeep.jpg" width="100%" height="auto">
        </a>
    </div>

    <div class="col-md-4">
        <a href="images/kubo.jpg" data-lightbox="gallery" data-title="Kubo" class="thumbnail">
            <img src="images/kubo.jpg" width="100%" height="auto">
        </a>
    </div>

    <div class="col-md-4">
        <a href="images/halohalo.jpg" data-lightbox="gallery" data-title="Halo-Halo" class="thumbnail">
            <img src="images/halohalo.jpg" width="100%" height="auto">
        </a>
    </div>

    <div class="col-md-4">
        <a href="images/taho.jpg" data-lightbox="gallery" data-title="Taho" class="thumbnail">
            <img src="images/taho.jpg" width="100%" height="auto">
        </a>
    </div>

    <div class="col-md-4">
        <a href="images/yoyo.jpg" data-lightbox="gallery" data-title="Yoyo" class="thumbnail">
            <img src="images/yoyo.jpg" width="100%" height="auto">
        </a>
    </div>

    <div class="col-md-4">
        <a href="images/sundang.jpg" data-lightbox="gallery" data-title="Itak/Bolo" class="thumbnail">
            <img src="images/sundang.jpg" width="100%" height="auto">
        </a>
    </div>

    <div class="col-md-4">
        <a href="images/baro.jpg" data-lightbox="gallery" data-title="Barong at Saya" class="thumbnail">
            <img src="images/baro.jpg" width="100%" height="auto">
        </a>
    </div>

    <div class="col-md-4">
        <a href="images/sungka.jpg" data-lightbox="gallery" data-title="Sungka" class="thumbnail">
            <img src="images/sungka.jpg" width="100%" height="auto">
        </a>
    </div>

    <div class="col-md-4">
        <a href="images/palayok.jpg" data-lightbox="gallery" data-title="Palayok" class="thumbnail">
            <img src="images/palayok.jpg" width="100%" height="auto">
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