<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Order to Cash ERP</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: #0f172a; }
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-thumb { background: #334155; border-radius: 4px; }
        .card-blur { backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px); }
        .demo-row:hover { background: rgba(99,102,241,.08); }
        .demo-row { transition: background .15s; cursor: pointer; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center px-4 py-10">

    <!-- Background blobs -->
    <div class="pointer-events-none fixed inset-0 overflow-hidden">
        <div class="absolute -top-32 -left-32 w-96 h-96 bg-indigo-700/20 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-0 w-80 h-80 bg-violet-700/20 rounded-full blur-3xl"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-64 h-64 bg-indigo-600/10 rounded-full blur-3xl"></div>
    </div>

    <div class="relative z-10 w-full max-w-5xl flex flex-col lg:flex-row gap-6">

        <!-- ── LEFT: Login card ── -->
        <div class="w-full lg:w-96 shrink-0">
            <div class="bg-slate-900/80 card-blur border border-slate-700/60 rounded-2xl shadow-2xl p-8">

                <!-- Logo -->
                <div class="flex items-center space-x-3 mb-8">
                    <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center shadow-lg">
                        <i class="fa-solid fa-boxes-packing text-white text-lg"></i>
                    </div>
                    <div>
                        <div class="text-white font-extrabold text-base tracking-wide leading-tight">ORDER TO CASH</div>
                        <div class="text-indigo-400 text-[11px] font-medium">B2B ERP Selling Module</div>
                    </div>
                </div>

                <h1 class="text-xl font-bold text-white mb-1">Welcome back</h1>
                <p class="text-slate-400 text-xs mb-6">Sign in to your account to continue</p>

                <!-- Error message -->
                @if($errors->any())
                    <div class="mb-4 flex items-center space-x-2 bg-rose-500/10 border border-rose-500/30 text-rose-400 rounded-lg px-4 py-2.5 text-xs">
                        <i class="fa-solid fa-circle-exclamation shrink-0"></i>
                        <span>{{ $errors->first('email') }}</span>
                    </div>
                @endif

                @if(session('success'))
                    <div class="mb-4 flex items-center space-x-2 bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 rounded-lg px-4 py-2.5 text-xs">
                        <i class="fa-solid fa-circle-check shrink-0"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                <form action="{{ route('web.login') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1.5">Email Address</label>
                        <div class="relative">
                            <i class="fa-solid fa-envelope absolute left-3 top-1/2 -translate-y-1/2 text-slate-500 text-xs"></i>
                            <input type="email" name="email" value="{{ old('email') }}"
                                placeholder="user@nova.test" required autofocus
                                class="w-full bg-slate-800/80 border border-slate-600 text-slate-100 text-sm rounded-lg pl-9 pr-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none placeholder-slate-600 transition-colors">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-400 mb-1.5">Password</label>
                        <div class="relative">
                            <i class="fa-solid fa-lock absolute left-3 top-1/2 -translate-y-1/2 text-slate-500 text-xs"></i>
                            <input type="password" name="password" id="pwd-input"
                                placeholder="••••••••" required
                                class="w-full bg-slate-800/80 border border-slate-600 text-slate-100 text-sm rounded-lg pl-9 pr-10 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none placeholder-slate-600 transition-colors">
                            <button type="button" onclick="togglePwd()" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-500 hover:text-slate-300 transition-colors">
                                <i class="fa-solid fa-eye text-xs" id="pwd-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between">
                        <label class="flex items-center space-x-2 cursor-pointer">
                            <input type="checkbox" name="remember" class="rounded border-slate-600 bg-slate-800 text-indigo-500 focus:ring-indigo-500">
                            <span class="text-xs text-slate-400">Remember me</span>
                        </label>
                        <span class="text-xs text-slate-500">Demo: <code class="text-indigo-400">password</code></span>
                    </div>

                    <button type="submit"
                        class="w-full bg-indigo-600 hover:bg-indigo-500 active:bg-indigo-700 text-white font-semibold py-2.5 rounded-lg text-sm transition-colors shadow-lg shadow-indigo-900/40 flex items-center justify-center space-x-2">
                        <i class="fa-solid fa-right-to-bracket text-sm"></i>
                        <span>Sign In</span>
                    </button>
                </form>

                <p class="text-center text-xs text-slate-600 mt-6">Nova Distributors — Internal ERP &copy; 2026</p>
            </div>
        </div>

        <!-- ── RIGHT: Demo credentials card ── -->
        <div class="flex-1">
            <div class="bg-slate-900/70 card-blur border border-slate-700/60 rounded-2xl shadow-2xl p-6 h-full">
                <div class="flex items-center space-x-2 mb-5">
                    <i class="fa-solid fa-id-card-clip text-indigo-400"></i>
                    <h2 class="text-sm font-bold text-white">Demo Login Credentials</h2>
                    <span class="ml-auto text-[11px] bg-indigo-600/20 text-indigo-400 border border-indigo-600/30 px-2 py-0.5 rounded font-medium">Password: <code>password</code></span>
                </div>

                <!-- Gujarat company -->
                <div class="mb-4">
                    <div class="flex items-center space-x-2 mb-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0"></span>
                        <span class="text-[11px] font-bold text-emerald-400 uppercase tracking-wider">Nova Gujarat Pvt Ltd</span>
                    </div>
                    <div class="rounded-xl overflow-hidden border border-slate-700/60">
                        <table class="w-full text-xs">
                            <thead>
                                <tr class="bg-slate-800/60 text-slate-400 uppercase text-[10px] tracking-wide">
                                    <th class="py-2 px-3 text-left font-semibold">Role</th>
                                    <th class="py-2 px-3 text-left font-semibold">Email</th>
                                    <th class="py-2 px-3 text-center font-semibold">Quick Fill</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-700/40">
                                @php $gjUsers = [
                                    ['Admin',             'admin.gj@nova.test',    'bg-purple-500/10 text-purple-400 border-purple-500/30'],
                                    ['Sales Executive',   'sales.gj@nova.test',    'bg-indigo-500/10 text-indigo-400 border-indigo-500/30'],
                                    ['Sales Manager',     'salesmgr.gj@nova.test', 'bg-blue-500/10 text-blue-400 border-blue-500/30'],
                                    ['Warehouse',         'wh.gj@nova.test',       'bg-amber-500/10 text-amber-400 border-amber-500/30'],
                                    ['Accounts',          'accounts.gj@nova.test', 'bg-emerald-500/10 text-emerald-400 border-emerald-500/30'],
                                ]; @endphp
                                @foreach($gjUsers as [$role, $email, $badge])
                                <tr class="demo-row" onclick="fillCredentials('{{ $email }}')">
                                    <td class="py-2.5 px-3">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded border text-[10px] font-bold {{ $badge }}">{{ $role }}</span>
                                    </td>
                                    <td class="py-2.5 px-3 font-mono text-slate-300">{{ $email }}</td>
                                    <td class="py-2.5 px-3 text-center">
                                        <button type="button" onclick="event.stopPropagation(); fillCredentials('{{ $email }}')"
                                            class="text-slate-500 hover:text-indigo-400 transition-colors" title="Fill email">
                                            <i class="fa-solid fa-arrow-left text-[11px]"></i>
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Delhi company -->
                <div>
                    <div class="flex items-center space-x-2 mb-2">
                        <span class="w-2 h-2 rounded-full bg-blue-500 shrink-0"></span>
                        <span class="text-[11px] font-bold text-blue-400 uppercase tracking-wider">Nova Delhi Pvt Ltd</span>
                    </div>
                    <div class="rounded-xl overflow-hidden border border-slate-700/60">
                        <table class="w-full text-xs">
                            <thead>
                                <tr class="bg-slate-800/60 text-slate-400 uppercase text-[10px] tracking-wide">
                                    <th class="py-2 px-3 text-left font-semibold">Role</th>
                                    <th class="py-2 px-3 text-left font-semibold">Email</th>
                                    <th class="py-2 px-3 text-center font-semibold">Quick Fill</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-700/40">
                                @php $dlUsers = [
                                    ['Admin',           'admin.dl@nova.test', 'bg-purple-500/10 text-purple-400 border-purple-500/30'],
                                    ['Sales Executive', 'sales.dl@nova.test', 'bg-indigo-500/10 text-indigo-400 border-indigo-500/30'],
                                    ['Warehouse',       'wh.dl@nova.test',    'bg-amber-500/10 text-amber-400 border-amber-500/30'],
                                ]; @endphp
                                @foreach($dlUsers as [$role, $email, $badge])
                                <tr class="demo-row" onclick="fillCredentials('{{ $email }}')">
                                    <td class="py-2.5 px-3">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded border text-[10px] font-bold {{ $badge }}">{{ $role }}</span>
                                    </td>
                                    <td class="py-2.5 px-3 font-mono text-slate-300">{{ $email }}</td>
                                    <td class="py-2.5 px-3 text-center">
                                        <button type="button" onclick="event.stopPropagation(); fillCredentials('{{ $email }}')"
                                            class="text-slate-500 hover:text-indigo-400 transition-colors" title="Fill email">
                                            <i class="fa-solid fa-arrow-left text-[11px]"></i>
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <p class="text-[11px] text-slate-600 mt-4 flex items-center space-x-1.5">
                    <i class="fa-solid fa-circle-info text-slate-700"></i>
                    <span>Click any row to auto-fill the email. All accounts share the password <code class="text-slate-400">password</code>.</span>
                </p>
            </div>
        </div>
    </div>

    <script>
    function fillCredentials(email) {
        document.querySelector('input[name="email"]').value = email;
        document.querySelector('input[name="password"]').value = 'password';
        document.querySelector('input[name="email"]').focus();
    }
    function togglePwd() {
        var input = document.getElementById('pwd-input');
        var eye   = document.getElementById('pwd-eye');
        if (input.type === 'password') {
            input.type = 'text';
            eye.className = 'fa-solid fa-eye-slash text-xs';
        } else {
            input.type = 'password';
            eye.className = 'fa-solid fa-eye text-xs';
        }
    }
    </script>
</body>
</html>
