<?php
session_start();

if(isset($_POST['login'])){
    
    $email = $_POST['email'];
    $password = $_POST['password'];

    if($email == "harshil3328@gmail.com" && $password == "1234"){
        $_SESSION['admin'] = $email;
        header("Location: Home.php");
        exit();
    } else {
        $error = "Invalid Login";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-white flex items-center justify-center h-screen">

<div class="bg-white p-12 rounded-2xl shadow-2xl w-[550px] text-center">

    <!-- LOGO -->
    <img src="Gallery/Realty_Logo-2.png" class="w-32 mx-auto mb-4">

    <!-- TITLE -->
    <h2 class="text-3xl font-bold mb-2 text-gray-800">Admin Login</h2>

    <!-- MOTIVATION -->
    <p class="text-sm text-gray-500 mb-6">
        "Success is built on consistency and teamwork 💼✨"
    </p>

    <?php if(isset($error)){ ?>
        <p class="text-red-500 mb-3"><?php echo $error; ?></p>
    <?php } ?>

    <!-- FORM -->
    <form method="POST" class="space-y-4">

        <input type="email" name="email" placeholder="Enter Email"
            class="w-full border p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500" required>

        <input type="password" name="password" placeholder="Enter Password"
            class="w-full border p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-500" required>

        <button type="submit" name="login"
            class="w-full bg-yellow-600 text-white py-3 rounded-lg hover:bg-yellow-700 transition">
            Login
        </button>

    </form>

</div>

</body>
</html>