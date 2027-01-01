<?php
session_start();
require 'C:\xampp\htdocs\ctv\includes\db.php';

//require 'C:\xampp\htdocs\ctv\login.php';
$username=$_SESSION['username'];
$userid=$_SESSION['user_id'];
$cguess=$_POST['guess'];         //current guess


$_SESSION['guess'] = $_SESSION['guess'] ?? [];
if (isset($_POST['guess'])) {
    $_SESSION['guess'][] = $_POST['guess'];
}
$guess = $_SESSION['guess'];
//$_SESSION['guess']=[];


if(!$userid){
header('location:login.php');         //if user doesnt have a userid then sends him back to loginpage
}

$query='SELECT level,score,attempts_used,vaults_opened FROM game_progress WHERE user_id=:userid';
$dba=$unganisha->prepare($query);

$dba->execute([':userid'=>$userid]);

$rows=$dba->fetch();  //fetches db rows


$levels=[
  1=>[10,4],
  2=>[50,6],
  3=>[100,7]
];
$level=$rows['level'];    
if ($rows['secret_number'] == NULL) {  
    $secretNum = random_int(1, $levels[$level][0]);
    $query = "UPDATE game_progress SET secret_number = :secret WHERE user_id = :userid";
    $stmt = $unganisha->prepare($query);
    $stmt->execute([':secret' => $secretNum, ':userid' => $userid]);
} else {
    $secretNum = $rows['secret_number'];
}
$attempts=$levels[$level][1];

if($cguess==$secretNum){
  $level++;
  $updateLvlDb= "UPDATE game_progress SET level = :level WHERE user_id = :userid";
  $dba2=$unganisha->prepare($updateLvlDb);
  $dba2->execute([':level'=>$level,':user_id'=>$userid]);
  header('location:vault-opened.php');
  
}
elseif($cguess<$secretNum){
  $high=FALSE;
}
elseif($cguess>$secretNum){
  $high=TRUE;
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Play · Crack the Vault</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <!-- PHP: protected page. Without $_SESSION['user_id'], redirect to login.php (FR8).
       If status is "won" show vault-opened; if "lost" show vault-locked (FR16). -->
  <header class="topbar">
    <a href="game.php" class="brand"><span class="brand-icon"></span>CRACK THE VAULT</a>
    <nav class="nav">
      <a href="game.php" class="active">Play</a>
      <a href="leaderboard.php">Leaderboard</a>
      <span class="user">Signed in as <strong><?php echo $username ?>!</strong></span>
      <a href="logout.php" class="btn btn-ghost btn-small">Log out</a>
    </nav>
  </header>

  <main class="container">

    <section class="page-head">
      <h1>Welcome back, <?php echo $username;?></h1>
      <!-- PHP: last_played formatted as "28 Nov 2026, 19:42".
           Before the first guess: "This is your first vault. Good luck." (FR12) -->
      <p>Last played <?php echo $rows['last_played']; ?>. Your progress has been restored.</p>
    </section>

    <!-- PHP: values from the game_progress table (FR11) -->
    <section class="stats">
      <div class="stat"><div class="label">Level</div><div class="value"><?php echo $rows['level'];?></div></div>
      <div class="stat"><div class="label">Score</div><div class="value"><?php echo $rows['score'];?></div></div>
      <div class="stat"><div class="label">Attempts left</div><div class="value"><?php echo $left;?><small> / <?php echo $allowed;?></small></div></div>
      <div class="stat"><div class="label">Vaults opened</div><div class="value"><?php echo $rows['vaults_opened'];?></div></div>
    </section>

    <div class="game-grid">

      <section class="card vault">
        <h2>Vault #<?php echo $rows['level']; ?></h2>
        <!-- PHP: range from the level settings -->
        <p class="range">The code is a whole number from <strong>1</strong> to <strong><?php echo $max;?></strong></p>

        <div class="dial">?</div>

        <!-- PHP: one pip per allowed attempt; used ones get class "used" (FR13) -->
        <p class="attempts-label"><?php echo $left." of ". $allowed ;?> attempts left</p>
        <div class="attempts" aria-hidden="true">
            <?php
              for ($i = 1; $i <= $allowed; $i++) {
                if ($i <= $used) {
              echo '<span class="pip used"></span>';
                 } else {
              echo '<span class="pip"></span>';
                }
              }
                    ?>
        </div>

        <!-- PHP: POST, then redirect back to game.php (FR15). Set max to the level's upper limit. -->
        <form class="guess-form" action="game.php" method="post">
          <input type="number" name="guess" min="1" max="100" required placeholder="Your guess" aria-label="Your guess" autofocus>
          <button type="submit" class="btn btn-primary">Try</button>
        </form>

        <!-- PHP: feedback from the last guess (FR14).
             Class "high" or "low" after a wrong guess.
             No modifier class for a rejected guess, e.g. "Enter a whole number from 1 to 100." -->
        <?php if($last>$secret){?>
          <p class="feedback high"> <?php echo $last; ?> is too high. Try a smaller number.</p>
        <?php }else{$last<$secret?> <p class="feedback low"> <?php echo $last; ?> is too low. Try a smaller number.</p><?php }?>
        
      </section>

      <aside class="card side">
        <section>
          <h3>Your guesses</h3>
          <!-- PHP: foreach over the decoded guess_history.
               With no guesses yet, show instead: <p class="empty">No guesses yet.</p> -->

          
          <ul class="history"> 
             <?php if(!$history){?>
                <p class="empty">No guesses yet.</p>
             
            <?php }foreach ($history as $trial){
                if ($trial > $secret) {
                    $tag = 'high';
                } else {
                    $tag = 'low';
                } ?>
                <li><?php echo $trial ?> <span class="tag tag-<?= $tag ?>">too <?php echo $tag ?></span></li>
              <?php } ?>
</ul>
                          
            
          </ul>
          
        </section>

        <section>
          <h3>Scoring</h3>
          <p class="empty">Opening a vault earns 100 points, plus 20 for each attempt you have not used.</p>
        </section>

        <section>
          <p class="save-note"><span class="dot"></span>Progress is saved after every guess.</p>
        </section>
      </aside>

    </div>
  </main>

  <footer class="footer">Crack the Vault · CSU/ITU07315 · Assignment I </footer>

</body>
</html>
