<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register Akun</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #000000ff, #ffffffff);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .register-box {
            width: 420px;
            background: rgba(255, 255, 255, 0.76);
            backdrop-filter: blur(12px);
            border-radius: 15px;
            padding: 35px;
            color: #000000ff;
            box-shadow: 0 20px 40px rgba(0,0,0,.3);
        }

        .register-box h2 {
            text-align: center;
            margin-bottom: 25px;
            font-weight: 600;
        }

        .input-group {
            position: relative;
            margin-bottom: 18px;
        }

        .input-group input,
        .input-group select {
            width: 100%;
            padding: 12px 40px;
            border-radius: 10px;
            border: none;
            outline: none;
            background: rgba(0, 0, 0, 0.05);
            color: #000000ff;
            font-size: 14px;
        }

        .input-group input::placeholder {
            color: #0000005f;
        }

        .input-group i {
            position: absolute;
            top: 50%;
            left: 14px;
            transform: translateY(-50%);
            color: #0000005f;
        }

        .btn-register {
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            border: none;
            background: #000000ff;
            color: #fff;
            font-size: 15px;
            font-weight: 500;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-register:hover {
            background: #4d4d4dff;
        }

        .login-link {
            text-align: center;
            margin-top: 18px;
            font-size: 14px;
        }

        .login-link a {
            color: #6685ffff;
            text-decoration: none;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        @media(max-width: 480px) {
            .register-box {
                width: 90%;
            }
        }
    </style>
</head>
<body>

<div class="register-box">
    <h2>Register Akun</h2>

    <form action="proses_register.php" method="POST">
        <div class="input-group">
            <i class="fa fa-user"></i>
            <input type="text" name="nama" placeholder="Nama Lengkap" required>
        </div>

        <div class="input-group">
            <i class="fa fa-envelope"></i>
            <input type="email" name="email" placeholder="Email" required>
        </div>

        <div class="input-group">
            <i class="fa fa-lock"></i>
            <input type="password" name="password" placeholder="Password" required>
        </div>

        <div class="input-group">
            <i class="fa fa-lock"></i>
            <input type="password" name="konfirmasi" placeholder="Konfirmasi Password" required>
        </div>

        <div class="input-group">
            <i class="fa fa-users"></i>
            <select name="role" required>
                <option value="" disabled selected>Pilih Role</option>
                <option value="admin">Admin</option>
                <option value="user">User</option>
            </select>
        </div>

        <button type="submit" class="btn-register">
            <i class="fa fa-user-plus"></i> Daftar
        </button>
    </form>

    <div class="login-link">
        Sudah punya akun? <a href="../login/formLogin.php">Login</a>
    </div>
</div>

</body>
</html>
