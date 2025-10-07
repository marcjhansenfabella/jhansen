<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Update User | System Console</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet" />
  <style>
    :root {
      --blue: #2563eb;
      --blue-dark: #1e40af;
      --blue-light: #eff6ff;
      --white: #ffffff;
      --radius: 12px;
      --shadow: 0 8px 25px rgba(37, 99, 235, 0.15);
    }

    body {
      margin: 0;
      padding: 2rem 1rem;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      font-family: "Inter", sans-serif;
      background: linear-gradient(135deg, var(--blue-light), #ffffff);
      color: var(--blue-dark);
    }

    .form-container {
      width: 100%;
      max-width: 480px;
      background: var(--white);
      border-radius: var(--radius);
      padding: 2.5rem;
      box-shadow: var(--shadow);
      animation: fadeIn 0.7s ease;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(15px); }
      to { opacity: 1; transform: translateY(0); }
    }

    h1 {
      text-align: center;
      color: var(--blue);
      font-size: clamp(1.8rem, 4vw, 2.3rem);
      font-weight: 700;
      margin-bottom: 2rem;
      letter-spacing: 1px;
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 1.4rem;
    }

    label {
      display: block;
      font-weight: 600;
      margin-bottom: 0.4rem;
      color: var(--blue-dark);
      letter-spacing: 0.5px;
    }

    input[type="text"],
    input[type="email"] {
      width: 100%;
      padding: 0.85rem 1rem;
      border: 1px solid #dbeafe;
      border-radius: var(--radius);
      font-size: 1rem;
      transition: all 0.3s ease;
    }

    input:focus {
      outline: none;
      border-color: var(--blue);
      box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.25);
    }

    button[type="submit"] {
      padding: 1rem;
      border: none;
      border-radius: var(--radius);
      background: var(--blue);
      color: var(--white);
      font-weight: 600;
      font-size: 1rem;
      letter-spacing: 0.5px;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    button[type="submit"]:hover {
      background: var(--blue-dark);
      transform: translateY(-2px);
      box-shadow: 0 6px 18px rgba(37, 99, 235, 0.25);
    }

    .back-link {
      display: block;
      text-align: center;
      margin-top: 1.5rem;
      color: var(--blue-dark);
      text-decoration: none;
      font-weight: 600;
      border: 1px solid #bfdbfe;
      padding: 0.6rem 1rem;
      border-radius: 8px;
      transition: all 0.3s ease;
    }

    .back-link:hover {
      background: var(--blue-light);
      color: var(--blue);
      box-shadow: 0 4px 10px rgba(37, 99, 235, 0.15);
    }
  </style>
</head>
<body>
  <div class="form-container">
    <h1>Update User</h1>
    <form action="<?= site_url('users/update/'.$user['id']); ?>" method="post">
      <div class="form-group">
        <label for="last_name">Last Name</label>
        <input type="text" id="last_name" name="last_name" value="<?= html_escape($user['last_name']); ?>" required>
      </div>

      <div class="form-group">
        <label for="first_name">First Name</label>
        <input type="text" id="first_name" name="first_name" value="<?= html_escape($user['first_name']); ?>" required>
      </div>

      <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= html_escape($user['email']); ?>" required>
      </div>

      <button type="submit">Update Record</button>
    </form>

    <a href="<?= site_url('users/show'); ?>" class="back-link">← Back to Dashboard</a>
  </div>
</body>
</html>
