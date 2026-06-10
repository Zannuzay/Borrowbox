<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Akun - BorrowBox</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center p-6 font-sans">

    <div class="bg-white p-8 rounded-3xl shadow-xl border border-slate-100 w-full max-w-2xl">
        
        <div class="text-center mb-6">
            <h2 class="text-2xl font-bold text-slate-800 tracking-tight">Pendaftaran Akun</h2>
            <p class="text-sm text-slate-400 mt-1">Silakan isi data Anda secara lengkap di bawah ini</p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-5">
            @csrf

            <div>
                <label for="name" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Nama Lengkap</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                        <i class="fa-regular fa-user"></i>
                    </span>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Contoh: Andy Wijaya" required autofocus
                        class="w-full pl-11 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition text-slate-800 placeholder-slate-300 shadow-sm text-sm">
                </div>
                @error('name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="email" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Username / Email</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                            <span class="text-sm font-medium">@</span>
                        </span>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="username@mail.com" required
                            class="w-full pl-11 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition text-slate-800 placeholder-slate-300 shadow-sm text-sm">
                    </div>
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Password</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                            <i class="fa-solid fa-lock"></i>
                        </span>
                        <input type="password" id="password" name="password" placeholder="********" required
                            class="w-full pl-11 pr-11 py-2.5 bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition text-slate-800 placeholder-slate-300 shadow-sm text-sm">
                        
                        <button type="button" onclick="togglePassword('password', 'eye_icon_pass')" class="absolute inset-y-0 right-0 flex items-center pr-4 text-slate-400 hover:text-slate-600 focus:outline-none">
                            <i id="eye_icon_pass" class="fa-regular fa-eye-slash text-sm"></i>
                        </button>
                    </div>
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Ulangi Password</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                        <i class="fa-solid fa-lock"></i>
                    </span>
                    <input type="password" id="password_confirmation" name="password_confirmation" placeholder="********" required
                        class="w-full pl-11 pr-11 py-2.5 bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition text-slate-800 placeholder-slate-300 shadow-sm text-sm">
                    
                    <button type="button" onclick="togglePassword('password_confirmation', 'eye_icon_confirm')" class="absolute inset-y-0 right-0 flex items-center pr-4 text-slate-400 hover:text-slate-600 focus:outline-none">
                        <i id="eye_icon_confirm" class="fa-regular fa-eye-slash text-sm"></i>
                    </button>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Nomor HP</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                        <i class="fa-solid fa-phone text-xs"></i>
                    </span>
                    <input type="text" placeholder="Contoh: 08123456789" class="w-full pl-11 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-1 focus:ring-slate-300 transition text-slate-800 placeholder-slate-300 shadow-sm text-sm">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Alamat Lengkap</label>
                <textarea rows="2" placeholder="Tuliskan alamat lengkap tempat tinggal Anda..." 
                    class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-1 focus:ring-slate-300 transition text-slate-800 placeholder-slate-300 shadow-sm text-sm resize-none"></textarea>
            </div>

            <div>
                <div class="flex justify-between items-center mb-1">
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider">Keterangan / Bio Singkat</label>
                    <span class="text-[10px] text-slate-400 font-medium">0 / 100</span>
                </div>
                <textarea rows="2" placeholder="Keahlian utama, cita-cita, atau deskripsi singkat diri Anda..." 
                    class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-1 focus:ring-slate-300 transition text-slate-800 placeholder-slate-300 shadow-sm text-sm resize-none"></textarea>
            </div>

            <div class="flex flex-col sm:flex-row gap-3 pt-2">
                <button type="submit" 
                    class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-xl transition duration-200 shadow-lg shadow-blue-100 flex items-center justify-center gap-2 text-sm">
                    <i class="fa-solid fa-user-plus text-xs"></i> Buat Akun
                </button>
                
                <button type="reset" 
                    class="bg-white hover:bg-slate-50 text-slate-500 font-medium py-3 px-6 border border-slate-200 rounded-xl transition text-sm flex items-center justify-center gap-2">
                    <i class="fa-solid fa-rotate-right text-xs"></i> Reset Data
                </button>
            </div>

            <div class="text-center pt-2">
                <a href="{{ route('login') }}" class="text-sm text-slate-400 hover:text-slate-600 transition">
                    Sudah punya akun? <span class="text-blue-600 font-semibold hover:underline">Masuk Sekarang</span>
                </a>
            </div>

        </form>

    </div>

    <script>
    function togglePassword(inputId, iconId) {
        const passwordInput = document.getElementById(inputId);
        const eyeIcon = document.getElementById(iconId);
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            eyeIcon.classList.remove('fa-eye-slash');
            eyeIcon.classList.add('fa-eye');
        } else {
            passwordInput.type = 'password';
            eyeIcon.classList.remove('fa-eye');
            eyeIcon.classList.add('fa-eye-slash');
        }
    }
    </script>

</body>
</html>