<?php
require 'config.php';
if(!isset($_SESSION['logged_in'])){
    header("Location: index.php");
    exit;
}

if(isset($_POST['candidate_id'])){
    $candidate_id = $_POST['candidate_id'];
    $voter_id = $_SESSION['voter_id'];
    
    // 9. Database Update - Voter status + kis ko vote diya
    $stmt = $conn->prepare("UPDATE voters SET has_voted = 1, voted_for = ? WHERE id = ?");
    $stmt->bind_param("ii", $candidate_id, $voter_id);
    
    if($stmt->execute()){
        // Vote count barhao
        $stmt2 = $conn->prepare("UPDATE candidates SET vote_count = vote_count + 1 WHERE id = ?");
$stmt2->bind_param("i", $candidate_id);
$stmt2->execute();
        
        sendESP("SUCCESS"); // LCD par "Vote Successful"
       $_SESSION['has_voted'] = 1;
        echo "<script>alert('Vote Successful!'); window.location='index.php';</script>";
        exit;
    }
}

$candidates = $conn->query("SELECT * FROM candidates");
?>
<h2>Welcome <?php echo $_SESSION['voter_name']; ?></h2>
<form method="POST">
    <?php while($row = $candidates->fetch_assoc()){ ?>
        <button name="candidate_id" value="<?php echo $row['id']; ?>">
            <?php echo $row['name']; ?>
        </button><br><br>
    <?php } ?>
</form>