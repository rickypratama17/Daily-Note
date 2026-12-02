<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite('resources/css/app.css')
    <title>Register</title>
</head>
<body class="font-[Inter]">
    <div class="bg-[#F8FAFC] min-h-screen flex justify-center items-center p-4">
        <div class="w-full max-w-sm bg-white p-6 border border-slate-200 rounded-xl shadow-sm">
            <div class="text-2xl font-semibold text-slate-900">
                Register
            </div>
            <div class="text-sm text-slate-500 mt-1">
                Silahkan buat akun baru anda
            </div>

            @if ($errors->any())
                <div class="mt-4 p-3 bg-red-100 border border-red-300 text-red-700 text-sm rounded-lg">
                    {{ $errors->first() }}
                </div>
            @endif

            <form class="mt-6 flex flex-col gap-5" action="{{ route('register.post') }}" method="POST">
                @csrf
                <x-input-field 
                    label="Nama" 
                    type="text" 
                    name="name" 
                    placeholder="" 
                    required 
                />
                <x-input-field 
                    label="Email" 
                    type="email" 
                    name="email" 
                    placeholder="" 
                    required 
                />
                <x-input-field 
                    label="Password" 
                    type="password" 
                    name="password" 
                    placeholder="" 
                    required 
                />
                <x-input-field 
                    label="Konfirmasi Password" 
                    type="password" 
                    name="password_confirmation" 
                    placeholder="" 
                    required 
                />
                
                <x-button type="submit" value="Register" variant="primary" />
            </form>

            <div class="text-center text-sm text-slate-500 mt-5">
                Sudah punya akun? 
                <a href="{{ route('login') }}" class="text-blue-600 font-medium hover:underline">
                    Login
                </a>
            </div>
        </div>
    </div>
</body>
</html>
