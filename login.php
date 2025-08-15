<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
     <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
     <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap');
    *{
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Poppins', sans-serif;
    }
    body{
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        background: url('img/muro.png');
        background-size: cover;
         
    }
    
    .wrapper{
        width: 420px;
        background-color: transparent;
        border: 2px solid rgb(255, 255, 255, .2);
        backdrop-filter: blur(15px);
        box-shadow: 0 0 10px rgba(0, 0, 0, .2);
        color: #fff;
        border-radius: 10px;
        padding: 30px 40px;
    }
    .wrapper h1{
        font-size: 36px;
        text-align: center;
    }
    .wrapper .input-box{
        width: 100%;
        height: 50px;
        position: relative;
        margin: 30px 0;
    }
    .input-box input{
        width: 100%;
        height: 100%;
        background: transparent;
        border: none;
        outline: none;
        border: 2px solid rgb(255, 255, 255,.2);
        border-radius: 40px;
        font-size: 16px;
        color: #fff;
        padding: 20px 45px 20px 20px;
    }
    .input-box input::placeholder{
        color: #fff;

    }
    .input-box i{
        position: absolute;
        right: 20px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 20px;
    }
    .wrapper .remember-forgot{
        display: flex;
        justify-content: space-between;
        font-size: 14px;
        margin: -15px 0 15px;
    }
    .remember-forgot label input{
        accent-color: #fff;
        margin-right: 3px;
    }
    .wrapper .remember-forgot a{
        color: #fff;
        text-decoration: none;
    }
    .wrapper .remember-forgot a:hover{
        text-decoration: underline;
    }
    .wrapper .btn{
        width: 100%;
        height: 45px;
        border: none;
        outline: none;
        background: #fff;
        box-shadow: 0 0 10px rgba(0, 0, 0, .1);
        font-size: 16px;
        font-weight: 600;
        border-radius: 40px;
        cursor: pointer;
        color: #333;
    }



</style>
</head>

<body>
    <div class="wrapper">
        <form method="POST" action="controllers/LoginController.php"> 
            <h1>Login</h1>
            <div class="input-box">
                <input type="email" name="correo" required placeholder="Correo">
                <i class='bx bxs-user'></i>
            </div>
            <div class="input-box">
                <input type="password" name="clave" required placeholder="Contraseña">
                <i class='bx bxs-lock-alt'></i>
            </div>
            <button type="submit" class="btn">Iniciar Sesión</button> </form>

    </div>
</body>
</html>







