<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="./estilo.css" rel="stylesheet"></link>
    <title>Ingrese a su cuenta</title>
</head>
<body>

<div class="container">


<!-- <form action="">


    
<div class="d-flex justify-content-center">
<div class="form-floating mb-3 d-flex flex-row col-6">
  <input type="email" class="form-control" id="floatingInput" placeholder="name@example.com">
  <label for="floatingInput">Email address</label>
</div>




</div>
<div class="d-flex justify-content-center">
    
<div class="form-floating mb-3 d-flex flex-row col-6">
  <input type="password" class="form-control" id="floatingPassword" placeholder="Password">
  <label for="floatingPassword">Password</label>
</div>

</div>

</form> -->


  <div id="contenedorColumnas" class="row d-flex justify-content-center align-items-center ">
  
    <!-- <div name="columna" class="col-sm-3">
   
    </div>
   -->
    <!-- <div class="col-sm-4">
        <div class="row">
            <div class="col-8 col-sm-6">
            Level 2: .col-8 .col-sm-6
            </div>
            <div class="col-4 col-sm-6">
            Level 2: .col-4 .col-sm-6
            </div>
        </div>
    </div> -->

 <div name="columna" class="col-12">
  


    <form id="form1"action="" class="col-12 gap-3">

            <!-- <label for=""> Bienvenido...Ingrese sus credenciales o cree una cuenta</label> -->
            <span> Bienvenido.</span>
            <span> Ingrese sus credenciales o cree una cuenta.</span>
         
           
            <div class="form-floating mb-3 d-flex flex-row col-8">
            <input type="email" class="form-control" id="floatingInput" placeholder="name@example.com">
            <label for="floatingInput">Correo electronico</label>

            </div>

                
            <div class="form-floating mb-3 d-flex flex-row col-8">
            <input type="password" class="form-control" id="floatingPassword" placeholder="Password">
            <label for="floatingPassword">Contraseña</label>
            </div>


            <div  id="btnsFormLogin" class="d-flex flex-row col-12 justify-content-center gap-3">
              
            <button  name="btnForm" type="submit" class="btn btn-primary col-4" > <a href="./Perfil1/perfil1.php">
              
            Entrar</a></button>
                <br>
                  <button name="btnFormCerrar" class="btn btn-secondary col-4" >Cerrar</button>
            </div>

            <div id="mensajeRegistrate" class="d-flex flex-row  justify-content-start">
                <a href="">
                    <label for="">¿No tienes cuenta? Registrate.</label>
                </a>
            </div>

    </form> 

</div>

<!-- 
    <div name="columna" class="col-sm-3">
      
    </div>

  </div>
 -->

</div>

</body>
</html>