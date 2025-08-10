<div class="container col-6 mt-4 mensaje"></div>
<div class="container mt-4 col-6" id="padre">
        <div class="h1">Registro de usuario</div>
        <form class="row g-3 mt-3" action="./php/new_user.php" method="post" id="formFetch">
            <div class="col-md-6">
                <label for="inputEmail4" class="form-label">Nombres</label>
                <input type="text" class="form-control" required pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ]{3,12}" name="nombre">
            </div>
            <div class="col-md-6">
                <label for="inputEmail4" class="form-label">Apellidos</label>
                <input type="text" class="form-control" required pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ]{3,12}" name="apellido">
            </div>
            <div class="col-md-6">
                <label for="inputState" class="form-label">Documento</label>
                <select id="inputState" class="form-select" name="documento" required>
                    <option selected value="dni">DNI</option>
                    <option value="passport">Pasaporte</option>
                    <option value="carnet">Carne de extranjeria</option>
                </select>
            </div>
            <div class="col-md-6">
                <label for="inputCity" class="form-label">Codigo</label>
                <input type="text" class="form-control" required name="cod" pattern="[a-zA-Z1-9]{5,10}">
            </div>
            <div class="col-md-6">
                <label for="inputEmail4" class="form-label">Correo</label>
                <input type="email" class="form-control" required name="email">
            </div>
            <div class="col-md-6">
                <label for="inputEmail4" class="form-label">Usuario</label>
                <input type="text" class="form-control" required name="user" pattern="[a-zA-Z1-9]{3,12}">
            </div>
            <div class="col-md-6">
                <label for="inputPassword4" class="form-label">Introduce una contraseña</label>
                <input type="password" class="form-control" required name="pswd1">
            </div>
            <div class="col-md-6">
                <label for="inputPassword4" class="form-label">Verifica la contraseña</label>
                <input type="password" class="form-control" required name="pswd2">
            </div>
            <div class="col-12">
                <label for="inputAddress" class="form-label">Dirección</label>
                <input type="text" class="form-control" placeholder="1234 Main St" required name="dir">
            </div>
            <div class="col-md-6">
                <label for="inputCity" class="form-label">Ciudad</label>
                <input type="text" class="form-control" required pattern="[a-zA-ZáéíóúÁÉÍÓÚ ]{3,12}" name="city">
            </div>
            <div class="col-md-6">
                <label for="inputState" class="form-label">Pais</label>
                <select id="inputState" class="form-select" name="country" required>
                    <option value="pe" selected>Perú</option>
                    <option value="ar">Argentina</option>
                    <option value="ur">Uruguay</option>
                    <option value="ch">Chile</option>
                    <option value="br">Brazil</option>
                    <option value="co">Colombia</option>
                    <option value="bo">Bolivia</option>
                    <option value="ve">Venezuela</option>
                    <option value="ec">Ecuador</option>
                    <option value="pa">Paraguay</option>
                </select>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary">Registrarse</button>
            </div>
        </form>
</div>

