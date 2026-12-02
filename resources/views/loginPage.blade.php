
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite('resources/css/app.css')
    <title>Document</title>
</head>
<body class=" font-[Inter]">
    <div class=" bg-[#F8FAFC] min-h-screen flex justify-center items-center">
        <div class=" w-full max-w-sm bg-white p-6 border border-slate-200 rounded-xl shadow-sm">
            <div class=" text-2xl font-semibold text-slate-900">
                Login
            </div>
            <div class=" text-sm text-slate-500 mt-1">
                Silahkan masuk ke akun anda
            </div>
        
            <form class="mt-6 flex flex-col gap-5" action="{{ route('login.post') }}" method="POST">
                @csrf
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
                
                <x-button type="submit" value="Login" variant="primary" />
            </form>
            @if ($errors->any())
                <div class="mt-4 p-3 bg-red-100 border border-red-300 text-red-700 text-sm rounded-lg">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="text-center text-sm text-slate-500 mt-5">
                Belum punya akun?
                <a href="{{ route('register') }}" class="text-blue-600 font-medium hover:underline">
                    Register
                </a>
            </div>
        </div>
    </div>
</body>
</html>