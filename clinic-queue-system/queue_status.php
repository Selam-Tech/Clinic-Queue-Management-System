<?php
include("includes/header.php");
include("includes/db.php");
session_start();

$queue_number = null;
$current_number = 0;
$start_time = "";
$queue_started = 0;
$full_name = "";
$phone_input = "";
$average_time_per_patient = 15; // in minutes, adjust as needed
$error_message = "";

// Today's date
$today = date("Y-m-d");

/* --------------------- Handle Form Submission --------------------- */
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // New patient submission
    if (isset($_POST["full_name"]) && isset($_POST["phone"])) {
        $full_name = trim($_POST["full_name"]);
        $phone_input = trim($_POST["phone"]);

        // Check for duplicate booking (same name + phone + today)
        $stmtCheck = $conn->prepare("SELECT * FROM patients WHERE full_name=? AND phone=? AND visit_date=? LIMIT 1");
        $stmtCheck->bind_param("sss", $full_name, $phone_input, $today);
        $stmtCheck->execute();
        $resultCheck = $stmtCheck->get_result();

        if ($resultCheck->num_rows > 0) {
            // Already booked today
            $error_message = "You have already booked a queue today.";
            $_SESSION["phone"] = $phone_input; // store for retrieval
        } else {
            // Get last queue number today
            $sql = "SELECT MAX(queue_number) AS last_number FROM patients WHERE visit_date='$today'";
            $result = $conn->query($sql);
            $row = $result->fetch_assoc();
            $queue_number = $row["last_number"] + 1;
            if ($queue_number == null) $queue_number = 1;

            // Insert patient
            $stmt = $conn->prepare("INSERT INTO patients(full_name, phone, queue_number, visit_date) VALUES (?,?,?,?)");
            $stmt->bind_param("ssis", $full_name, $phone_input, $queue_number, $today);
            $stmt->execute();

            // Save phone in session
            $_SESSION["phone"] = $phone_input;

            // Redirect to prevent duplicate POST on refresh
            header("Location: ".$_SERVER['PHP_SELF']);
            exit;
        }

    // Returning patient by phone only
    } elseif (isset($_POST["phone_only"])) {
        $phone_input = trim($_POST["phone_only"]);
        $_SESSION["phone"] = $phone_input;

        // Redirect to prevent duplicate POST on refresh
        header("Location: ".$_SERVER['PHP_SELF']);
        exit;
    }
}

/* --------------------- Fetch Patient Info --------------------- */
if (isset($_SESSION["phone"])) {
    $phone_input = $_SESSION["phone"];

    $stmt = $conn->prepare("SELECT * FROM patients WHERE phone=? AND visit_date=? ORDER BY queue_number DESC LIMIT 1");
    $stmt->bind_param("ss", $phone_input, $today);
    if(!$stmt->execute()){
    die("Insert Error: " . $stmt->error);
}
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $patient = $result->fetch_assoc();
        $full_name = $patient["full_name"];
        $queue_number = $patient["queue_number"];
    }
}

/* --------------------- Get Current Serving Number --------------------- */
$q = $conn->query("SELECT * FROM queue_status WHERE id=1");
$data = $q->fetch_assoc();
$current_number = $data["current_number"];
$start_time = $data["doctor_start_time"];
$queue_started = $data["queue_started"];
?>

<div class="container">

    <!-- Manual phone input card -->
    <div class="queue-form-card">
        <h2>Check Your Queue</h2>

        <?php if($error_message){ ?>
            <p style="color:red;"><?php echo htmlspecialchars($error_message); ?></p>
        <?php } ?>

        <form method="POST" action="">
            <p>Already submitted? Enter your phone number to check your status:</p>
            <input type="text" name="phone_only" placeholder="Enter your phone number" required>
            <button type="submit">Check Queue</button>
        </form>
    </div>

    <!-- Queue info card -->
    <?php if($queue_number){ ?>
    <div class="queue-info-card">
        <h2>Your Queue Information</h2>

        <?php if($full_name){ ?>
            <p><strong>Patient Name:</strong> <?php echo htmlspecialchars($full_name); ?></p>
        <?php } ?>
        <p><strong>Your Queue Number:</strong> <?php echo $queue_number; ?></p>

        <?php
        if($queue_started){
            if($queue_number < $current_number){
                echo "<p><strong>Status:</strong> You have already been served.</p>";
            } elseif($queue_number == $current_number){
                echo "<p><strong>Now Serving:</strong> You!</p>";
                echo "<p><strong>Estimated Wait Time:</strong> 0 minutes</p>";
            } else {
                $waiting_count = $queue_number - $current_number;
                $estimated_wait = $waiting_count * $average_time_per_patient;
                echo "<p><strong>Now Serving:</strong> $current_number</p>";
                echo "<p><strong>Estimated Wait Time:</strong> $estimated_wait minutes</p>";
            }
        } else {
            echo "<p><strong>Queue Not Started Yet</strong></p>";
            echo "<p>Doctor will start seeing patients at $start_time</p>";
        }
        ?>

        <p style="margin-top:20px;">Please return to the clinic when your number is approaching.</p>
    </div>
    <?php } ?>

</div>

<script>
    // Auto-refresh every 20 seconds
    setTimeout(function(){
        location.reload();
    }, 20000);
</script>

<?php include("includes/footer.php"); ?>