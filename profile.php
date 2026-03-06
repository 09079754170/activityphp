<?php

$fullname = $_POST['fullname'];
$age = $_POST['age'];
$course = $_POST['course'];
$email = $_POST['email'];
$gender = $_POST['gender'];
$bio = $_POST['bio'];

$hobbies = isset($_POST['hobbies']) ? $_POST['hobbies'] : [];
$hobbyList = implode(", ", $hobbies);

// Image upload
$imageName = $_FILES['profile']['name'];
$tempName = $_FILES['profile']['tmp_name'];

$folder = "uploads/" . $imageName;

move_uploaded_file($tempName, $folder);

?>

<!DOCTYPE html>
<html>
<head>
<title>User Profile</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<h2>Your Profile</h2>

<img src="<?php echo $folder; ?>" width="150">

<p><b>Name:</b> <?php echo $fullname; ?></p>
<p><b>Age:</b> <?php echo $age; ?></p>
<p><b>Course:</b> <?php echo $course; ?></p>
<p><b>Email:</b> <?php echo $email; ?></p>
<p><b>Gender:</b> <?php echo $gender; ?></p>
<p><b>Hobbies:</b> <?php echo $hobbyList; ?></p>
<p><b>Biography:</b> <?php echo $bio; ?></p>

<a href="index.php">Go Back</a>
</div>

</body>
</html>