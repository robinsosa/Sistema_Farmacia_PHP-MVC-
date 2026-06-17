<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Registro - Farmacia Carita Feliz</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background:#f3f3f3;
            height:100vh;
        }

        .contenedor-registro{
            min-height:100vh;
        }

        .lado-izquierdo{
            background:white;
            display:flex;
            flex-direction:column;
            justify-content:center;
            align-items:center;
            padding:50px;
        }

        .lado-izquierdo h1{
            font-size:50px;
            font-weight:bold;
            color:#333;
            margin-bottom:40px;
            text-align:center;
        }

        .lado-izquierdo img{
            width:450px;
            max-width:100%;
        }

        .lado-derecho{
            background:#f7f7f7;
            display:flex;
            justify-content:center;
            align-items:center;
        }

        .registro-box{
            width:420px;
        }

        .registro-box h2{
            font-size:42px;
            font-weight:700;
            margin-bottom:10px;
        }

        .registro-box p{
            color:#777;
            margin-bottom:30px;
        }

        .form-label{
            font-weight:600;
            letter-spacing:1px;
        }

        .form-control{
            height:55px;
            border-radius:0;
        }

        .btn-registro{
            background:#16a34a;
            border:none;
            padding:12px 35px;
            color:white;
            font-weight:bold;
            letter-spacing:2px;
        }

        .btn-registro:hover{
            background:#15803d;
        }

        .login-link{
            margin-top:25px;
        }

        .login-link a{
            text-decoration:none;
            font-weight:bold;
        }

    </style>

</head>

<body>

<div class="container-fluid">

    <div class="row contenedor-registro">

        <!-- IZQUIERDA -->

        <div class="col-md-7 lado-izquierdo">

            <h1>
                Cree una cuenta <br>
                para su farmacia
            </h1>

            <img src="assets/img/registro.jpg" alt="Registro">

        </div>

        <!-- DERECHA -->

        <div class="col-md-5 lado-derecho">

            <div class="registro-box">

                <h2>Crear Cuenta</h2>

                <p>
                    Complete los datos para registrarse.
                </p>

                <?php if(isset($_GET['error']) && $_GET['error'] == 'correo'): ?>
                    <div class="alert alert-danger">
                        Lo siento, este correo ya está registrado. Ahora puedes iniciar sesión.
                    </div>
                <?php endif; ?>
                

                <form action="index.php?controller=auth&action=guardarRegistro" method="POST">

                    <div class="mb-3">

                        <label class="form-label">
                            NOMBRE
                        </label>

                        <input
                            type="text"
                            name="nombre"
                            class="form-control"
                            required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            EMAIL
                        </label>

                        <input
                            type="email"
                            name="correo"
                            class="form-control"
                            required>

                    </div>

                    <div class="mb-4">

                        <label class="form-label">
                            CONTRASEÑA
                        </label>

                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            required>

                    </div>

                    <button type="submit" class="btn-registro">
                        REGISTRARME
                    </button>

                </form>

                <div class="login-link">

                    ¿Ya tienes cuenta?

                    <a href="index.php?controller=auth&action=login">
                        Iniciar sesión
                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>