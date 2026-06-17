<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Farmacia Carita Feliz</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background:#f3f3f3;
            height:100vh;
        }

        .contenedor-login{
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

        .login-box{
            width:420px;
        }

        .login-box h2{
            font-size:42px;
            font-weight:700;
            margin-bottom:10px;
        }

        .login-box p{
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

        .btn-login{
            background:#ff3b3b;
            border:none;
            padding:12px 35px;
            color:white;
            font-weight:bold;
            letter-spacing:2px;
        }

        .btn-login:hover{
            background:#e52f2f;
        }

        .error{
            background:#ffe5e5;
            color:red;
            padding:10px;
            margin-bottom:20px;
            border-radius:5px;
        }

        .registro{
            margin-top:25px;
        }

        .registro a{
            text-decoration:none;
            font-weight:bold;
        }

    </style>

</head>

<body>

<div class="container-fluid">

    <div class="row contenedor-login">

        <!-- IZQUIERDA -->

        <div class="col-md-7 lado-izquierdo">

            <h1>
                Administre su cuenta <br>
                de farmacia
            </h1>

            <img src="assets/img/login.png" alt="Farmacia">

        </div>

        <!-- DERECHA -->

        <div class="col-md-5 lado-derecho">

            <div class="login-box">

                <h2>Ingrese A Su Cuenta</h2>

                <p>
                    Ingrese sus datos para iniciar sesión.
                </p>

                <?php if(isset($_GET['error'])): ?>
                    <div class="error">
                        Correo o contraseña incorrectos
                    </div>
                <?php endif; ?>

                <form action="index.php?controller=auth&action=validarLogin" method="POST">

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

                    <button type="submit" class="btn-login">
                        LOGIN
                    </button>

                </form>

                <div class="registro">

                    ¿No tienes cuenta?

                    <a href="index.php?controller=auth&action=registro">
                        Regístrate
                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>