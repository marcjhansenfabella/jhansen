<?php 
// Ensure $users exists and is an array
if (!isset($users) || !is_array($users)) {
    $users = [];
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    // Redirect to home or login page
    header('Location: /home');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>User Data Grid | System Console</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet" />
  <style>
    :root {
      --accent: #2563eb;
      --accent-hover: #1d4ed8;
      --accent-danger: #ef4444;
      --bg-light: #f8fafc;
      --text-dark: #1e293b;
      --radius: 10px;
      --shadow: 0 8px 25px rgba(37, 99, 235, 0.15);
    }

    body {
      margin: 0;
      padding: 2rem 1rem;
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: flex-start;
      background: var(--bg-light);
      font-family: "Inter", sans-serif;
      color: var(--text-dark);
    }

    .container {
      width: 100%;
      max-width: 1100px;
      background: #fff;
      border-radius: var(--radius);
      padding: 2.5rem;
      box-shadow: var(--shadow);
      animation: fadeUp 0.8s ease;
    }

    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    h1 {
      text-align: center;
      color: var(--accent);
      font-size: clamp(1.8rem, 4vw, 2.4rem);
      font-weight: 700;
      margin-bottom: 2rem;
      letter-spacing: 1px;
    }

    /* Logout Button */
    .logout-btn {
      display: inline-block;
      background: var(--accent-danger);
      color: #fff;
      border: none;
      padding: 0.7rem 1.3rem;
      border-radius: var(--radius);
      text-decoration: none;
      font-weight: 600;
      float: right;
      margin-bottom: 1.5rem;
      transition: background 0.3s ease, transform 0.2s ease;
    }

    .logout-btn:hover {
      background: #dc2626;
      transform: translateY(-2px);
    }

    /* Search Bar */
    .search-container {
      display: flex;
      justify-content: center;
      margin-bottom: 2rem;
    }

    .search-form {
      display: flex;
      align-items: center;
      gap: 0.75rem;
      flex-wrap: nowrap;
    }

    .search-form input {
      width: 320px;
      padding: 0.7rem 1rem;
      border: 1px solid #cbd5e1;
      border-radius: var(--radius);
      font-size: 1rem;
      transition: all 0.3s ease;
    }

    .search-form input:focus {
      border-color: var(--accent);
      box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.25);
      outline: none;
    }

    .search-form button {
      background: var(--accent);
      color: #fff;
      border: none;
      padding: 0.7rem 1.2rem;
      font-weight: 600;
      border-radius: var(--radius);
      cursor: pointer;
      transition: background 0.3s ease, transform 0.2s ease;
    }

    .search-form button:hover {
      background: var(--accent-hover);
      transform: translateY(-2px);
    }

    /* Table */
    table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 2rem;
      border-radius: var(--radius);
      overflow: hidden;
      box-shadow: 0 0 0 1px #e2e8f0;
    }

    thead {
      background: var(--accent);
      color: #fff;
    }

    th, td {
      padding: 1rem;
      text-align: left;
      border-bottom: 1px solid #e2e8f0;
    }

    tbody tr:hover {
      background: #f1f5f9;
    }

    th {
      font-weight: 600;
      font-size: 0.9rem;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    /* Action Links */
    .action-links a {
      margin-right: 0.8rem;
      text-decoration: none;
      font-weight: 600;
      transition: color 0.3s ease;
    }

    .action-links a:first-child {
      color: var(--accent);
    }
    .action-links a:first-child:hover {
      text-decoration: underline;
    }

    .action-links a.delete-link {
      color: var(--accent-danger);
    }
    .action-links a.delete-link:hover {
      text-decoration: underline;
    }

    /* Pagination */
    .pagination-container {
      display: flex;
      justify-content: center;
      margin-bottom: 2rem;
    }

    .pagination-container ul {
      display: flex;
      gap: 0.6rem;
      padding: 0;
      margin: 0;
      list-style: none;
    }

    .pagination-container a,
    .pagination-container strong {
      display: inline-block;
      padding: 0.6rem 1rem;
      border-radius: 8px;
      font-size: 0.9rem;
      font-weight: 600;
      text-decoration: none;
      color: #fff;
      background: var(--accent);
      transition: all 0.3s ease;
    }

    .pagination-container a:hover {
      background: var(--accent-hover);
      transform: translateY(-2px);
    }

    .pagination-container strong {
      background: #1e40af;
      cursor: default;
    }

    /* Create Button */
    .create-btn {
      display: inline-block;
      background: var(--accent);
      color: #fff;
      padding: 0.9rem 1.5rem;
      border-radius: var(--radius);
      text-decoration: none;
      font-weight: 600;
      text-transform: uppercase;
      transition: background 0.3s ease, transform 0.2s ease;
    }

    .create-btn:hover {
      background: var(--accent-hover);
      transform: translateY(-2px);
    }
  </style>
</head>
<body>
  <div class="container">
    <a href="<?= site_url('/home'); ?>" class="logout-btn">Logout</a>
    <h1>Student Records</h1>

    <div class="search-container">
      <form action="<?= site_url('users/show'); ?>" method="get" class="search-form">
        <?php $q = $_GET['q'] ?? ''; ?>
        <input type="text" name="q" placeholder="Search records..." value="<?= htmlspecialchars($q); ?>" />
        <button type="submit">Search</button>
      </form>
    </div>

    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Last Name</th>
          <th>First Name</th>
          <th>Email</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($users)): ?>
          <?php foreach ($users as $user): ?>
            <tr>
              <td><?= htmlspecialchars($user['id']); ?></td>
              <td><?= htmlspecialchars($user['last_name'] ?? ''); ?></td>
              <td><?= htmlspecialchars($user['first_name'] ?? ''); ?></td>
              <td><?= htmlspecialchars($user['email']); ?></td>
              <td class="action-links">
                <a href="<?= site_url('users/update/'.$user['id']); ?>">Update</a>
                <a href="<?= site_url('users/delete/'.$user['id']); ?>" class="delete-link" onclick="return confirm('Are you sure?');">Delete</a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="5" style="text-align:center;">No users found</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>

    <div class="pagination-container">
      <?php if (!empty($pagination_links)) echo $pagination_links; ?>
    </div>

    <div style="text-align:center;">
      <a href="<?= site_url('users/create'); ?>" class="create-btn">+ Create New Record</a>
    </div>
  </div>
</body>
</html>
