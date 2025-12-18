<?php
$conn = mysqli_connect("localhost", "root", "", "college2");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

/* INSERT DATA */
if (isset($_POST['submit'])) {

    $name      = $_REQUEST['name'];
    $voterid   = $_REQUEST['voterid'];
    $age       = $_REQUEST['age'];
    $gender    = $_REQUEST['gender'];
    $location  = $_REQUEST['location'];
    $candidate = $_REQUEST['candidate'];
    $reason    = $_REQUEST['reason'];

    $sql = "INSERT INTO voting (name, voter_id, age, gender, location, candidate, reason)
            VALUES ('$name','$voterid','$age','$gender','$location','$candidate','$reason')";

    if (mysqli_query($conn, $sql)) {
        echo "<h3>Vote submitted successfully!</h3>";
    } else {
        echo "ERROR: " . mysqli_error($conn);
    }
}

/* DISPLAY DATA */
else {

    $sql = "SELECT * FROM voting";
    $result = mysqli_query($conn, $sql);

    echo "<h2>Voting Details</h2>";
    echo "<table border='1' cellpadding='10'>
            <tr>
                <th>Name</th>
                <th>Voter ID</th>
                <th>Age</th>
                <th>Gender</th>
                <th>Location</th>
                <th>Candidate</th>
                <th>Reason</th>
            </tr>";

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>".$row['name']."</td>
                    <td>".$row['voter_id']."</td>
                    <td>".$row['age']."</td>
                    <td>".$row['gender']."</td>
                    <td>".$row['location']."</td>
                    <td>".$row['candidate']."</td>
                    <td>".$row['reason']."</td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='7'>No votes found</td></tr>";
    }

    echo "</table>";
}

mysqli_close($conn);
?>

