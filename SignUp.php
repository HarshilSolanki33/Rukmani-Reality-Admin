
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inquiry</title>
    <link rel="stylesheet" href="./Stylesheet-folder/Home.css">
</head>
<body>
    <div class="flex items-center justify-center min-h-screen bg-gray-100">

<div class="bg-white p-10 rounded-2xl shadow-xl w-[400px]">

<h2 class="text-2xl font-semibold text-center mb-6">
Employee Login
</h2>

<form id="loginForm" class="space-y-4">

<div>
<label class="text-sm font-medium">Employee ID</label>
<input 
type="text" 
id="empId"
placeholder="Enter Employee ID"
class="w-full border rounded-lg px-4 py-2 mt-1 focus:ring-2 focus:ring-amber-400 outline-none">
</div>

<div>
<label class="text-sm font-medium">Password</label>
<input 
type="password" 
id="password"
placeholder="Enter Password"
class="w-full border rounded-lg px-4 py-2 mt-1 focus:ring-2 focus:ring-amber-400 outline-none">
</div>

<button class="w-full bg-amber-500 text-white py-2 rounded-lg hover:bg-amber-600">
Login
</button>

</form>

<p id="error" class="text-red-500 text-sm mt-3 hidden">
Invalid Credentials
</p>

</div>
</div>
<script src="JS-folder/Login.js"></script>
<script src="https://cdn.tailwindcss.com"></script>
<script src="JS-folder/Home.js"></script>
</body>
</html>