<?php
require_once 'connection.php';

// Handle Create operation
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['create'])) {
    $title = $conn->real_escape_string($_POST['title']);
    $content = $conn->real_escape_string($_POST['content']);
    
    $sql = "INSERT INTO journal_entries (title, content) VALUES ('$title', '$content')";
    
    if ($conn->query($sql)) {
        $success = "Journal entry created successfully!";
    } else {
        $error = "Error: " . $conn->error;
    }
}

// Handle Update operation
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update'])) {
    $id = intval($_POST['id']);
    $title = $conn->real_escape_string($_POST['title']);
    $content = $conn->real_escape_string($_POST['content']);
    
    $sql = "UPDATE journal_entries SET title='$title', content='$content' WHERE id=$id";
    
    if ($conn->query($sql)) {
        $success = "Journal entry updated successfully!";
    } else {
        $error = "Error: " . $conn->error;
    }
}

// Handle Delete operation
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $sql = "DELETE FROM journal_entries WHERE id=$id";
    
    if ($conn->query($sql)) {
        $success = "Journal entry deleted successfully!";
    } else {
        $error = "Error: " . $conn->error;
    }
}

// Read all entries
$entries = $conn->query("SELECT * FROM journal_entries ORDER BY entry_date DESC");

// Get entry for editing
$edit_entry = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $result = $conn->query("SELECT * FROM journal_entries WHERE id=$id");
    $edit_entry = $result->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Journal App - CRUD Operations</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header class="my-4">
            <h1 class="text-center">📔 My Personal Journal 📔</h1>
        </header>

        <!-- Success/Error Messages -->
        <?php if (isset($success)): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo $success; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php echo $error; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Create/Update Form -->
        <div class="card mb-4">
            <div class="card-header">
                <h2 class="h5 mb-0">
                    <?php echo $edit_entry ? '✏️ Edit Entry' : 'New Journal Entry'; ?>
                </h2>
            </div>
            <div class="card-body">
                <form method="POST" action="">
                    <?php if ($edit_entry): ?>
                        <input type="hidden" name="id" value="<?php echo $edit_entry['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" class="form-control" id="title" name="title" 
                               value="<?php echo $edit_entry ? htmlspecialchars($edit_entry['title']) : ''; ?>" 
                               required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="content" class="form-label">Content</label>
                        <textarea class="form-control" id="content" name="content" rows="5" required><?php echo $edit_entry ? htmlspecialchars($edit_entry['content']) : ''; ?></textarea>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <?php if ($edit_entry): ?>
                            <button type="submit" name="update" class="btn btn-warning">Update Entry</button>
                            <a href="index.php" class="btn btn-secondary">Cancel</a>
                        <?php else: ?>
                            <button type="submit" name="create" class="btn btn-primary">Create Entry</button>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>

        <!-- Display All Entries -->
        <div class="card entries-card">
            <div class="card-header">
                <h2 class="h5 mb-0">📖 All Journal Entries</h2>
            </div>
            <div class="card-body">
                <?php if ($entries->num_rows > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Title</th>
                                    <th>Content</th>
                                    <th>Entry Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = $entries->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo $row['id']; ?></td>
                                        <td><strong><?php echo htmlspecialchars($row['title']); ?></strong></td>
                                        <td><?php echo substr(htmlspecialchars($row['content']), 0, 100) . '...'; ?></td>
                                        <td><?php echo date('M d, Y', strtotime($row['entry_date'])); ?></td>
                                        <td>
                                            <a href="?edit=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                            <a href="?delete=<?php echo $row['id']; ?>" 
                                               class="btn btn-sm btn-danger" 
                                               onclick="return confirm('Are you sure you want to delete this entry?')">Delete</a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">
                        <p class="mb-0">No journal entries yet. Create your first entry above! ✨</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
$conn->close();
?>