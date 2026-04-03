<?php
session_start();
// Jo already login hoy to direct home par
if(isset($_SESSION['admin'])){
    header("Location: Home.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Rukmani Group</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://accounts.google.com/gsi/client" async defer></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Inter', sans-serif; }
        .serif-title { font-family: 'Playfair Display', serif; }
    </style>

    <script>
        function handleCredentialResponse(response) {
            // Google mathi aavelo token response.credential ma hase
            console.log("Encoded JWT ID token: " + response.credential);
            
            // Security mate ahiya logic: 
            // Simple logic: Login success thaya pachi session set karva mate Home.php par moklo
            // (Real project ma ahiya backend verification jaruri che)
            
            alert("Google Login Successful!");
            window.location.href = "Home.php"; 
        }

        window.onload = function () {
            google.accounts.id.initialize({
                client_id: "185280678671-l4gdahs2mbaahh9lo636e6ad2kd2en6p.apps.googleusercontent.com",
                callback: handleCredentialResponse
            });
            
            // Google Button Render
            google.accounts.id.renderButton(
                document.getElementById("googleBtn"),
                { 
                    theme: "outline", 
                    size: "large", 
                    width: "320",
                    text: "signin_with",
                    shape: "rectangular"
                }
            );
        }
    </script>
</head>
<body class="bg-[#e9e4d9] flex items-center justify-center min-h-screen p-4">

    <div class="bg-white rounded-[32px] shadow-2xl flex flex-col md:flex-row overflow-hidden max-w-5xl w-full relative">
        
        <div class="w-full md:w-1/2 p-12 lg:p-16">
            <div class="mb-10">
                <img src="Gallery/Realty_Logo-2.png" alt="Logo" class="w-24 mb-6">
                <h1 class="serif-title text-[40px] text-[#1a2b3c] leading-tight mb-2">Welcome Back</h1>
                <p class="text-gray-500 font-medium text-sm">Login to continue to Admin Panel</p>
            </div>

            <form action="login_process.php" method="POST" class="space-y-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Email Address</label>
                    <input type="email" name="email" placeholder="Enter email" required
                        class="w-full px-4 py-4 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#b08d57] focus:outline-none transition-all">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                    <input type="password" name="password" placeholder="Enter password" required
                        class="w-full px-4 py-4 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#b08d57] focus:outline-none transition-all">
                </div>

                <button type="submit" name="login"
                    class="w-full bg-[#b08d57] hover:bg-[#9a7b4c] text-white font-bold py-4 rounded-xl shadow-lg transition duration-300 mt-4">
                    Login
                </button>
            </form>
        </div>

        <div class="w-full md:w-1/2 bg-[#f8f7f2] p-12 lg:p-16 flex flex-col justify-center items-center border-l border-gray-100">
            <h3 class="text-xl font-bold text-gray-800 mb-8">Or continue with</h3>
            
            <div id="googleBtn"></div>

            <p class="text-gray-400 mt-12 text-sm text-center">Fast, secure sign in for "Rukmani Realty" Staff</p>
        </div>
    </div>

</body>
</html>