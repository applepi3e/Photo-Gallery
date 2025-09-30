<!DOCTYPE html>
<html>
<head>
<title>Photo Gallery</title>
<link rel="stylesheet" href="css/bootstrap.min.css">
<script src="js/jquery.js"></script>
<script src="js/bootstrap.min.js"></script>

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
    margin-top: 70px;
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
        <div class="row">
        <div class="col-md-10 col-md-offset-1">
            <div class="carousel slide" data-ride="carousel" id="slider">
                <ol class="carousel-indicators">
                    <li data-target="#slider" data-slide-to="0" class="active"></li>
                    <li data-target="#slider" data-slide-to="1"></li>
                    <li data-target="#slider" data-slide-to="2"></li>
                    <li data-target="#slider" data-slide-to="3"></li>
                </ol>

                <div class="carousel-inner">
                    <div class="item active">
                        <img src="images/palawan.jpg" width="100%" height="100%">
                    </div>
                    <div class="item">
                        <img src="images/bicol.jpg" width="100%" height="auto">
                    </div>
                    <div class="item">
                        <img src="images/bohol.jpg" width="100%" height="auto">
                    </div>
                    <div class="item">
                        <img src="images/boracay.jpg" width="100%" height="auto">
                    </div>
                    <div class="item">
                        <img src="images/batanes.jpg" width="100%" height="auto">
                    </div>
                    <div class="item">
                        <img src="images/vigan.jpg" width="100%" height="auto">
                    </div>
                    <div class="item">
                        <img src="images/manila.jpg" width="100%" height="auto">
                    </div>
                    <div class="item">
                        <img src="images/siargao.jpg" width="100%" height="auto">
                    </div>
                    <div class="item">
                        <img src="images/baguio.jpg" width="100%" height="auto">
                    </div>
                </div>
                

                <a href="#slider" data-slide="prev" class="left carousel-control">
                    <span class="glyphicon glyphicon-chevron-left"></span>
                </a>
                <a href="#slider" data-slide="next" class="right carousel-control">
                    <span class="glyphicon glyphicon-chevron-right"></span>
                </a>
            </div>
        </div>
        </div>

        <div class="page-header">
    <h3>Places to visit in the Philippines</h3>
</div>

<div class="row">
    <div class="col-md-4">
        <a href="#m1" data-toggle="modal" class="thumbnail">
            <img src="images/palawan.jpg" width="100%" height="auto">
        </a>
    </div>

    <div class="modal fade" id="m1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">Palawan</div>
                <div class="modal-body">
                    <img src="images/palawan.jpg" width="100%" height="auto" class="img-thumbnail">
                </div>
                <div class="modal-footer">Kayangan Lake</div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <a href="#m2" data-toggle="modal" class="thumbnail">
            <img src="images/bicol.jpg" width="100%" height="auto">
        </a>
    </div>
    <div class="modal fade" id="m2">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">Bicol</div>
                <div class="modal-body">
                    <img src="images/bicol.jpg" width="100%" height="auto" class="img-thumbnail">
                </div>
                <div class="modal-footer">Mayon Volcano</div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <a href="#m3" data-toggle="modal" class="thumbnail">
            <img src="images/bohol.jpg" width="100%" height="auto">
        </a>
    </div>

    <div class="modal fade" id="m3">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">Bohol</div>
                <div class="modal-body">
                    <img src="images/bohol.jpg" width="100%" height="auto" class="img-thumbnail">
                </div>
                <div class="modal-footer">Chocolate Hills</div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <a href="#m4" data-toggle="modal" class="thumbnail">
            <img src="images/boracay.jpg" width="100%" height="auto">
        </a>
    </div>

    <div class="modal fade" id="m4">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">Boracay</div>
                <div class="modal-body">
                    <img src="images/boracay.jpg" width="100%" height="auto" class="img-thumbnail">
                </div>
                <div class="modal-footer">Bulabog Beach</div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <a href="#m5" data-toggle="modal" class="thumbnail">
            <img src="images/batanes.jpg" width="100%" height="auto">
        </a>
    </div>

    <div class="modal fade" id="m5">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">Batanes</div>
                <div class="modal-body">
                    <img src="images/batanes.jpg" width="100%" height="auto" class="img-thumbnail">
                </div>
                <div class="modal-footer">Basco Lighthouse</div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <a href="#m6" data-toggle="modal" class="thumbnail">
            <img src="images/vigan.jpg" width="100%" height="auto">
        </a>
    </div>

    <div class="modal fade" id="m6">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">Vigan</div>
                <div class="modal-body">
                    <img src="images/vigan.jpg" width="100%" height="auto" class="img-thumbnail">
                </div>
                <div class="modal-footer">Calle Crisologo</div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <a href="#m7" data-toggle="modal" class="thumbnail">
            <img src="images/manila.jpg" width="100%" height="auto">
        </a>
    </div>

    <div class="modal fade" id="m7">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">Manila</div>
                <div class="modal-body">
                    <img src="images/manila.jpg" width="100%" height="auto" class="img-thumbnail">
                </div>
                <div class="modal-footer">Intramuros</div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <a href="#m8" data-toggle="modal" class="thumbnail">
            <img src="images/siargao.jpg" width="100%" height="auto">
        </a>
    </div>

    <div class="modal fade" id="m8">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">Surigao del Norte</div>
                <div class="modal-body">
                    <img src="images/siargao.jpg" width="100%" height="auto" class="img-thumbnail">
                </div>
                <div class="modal-footer">Siargao Island</div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <a href="#m5" data-toggle="modal" class="thumbnail">
            <img src="images/baguio.jpg" width="100%" height="auto">
        </a>
    </div>

    <div class="modal fade" id="m5">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">Baguio</div>
                <div class="modal-body">
                    <img src="images/baguio.jpg" width="100%" height="auto" class="img-thumbnail">
                </div>
                <div class="modal-footer">StoBoSa Hillside Homes</div>
            </div>
        </div>
    </div>

</div>


        <footer class="navbar navbar-default navbar-fixed-bottom">
            <div class="container">
                <p class="text-center" style="paddinf:10px;">Created by Agustin, Princess Joy</p>
            </div>
        </footer>
    </div>

    
</body>

 

</html