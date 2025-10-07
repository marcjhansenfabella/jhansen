<?php
// Ensure $users exists and is an array
if (!isset($users) || !is_array($users)) {
    $users = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Data Grid | System Console</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg-color: #e8f0fe;
      --glass-bg: rgba(255, 255, 255, 0.8);
      --text-color: #1e3a8a;
      --accent: #2563eb;
      --accent-hover: #1e40af;
      --border: rgba(37, 99, 235, 0.2);
      --shadow: 0 8px 25px rgba(37, 99, 235, 0.2);
      --radius: 14px;
    }

    body {
      margin: 0;
      padding: 2rem;
      min-height: 100vh;
      background: var(--bg-color);
      font-family: 'Poppins', sans-serif;
      color: var(--text-color);
      display: flex;
      justify-content: center;
      align-items: flex-start;
    }

    .container {
      width: 100%;
      max-width: 1000px;
      background: var(--glass-bg);
      border-radius: var(--radius);
      padding: 2rem;
      box-shadow: var(--shadow);
      border: 1px solid var(--border);
      backdrop-filter: blur(10px);
    }

    h1 {
      text-align: center;
      font-size: 2rem;
      color: var(--accent);
      margin-bottom: 1.5rem;
      letter-spacing: 1px;
    }

    /* Search Bar */
    .search-container {
      display: flex;
      justify-content: center;
      gap: 0.8rem;
      margin-bottom: 2rem;
    }

    .search-container input {
      padding: 0.7rem 1rem;
      border-radius: var(--radius);
      border: 1px solid var(--border);
      width: 280px;
      font-size: 1rem;
      transition: all 0.3s ease;
    }

    .search-container input:focus {
      border-color: var(--accent);
      outline: none;
      box-shadow: 0 0 6px rgba(37, 99, 235, 0.3);
    }

    .search-container button {
      padding: 0.7rem 1.2rem;
      background: var(--accent);
      color: #fff;
      border: none;
      border-radius: var(--radius);
      cursor: pointer;
      font-weight: 600;
      transition: background 0.3s ease;
    }

    .search-container button:hover {
      background: var(--accent-hover);
    }

    /* Table */
    .table-responsive {
      overflow-x: auto;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background: #fff;
      border-radius: var(--radius);
      overflow: hidden;
    }

    thead {
      background: var(--accent);
      color: #fff;
    }

    th, td {
      padding: 1rem;
      text-align: left;
      border-bottom: 1px solid var(--border);
      font-size: 0.95rem;
    }

    tbody tr:hover {
      background: rgba(37, 99, 235, 0.05);
    }

    /* Buttons */
    .btn {
      display: inline-block;
      padding: 0.8rem 1.3rem;
      border-radius: var(--radius);
      text-decoration: none;
      font-weight: 600;
      text-transform: uppercase;
      transition: all 0.3s ease;
    }

    .btn-blue {
      background: var(--accent);
      color: white;
      border: none;
    }

    .btn-blue:hover {
      background: var(--accent-hover);
    }

    .btn-red {
      background: #ef4444;
      color: white;
    }

    .btn-red:hover {
      background: #dc2626;
    }

    /* Pagination */
    .pagination-container {
      display: flex;
      justify-content: center;
      margin: 2rem 0;
    }

    .pagination-container ul {
      display: flex;
      gap: 0.6rem;
      list-style: none;
      padding: 0;
    }

    .pagination-container a,
    .pagination-container strong {
      display: inline-block;
      padding: 0.6rem 1.2rem;
      border-radius: var(--radius);
      font-weight: 600;
      text-decoration: none;
      background: var(--accent);
      color: #fff;
      transition: all 0.3s ease;
    }

    .pagination-container a:hover {
      background: var(--accent-hover);
    }

    .pagination-container strong {
      background: var(--accent-hover);
      cursor: default;
    }

    /* Top-right logout */
    .top-actions {
      text-align: right;
      margin-bottom: 1rem;
    }

  </style>
</head>
<body>
  <div class="container">
    <h1>STUDENTS</h1>

    <div class="top-actions">
      <a href="<?= site_url('/home'); ?>" class="btn btn-red">Logout</a>
    </div>

    <div class="search-container">
      <form action="<?= site_url('users/show'); ?>" method="get">
        <?php $q = $_GET['q'] ?? ''; ?>
        <input type="text" name="q" placeholder="Search records..." value="<?= htmlspecialchars($q); ?>">
        <button type="submit">Search</button>
      </form>
    </div>

    <div class="table-responsive">
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Last Name</th>
            <th>First Name</th>
            <th>Email</th>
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
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="4" style="text-align:center;">No users found</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <div class="pagination-container">
      <?php if (!empty($pagination_links)) echo $pagination_links; ?>
    </div>

    <div style="text-align:center;">
      <a href="<?= site_url('users/create'); ?>" class="btn btn-blue">+ Create New Record</a>
    </div>
  </div>
</body>
</html>
