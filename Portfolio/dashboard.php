<?php
// Connect to the database
include_once 'db_connect.php';

// Fetch messages from database
$sql = "SELECT * FROM email ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard - Messages</title>
  <link rel="stylesheet" href="css/global.css">
  <style>
    body { padding: 20px; font-family: sans-serif; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    th, td { padding: 10px; border: 1px solid #ddd; }
    th { background: #f4f4f4; }
    .action-btns button { margin-right: 5px; }
  </style>
</head>
<body>
  <h1>📥 Message Dashboard</h1>
  <a href="index.php">← Back to Site</a>

  <?php if ($result->num_rows > 0): ?>
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Subject</th>
          <th>Email</th>
          <th>Message</th>
          <th>Submitted At</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['subject']); ?></td>
            <td><?php echo htmlspecialchars($row['recipient_email']); ?></td>
            <td><?php echo htmlspecialchars($row['messages']); ?></td>
            <td><?php echo $row['created_at']; ?></td>
            <td class="action-btns">
              <form method="POST" action="delete_message.php" onsubmit="return confirm('Are you sure you want to delete this message?');" style="display:inline;">
                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                <button type="submit">🗑️ Delete</button>
              </form>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  <?php else: ?>
    <p>No messages found.</p>
  <?php endif; ?>

</body>
</html>
