<?php
require 'config.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Voting Results</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid black; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h2>1. Total Vote Count</h2>
    <table>
        <tr><th>Candidate</th><th>Total Votes</th></tr>
        <?php
       $result = $conn->query("SELECT * FROM candidates ORDER BY vote_count DESC");
        while($row = $result->fetch_assoc()){
            echo "<tr><td>{$row['name']}</td><td>{$row['votes']}</td></tr>";
        }
        ?>
    </table>

    <h2>2. Kis Voter Ne Kisko Vote Diya - Full Detail</h2>
    <table>
        <tr><th>Voter Name</th><th>CNIC</th><th>Voted For</th><th>Status</th></tr>
        <?php
        $query = "SELECT v.name, v.cnic, c.name as candidate_name, v.has_voted 
                  FROM voters v 
                  LEFT JOIN candidates c ON v.voted_for = c.id 
                  ORDER BY v.id";
        $result = $conn->query($query);
        
        while($row = $result->fetch_assoc()){
            $status = $row['has_voted'] ? 'Voted' : 'Not Voted';
            $voted_for = $row['candidate_name'] ? $row['candidate_name'] : '---';
            echo "<tr>
                    <td>{$row['name']}</td>
                    <td>{$row['cnic']}</td>
                    <td>{$voted_for}</td>
                    <td>{$status}</td>
                  </tr>";
        }
        ?>
    </table>
</body>
</html>