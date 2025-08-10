<div class="container col-3 mt-5 mensaje"></div>
<div class="container col-3 mt-5" id="padre">
        <div class="h1">Sesión de inicio</div>
        <form class="row mt-5 g-3" action="./php/logeo.php" method="post" id="formFetch">
            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Usuario</label>
                <input type="text" class="form-control" aria-describedby="emailHelp" required name="user" pattern="[a-zA-Z1-9]{3,12}">
            </div>
            <div class="mb-3">
                <label for="exampleInputPassword1" class="form-label">Contraseña</label>
                <input type="password" class="form-control" required name="pswd">
            </div>
            <button type="submit" class="btn btn-primary">Iniciar sesión</button>
        </form>

        <div class="container mx-auto my-5 fs-6">
            Si aun no estas registrado da click en el <a href="./index.php?vista=registro" class="link-danger">enlace.</a>
        </div> 
</div>

    