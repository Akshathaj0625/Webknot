<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Event Management Dashboard</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      color: white;
    }
    .navbar {
      background-color: black;
      padding: 10px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .navbar a {
      color: white;
      text-decoration: none;
      margin: 0 15px;
      font-size: 18px;
    }
    .navbar a:hover {
      text-decoration: underline;
    }
    .banner {
      position: relative;
      text-align: center;
      background: url('image7.jpg') no-repeat center center/cover;
      height: 90vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .banner h1 {
      font-size: 50px;
      margin:0;
      color:black;
      text-shadow: 2px 2px 5px rgba(236, 231, 231, 0.7);
    }
    
  </style>
</head>
<body>
  <div class="navbar">
    <div class="logo">
      <h2>EMD</h2>
    </div>
    <div class="links">
      <a href="index.php">Home</a>
      <a href="about-us.html">About Us</a>
      <a href="eventsinfo.html">Eventsinfo</a>
      <a href="signup.php">Signup</a>
      <a href="login.html">Login</a>
    </div>
  </div>
  <div class="banner">
    <h1>Event Management Dashboard</h1>
  </div>
</body>
</html>
