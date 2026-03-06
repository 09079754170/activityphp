<!DOCTYPE html>
<html>
<head>
<title>Personal Profile Generator</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<h2>Personal Profile Form</h2>

<form action="profile.php" method="POST" enctype="multipart/form-data">

<label>Full Name</label>
<input type="text" name="fullname" required>

<label>Age</label>
<input type="number" name="age" required>

<label>Course / Program</label>
<input type="text" name="course" required>

<label>Email Address</label>
<input type="email" name="email" required>
<div id = "row 1">
    <label>Gender</label>
    <div id="btngender">
        <input type="radio" name="gender" value="Male" required> Male
    <input type="radio" name="gender" value="Female"> Female<br>
</div>

</div>

<label>Hobbies</label>
<br>
<div ID="row 2">
<input type="checkbox" name="hobbies[]" value="Reading"> Reading
<input type="checkbox" name="hobbies[]" value="Gaming"> Gaming
<input type="checkbox" name="hobbies[]" value="Sports"> Sports
<input type="checkbox" name="hobbies[]" value="Music"> Music
<input type="checkbox" name="hobbies[]" value="Travel"> Travel
</div>
<label>Short Biography</label>
<textarea name="bio"></textarea>

<label>Upload Profile Image</label>
<input type="file" name="profile">

<br><br>
<button type="submit" >Generate Profile</button>

</form>

</div>

</body>
</html>