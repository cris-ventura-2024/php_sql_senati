<div class="card m-5 mx-auto" style="width: 25rem;">
  <img src="./img/goku.jpg" class="card-img-top" alt="...">
  <div class="card-body">
    <h5 class="card-title">Usuario <?php echo $_SESSION["usuario"];?></h5>
    <p class="card-text">
        Nombres: <?php echo $_SESSION["nombre"];?>
        <br>
        Apellidos: <?php echo $_SESSION["apellido"];?>
        <br>
        Correo: <?php echo $_SESSION["correo"];?>
    </p>
    <a href="./index.php?vista=cerrar" class="btn btn-primary">Salir de sesión</a>
  </div>
</div>
