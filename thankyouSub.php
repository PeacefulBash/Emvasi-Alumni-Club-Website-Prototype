<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Thank You - Alumni Membership</title>
<style>
    body {
        margin: 0;
        padding: 0;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(135deg, #0047b3, #011224ff);
        color: #fff;
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        text-align: center;
        overflow: hidden;
    }

    .container {
        background: rgba(255, 255, 255, 0.1);
        padding: 60px 40px;
        border-radius: 20px;
        backdrop-filter: blur(12px);
        box-shadow: 0 8px 30px rgba(0,0,0,0.3);
        animation: fadeIn 5s ease-in-out;
    }

    h1 {
        font-size: 2.5rem;
        margin-bottom: 15px;
        letter-spacing: 1px;
    }

    p {
        font-size: 1.1rem;
        margin-bottom: 30px;
        color: #e0e0e0;
    }

    .btn {
        background: linear-gradient(135deg, #ffffff, #e0e0e0);
        color: #787d85ff;
        text-decoration: none;
        padding: 12px 25px;
        border-radius: 30px;
        font-weight: bold;
        transition: 0.3s;
        box-shadow: 0 4px 15px rgba(255,255,255,0.3);
    }

    .btn:hover {
        background: #ffffff;
        transform: scale(1.05);
    }

    .wave {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 180px;
        background: url('https://svgshare.com/i/13wi.svg');
        background-size: cover;
        animation: waveMove 10s infinite linear;
        opacity: 0.6;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes waveMove {
        from { background-position-x: 0; }
        to { background-position-x: 1000px; }
    }
</style>
</head>
<body>

<div class="container">
    <h1>🎉 Thank You for Joining!</h1>
    <p>Your alumni membership subscription has been successfully received.<br>
       We’re excited to have you as part of our growing network!</p>
    <a href="index.php" class="btn">Back to Home</a>
</div>

<div class="wave"></div>

</body>
</html>
