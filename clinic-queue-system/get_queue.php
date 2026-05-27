<?php include("includes/header.php"); ?>

<div class="container">

<div class="form-card">

<h2>Get Your Queue Number</h2>

<p>
Please enter your full name and phone number to receive your queue number.
You can check your queue status online before coming to the clinic.
</p>

<form action="queue_status.php" method="POST">

<label>Full Name</label>
<input type="text" name="full_name" placeholder="Enter your full name" required>

<label>Phone Number</label>
<input type="text" name="phone" placeholder="Enter your phone number" required>

<button class="btn" type="submit">Get Queue Number</button>

</form>

</div>

</div>

<?php include("includes/footer.php"); ?>