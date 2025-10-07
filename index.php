<?php
include 'dbconnection.php';

// Handle Add Event
if(isset($_POST['add'])) {
    $title = $conn->real_escape_string($_POST['title']);
    $date = $conn->real_escape_string($_POST['date']);
    $location = $conn->real_escape_string($_POST['location']);
    $status = $conn->real_escape_string($_POST['status']);

    $conn->query("INSERT INTO events (title,date,location,status) VALUES ('$title','$date','$location','$status')");
    $msg = "Event added successfully!";
}

// Handle Update Event
if(isset($_POST['update'])) {
    $id = (int)$_POST['id'];
    $title = $conn->real_escape_string($_POST['title']);
    $date = $conn->real_escape_string($_POST['date']);
    $location = $conn->real_escape_string($_POST['location']);
    $status = $conn->real_escape_string($_POST['status']);

    $conn->query("UPDATE events SET title='$title', date='$date', location='$location', status='$status' WHERE id=$id");
    $msg = "Event updated successfully!";
}

// Handle Delete Event
if(isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM events WHERE id=$id");
    $msg = "Event deleted successfully!";
}

// Fetch Event to Edit
$editEvent = null;
if(isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $res = $conn->query("SELECT * FROM events WHERE id=$id");
    $editEvent = $res->fetch_assoc();
}

// Fetch all events
$events = $conn->query("SELECT * FROM events ORDER BY date ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Event Management CRUD</title>
<style>
body { font-family: Arial; background: #f0f2f5; padding: 20px; }
.container { max-width: 900px; margin: auto; background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
h2 { text-align: center; margin-bottom: 20px; }
form input, form select, form button { padding: 8px; margin: 5px; border-radius: 5px; border: 1px solid #ccc; }
form button { cursor: pointer; background: #3498db; color: #fff; border: none; }
form button:hover { background: #2980b9; }
table { width: 100%; border-collapse: collapse; margin-top: 20px; }
table, th, td { border: 1px solid #ccc; }
th, td { padding: 10px; text-align: left; }
a.delete { color: red; text-decoration: none; }
a.delete:hover { text-decoration: underline; }
a.edit { color: green; text-decoration: none; }
a.edit:hover { text-decoration: underline; }
.msg { color: green; text-align: center; margin-bottom: 10px; }
</style>
</head>
<body>
<div class="container">
<h2>Event Management</h2>

<?php if(isset($msg)) echo "<div class='msg'>$msg</div>"; ?>

<!-- Add/Edit Event Form -->
<form method="POST">
    <input type="hidden" name="id" value="<?php echo $editEvent['id'] ?? ''; ?>">
    <input type="text" name="title" placeholder="Event Title" value="<?php echo $editEvent['title'] ?? ''; ?>" required>
    <input type="date" name="date" value="<?php echo $editEvent['date'] ?? ''; ?>" required>
    <input type="text" name="location" placeholder="Location" value="<?php echo $editEvent['location'] ?? ''; ?>" required>
    <select name="status" required>
        <option value="open" <?php if(isset($editEvent) && $editEvent['status']=='open') echo 'selected'; ?>>Open</option>
        <option value="closed" <?php if(isset($editEvent) && $editEvent['status']=='closed') echo 'selected'; ?>>Closed</option>
    </select>
    <button type="submit" name="<?php echo isset($editEvent) ? 'update' : 'add'; ?>">
        <?php echo isset($editEvent) ? 'Update Event' : 'Add Event'; ?>
    </button>
</form>

<!-- Event Table -->
<table>
    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Date</th>
        <th>Location</th>
        <th>Status</th>
        <th>Actions</th>
    </tr>
    <?php while($row = $events->fetch_assoc()): ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo htmlspecialchars($row['title']); ?></td>
        <td><?php echo $row['date']; ?></td>
        <td><?php echo htmlspecialchars($row['location']); ?></td>
        <td><?php echo ucfirst($row['status']); ?></td>
        <td>
            <a class="edit" href="?edit=<?php echo $row['id']; ?>">Edit</a> | 
            <a class="delete" href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete this event?')">Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

</div>
</body>
</html>
