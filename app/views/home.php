<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Home | System Console</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg-gradient: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
      --accent: #2563eb;
      --accent-hover: #1d4ed8;
      --text-main: #1e293b;
      --text-light: #64748b;
      --radius: 16px;
      --shadow: 0 10px 25px rgba(37, 99, 235, 0.25);
    }

    body {
      margin: 0;
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: 'Inter', sans-serif;
      background: var(--bg-gradient);
      background-attachment: fixed;
      padding: 2rem;
    }

    @keyframes fadeIn {
      0% { opacity: 0; transform: translateY(30px); }
      100% { opacity: 1; transform: translateY(0); }
    }

    .container {
      width: 100%;
      max-width: 480px;
      background: #ffffff;
      border-radius: var(--radius);
      padding: 2.5rem;
      text-align: center;
      box-shadow: var(--shadow);
      animation: fadeIn 0.8s ease forwards;
    }

    h1 {
      font-size: clamp(1.8rem, 5vw, 2.4rem);
      font-weight: 700;
      margin-bottom: 2rem;
      color: var(--accent);
      letter-spacing: 0.5px;
    }

    .btn-group {
      display: flex;
      flex-direction: column;
      gap: 1.2rem;
      align-items: center;
    }

    .main-btn {
      display: inline-block;
      width: 100%;
      max-width: 260px;
      padding: 0.9rem 1rem;
      border-radius: var(--radius);
      border: none;
      background: var(--accent);
      color: #ffffff;
      font-size: 1rem;
      font-weight: 600;
      text-decoration: none;
      text-align: center;
      transition: all 0.3s ease;
      box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
    }

    .main-btn:hover {
      background: var(--accent-hover);
      transform: translateY(-3px);
      box-shadow: 0 6px 25px rgba(37, 99, 235, 0.4);
    }

    /* Add a subtle hover float effect on the whole container */
    .container:hover {
      transform: translateY(-5px);
      transition: transform 0.3s ease;
    }

    @media (max-width: 500px) {
      .container {
        padding: 2rem 1.5rem;
      }
      h1 {
        font-size: 1.7rem;
        margin-bottom: 1.5rem;
      }
      .main-btn {
        max-width: 100%;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>Student Management</h1>
    <div class="btn-group">
      <a href="<?=site_url('auth/login');?>" class="main-btn">Log In</a>
      <a href="<?=site_url('auth/register');?>" class="main-btn">Register</a>
    </div>
  </div>
</body>
</html>
