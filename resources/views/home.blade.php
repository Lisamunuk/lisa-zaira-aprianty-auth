<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Perkenalan Singkat</title>
  <style>
    /* Background aesthetic gradasi bergerak */
    body {
      margin: 0;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(-45deg, #ff9a9e, #fad0c4, #a1c4fd, #c2e9fb);
      background-size: 400% 400%;
      animation: gradient 12s ease infinite;
    }

    @keyframes gradient {
      0% {background-position: 0% 50%;}
      50% {background-position: 100% 50%;}
      100% {background-position: 0% 50%;}
    }

    /* Card glassmorphism */
    .card {
      background: rgba(255, 255, 255, 0.2);
      backdrop-filter: blur(15px);
      border-radius: 20px;
      padding: 2.5rem;
      max-width: 420px;
      text-align: center;
      box-shadow: 0 8px 25px rgba(0,0,0,0.15);
      color: #fff;
      animation: fadeIn 1.5s ease;
    }

    @keyframes fadeIn {
      from {opacity: 0; transform: translateY(20px);}
      to {opacity: 1; transform: translateY(0);}
    }

    .card h1 {
      font-size: 2rem;
      margin-bottom: 1rem;
    }

    .card p {
      font-size: 1rem;
      line-height: 1.6;
      margin-bottom: 1.8rem;
    }

    /* Tombol aesthetic */
    .btn {
      display: inline-block;
      padding: 0.7rem 1.5rem;
      border-radius: 30px;
      background: linear-gradient(135deg, #667eea, #764ba2);
      color: white;
      font-weight: 500;
      text-decoration: none;
      transition: 0.3s;
      box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }

    .btn:hover {
      transform: scale(1.05);
      box-shadow: 0 8px 20px rgba(0,0,0,0.3);
    }
  </style>
</head>
<body>
  <div class="card">
    <h1>🌸 Hai, Saya Lisa zaira aprianty</h1>
    <p>
      Saya seorang pelajar yang suka <b>desain web</b> dan <b>teknologi</b>.  
      Senang mencoba hal baru, belajar, dan berbagi inspirasi positif ✨
    </p>
    <a href="https://www.instagram.com/" target="_blank" class="btn">💌 Hubungi Saya</a>
  </div>
</body>
</html>
