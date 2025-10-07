<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Create User | System Console</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet" />
  <style>
    :root {
      --bg-gradient: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
      --accent: #2563eb;
      --accent-hover: #1d4ed8;
      --text-main: #1e293b;
      --text-light: #64748b;
      --radius: 16px;
      --shadow: 0 10px 25px rgba(37, 99, 235, 0.2);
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
      padding: 2rem 1rem;
    }

    @keyframes fadeIn {
      0% { opacity: 0; transform: translateY(40px); }
      100% { opacity: 1; transform: translateY(0); }
    }

    .form-container {
      width: 100%;
      max-width: 480px;
      background: #ffffff;
      border-radius: var(--radius);
      padding: 2.5rem;
      box-shadow: var(--shadow);
      animation: fadeIn 0.8s ease forwards;
    }

    h1 {
      text-align: center;
      font-size: clamp(1.8rem, 5vw, 2.3rem);
      font-weight: 700;
      color: var(--accent);
      margin-bottom: 2rem;
      letter-spacing: 0.5px;
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 1.4rem;
    }

    .form-group {
      display: flex;
      flex-direction: column;
    }

    label {
      font-size: 0.95rem;
      font-weight: 600;
      color: var(--text-main);
      margin-bottom: 0.4rem;
    }

    input[type="text"],
    input[type="email"] {
      padding: 0.9rem 1rem;
      background: #f8fafc;
      border: 1px solid #cbd5e1;
      border-radius: 10px;
      font-size: 1rem;
      color: var(--text-main);
      transition: border-color 0.25s ease, box-shadow 0.25s ease;
    }

    input[type="text"]:focus,
    input[type="email"]:focus {
      outline: none;
      border-color: var(--accent);
      box-shadow: 0 0 6px rgba(37, 99, 235, 0.4);
      background: #fff;
    }

    button[type="submit"] {
      margin-top: 0.5rem;
      padding: 1rem;
      background: var(--accent);
      color: #fff;
      border: none;
      border-radius: var(--radius);
      font-weight: 600;
      font-size: 1rem;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
    }

    button[type="submit"]:hover {
      background: var(--accent-hover);
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(37, 99, 235, 0.4);
    }

    .back-link {
      display: block;
      margin-top: 2rem;
      text-decoration: none;
      color: var(--text-light);
      font-size: 0.9rem;
      font-weight: 500;
      text-align: center;
      transition: all 0.3s ease;
    }

    .back-link:hover {
      color: var(--accent);
      text-decoration: underline;
    }

    @media (max-width: 500px) {
      .form-container {
        padding: 2rem 1.5rem;
      }
      h1 {
        font-size: 1.6rem;
      }
    }
  </style>
</head>
<body>
  <div class="form-container">
    <h1>Create User</h1>
    <form action="<?=site_url('users/create');?>" method="post">
      <div class="form-group">
        <label for="last_name">Last Name</label>
        <input type="text" id="last_name" name="last_name" required />
      </div>

      <div class="form-group">
        <label for="first_name">First Name</label>
        <input type="text" id="first_name" name="first_name" required />
      </div>

      <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" required />
      </div>

      <button type="submit">Submit Record</button>
    </form>
    <a href="<?=site_url('users/show');?>" class="back-link">← Back to Dashboard</a>
  </div>
</body>
</html>
