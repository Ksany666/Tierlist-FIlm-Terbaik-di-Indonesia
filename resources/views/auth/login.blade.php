<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Tierlist Film</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #141414;
            background-image: radial-gradient(#262626 1px, transparent 1px);
            background-size: 20px 20px;
        }
        .brutal-box {
            border: 3px solid #000000;
            box-shadow: 6px 6px 0px #E50914;
        }
        .brutal-input {
            border: 2px solid #000000;
            box-shadow: 3px 3px 0px #000000;
        }
        .brutal-btn {
            border: 2px solid #000000;
            box-shadow: 4px 4px 0px #000000;
        }
        .brutal-btn:hover {
            transform: translate(-2px, -2px);
            box-shadow: 6px 6px 0px #000000;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col items-center justify-center p-4">

    <!-- Header Icon -->
    <div class="text-center mb-6">
        <div class="w-16 h-16 bg-[#E50914] text-white border-3 border-black rounded-2xl mx-auto flex items-center justify-center mb-3 shadow-[4px_4px_0px_#000]">
            <i class="fa-solid fa-lock text-2xl"></i>
        </div>
        <h1 class="text-2xl font-black text-white uppercase tracking-wider">Login Admin</h1>
        <p class="text-xs text-zinc-400 mt-1">Masuk untuk mengelola Tierlist 10 Film Netflix</p>
    </div>

    <!-- Login Card -->
    <div class="brutal-box w-full max-w-md bg-zinc-900 rounded-2xl p-6 md:p-8">
        <form action="{{ route('login') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold uppercase text-zinc-300 mb-1">Alamat Email</label>
                <input type="email" name="email" required class="brutal-input w-full bg-zinc-800 text-white px-4 py-2.5 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#E50914]">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-zinc-300 mb-1">Kata Sandi</label>
                <input type="password" name="password" required class="brutal-input w-full bg-zinc-800 text-white px-4 py-2.5 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#E50914]">
            </div>

            <button type="submit" class="brutal-btn w-full bg-[#E50914] text-white font-bold py-3 px-4 rounded-xl flex items-center justify-center gap-2 mt-6 transition-all">
                <span>Masuk Dashboard</span>
                <i class="fa-solid fa-arrow-right"></i>
            </button>
        </form>
    </div>

</body>
</html>