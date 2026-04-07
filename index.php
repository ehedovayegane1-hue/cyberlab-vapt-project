<?php
error_reporting(0);
$db_host = "127.0.0.1:3307"; 
$db_user = "root"; 
$db_pass = ""; 
$db_name = "laboratoriya";

$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

$msg = "";
$msg_class = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_btn'])) {
    $user_fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $user_email = mysqli_real_escape_string($conn, $_POST['email']);
    
    $query = "INSERT INTO volunteers (fullname, email) VALUES ('$user_fullname', '$user_email')";
    
    if (mysqli_query($conn, $query)) {
        $msg = "Access Granted: Qeydiyyat uğurla tamamlandı!";
        $msg_class = "success";
    } else {
        $msg = "System Error: Məlumat göndərilə bilmədi.";
        $msg_class = "error";
    }
}
?>
<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CyberLab | Blue Team Defense</title>
    <style>
        :root {
            --bg-color: #0a0b10;
            --card-bg: #11141d;
            --primary: #58a6ff;
            --secondary: #8957e5;
            --text: #c9d1d9;
            --input-bg: #010409;
            --border: #30363d;
            --success: #3fb950;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text);
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            overflow: hidden;
        }

        /* Arxa fon üçün kiber tor effekti */
        body::before {
            content: "";
            position: absolute;
            width: 100%;
            height: 100%;
            background-image: linear-gradient(rgba(88, 166, 255, 0.05) 1px, transparent 1px), 
                              linear-gradient(90px, rgba(88, 166, 255, 0.05) 1px, transparent 1px);
            background-size: 30px 30px;
            z-index: -1;
        }

        .container {
            background: var(--card-bg);
            padding: 40px;
            border-radius: 12px;
            border: 1px solid var(--border);
            width: 350px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.7);
            position: relative;
        }

        .container::after {
            content: "";
            position: absolute;
            top: -2px; left: -2px; right: -2px; bottom: -2px;
            background: linear-gradient(45deg, var(--primary), var(--secondary));
            z-index: -1;
            border-radius: 14px;
            opacity: 0.3;
        }

        h2 {
            text-align: center;
            margin-top: 0;
            color: var(--primary);
            text-transform: uppercase;
            letter-spacing: 2px;
            font-size: 22px;
        }

        .status-msg {
            text-align: center;
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 5px;
            font-size: 14px;
            font-weight: bold;
        }

        .success { color: var(--success); border: 1px solid var(--success); background: rgba(63, 185, 80, 0.1); }
        .error { color: #f85149; border: 1px solid #f85149; background: rgba(248, 81, 73, 0.1); }

        .input-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            color: #8b949e;
        }

        input {
            width: 100%;
            padding: 12px;
            background: var(--input-bg);
            border: 1px solid var(--border);
            border-radius: 6px;
            color: white;
            outline: none;
            transition: 0.3s;
            box-sizing: border-box;
        }

        input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 8px rgba(88, 166, 255, 0.3);
        }

        button {
            width: 100%;
            padding: 14px;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            text-transform: uppercase;
            transition: 0.3s;
        }

        button:hover {
            opacity: 0.9;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(137, 87, 229, 0.4);
        }

        .footer-text {
            text-align: center;
            margin-top: 20px;
            font-size: 11px;
            color: #484f58;
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>CyberLab Portal</h2>
        
        <?php if($msg): ?>
            <div class="status-msg <?php echo $msg_class; ?>">
                <?php echo $msg; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="input-group">
                <label>İstifadəçi Adı / Tam Ad</label>
                <input type="text" name="fullname" placeholder="Məs: Elvin Məmmədov" required>
            </div>

            <div class="input-group">
                <label>Təhlükəsizlik E-poçtu</label>
                <input type="email" name="email" placeholder="example@cyber.lab" required>
            </div>

            <button type="submit" name="submit_btn">Sistemə Daxil Ol</button>
        </form>
        
        <div class="footer-text">SECURE CONNECTION ESTABLISHED // PORT: 3307</div>
    </div>

</body>
</html>