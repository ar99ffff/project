<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Exam System - Login</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: Arial, sans-serif;
      background: linear-gradient(to right, #00416A, #E4E5E6);
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .container {
      background: #fff;
      padding: 40px;
      border-radius: 15px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.2);
      text-align: center;
      width: 850px;
    }

    h1 {
      margin-bottom: 30px;
      color: #00416A;
    }

    button {
      width: 100%;
      padding: 15px;
      margin: 10px 0;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      font-weight: bold;
      cursor: pointer;
      transition: 0.3s;
    }

    .doctor {
      background-color: #00416A;
      color: #fff;
    }

    .student {
      background-color: #E4E5E6;
      color: #00416A;
    }

    button:hover {
      transform: scale(1.05);
      opacity: 0.9;
    }
  </style>
</head>
<body>

  <div class="container">
    <h1>Exam System</h1>
    <button class="doctor" onclick="location.href='dectr.php'">Login as Doctor</button>
    <button class="student" onclick="location.href='student_login.php'">Login as Student</button>
  </div>

</body>
</html>
