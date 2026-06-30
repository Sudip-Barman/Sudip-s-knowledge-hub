<?php
session_start();
include("connection.php");
if (!isset($_SESSION['user_name'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'creator') {
    echo "<script>alert('You are not a creator'); window.location.href = 'index.php';</script>";
    exit();
}

// === Handle Locking and Unlocking ===
if (isset($_POST['lock_slide']) && isset($_POST['lock_id']) && isset($_POST['new_lock_code'])) {
    $lock_id = (int)$_POST['lock_id'];
    $code = mysqli_real_escape_string($conn, $_POST['new_lock_code']);

    mysqli_query($conn, "UPDATE hero_sliders SET locked_code = '$code' WHERE id = $lock_id");
    echo "<div class='msg success'>🔒 Slide $lock_id locked with your code.</div>";
}

if (isset($_POST['unlock_slide']) && isset($_POST['unlock_id']) && isset($_POST['unlock_code'])) {
    $unlock_id = (int)$_POST['unlock_id'];
    $unlock_code = mysqli_real_escape_string($conn, $_POST['unlock_code']);

    $q = mysqli_query($conn, "SELECT locked_code FROM hero_sliders WHERE id = $unlock_id");
    $r = mysqli_fetch_assoc($q);
    if ($r && $r['locked_code'] === $unlock_code) {
        mysqli_query($conn, "UPDATE hero_sliders SET locked_code = NULL WHERE id = $unlock_id");
        echo "<div class='msg success'>🔓 Slide $unlock_id unlocked successfully!</div>";
    } else {
        echo "<div class='msg error'>❌ Incorrect code. Can't unlock slide $unlock_id.</div>";
    }
}

// === Handle Slide Update ===
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id']) && isset($_POST['title']) && !isset($_POST['lock_slide']) && !isset($_POST['unlock_slide'])) {
    $id = (int)$_POST['id'];
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $desc  = mysqli_real_escape_string($conn, $_POST['description']);
    $link  = mysqli_real_escape_string($conn, $_POST['link_url']);
    $image_url = $_POST['current_image'];

    // handle upload
    if (!empty($_FILES['image']['tmp_name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $tmp  = $_FILES['image']['tmp_name'];
        $name = basename($_FILES['image']['name']);
        $type = mime_content_type($tmp);
        if (in_array($type, ['image/jpeg','image/png','image/webp'])) {
            $dest = 'uploads/'.uniqid('slider_')."_$name";
            if (move_uploaded_file($tmp, $dest)) $image_url = $dest;
        }
    }

    // check lock
    $q = mysqli_query($conn, "SELECT locked_code FROM hero_sliders WHERE id = $id");
    $r = mysqli_fetch_assoc($q);
    if (!empty($r['locked_code'])) {
        echo "<div class='msg error'>❌ Slide $id is locked. You cannot edit.</div>";
    } else {
        mysqli_query($conn,
            "UPDATE hero_sliders SET
                title='$title',
                description='$desc',
                link_url='$link',
                image_url='$image_url',
                active=1
             WHERE id=$id"
        );
        echo "<div class='msg success'>✅ Slide $id updated successfully!</div>";
    }
}

// === Handle Slide Selection ===
$selected_slide = ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['choose_slide']))
    ? (int)$_POST['choose_slide']
    : 1;

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Creator Panel</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<style>
  /* same styling from previous snippet */
      body {
      font-family: 'Segoe UI', Tahoma, sans-serif;
      background: linear-gradient(to right, #b2ebf2, #4dd0e1);
      padding: 30px 15px;
      color: #333;
      overflow-x:hidden;
       padding-top: 50px; /* height of fixed menu */
    }
.menu {
  position: fixed;
  top: 0;
  left: 0px;
  width: 100%;
  z-index: 1000;
  background-color: rgb(43, 231, 238);
  box-shadow: 0 2px 5px rgba(0,0,0,0.2);
}

.menu ul {
  margin: 0;
  padding: 0;
  display: flex;
  justify-content: center;
  list-style: none;
}

.menu ul li {
  width: 50%;
  text-align: center;
}

.menu ul li a {
  display: block;
  padding: 10px 0;
  text-decoration: none;
  color: black;
  font-weight: bold;
  transition: background-color 0.3s;
}

.menu ul li:hover {
  background-color: white;
}

.menu ul li a:hover {
  background-color: white;
}
.menu ul li a.active-tab {
  background: linear-gradient(to right, #b2ebf2, #4dd0e1); /* Match body */
  color: #000;
  font-weight: bold;
  cursor: default;
}


    h2 {
      text-align: center;
      color: #006064;
      margin-bottom: 30px;
    }
    form {
      max-width: 600px;
      margin: 20px auto;
      background: white;
      border-radius: 15px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
      padding: 25px 30px;
    }
    label, select, input, textarea {
      display: block;
      width: 100%;
      margin-top: 12px;
    }
    input, textarea, select {
      padding: 10px;
      border-radius: 8px;
      border: 1px solid #ccc;
      font-size: 15px;
    }
    button {
      background: #00acc1;
      color: white;
      padding: 12px;
      margin-top: 18px;
      border-radius: 8px;
      border: none;
      cursor: pointer;
    }
    button:hover {
      background: #00838f;
    }
    .msg {
      max-width: 600px;
      margin: 10px auto;
      padding: 10px;
      border-radius: 6px;
      font-weight: 500;
      text-align: center;
    }
    .success {
      background: #e0f2f1;
      color: #00695c;
      border: 1px solid #80cbc4;
    }
    .error {
      background: #ffcdd2;
      color: #c62828;
      border: 1px solid #e57373;
    }
    .back-button {
  position: fixed;
  top:50px;
  left: 15px;
  background-color: #ffffff;
  color: #4CAF50;
  padding: 8px 14px;
  border-radius: 5px;
  font-size: 14px;
  font-weight: bold;
  text-decoration: none;
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
  z-index: 1002;
  transition: background-color 0.3s, transform 0.2s;
}

.back-button:hover {
  background-color: #e8f5e9;
  transform: scale(1.05);
}
@media (max-width: 600px) {
  .back-button {
    position: static; /* Removes fixed/absolute positioning */
    display: block;
    float:left;
    margin: 10px auto 0 auto; /* Centers button on top */
    padding: 6px 10px;
    font-size: 13px;
    z-index: auto;
  }
}


</style>
</head>
<body>
  <div class="menu">
    <ul>
      <li><a href="my_uploads.php">My Uploads</a></li>
      <li><a href="" class="active-tab">Edit Slide</a></li>
    </ul>
  </div>
  <a href="index.php" class="back-button">← Back</a>
<h2>🎨 Edit Hero Slides</h2>

<!-- Slide Selector -->
<form method="POST">
  <label><strong>Select slide to edit:</strong></label>
  <select name="choose_slide" onchange="this.form.submit()"> 
    <?php for ($i=1;$i<=3;$i++): ?>
      <option <?= $selected_slide==$i?'selected':'';?> value="<?= $i ?>">Slide <?= $i ?></option>
    <?php endfor; ?>
  </select>
</form>

<?php
$qr = mysqli_query($conn, "SELECT * FROM hero_sliders WHERE id = $selected_slide");
if ($slide = mysqli_fetch_assoc($qr)):
  $locked = !empty($slide['locked_code']);
?>
<!-- Edit Form -->
<form method="POST" enctype="multipart/form-data">
  <input type="hidden" name="id" value="<?= $slide['id'] ?>">
  <input type="hidden" name="current_image" value="<?= htmlspecialchars($slide['image_url']) ?>">

  <h3>Slide <?= $slide['id'] ?> <?= $locked ? '🔒 Locked' : '🟢 Unlocked' ?></h3>

  <label>Title:</label>
  <input type="text" name="title" value="<?= htmlspecialchars($slide['title']) ?>" <?= $locked?'disabled':'' ?> required>

  <label>Description:</label>
  <textarea name="description" <?= $locked?'disabled':'' ?> required><?= htmlspecialchars($slide['description']) ?></textarea>

  <label>Link URL:</label>
  <input type="text" name="link_url" value="<?= htmlspecialchars($slide['link_url']) ?>" <?= $locked?'disabled':'' ?> required>

  <label>Current Image:</label>
  <img src="<?= htmlspecialchars($slide['image_url']) ?>" style="max-width:100%;margin:10px 0;">

  <label>New Image:</label>
  <input type="file" name="image" accept="image/*" <?= $locked?'disabled':'' ?>>

  <button type="submit" <?= $locked?'disabled':'' ?>>Update Slide</button>
</form>

<?php if (!$locked): ?>
<!-- Lock slide -->
<form method="POST">
  <input type="hidden" name="lock_id" value="<?= $slide['id'] ?>">
  <label><strong>Set Lock Code:</strong></label>
  <input type="password" name="new_lock_code" placeholder="Choose your code" required>
  <button name="lock_slide" type="submit">Lock Slide</button>
</form>
<?php else: ?>
<!-- Unlock slide -->
<form method="POST">
  <input type="hidden" name="unlock_id" value="<?= $slide['id'] ?>">
  <label><strong>Enter Unlock Code:</strong></label>
  <input type="password" name="unlock_code" placeholder="Enter code" required>
  <button name="unlock_slide" type="submit">Unlock Slide</button>
</form>
<?php endif; ?>

<?php endif; ?>
</body>
</html>
