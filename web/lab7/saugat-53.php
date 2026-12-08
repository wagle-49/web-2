<?php
// 53

error_reporting(E_ERROR);

try {
    $connection = new mysqli('localhost', 'root', 'password');
    if ((int)$connection->connect_errno !== 0) {
        throw new Exception('Database connection error');
    }
} catch (Exception $ex) {
    die(htmlspecialchars($ex->getMessage(), ENT_QUOTES, 'UTF-8'));
}

$id = 0;
$name = "";
$rank = "";
$status = "";
$created_by = "";
$updated_by = "";
$error_msg = "";
$update_mode = false;

if (isset($_POST['save'])) {
    $name = trim((string)(isset($_POST['name']) ? $_POST['name'] : ''));
    $rank = trim((string)(isset($_POST['rank']) ? $_POST['rank'] : ''));
    $status = trim((string)(isset($_POST['status']) ? $_POST['status'] : ''));
    $created_by = trim((string)(isset($_POST['created_by']) ? $_POST['created_by'] : ''));

    if ($name === "" || !is_numeric($rank) || $status === "" || $created_by === "") {
        $error_msg = "All text fields are required, and Rank must be a valid number!";
    } else {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0775, true);
        }

        $image_name = isset($_FILES['image']['name']) ? (string)$_FILES['image']['name'] : '';
        $image_tmp = isset($_FILES['image']['tmp_name']) ? (string)$_FILES['image']['tmp_name'] : '';
        $image_error = isset($_FILES['image']['error']) ? (int)$_FILES['image']['error'] : UPLOAD_ERR_NO_FILE;
        $image_path = $target_dir . basename($image_name);

        if ($image_name !== "" && $image_error === UPLOAD_ERR_OK) {
            move_uploaded_file($image_tmp, $image_path);
            $safe_name = $connection->real_escape_string($name);
            $safe_rank = (int)$rank;
            $safe_status = $connection->real_escape_string($status);
            $safe_image_path = $connection->real_escape_string($image_path);
            $safe_created_by = $connection->real_escape_string($created_by);

            $sql = "INSERT INTO students (name, `rank`, status, image, created_by) VALUES ('{$safe_name}', {$safe_rank}, '{$safe_status}', '{$safe_image_path}', '{$safe_created_by}')";
            $connection->query($sql);
            header("Location: sandhya_23_qno53.php");
            exit();
        } else {
            $error_msg = "Please upload an image!";
        }
    }
}

if (isset($_POST['update'])) {
    $id = (int)(isset($_POST['id']) ? $_POST['id'] : 0);
    $name = trim((string)(isset($_POST['name']) ? $_POST['name'] : ''));
    $rank = trim((string)(isset($_POST['rank']) ? $_POST['rank'] : ''));
    $status = trim((string)(isset($_POST['status']) ? $_POST['status'] : ''));
    $updated_by = trim((string)(isset($_POST['updated_by']) ? $_POST['updated_by'] : ''));

    if ($name === "" || !is_numeric($rank) || $status === "" || $updated_by === "") {
        $error_msg = "All text fields (including Updated By) are required, and Rank must be a valid number!";
        $update_mode = true;
    } else {
        $image_name = isset($_FILES['image']['name']) ? (string)$_FILES['image']['name'] : '';
        $image_error = isset($_FILES['image']['error']) ? (int)$_FILES['image']['error'] : UPLOAD_ERR_NO_FILE;
        $safe_name = $connection->real_escape_string($name);
        $safe_rank = (int)$rank;
        $safe_status = $connection->real_escape_string($status);
        $safe_updated_by = $connection->real_escape_string($updated_by);

        if ($image_name !== "" && $image_error === UPLOAD_ERR_OK) {
            $target_dir = "uploads/";
            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0775, true);
            }
            $image_tmp = (string)$_FILES['image']['tmp_name'];
            $image_path = $target_dir . basename($image_name);
            move_uploaded_file($image_tmp, $image_path);
            $safe_image_path = $connection->real_escape_string($image_path);

            $sql = "UPDATE students SET name='{$safe_name}', `rank`={$safe_rank}, status='{$safe_status}', image='{$safe_image_path}', updated_by='{$safe_updated_by}' WHERE id={$id}";
        } else {
            $sql = "UPDATE students SET name='{$safe_name}', `rank`={$safe_rank}, status='{$safe_status}', updated_by='{$safe_updated_by}' WHERE id={$id}";
        }
        $connection->query($sql);
        header("Location: sandhya_23_qno53.php");
        exit();
    }
}

if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $update_mode = true;
    $edit_res = $connection->query("SELECT * FROM students WHERE id={$id}");
    $edit_record = $edit_res ? $edit_res->fetch_assoc() : null;
    if ($edit_record) {
        $name = (string)$edit_record['name'];
        $rank = (string)$edit_record['rank'];
        $status = (string)$edit_record['status'];
        $created_by = (string)$edit_record['created_by'];
        $updated_by = (string)$edit_record['updated_by'];
    }
}

if (isset($_GET['del'])) {
    $id = (int)$_GET['del'];
    $res = $connection->query("SELECT image FROM students WHERE id={$id}");
    if ($res && ($row = $res->fetch_assoc())) {
        $img_file = (string)$row['image'];
        if ($img_file !== "" && file_exists($img_file)) {
            unlink($img_file);
        }
    }
    $connection->query("DELETE FROM students WHERE id={$id}");
    header("Location: sandhya_23_qno53.php");
    exit();
}

$result = $connection->query("SELECT * FROM students");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Record Management</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f4f4f9; }
        table { width: 100%; border-collapse: collapse; background: white; margin-top: 20px; font-size: 14px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: center; }
        th { background: #007BFF; color: white; }
        form { background: white; padding: 20px; border-radius: 5px; box-shadow: 0px 0px 10px rgba(0,0,0,0.1); width: 400px; }
        input, select { width: 100%; padding: 8px; margin: 6px 0; box-sizing: border-box; }
        button { background: #28a745; color: white; padding: 10px; border: none; width: 100%; cursor: pointer; }
        button:hover { background: #218838; }
        .update-btn { background: #ffc107; color: black; }
        .update-btn:hover { background: #e0a800; }
        .error { color: red; margin-bottom: 10px; font-weight: bold; }
        img { border-radius: 5px; }
    </style>
</head>
<body>

    <h2>Student Management System</h2>

    <?php if ($error_msg !== ""): ?>
        <p class='error'><?php echo htmlspecialchars($error_msg, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>

    <form action="" method="POST" enctype="multipart/form-data">
        <h3><?php echo $update_mode ? "Update Student Record" : "Add Student Record"; ?></h3>

        <input type="hidden" name="id" value="<?php echo htmlspecialchars((string)$id, ENT_QUOTES, 'UTF-8'); ?>">

        <label>Name:</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>" required>

        <label>Rank:</label>
        <input type="number" name="rank" value="<?php echo htmlspecialchars($rank, ENT_QUOTES, 'UTF-8'); ?>" required>

        <label>Status:</label>
        <select name="status" required>
            <option value="Active" <?php if ($status === 'Active') echo 'selected'; ?>>Active</option>
            <option value="Inactive" <?php if ($status === 'Inactive') echo 'selected'; ?>>Inactive</option>
        </select>

        <label>Profile Image: <?php echo $update_mode ? "(Leave blank to keep old)" : ""; ?></label>
        <input type="file" name="image" <?php echo $update_mode ? "" : "required"; ?>>

        <?php if ($update_mode): ?>
            <label>Updated By:</label>
            <input type="text" name="updated_by" value="<?php echo htmlspecialchars($updated_by, ENT_QUOTES, 'UTF-8'); ?>" required>

            <button type="submit" name="update" class="update-btn">Update Record</button>
            <br><br>
            <a href="sandhya_23_qno53.php" style="text-decoration:none; color:gray;">Cancel Edit</a>
        <?php else: ?>
            <label>Created By:</label>
            <input type="text" name="created_by" value="<?php echo htmlspecialchars($created_by, ENT_QUOTES, 'UTF-8'); ?>" required>

            <button type="submit" name="save">Save Record</button>
        <?php endif; ?>
    </form>

    <br>

    <h3>Student Records List</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Image</th>
            <th>Name</th>
            <th>Rank</th>
            <th>Status</th>
            <th>Created By</th>
            <th>Updated By</th>
            <th>Created At</th>
            <th>Updated At</th>
            <th>Actions</th>
        </tr>
        <?php if ($result): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars((string)$row['id'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><img src="<?php echo htmlspecialchars((string)$row['image'], ENT_QUOTES, 'UTF-8'); ?>" width="40" height="40"></td>
                <td><?php echo htmlspecialchars((string)$row['name'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars((string)$row['rank'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars((string)$row['status'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars((string)$row['created_by'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars((string)$row['updated_by'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars((string)$row['created_at'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars((string)$row['updated_at'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td>
                    <a href="sandhya_23_qno53.php?edit=<?php echo urlencode((string)$row['id']); ?>" style="color: #007BFF; text-decoration: none; font-weight: bold; margin-right: 5px;">Edit</a>
                    <a href="sandhya_23_qno53.php?del=<?php echo urlencode((string)$row['id']); ?>" onclick="return confirm('Are you sure you want to delete this record?');" style="color: red; text-decoration: none; font-weight: bold;">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php endif; ?>
    </table>

</body>
</html>