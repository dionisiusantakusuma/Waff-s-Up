<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <style>
        body {
            font-family: Arial;
            background: #f2f2f2;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            background: white;
            width: 350px;
            padding: 25px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
        }
        input {
            width: 92%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 5px;
            border: 1px solid #aaa;
        }
        .password-wrapper { position: relative; }
        .eye-btn {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #444;
        }
        button {
            padding: 12px;
            width: 100%;
            background: #007bff;
            border: none;
            color: white;
            border-radius: 5px;
            cursor: pointer;
        }
        .switch {
            margin-top: 12px;
            color: #007bff;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Register</h2>

        <form action="/register" method="POST">
            @csrf

            <input name="name" type="text" placeholder="Nama" required>
            <input name="phone" type="text" placeholder="Nomor Handphone" required>

            <div class="password-wrapper">
                <input name="password" type="password" id="regPwd" placeholder="Password" required>
                <span class="eye-btn" onclick="togglePassword('regPwd', this)">
                    <i class="fas fa-eye"></i>
                </span>
            </div>

            <div class="password-wrapper">
                <input name="password_confirmation" type="password" id="regPwd2" placeholder="Confirm Password" required>
                <span class="eye-btn" onclick="togglePassword('regPwd2', this)">
                    <i class="fas fa-eye"></i>
                </span>
            </div>

            <button type="submit">Register</button>
        </form>

        <div class="switch">
            <a href="/login">Sudah punya akun? Login</a>
        </div>
    </div>

<script>
function togglePassword(id, element) {
    const input = document.getElementById(id);
    const icon = element.querySelector("i");

    if (input.type === "password") {
        input.type = "text";
        icon.classList.replace("fa-eye", "fa-eye-slash");
    } else {
        input.type = "password";
        icon.classList.replace("fa-eye-slash", "fa-eye");
    }
}
</script>

</body>
</html>
