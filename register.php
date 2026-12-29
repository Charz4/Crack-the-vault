<?php
$username='';
$usernameerror = false;
$passworderror = false;
require 'C:\xampp\htdocs\ctv\includes\db.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $username=$_POST['username'];
    $passwrd=$_POST['password'];
    $passwrd2=$_POST['confirm_password'];

        if(!$username || !$passwrd){
          echo "Enter required field";
          
        }

        elseif($passwrd !=$passwrd2){
          $passworderror = true;
          }

        else{
         $passwrdhashed=password_hash($passwrd,PASSWORD_DEFAULT); //hashing
        
         //name existing...
         $usernameerror=FALSE;        
         $nameexists='SELECT id from users where username= ?';
         $stmt = $unganisha->prepare($nameexists);
         $stmt->execute([$username]);

         if ($stmt->fetch()) {
            $usernameerror = TRUE;
          }
          else{

          $query="INSERT INTO users(username,password_hash) VALUES(:username, :passwrdhashed)";
        
          $idk=$unganisha->prepare($query);

          $idk->execute([
          ':username'=>$username,
          ':passwrdhashed' =>$passwrdhashed,

        ]);
            header("Location: login.php");
            exit();
        }

          }

        }


?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register · Crack the Vault</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <!-- PHP: if the user is already logged in, redirect to game.php (FR9) -->
  <header class="topbar">
    <a href="login.html" class="brand"><span class="brand-icon"></span>CRACK THE VAULT</a>
    <nav class="nav">
      <a href="login.html">Log in</a>
      <a href="register.html" class="active">Register</a>
    </nav>
  </header>

  <main class="auth-wrap">
    <div class="card auth-card">
      <div class="auth-mark" aria-hidden="true"></div>
      <h1>Join the crew</h1>
      <p class="subtitle">Create an account to start cracking vaults.</p>

      <form action="" method="post">
        <div class="field">
          <label for="username">Username</label>
          <!-- PHP: keep the typed username after a failed attempt, escaped (FR3, SR2).
               Add class "is-invalid" to the input when it has an error. -->
          <input type="text" id="username" name="username" value="<?= htmlspecialchars($username) ?>" class="is-invalid" required minlength="3" maxlength="20" autocomplete="username">
          <div class="hint">3 to 20 characters: letters, digits or underscore.</div>
          <!-- PHP: field error, shown only when this field fails validation (FR2, FR3) -->
          <?php if ($usernameerror): ?>
              <div class="field-error">That username is already taken.</div>
            <?php endif; ?>
        </div>

        <div class="field">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" required minlength="6" autocomplete="new-password">
          <div class="hint">At least 6 characters.</div>
        </div>

        <div class="field">
          <label for="confirm_password">Confirm password</label>
          <input type="password" id="confirm_password" name="confirm_password" class="is-invalid" required minlength="6" autocomplete="new-password">
          <?php if($passworderror){ ?>
          <div class="field-error">Passwords do not match.</div>
          <?php }?>
        </div>

        <button type="submit" class="btn btn-primary btn-block">Create account</button>
      </form>

      <p class="auth-footer">Already have an account? <a href="login.php">Log in</a></p>
    </div>
  </main>

  <footer class="footer">Crack the Vault · CSU/ITU07315 · Assignment I</footer>

</body>
</html>

