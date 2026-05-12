<?php
include "resources.php";
?>

<!DOCTYPE html>

<html>

<head>

<title>Assignment Resource Finder</title>

<link rel="stylesheet" href="style.css">

<script src="script.js" defer></script>

</head>

<body>

<div class="container">

<h1>📚 Assignment Resource Finder</h1>

<form method="POST">

<input 
type="text"
name="project"
placeholder="Enter your project (Example: Bill Calculator)"
required>

<input 
type="number"
name="hours"
placeholder="Estimated hours needed (example: 10)"
required>

<input 
type="date"
name="deadline"
required>

<button type="submit">Analyze Assignment</button>

</form>

<?php

if(isset($_POST['project'])){

$project = $_POST['project'];
$hours = $_POST['hours'];
$deadline = $_POST['deadline'];

$today = date("Y-m-d");

$daysLeft = (strtotime($deadline) - strtotime($today)) / (60*60*24);

$availableHours = $daysLeft * 4;

$riskMessage = "";
$riskClass = "";

if($availableHours >= $hours){

$riskMessage = "Safe – You have enough time to finish this assignment.";
$riskClass = "risk-safe";

}

elseif($availableHours >= $hours/2){

$riskMessage = "Medium Risk – Time is limited, start working soon.";
$riskClass = "risk-warning";

}

else{

$riskMessage = "High Risk – Deadline is very close!";
$riskClass = "risk-danger";

}

?>

<h2 style="margin-top:20px;">📊 Deadline Risk Analysis</h2>

<p>Days left: <b><?php echo $daysLeft; ?></b></p>

<p>Available hours (approx): <b><?php echo $availableHours; ?></b></p>

<p class="<?php echo $riskClass; ?>"><?php echo $riskMessage; ?></p>

<div class="search-buttons">

<a class="open-btn" target="_blank"
href="https://www.google.com/search?q=<?php echo $project;?> project tutorial">

🔎 Google

</a>

<a class="open-btn" target="_blank"
href="https://www.youtube.com/results?search_query=<?php echo $project;?> tutorial">

🎥 YouTube

</a>

<a class="open-btn" target="_blank"
href="https://github.com/search?q=<?php echo $project;?>">

💻 GitHub

</a>

<a class="open-btn" target="_blank"
href="https://www.google.com/search?q=<?php echo $project;?> documentation">

📚 Docs

</a>

</div>

<?php

$totalResources = count($resources['videos']) + count($resources['websites']) + count($resources['tools']);

echo "<p style='margin-top:20px;'>Showing $totalResources resources for: <b>$project</b></p>";

?>

<h2 class="section-title">🎥 Videos</h2>

<?php
foreach($resources['videos'] as $video){
?>

<div class="card">

<h3><?php echo $video[0]; ?></h3>

<p>🎥 Video</p>

<p><?php echo $video [2]; ?></p>

<a class="open-btn" target="_blank" href="<?php echo $video[1]; ?>">Open Resource</a>

</div>

<?php
}
?>

<h2 class="section-title">🌐 Websites</h2>

<?php
foreach($resources['websites'] as $site){ 
?>

<div class="card">

<h3><?php echo $site[0]; ?></h3>

<p>🌐 Website</p>

<p><?php echo $site[2]; ?></p>

<a class="open-btn" target="_blank" href="<?php echo $site[1]; ?>">Open Resource</a>

</div>

<?php
}
?>

<h2 class="section-title">📊 Tools / Datasets</h2>

<?php
foreach($resources['tools'] as $tool){
?>

<div class="card">

<h3><?php echo $tool[0]; ?></h3>

<p>📦 Tool</p>

<p><?php echo $tool[2]; ?></p>

<a class="open-btn" target="_blank" href="<?php echo $tool[1]; ?>">Open Resource</a>

</div>

<?php
}
?>

<?php
}
?>

<div style="margin-top:30px;">

<h3>💡 Tip of the Day</h3>

<p id="tip"></p>

</div>

</div>

</body>

</html>

<?php
