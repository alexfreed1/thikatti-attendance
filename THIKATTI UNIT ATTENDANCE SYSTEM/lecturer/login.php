<?php
require '../config.php';

if(isset($_POST['login_username'])){
    $u = trim($_POST['login_username']);
    $p = $_POST['login_password'];
    
    $stmt = $conn->prepare("SELECT * FROM trainers WHERE username = ?");
    $stmt->execute([$u]);
    $trainer = $stmt->fetch();
    
    if($trainer && $p === $trainer['password']){
        $_SESSION['trainer'] = $trainer;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid username or password";
    }
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Trainer Login</title><script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-gray-100 flex items-center justify-center h-screen">
  <div class="bg-white p-8 rounded shadow-md w-96">
    <div style="text-align:center; margin-bottom:20px;">
        <img src="../assets/THIKATTILOGO.jpg" alt="Logo" style="height:80px; margin:0 auto;">
    </div>
    <h2 class="text-xl font-bold mb-4 text-center">Trainer Login</h2>
    <?php if(isset($error)) echo '<p class="text-red-500 mb-4 text-sm">'.$error.'</p>'; ?>
    <form method="post">
      <div class="mb-4"><label class="block text-sm font-bold mb-2">Username</label><input type="text" name="login_username" class="w-full border p-2 rounded" required></div>
      <div class="mb-4"><label class="block text-sm font-bold mb-2">Password</label><input type="password" name="login_password" class="w-full border p-2 rounded" required></div>
      <button type="submit" class="w-full bg-blue-600 text-white p-2 rounded font-bold">Login</button>
    </form>
    <div class="mt-4 text-center"><a href="../index.php" class="text-gray-500 text-sm">Back to Home</a></div>
    <div class="mt-2 text-center">
        <p class="text-xs text-gray-400 mt-4">Demo Credentials: john/john123 or mary/mary123</p>
    </div>
  </div>
</body>
</html>
