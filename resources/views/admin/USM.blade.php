<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>ABTC-Insight | User &amp; System Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "surface-container-low": "#f2f4f6",
                        "surface-container-lowest": "#ffffff",
                        "surface-container-high": "#e6e8ea",
                        "primary": "#004a93",
                        "primary-container": "#0b61bb",
                        "on-surface": "#191c1e",
                        "on-surface-variant": "#414751",
                        "outline-variant": "#c1c7d3",
                        "error-container": "#ffdad6",
                        "on-error-container": "#93000a",
                    },
                    fontFamily: {
                        "body": ["Inter", "sans-serif"]
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
        }
    </style>
    <script src="{{ asset('js/sidebar-toggle.js') }}"></script>
    <script src="{{ asset('js/custom-select.js') }}" defer></script>
    <link rel="stylesheet" href="{{ asset('css/mobile.css') }}">
    <script src="{{ asset('js/mobile-nav.js') }}" defer></script>
</head>
<body class="bg-[#f7f9fb] text-on-surface min-h-screen flex">

    <!-- Sidebar Navigation -->
    <aside class="h-screen w-64 fixed left-0 top-0 bg-slate-50 dark:bg-slate-900 flex flex-col border-r border-slate-200/50 dark:border-slate-800/50 z-50">
        <div class="px-6 py-8">
            <div class="flex items-center gap-3 mb-10">
                <div class="w-10 h-10 bg-primary rounded-[1rem] flex items-center justify-center">
                    <span class="material-symbols-outlined text-white" style="font-variation-settings: 'FILL' 1;">health_and_safety</span>
                </div>
                <div>
                    <h1 class="font-black uppercase text-primary dark:text-blue-100 text-sm tracking-wider leading-none">ABTC-Insight</h1>
                </div>
            </div>
            <nav class="space-y-1">
                <a class="flex items-center gap-3 px-4 py-3 rounded-[1rem] text-slate-500 dark:text-slate-400 hover:text-blue-600 transition-all hover:bg-slate-100" href="{{ route('admin.dashboard') }}">
                    <span class="material-symbols-outlined">dashboard</span>
                    <span class="font-['Inter'] text-sm tracking-wide">Main Overview</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 rounded-[1rem] text-slate-500 dark:text-slate-400 hover:text-blue-600 transition-all hover:bg-slate-100" href="{{ route('admin.analytics') }}">
                    <span class="material-symbols-outlined">analytics</span>
                    <span class="font-['Inter'] text-sm tracking-wide">Analytics</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 rounded-[1rem] text-slate-500 dark:text-slate-400 hover:text-blue-600 transition-all hover:bg-slate-100" href="{{ route('admin.compliance') }}">
                    <span class="material-symbols-outlined">security</span>
                    <span class="font-['Inter'] text-sm tracking-wide">PEP Compliance & SMS Logs</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 rounded-[1rem] text-slate-500 dark:text-slate-400 hover:text-blue-600 transition-all hover:bg-slate-100" href="{{ route('admin.forecasting') }}">
                    <span class="material-symbols-outlined">query_stats</span>
                    <span class="font-['Inter'] text-sm tracking-wide">Forecasting & Outbreak Detection</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 rounded-[1rem] text-blue-700 dark:text-blue-400 font-bold bg-blue-50 dark:bg-blue-900/20 border-l-4 border-blue-600 translate-x-1 duration-150" href="{{ route('admin.usm') }}">
                    <span class="material-symbols-outlined">manage_accounts</span>
                    <span class="font-['Inter'] text-sm tracking-wide">User & System Management</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 rounded-[1rem] text-slate-500 dark:text-slate-400 hover:text-blue-600 transition-all hover:bg-slate-100" href="{{ route('admin.gis_map') }}">
                    <span class="material-symbols-outlined">map</span>
                    <span class="font-['Inter'] text-sm tracking-wide">Spatial Map</span>
                </a>
            </nav>
        </div>
    </aside>

    <!-- Main Content Area -->
    <main class="ml-64 flex-1 flex flex-col min-w-0">
        <header class="sticky top-0 z-40 bg-white/80 backdrop-blur-md px-8 py-3 flex justify-between items-center border-b border-slate-100">
            <div class="flex-1"></div>
            <div class="flex items-center gap-2">

                <!-- User Profile Section with Dropdown -->
                <div class="relative group cursor-pointer pl-4 border-l border-slate-200">
                    <div class="flex items-center gap-3">
                        <div class="text-right">
                            <p class="text-xs font-bold text-slate-900">{{ Auth::user()->full_name ?? 'Dr. Maria Santos' }}</p>
                            <p class="text-[10px] text-slate-500 font-medium">{{ Auth::user()->role ?? 'Health Administrator' }}</p>
                        </div>
                        <div class="w-9 h-9 rounded-full overflow-hidden ring-2 ring-slate-100 border border-slate-200">
                            <img alt="Admin Avatar" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAWLozmctqDvlYpuogkSKhuQXYqgyRVKTkvnu27_vfksbBi0fRp_28CpvFMkWokTvJIwFCvycusJ03sd70MxGv-IN-9EoSewtoGCMoJCboWhZiyXr9Zka7bBUMXl7Htj8b_rELNobmm3tu5deKHeXDYC1OZQpXtFhCTDycSm3-mjAqV-0zADcM6iNlwgsTmbuHbbvihLUWj2DhK1AdlgzJR_geD3xRe39h4TMEC10LJqKK5azvYdpi-szDRrOG0jL1N9x6qJeeLjIj9" />
                        </div>
                    </div>

                    <!-- Hover Dropdown Menu -->
                    <div class="absolute right-0 top-full pt-2 w-48 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                        <div class="bg-white rounded-xl shadow-lg border border-slate-100">
                        <div class="p-2">
                            <button type="button" onclick="openProfileModal()" class="w-full flex items-center gap-2 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50 hover:text-primary rounded-lg transition-colors text-left cursor-pointer">
                                <span class="material-symbols-outlined text-[18px]">person</span>
                                My Profile
                            </button>

                            <div class="h-px bg-slate-100 my-1"></div>

                            <!-- Secure Logout Form -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full flex items-center gap-2 px-4 py-2 text-sm text-red-600 hover:bg-red-50 rounded-lg transition-colors text-left">
                                    <span class="material-symbols-outlined text-[18px]">logout</span>
                                    Log Out
                                </button>
                            </form>
                        </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <div class="p-8 lg:p-10 space-y-8 max-w-7xl mx-auto w-full">
        
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <h2 class="text-3xl font-extrabold tracking-tight text-on-surface">System Governance</h2>
                <p class="text-on-surface-variant text-sm mt-1">Manage institutional access, security protocols, and operational database integrity.</p>
            </div>
            @if(session('success'))
                <div id="successBanner" role="status" class="transition-opacity duration-500 px-4 py-2.5 bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold rounded-xl flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px]">check_circle</span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
        </div>

        <!-- Bento Grid Layout -->
        <div class="grid grid-cols-1 xl:grid-cols-12 gap-6">
            
            <!-- Left Side: Role Stats & User List -->
            <section class="xl:col-span-8 flex flex-col gap-4 min-w-0">
                
                <!-- 4 Bento Counter Cards -->
                <div class="grid grid-cols-2 2xl:grid-cols-4 gap-4">
                    <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-100 flex items-center justify-between">
                        <div>
                            <span class="text-2xl font-black text-slate-900 block">{{ $healthWorkersCount ?? 0 }}</span>
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Health Workers</span>
                        </div>
                        <span class="material-symbols-outlined text-blue-700 text-3xl opacity-80">medical_services</span>
                    </div>

                    <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-100 flex items-center justify-between">
                        <div>
                            <span class="text-2xl font-black text-slate-900 block">{{ $bhwCount ?? 0 }}</span>
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">BHW</span>
                        </div>
                        <span class="material-symbols-outlined text-blue-700 text-3xl opacity-80">groups</span>
                    </div>

                    <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-100 flex items-center justify-between">
                        <div>
                            <span class="text-2xl font-black text-slate-900 block">{{ $staffCount ?? 0 }}</span>
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Staff</span>
                        </div>
                        <span class="material-symbols-outlined text-blue-700 text-3xl opacity-80">badge</span>
                    </div>

                    <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-100 flex items-center justify-between">
                        <div>
                            <span id="patientsCount" class="text-2xl font-black text-slate-900 block">{{ number_format($patientsCount ?? 0) }}</span>
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Patients</span>
                        </div>
                        <span class="material-symbols-outlined text-blue-700 text-3xl opacity-80">personal_injury</span>
                    </div>
                </div>

                <!-- Registered User Accounts / Patients -->
                <div class="bg-white rounded-2xl border border-slate-100 overflow-hidden shadow-sm mt-2">
                    <div class="px-6 pt-3 border-b border-slate-100 flex gap-6" role="tablist">
                        <button type="button" role="tab" id="tabUsers" aria-controls="panelUsers" aria-selected="true"
                                class="pb-3 pt-1 -mb-px border-b-2 border-transparent text-slate-400 hover:text-slate-600 aria-selected:border-blue-700 aria-selected:text-blue-700 text-xs font-black uppercase tracking-widest transition-colors">
                            Registered User Accounts
                        </button>
                        <button type="button" role="tab" id="tabPatients" aria-controls="panelPatients" aria-selected="false"
                                class="pb-3 pt-1 -mb-px border-b-2 border-transparent text-slate-400 hover:text-slate-600 aria-selected:border-blue-700 aria-selected:text-blue-700 text-xs font-black uppercase tracking-widest transition-colors">
                            Patients
                        </button>
                    </div>

                    <!-- User accounts -->
                    <div id="panelUsers" role="tabpanel" aria-labelledby="tabUsers">
                        <div class="px-6 py-3 border-b border-slate-100">
                            <div class="flex items-center bg-slate-100 rounded-xl px-3 py-2">
                                <span class="material-symbols-outlined text-slate-400 text-[18px]">search</span>
                                <input id="userSearch" type="text" aria-label="Search user accounts" placeholder="Search name, username, role or barangay..." class="bg-transparent border-none focus:ring-0 text-xs w-full py-0" />
                            </div>
                        </div>
                        <div id="userList" class="divide-y divide-slate-100 max-h-[32rem] overflow-y-auto">
                            @forelse($users ?? [] as $user)
                                @php
                                    $displayName = $user->full_name ?? $user->username ?? 'User';
                                    $initials = strtoupper(mb_substr($displayName, 0, 2));
                                    $isSelf = (int) $user->user_id === (int) Auth::id();
                                    $signIn = $lastSignIns[$user->user_id] ?? null;
                                @endphp
                                <div data-user="{{ json_encode([
                                        'id' => $user->user_id, 'username' => $user->username, 'full_name' => $user->full_name, 'role' => $user->role,
                                        'barangay' => $user->barangay_assignment, 'referrals' => (int) $user->referral_count, 'cases' => (int) $user->case_count, 'self' => $isSelf,
                                    ]) }}"
                                    data-search="{{ mb_strtolower($displayName . ' ' . $user->username . ' ' . $user->role . ' ' . $user->barangay_assignment) }}"
                                    class="flex flex-wrap items-center justify-between gap-x-4 gap-y-2 px-6 py-3.5 hover:bg-slate-50 transition-colors">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div class="w-9 h-9 shrink-0 rounded-full bg-blue-50 text-blue-700 font-bold flex items-center justify-center text-xs">
                                            {{ $initials }}
                                        </div>
                                        <div class="min-w-0">
                                            <p class="text-xs font-bold text-slate-800">{{ $displayName }}@if($isSelf) <span class="text-slate-400 font-medium">(you)</span>@endif</p>
                                            <p class="text-[11px] text-slate-400 font-medium">@<span>{{ $user->username ?? 'no-username' }}</span>
                                                &middot; {{ $signIn ? 'Last sign-in ' . \Carbon\Carbon::parse($signIn)->format('M d, Y g:i A') : 'No sign-in yet' }}</p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-2 ml-auto">
                                        @if(!empty($user->barangay_assignment))
                                            <span class="text-[10px] font-semibold text-slate-500 bg-slate-100 px-2 py-0.5 rounded">
                                                Brgy. {{ $user->barangay_assignment }}
                                            </span>
                                        @endif
                                        <span class="px-2.5 py-1 bg-slate-100 text-[10px] font-bold rounded uppercase text-slate-600">
                                            {{ $user->role }}
                                        </span>
                                        <button type="button" data-edit-user title="Edit" aria-label="Edit {{ $displayName }}" class="p-1.5 rounded-lg text-slate-400 hover:text-blue-700 hover:bg-blue-50 transition-colors">
                                            <span class="material-symbols-outlined text-[18px]">edit</span>
                                        </button>
                                        <button type="button" data-delete-user @disabled($isSelf) title="{{ $isSelf ? 'You cannot delete your own account' : 'Delete' }}" aria-label="Delete {{ $displayName }}"
                                                class="p-1.5 rounded-lg text-slate-400 enabled:hover:text-red-600 enabled:hover:bg-red-50 disabled:opacity-30 disabled:cursor-not-allowed transition-colors">
                                            <span class="material-symbols-outlined text-[18px]">delete</span>
                                        </button>
                                    </div>
                                </div>
                            @empty
                                <div class="p-6 text-center text-xs text-slate-400">No users found.</div>
                            @endforelse
                            <div id="userNoMatch" class="hidden p-6 text-center text-xs text-slate-400">No matching user accounts.</div>
                        </div>
                    </div>

                    <!-- Patients (loaded page by page) -->
                    <div id="panelPatients" role="tabpanel" aria-labelledby="tabPatients" class="hidden">
                        <div class="px-6 py-3 border-b border-slate-100">
                            <div class="flex items-center bg-slate-100 rounded-xl px-3 py-2">
                                <span class="material-symbols-outlined text-slate-400 text-[18px]">search</span>
                                <input id="patientSearch" type="text" aria-label="Search patients" placeholder="Search name, Patient ID or contact number..." class="bg-transparent border-none focus:ring-0 text-xs w-full py-0" />
                            </div>
                        </div>
                        <div id="patientList" class="divide-y divide-slate-100 max-h-[32rem] overflow-y-auto"></div>
                        <div class="px-6 py-3 border-t border-slate-100 flex items-center justify-between">
                            <p id="patientInfo" class="text-[11px] text-slate-500"></p>
                            <div class="flex items-center gap-2">
                                <button type="button" id="patientPrev" aria-label="Previous page" class="p-1.5 rounded-lg bg-slate-100 text-slate-500 hover:bg-slate-200 disabled:opacity-40 disabled:cursor-not-allowed"><span class="material-symbols-outlined text-[18px]">chevron_left</span></button>
                                <span id="patientPage" class="text-xs font-bold text-slate-600"></span>
                                <button type="button" id="patientNext" aria-label="Next page" class="p-1.5 rounded-lg bg-slate-100 text-slate-500 hover:bg-slate-200 disabled:opacity-40 disabled:cursor-not-allowed"><span class="material-symbols-outlined text-[18px]">chevron_right</span></button>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Right Side: Control Panel with "Create a New User" Button -->
            <section class="lg:col-span-4 flex flex-col gap-4">
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex flex-col gap-3">
                    
                    <!-- CREATE A NEW USER BUTTON -->
                    <button type="button" onclick="openUserModal()" 
                            class="w-full flex items-center justify-center gap-2 p-3.5 bg-blue-700 text-white rounded-xl font-bold text-sm transition-all hover:bg-blue-800 shadow-md shadow-blue-700/20 active:scale-95">
                        <span class="material-symbols-outlined text-[20px]">person_add</span>
                        <span>Create a New User</span>
                    </button>

                    <!-- Import animal bite cases from Excel -->
                    <button type="button" id="btnImport" class="w-full flex items-center justify-center gap-2 p-3.5 bg-emerald-600 text-white rounded-xl font-bold text-sm transition-all hover:bg-emerald-700 shadow-md shadow-emerald-600/20 active:scale-95">
                        <span class="material-symbols-outlined text-[20px]">upload_file</span>
                        <span>Import Bite Cases (Excel)</span>
                    </button>

                    <div class="h-px bg-slate-100 my-1"></div>

                    <!-- Manual Database Backup -->
                    <button type="button" id="btnBackup" class="w-full flex items-center gap-3 p-3.5 bg-slate-50 text-slate-700 rounded-xl font-bold text-sm transition-all hover:bg-slate-100">
                        <span class="material-symbols-outlined text-[20px] text-blue-700">cloud_upload</span>
                        <span>Manual Database Backup</span>
                    </button>

                    <!-- Configure Auto-Backup -->
                    <button type="button" id="btnAuto" class="w-full flex items-center gap-3 p-3.5 bg-slate-50 text-slate-700 rounded-xl font-bold text-sm transition-all hover:bg-slate-100">
                        <span class="material-symbols-outlined text-[20px] text-blue-700">schedule</span>
                        <span>Configure Auto-Backup</span>
                    </button>

                    <!-- System Audit Logs -->
                    <button type="button" id="btnAudit" class="w-full flex items-center gap-3 p-3.5 bg-slate-50 text-slate-700 rounded-xl font-bold text-sm transition-all hover:bg-slate-100">
                        <span class="material-symbols-outlined text-[20px] text-blue-700">history_edu</span>
                        <span>System Audit Logs</span>
                    </button>
                </div>
            </section>
        </div>

    </div>
    </main>

    <!-- Modals sit outside the content container: its space-y-8 margin would offset the fixed overlays -->
        <!-- ========================================================= -->
        <!-- POP-UP MODAL: CREATE NEW USER                             -->
        <!-- ========================================================= -->
        <div id="createUserModal" class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-50 flex items-center justify-center p-4 hidden">
            <div class="bg-white rounded-2xl max-w-md w-full shadow-2xl border border-slate-100 overflow-hidden animate-in fade-in zoom-in-95 duration-200">
                
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-blue-700">person_add</span>
                        <h3 class="font-bold text-slate-900 text-sm">Create New System User</h3>
                    </div>
                    <button type="button" onclick="closeUserModal()" class="text-slate-400 hover:text-slate-600 rounded-lg p-1">
                        <span class="material-symbols-outlined text-[20px]">close</span>
                    </button>
                </div>

                <form method="POST" action="{{ route('admin.store-user') }}" class="p-6 space-y-4">
                    @csrf

                    @if($errors->any())
                        <div role="alert" class="px-3 py-2.5 bg-red-50 border border-red-200 text-red-700 text-xs font-semibold rounded-xl space-y-1">
                            @foreach($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    <!-- Full Name -->
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Full Name</label>
                        <input type="text" name="full_name" value="{{ old('full_name') }}" required placeholder="e.g. Maria Santos, RN" 
                               class="w-full text-xs rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600 py-2.5 px-3">
                    </div>

                    <!-- Username -->
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Username</label>
                        <input type="text" name="username" value="{{ old('username') }}" required placeholder="e.g. msantos" 
                               class="w-full text-xs rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600 py-2.5 px-3">
                    </div>

                    <!-- Role -->
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Role</label>
                        <select name="role" id="userRoleSelect" onchange="toggleBarangayField(this.value)" required 
                                class="w-full text-xs rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600 py-2.5 pl-3 pr-9">
                            <option value="Staff" @selected(old('role') === 'Staff')>Staff</option>
                            <option value="Health Worker" @selected(old('role') === 'Health Worker')>Health Worker</option>
                            <option value="BHW" @selected(old('role') === 'BHW')>BHW (Barangay Health Worker)</option>
                        </select>
                    </div>

                    <!-- Barangay Assignment (Only for BHW) -->
                    <div id="barangayFieldContainer" class="hidden">
                        <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Barangay Assignment</label>
                        <input type="text" name="barangay_assignment" value="{{ old('barangay_assignment') }}" placeholder="e.g. Guadalupe, Lahug" 
                               class="w-full text-xs rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600 py-2.5 px-3">
                    </div>

                    <!-- Password -->
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Password</label>
                        <div class="relative">
                            <input type="password" name="password" required minlength="6" placeholder="Minimum 6 characters" autocomplete="new-password"
                                   class="w-full text-xs rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600 py-2.5 px-3 pr-10">
                            <button type="button" data-toggle-password aria-label="Show password" title="Show password"
                                    class="absolute inset-y-0 right-0 px-3 flex items-center text-slate-400 hover:text-slate-600">
                                <span class="material-symbols-outlined text-[18px]">visibility</span>
                            </button>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                        <button type="button" onclick="closeUserModal()" 
                                class="px-4 py-2 text-xs font-semibold text-slate-500 hover:bg-slate-100 rounded-xl transition-colors">
                            Cancel
                        </button>
                        <button type="submit" 
                                class="px-5 py-2.5 bg-blue-700 hover:bg-blue-800 text-white font-bold text-xs rounded-xl shadow-md shadow-blue-700/20">
                            Save User
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- ========================================================= -->
        <!-- SYSTEM TOOLS: BACKUP / AUTO-BACKUP / AUDIT LOGS / HEALTH   -->
        <!-- ========================================================= -->
        <div id="toolToast" role="status" class="hidden fixed bottom-6 right-8 z-[70] max-w-sm flex items-center gap-3 text-sm font-semibold pl-4 pr-2 py-3 rounded-lg shadow-lg border transition-opacity duration-300">
            <span id="toolToastIcon" class="material-symbols-outlined text-[18px]">check_circle</span>
            <span id="toolToastText" class="flex-1"></span>
            <button type="button" id="toolToastClose" aria-label="Dismiss" class="w-7 h-7 flex items-center justify-center rounded-full hover:bg-black/5 transition-colors">
                <span class="material-symbols-outlined text-[18px]">close</span>
            </button>
        </div>

        <!-- Backup -->
        <div id="backupModal" data-modal class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-50 flex items-center justify-center p-4 hidden">
            <div class="bg-white rounded-2xl max-w-xl w-full shadow-2xl border border-slate-100 overflow-hidden max-h-[88vh] flex flex-col">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-blue-700">cloud_upload</span>
                        <h3 class="font-bold text-slate-900 text-sm">Database Backup</h3>
                    </div>
                    <button type="button" data-close class="text-slate-400 hover:text-slate-600 rounded-lg p-1"><span class="material-symbols-outlined text-[20px]">close</span></button>
                </div>
                <div class="p-6 space-y-4 overflow-y-auto">
                    <p class="text-xs text-slate-500 leading-relaxed">A backup is a full copy of every table (as a .sql file) saved on the server. It includes all patient data and user password hashes, so keep downloaded files somewhere safe.</p>
                    <div id="backupList" class="space-y-2"></div>
                </div>
                <div class="px-6 py-4 border-t border-slate-100 flex items-center justify-end gap-2">
                    <button type="button" data-close class="px-4 py-2 text-xs font-semibold text-slate-500 hover:bg-slate-100 rounded-xl transition-colors">Close</button>
                    <button type="button" id="runBackup" class="px-5 py-2.5 bg-blue-700 hover:bg-blue-800 text-white font-bold text-xs rounded-xl shadow-md shadow-blue-700/20 flex items-center gap-2 disabled:opacity-60 disabled:cursor-wait">
                        <span class="material-symbols-outlined text-[16px]">cloud_upload</span><span id="runBackupLabel">Back Up Now &amp; Download</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Auto-backup -->
        <div id="autoModal" data-modal class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-50 flex items-center justify-center p-4 hidden">
            <div class="bg-white rounded-2xl max-w-md w-full shadow-2xl border border-slate-100 overflow-hidden max-h-[88vh] flex flex-col">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-blue-700">schedule</span>
                        <h3 class="font-bold text-slate-900 text-sm">Configure Auto-Backup</h3>
                    </div>
                    <button type="button" data-close class="text-slate-400 hover:text-slate-600 rounded-lg p-1"><span class="material-symbols-outlined text-[20px]">close</span></button>
                </div>
                <div class="p-6 space-y-4 overflow-y-auto">
                    <label class="flex items-center justify-between gap-3 p-3 bg-slate-50 rounded-xl cursor-pointer">
                        <span class="text-xs font-bold text-slate-700">Turn on automatic backups</span>
                        <input id="autoEnabled" type="checkbox" class="rounded text-blue-700 focus:ring-blue-600 w-5 h-5" />
                    </label>
                    <div id="autoFields" class="space-y-4">
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Frequency</label>
                                <select id="autoFrequency" class="w-full text-xs rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600 py-2.5 pl-3 pr-9">
                                    <option value="daily">Daily</option>
                                    <option value="weekly">Weekly</option>
                                </select>
                            </div>
                            <div id="autoDayBox" class="hidden">
                                <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Day</label>
                                <select id="autoDay" class="w-full text-xs rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600 py-2.5 pl-3 pr-9">
                                    <option value="0">Sunday</option><option value="1">Monday</option><option value="2">Tuesday</option><option value="3">Wednesday</option>
                                    <option value="4">Thursday</option><option value="5">Friday</option><option value="6">Saturday</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Time</label>
                                <input id="autoTime" type="time" class="w-full text-xs rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600 py-2.5 px-3" />
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Keep last</label>
                                <input id="autoKeep" type="number" min="1" max="60" class="w-full text-xs rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600 py-2.5 px-3" />
                            </div>
                        </div>
                        <p class="text-[11px] text-slate-400">Times are Asia/Manila. Only automatic backups are removed once more than "Keep last" exist; manual backups are never deleted.</p>
                    </div>
                    <div class="text-xs space-y-1.5 bg-slate-50 rounded-xl p-3">
                        <div class="flex justify-between gap-3"><span class="text-slate-500">Next run</span><span id="autoNext" class="font-bold text-slate-700 text-right">-</span></div>
                        <div class="flex justify-between gap-3"><span class="text-slate-500">Last run</span><span id="autoLast" class="font-bold text-slate-700 text-right">-</span></div>
                        <div class="flex justify-between gap-3"><span class="text-slate-500">Last result</span><span id="autoStatus" class="font-bold text-slate-700 text-right">-</span></div>
                    </div>
                    <p class="text-[11px] text-slate-500 leading-relaxed">Backups run while the scheduler is running (<code class="bg-slate-100 px-1 rounded">php artisan schedule:work</code>). If it is not running, a due backup also runs the next time an Admin opens this page.</p>
                </div>
                <div class="px-6 py-4 border-t border-slate-100 flex items-center justify-end gap-2">
                    <button type="button" data-close class="px-4 py-2 text-xs font-semibold text-slate-500 hover:bg-slate-100 rounded-xl transition-colors">Cancel</button>
                    <button type="button" id="saveAuto" class="px-5 py-2.5 bg-blue-700 hover:bg-blue-800 text-white font-bold text-xs rounded-xl shadow-md shadow-blue-700/20 disabled:opacity-60">Save Schedule</button>
                </div>
            </div>
        </div>

        <!-- Audit logs -->
        <div id="auditModal" data-modal class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-50 flex items-center justify-center p-4 hidden">
            <div class="bg-white rounded-2xl max-w-5xl w-full shadow-2xl border border-slate-100 overflow-hidden max-h-[90vh] flex flex-col">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-blue-700">history_edu</span>
                        <h3 class="font-bold text-slate-900 text-sm">System Audit Logs</h3>
                    </div>
                    <button type="button" data-close class="text-slate-400 hover:text-slate-600 rounded-lg p-1"><span class="material-symbols-outlined text-[20px]">close</span></button>
                </div>
                <div class="px-6 pt-4 flex flex-wrap items-center gap-3">
                    <div class="flex items-center bg-slate-100 rounded-xl px-3 py-2 flex-1 min-w-[220px]">
                        <span class="material-symbols-outlined text-slate-400 text-[18px]">search</span>
                        <input id="auditSearch" type="text" placeholder="Search user, role, action, details or IP..." class="bg-transparent border-none focus:ring-0 text-xs w-full py-0" />
                    </div>
                    <select id="auditCategory" class="min-w-[170px] text-xs font-semibold text-slate-700 rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600 py-2.5 pl-3 pr-10 cursor-pointer">
                        <option value="">All activity</option>
                        <option value="auth">Sign-ins</option>
                        <option value="users">User accounts</option>
                        <option value="patients">Patients</option>
                        <option value="cases">Bite cases</option>
                        <option value="referrals">BHW referrals</option>
                        <option value="sms">SMS</option>
                        <option value="reports">Reports</option>
                        <option value="backup">Backups</option>
                        <option value="forecast">Forecasts</option>
                    </select>
                    <a id="auditExport" href="#" class="px-4 py-2 text-xs font-bold text-blue-700 bg-blue-50 hover:bg-blue-100 rounded-xl flex items-center gap-1.5 transition-colors">
                        <span class="material-symbols-outlined text-[16px]">download</span> Export CSV
                    </a>
                </div>
                <div class="px-6 py-4 overflow-y-auto flex-1">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="text-[10px] uppercase tracking-widest text-slate-400 font-bold border-b border-slate-100">
                                <th class="pb-3 pr-4 whitespace-nowrap">Time</th>
                                <th class="pb-3 pr-4">User</th>
                                <th class="pb-3 pr-4 whitespace-nowrap">Action</th>
                                <th class="pb-3 pr-4">Details</th>
                                <th class="pb-3 whitespace-nowrap">IP</th>
                            </tr>
                        </thead>
                        <tbody id="auditBody" class="divide-y divide-slate-50"></tbody>
                    </table>
                </div>
                <div class="px-6 py-3 border-t border-slate-100 flex items-center justify-between">
                    <p id="auditInfo" class="text-[11px] text-slate-500"></p>
                    <div class="flex items-center gap-2">
                        <button type="button" id="auditPrev" class="p-1.5 rounded-lg bg-slate-100 text-slate-500 hover:bg-slate-200 disabled:opacity-40 disabled:cursor-not-allowed"><span class="material-symbols-outlined text-[18px]">chevron_left</span></button>
                        <span id="auditPage" class="text-xs font-bold text-slate-600"></span>
                        <button type="button" id="auditNext" class="p-1.5 rounded-lg bg-slate-100 text-slate-500 hover:bg-slate-200 disabled:opacity-40 disabled:cursor-not-allowed"><span class="material-symbols-outlined text-[18px]">chevron_right</span></button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Import animal bite cases -->
        <div id="importModal" data-modal class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-50 flex items-center justify-center p-4 hidden">
            <div class="bg-white rounded-2xl max-w-2xl w-full shadow-2xl border border-slate-100 overflow-hidden max-h-[90vh] flex flex-col">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-emerald-600">upload_file</span>
                        <h3 class="font-bold text-slate-900 text-sm">Import Animal Bite Cases</h3>
                    </div>
                    <button type="button" data-close class="text-slate-400 hover:text-slate-600 rounded-lg p-1"><span class="material-symbols-outlined text-[20px]">close</span></button>
                </div>

                <div class="p-6 space-y-4 overflow-y-auto">
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Upload an Excel (<b>.xlsx</b>) or <b>.csv</b> sheet of animal bite cases, one row per patient. Columns are found by their heading
                        (name, age, gender, birthdate, barangay, biting animal, category, 1st&ndash;3rd dose, outcome, wound, site, date of bite ...), so their order does not matter.
                        An Excel file can have several tabs (for example one per month): <b>every tab</b> that is a bite case list is imported, and other tabs (summaries, reports) are skipped.
                        Each row is saved as a full case that the analytics, forecasting and map pages use. Rows already in the system are skipped, so the same file can be imported twice safely.
                    </p>
                    <a href="{{ route('admin.system.import-cases.template') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-blue-700 hover:underline">
                        <span class="material-symbols-outlined text-[16px]">download</span> Download template
                    </a>

                    <label for="importFile" id="importDrop" class="flex flex-col items-center justify-center gap-1 border-2 border-dashed border-slate-200 hover:border-emerald-400 hover:bg-emerald-50/40 rounded-xl px-4 py-6 cursor-pointer transition-colors text-center">
                        <span class="material-symbols-outlined text-[30px] text-slate-300">description</span>
                        <span id="importFileName" class="text-xs font-bold text-slate-600">Click to choose a file (.xlsx or .csv, up to {{ round(\App\Support\BiteCaseImporter::MAX_FILE_BYTES / 1048576) }} MB)</span>
                        <input type="file" id="importFile" accept=".xlsx,.csv" class="sr-only">
                    </label>

                    <label class="flex items-start gap-2.5 cursor-pointer select-none">
                        <input type="checkbox" id="importCheckOnly" checked class="mt-0.5 w-4 h-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                        <span class="text-xs text-slate-600 leading-snug"><b>Check only</b> &ndash; read the file and show what would happen, but do not save anything. Untick it to really import.</span>
                    </label>

                    <div id="importResult" class="hidden space-y-3"></div>
                </div>

                <div class="px-6 py-4 border-t border-slate-100 flex items-center justify-end gap-2">
                    <button type="button" data-close class="px-4 py-2 text-xs font-semibold text-slate-500 hover:bg-slate-100 rounded-xl transition-colors">Close</button>
                    <button type="button" id="runImport" disabled class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow-md shadow-emerald-600/20 flex items-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed">
                        <span class="material-symbols-outlined text-[16px]" id="runImportIcon">fact_check</span><span id="runImportLabel">Check File</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Edit user account -->
        <div id="editUserModal" data-modal class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-50 flex items-center justify-center p-4 hidden">
            <div class="bg-white rounded-2xl max-w-md w-full shadow-2xl border border-slate-100 overflow-hidden max-h-[90vh] flex flex-col">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-blue-700">manage_accounts</span>
                        <h3 class="font-bold text-slate-900 text-sm">Edit User Account</h3>
                    </div>
                    <button type="button" data-close aria-label="Close" class="text-slate-400 hover:text-slate-600 rounded-lg p-1"><span class="material-symbols-outlined text-[20px]">close</span></button>
                </div>
                <form id="editUserForm" class="p-6 space-y-4 overflow-y-auto">
                    <div id="editUserError" role="alert" class="hidden px-3 py-2.5 bg-red-50 border border-red-200 text-red-700 text-xs font-semibold rounded-xl"></div>
                    <div>
                        <label for="editFullName" class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Full Name</label>
                        <input type="text" id="editFullName" required maxlength="100" class="w-full text-xs rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600 py-2.5 px-3">
                    </div>
                    <div>
                        <label for="editUsername" class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Username</label>
                        <input type="text" id="editUsername" required maxlength="50" class="w-full text-xs rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600 py-2.5 px-3">
                    </div>
                    <div>
                        <label for="editRole" class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Role</label>
                        <select id="editRole" required class="w-full text-xs rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600 py-2.5 pl-3 pr-9 disabled:bg-slate-50 disabled:text-slate-400">
                            @foreach(\App\Http\Controllers\UserManagementController::ROLES as $role)
                                <option value="{{ $role }}">{{ $role === 'BHW' ? 'BHW (Barangay Health Worker)' : $role }}</option>
                            @endforeach
                            <option value="Admin" id="editRoleAdmin" hidden>Admin</option>
                        </select>
                        <p id="editRoleNote" class="hidden text-[11px] text-slate-400 mt-1">You cannot change the role of your own account.</p>
                    </div>
                    <div id="editBarangayBox" class="hidden">
                        <label for="editBarangay" class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Barangay Assignment</label>
                        <input type="text" id="editBarangay" maxlength="100" placeholder="e.g. Guadalupe, Lahug" class="w-full text-xs rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600 py-2.5 px-3">
                    </div>
                    <div>
                        <label for="editPassword" class="block text-[11px] font-bold text-slate-600 uppercase mb-1">New Password</label>
                        <div class="relative">
                            <input type="password" id="editPassword" minlength="6" placeholder="Leave blank to keep the current password" autocomplete="new-password"
                                   class="w-full text-xs rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600 py-2.5 px-3 pr-10">
                            <button type="button" data-toggle-password aria-label="Show password" title="Show password"
                                    class="absolute inset-y-0 right-0 px-3 flex items-center text-slate-400 hover:text-slate-600">
                                <span class="material-symbols-outlined text-[18px]">visibility</span>
                            </button>
                        </div>
                    </div>
                    <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                        <button type="button" data-close class="px-4 py-2 text-xs font-semibold text-slate-500 hover:bg-slate-100 rounded-xl transition-colors">Cancel</button>
                        <button type="submit" id="editUserSave" class="px-5 py-2.5 bg-blue-700 hover:bg-blue-800 text-white font-bold text-xs rounded-xl shadow-md shadow-blue-700/20 disabled:opacity-60">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Patient record -->
        <div id="patientModal" data-modal class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-50 flex items-center justify-center p-4 hidden">
            <div class="bg-white rounded-2xl max-w-xl w-full shadow-2xl border border-slate-100 overflow-hidden max-h-[90vh] flex flex-col">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-blue-700">personal_injury</span>
                        <h3 class="font-bold text-slate-900 text-sm">Patient Record</h3>
                    </div>
                    <button type="button" data-close aria-label="Close" class="text-slate-400 hover:text-slate-600 rounded-lg p-1"><span class="material-symbols-outlined text-[20px]">close</span></button>
                </div>
                <div id="patientBody" class="p-6 space-y-4 overflow-y-auto"></div>
            </div>
        </div>

        <!-- Delete confirmation (user accounts and patients) -->
        <div id="deleteModal" data-modal class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-50 flex items-center justify-center p-4 hidden">
            <div role="alertdialog" aria-labelledby="deleteTitle" aria-describedby="deleteText" class="bg-white rounded-2xl max-w-md w-full shadow-2xl border border-slate-100 overflow-hidden">
                <div class="p-6 space-y-3">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-red-600">warning</span>
                        <h3 id="deleteTitle" class="font-bold text-slate-900 text-sm"></h3>
                    </div>
                    <p id="deleteName" class="text-sm font-bold text-slate-800 break-words"></p>
                    <p id="deleteText" class="text-xs text-slate-500 leading-relaxed"></p>
                    <p id="deleteError" role="alert" class="hidden px-3 py-2.5 bg-red-50 border border-red-200 text-red-700 text-xs font-semibold rounded-xl"></p>
                </div>
                <div class="px-6 py-4 border-t border-slate-100 flex items-center justify-end gap-2">
                    <button type="button" data-close class="px-4 py-2 text-xs font-semibold text-slate-500 hover:bg-slate-100 rounded-xl transition-colors">Cancel</button>
                    <button type="button" id="deleteConfirm" class="px-5 py-2.5 bg-red-600 hover:bg-red-700 text-white font-bold text-xs rounded-xl disabled:opacity-50 disabled:cursor-not-allowed">Delete</button>
                </div>
            </div>
        </div>

    <!-- Pop-up Modal Script -->
    <script>
        function openUserModal() {
            document.getElementById('createUserModal').classList.remove('hidden');
            document.documentElement.classList.add('overflow-hidden');
            document.body.classList.add('overflow-hidden');
        }

        function closeUserModal() {
            document.getElementById('createUserModal').classList.add('hidden');
            document.documentElement.classList.remove('overflow-hidden');
            document.body.classList.remove('overflow-hidden');
        }

        function toggleBarangayField(role) {
            const bgyContainer = document.getElementById('barangayFieldContainer');
            if (role === 'BHW') {
                bgyContainer.classList.remove('hidden');
            } else {
                bgyContainer.classList.add('hidden');
            }
        }
        toggleBarangayField(document.getElementById('userRoleSelect').value);

        // Saving failed (e.g. the username is taken): show the form again with the errors
        @if($errors->any())
            openUserModal();
        @endif

        // Eye button: show / hide the password beside it
        document.querySelectorAll('[data-toggle-password]').forEach((btn) => btn.addEventListener('click', () => {
            const input = btn.parentElement.querySelector('input');
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.querySelector('span').textContent = show ? 'visibility_off' : 'visibility';
            btn.title = show ? 'Hide password' : 'Show password';
            btn.setAttribute('aria-label', btn.title);
        }));

        // The success message fades out after 5 seconds
        const successBanner = document.getElementById('successBanner');
        if (successBanner) {
            setTimeout(() => {
                successBanner.classList.add('opacity-0');
                setTimeout(() => successBanner.remove(), 500);
            }, 5000);
        }
    </script>
    <!-- System tools: backup, auto-backup, audit logs, import -->
    <script>
        (function () {
            const URLS = {
                backups: @json(route('admin.system.backups')),
                auto: @json(route('admin.system.auto-backup')),
                audit: @json(route('admin.system.audit-logs')),
                auditExport: @json(route('admin.system.audit-logs.export')),
            };
            const CSRF = @json(csrf_token());
            const $ = (id) => document.getElementById(id);

            // ---------------------------------------------------------- helpers
            async function api(url, options = {}) {
                const res = await fetch(url, {
                    ...options,
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF, 'X-Requested-With': 'XMLHttpRequest', ...(options.headers || {}) },
                });
                let data = {};
                try { data = await res.json(); } catch (e) { /* not JSON */ }
                if (!res.ok) {
                    // 401 = not logged in any more, 419 = the page's security token expired with the session
                    if (res.status === 401 || res.status === 419) {
                        throw new Error('Your session has expired. Reload this page and log in again.');
                    }
                    const errors = data.errors ? Object.values(data.errors).flat().join(' ') : '';
                    throw new Error(errors || data.message || ('Request failed (' + res.status + ')'));
                }
                return data;
            }

            let toastTimer;
            function toast(message, ok = true) {
                const el = $('toolToast');
                el.className = 'fixed bottom-6 right-8 z-[70] max-w-sm flex items-center gap-3 text-sm font-semibold pl-4 pr-2 py-3 rounded-lg shadow-lg border transition-opacity duration-300 ' +
                    (ok ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-red-50 text-red-700 border-red-200');
                $('toolToastIcon').textContent = ok ? 'check_circle' : 'error';
                $('toolToastText').textContent = message;
                clearTimeout(toastTimer);
                toastTimer = setTimeout(() => el.classList.add('hidden'), 4000);
            }
            $('toolToastClose').addEventListener('click', () => $('toolToast').classList.add('hidden'));

            const modals = document.querySelectorAll('[data-modal]');
            // The page behind an open pop-up must not scroll
            const lockScroll = (on) => {
                document.documentElement.classList.toggle('overflow-hidden', on);
                document.body.classList.toggle('overflow-hidden', on);
            };
            const openModal = (id) => { $(id).classList.remove('hidden'); lockScroll(true); };
            const closeModals = () => { modals.forEach((m) => m.classList.add('hidden')); lockScroll(false); };
            modals.forEach((m) => {
                m.addEventListener('click', (e) => { if (e.target === m) closeModals(); });
                m.querySelectorAll('[data-close]').forEach((b) => b.addEventListener('click', closeModals));
            });
            document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeModals(); });

            const el = (tag, cls, text) => {
                const node = document.createElement(tag);
                if (cls) node.className = cls;
                if (text !== undefined) node.textContent = text;
                return node;
            };

            // ----------------------------------------------------------- backups
            function renderBackups(backups) {
                const list = $('backupList');
                list.replaceChildren();
                if (!backups.length) {
                    list.append(el('p', 'text-xs text-slate-400 text-center py-6', 'No backups yet. Use "Back Up Now" to create the first one.'));
                    return;
                }
                backups.forEach((b) => {
                    const row = el('div', 'flex items-center justify-between gap-3 bg-slate-50 rounded-xl px-4 py-3');
                    const info = el('div', 'min-w-0');
                    const name = el('p', 'text-xs font-bold text-slate-800 truncate', b.name);
                    const meta = el('p', 'text-[11px] text-slate-500', b.modified + ' · ' + b.size);
                    info.append(name, meta);
                    const side = el('div', 'flex items-center gap-2 shrink-0');
                    side.append(el('span', 'px-2 py-0.5 rounded text-[10px] font-bold uppercase ' + (b.type === 'auto' ? 'bg-violet-100 text-violet-700' : 'bg-blue-100 text-blue-700'), b.type));
                    const dl = el('a', 'p-1.5 rounded-lg text-blue-700 hover:bg-blue-50');
                    dl.href = b.download; dl.title = 'Download';
                    dl.append(el('span', 'material-symbols-outlined text-[18px]', 'download'));
                    const del = el('button', 'p-1.5 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50');
                    del.type = 'button'; del.title = 'Delete';
                    del.append(el('span', 'material-symbols-outlined text-[18px]', 'delete'));
                    let armed = false, timer;
                    del.addEventListener('click', async () => {
                        if (!armed) {
                            armed = true;
                            del.className = 'px-2 py-1 rounded-lg text-[10px] font-bold text-white bg-red-600';
                            del.textContent = 'Sure?';
                            timer = setTimeout(() => { renderBackups(backups); }, 3000);
                            return;
                        }
                        clearTimeout(timer);
                        try {
                            const data = await api(b.download, { method: 'DELETE' });
                            renderBackups(data.backups);
                            toast(data.message);
                        } catch (e) { toast(e.message, false); renderBackups(backups); }
                    });
                    side.append(dl, del);
                    row.append(info, side);
                    list.append(row);
                });
            }

            async function loadBackups() {
                $('backupList').replaceChildren(el('p', 'text-xs text-slate-400 text-center py-6', 'Loading...'));
                try { renderBackups((await api(URLS.backups)).backups); }
                catch (e) { $('backupList').replaceChildren(el('p', 'text-xs text-red-600 text-center py-6', e.message)); }
            }

            $('btnBackup').addEventListener('click', () => { openModal('backupModal'); loadBackups(); });
            $('runBackup').addEventListener('click', async () => {
                const btn = $('runBackup');
                btn.disabled = true;
                $('runBackupLabel').textContent = 'Backing up...';
                try {
                    const data = await api(URLS.backups, { method: 'POST' });
                    renderBackups(data.backups);
                    toast(data.message);
                    window.location.href = data.download;   // start the download of the new file
                } catch (e) { toast(e.message, false); }
                btn.disabled = false;
                $('runBackupLabel').textContent = 'Back Up Now & Download';
            });

            // ------------------------------------------------------- auto-backup
            const toggleDay = () => $('autoDayBox').classList.toggle('hidden', $('autoFrequency').value !== 'weekly');
            const toggleFields = () => $('autoFields').classList.toggle('opacity-50', !$('autoEnabled').checked);
            $('autoFrequency').addEventListener('change', toggleDay);
            $('autoEnabled').addEventListener('change', toggleFields);

            function fillAuto(s) {
                $('autoEnabled').checked = s.enabled;
                $('autoFrequency').value = s.frequency;
                $('autoDay').value = s.day;
                $('autoTime').value = s.time;
                $('autoKeep').value = s.keep;
                $('autoNext').textContent = s.next_run || (s.enabled ? '-' : 'Off');
                $('autoLast').textContent = s.last_run || 'Never';
                $('autoStatus').textContent = s.last_status ? (s.last_status === 'ok' ? 'Success' : s.last_status) : '-';
                $('autoStatus').className = 'font-bold text-right ' + (s.last_status && s.last_status !== 'ok' ? 'text-red-600' : 'text-slate-700');
                toggleDay(); toggleFields();
            }

            $('btnAuto').addEventListener('click', async () => {
                openModal('autoModal');
                try { fillAuto(await api(URLS.auto)); } catch (e) { toast(e.message, false); }
            });
            $('saveAuto').addEventListener('click', async () => {
                const btn = $('saveAuto');
                btn.disabled = true;
                try {
                    const data = await api(URLS.auto, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({
                            enabled: $('autoEnabled').checked,
                            frequency: $('autoFrequency').value,
                            day: Number($('autoDay').value),
                            time: $('autoTime').value,
                            keep: Number($('autoKeep').value),
                        }),
                    });
                    fillAuto(data);
                    toast(data.message);
                } catch (e) { toast(e.message, false); }
                btn.disabled = false;
            });

            // -------------------------------------------------------- audit logs
            const ACTIONS = {
                login: ['Sign-in', 'bg-emerald-100 text-emerald-700'],
                login_failed: ['Failed sign-in', 'bg-red-100 text-red-700'],
                logout: ['Sign-out', 'bg-slate-100 text-slate-600'],
                user_created: ['User created', 'bg-blue-100 text-blue-700'],
                user_updated: ['User updated', 'bg-blue-100 text-blue-700'],
                user_deleted: ['User deleted', 'bg-red-100 text-red-700'],
                patient_deleted: ['Patient deleted', 'bg-red-100 text-red-700'],
                backup_manual: ['Backup', 'bg-violet-100 text-violet-700'],
                backup_auto: ['Auto-backup', 'bg-violet-100 text-violet-700'],
                backup_failed: ['Backup failed', 'bg-red-100 text-red-700'],
                backup_deleted: ['Backup deleted', 'bg-amber-100 text-amber-700'],
                backup_downloaded: ['Backup download', 'bg-violet-100 text-violet-700'],
                backup_settings: ['Backup settings', 'bg-violet-100 text-violet-700'],
                forecast_saved: ['Forecast saved', 'bg-sky-100 text-sky-700'],
                case_discharged: ['Case discharged', 'bg-emerald-100 text-emerald-700'],
                patient_verified: ['Patient verified', 'bg-emerald-100 text-emerald-700'],
                returning_checkin: ['Patient check-in', 'bg-slate-100 text-slate-600'],
                philhealth_verified: ['PhilHealth check', 'bg-sky-100 text-sky-700'],
                queue_remove: ['No show', 'bg-amber-100 text-amber-700'],
                case_encoded: ['Case encoded', 'bg-emerald-100 text-emerald-700'],
                case_draft: ['Encoding draft', 'bg-slate-100 text-slate-600'],
                case_claimed: ['Case claimed', 'bg-blue-100 text-blue-700'],
                case_released: ['Case released', 'bg-amber-100 text-amber-700'],
                section_saved: ['Section saved', 'bg-sky-100 text-sky-700'],
                visit_finalized: ['Visit finalized', 'bg-emerald-100 text-emerald-700'],
                case_completed: ['Case completed', 'bg-emerald-100 text-emerald-700'],
                import_check: ['Import check', 'bg-slate-100 text-slate-600'],
                import_cases: ['Cases imported', 'bg-blue-100 text-blue-700'],
                referral_created: ['Referral sent', 'bg-blue-100 text-blue-700'],
                referral_printed: ['Referral print', 'bg-slate-100 text-slate-600'],
                sms_test: ['Test SMS', 'bg-sky-100 text-sky-700'],
                sms_run: ['SMS run', 'bg-sky-100 text-sky-700'],
                sms_retry: ['SMS retry', 'bg-sky-100 text-sky-700'],
                report_exported: ['Report', 'bg-violet-100 text-violet-700'],
            };
            let auditPage = 1, auditLast = 1, searchTimer;

            const auditParams = () => {
                const p = new URLSearchParams();
                if ($('auditSearch').value.trim()) p.set('q', $('auditSearch').value.trim());
                if ($('auditCategory').value) p.set('category', $('auditCategory').value);
                return p;
            };

            async function loadAudit() {
                const p = auditParams();
                $('auditExport').href = URLS.auditExport + (p.toString() ? '?' + p : '');
                p.set('page', auditPage);
                const body = $('auditBody');
                try {
                    const data = await api(URLS.audit + '?' + p);
                    auditLast = data.last_page;
                    body.replaceChildren();
                    if (!data.logs.length) {
                        const tr = el('tr'); const td = el('td', 'py-10 text-center text-xs text-slate-400', 'No activity found.');
                        td.colSpan = 5; tr.append(td); body.append(tr);
                    }
                    data.logs.forEach((l) => {
                        const tr = el('tr', 'align-top');
                        const [label, cls] = ACTIONS[l.action] || [l.action, 'bg-slate-100 text-slate-600'];
                        const badge = el('span', 'px-2 py-0.5 rounded text-[10px] font-bold whitespace-nowrap ' + cls, label);
                        const actionTd = el('td', 'py-3 pr-4'); actionTd.append(badge);
                        const userTd = el('td', 'py-3 pr-4');
                        userTd.append(el('p', 'text-xs font-bold text-slate-700', l.name || l.user));
                        if (l.role) userTd.append(el('p', 'text-[11px] text-slate-400', '@' + l.user + ' \u00b7 ' + l.role));
                        tr.append(el('td', 'py-3 pr-4 text-[11px] text-slate-500 whitespace-nowrap', l.time), userTd, actionTd,
                                  el('td', 'py-3 pr-4 text-xs text-slate-600', l.description), el('td', 'py-3 text-[11px] text-slate-400 whitespace-nowrap', l.ip || '-'));
                        body.append(tr);
                    });
                    $('auditInfo').textContent = data.total + (data.total === 1 ? ' entry' : ' entries');
                    $('auditPage').textContent = data.page + ' / ' + data.last_page;
                    $('auditPrev').disabled = data.page <= 1;
                    $('auditNext').disabled = data.page >= data.last_page;
                } catch (e) {
                    body.replaceChildren();
                    const tr = el('tr'); const td = el('td', 'py-10 text-center text-xs text-red-600', e.message);
                    td.colSpan = 5; tr.append(td); body.append(tr);
                }
            }

            $('btnAudit').addEventListener('click', () => { openModal('auditModal'); auditPage = 1; loadAudit(); });
            $('auditCategory').addEventListener('change', () => { auditPage = 1; loadAudit(); });
            $('auditSearch').addEventListener('input', () => { clearTimeout(searchTimer); searchTimer = setTimeout(() => { auditPage = 1; loadAudit(); }, 300); });
            $('auditPrev').addEventListener('click', () => { if (auditPage > 1) { auditPage--; loadAudit(); } });
            $('auditNext').addEventListener('click', () => { if (auditPage < auditLast) { auditPage++; loadAudit(); } });

            // ----------------------------------------------------- user accounts
            const USERS_URL = @json(url('/admin/system-management/users'));
            const PATIENTS_URL = @json(route('admin.patients'));
            const plural = (n, word) => Number(n).toLocaleString() + ' ' + word + (n === 1 ? '' : 's');
            const userRows = [...document.querySelectorAll('[data-user]')];
            const userOf = (btn) => JSON.parse(btn.closest('[data-user]').dataset.user);

            $('userSearch').addEventListener('input', () => {
                const terms = $('userSearch').value.toLowerCase().split(/\s+/).filter(Boolean);
                let shown = 0;
                userRows.forEach((row) => {
                    const match = terms.every((t) => row.dataset.search.includes(t));
                    row.classList.toggle('hidden', !match);
                    if (match) shown++;
                });
                $('userNoMatch').classList.toggle('hidden', shown > 0 || !userRows.length);
            });

            const syncEditBarangay = () => $('editBarangayBox').classList.toggle('hidden', $('editRole').value !== 'BHW');
            $('editRole').addEventListener('change', syncEditBarangay);
            let editing = null;
            document.querySelectorAll('[data-edit-user]').forEach((btn) => btn.addEventListener('click', () => {
                editing = userOf(btn);
                $('editFullName').value = editing.full_name;
                $('editUsername').value = editing.username;
                $('editRoleAdmin').hidden = editing.role !== 'Admin';   // nobody else can become an Admin
                $('editRole').value = editing.role;
                $('editRole').disabled = editing.self;
                $('editRoleNote').classList.toggle('hidden', !editing.self);
                $('editBarangay').value = editing.barangay || '';
                $('editPassword').value = '';
                $('editUserError').classList.add('hidden');
                syncEditBarangay();
                openModal('editUserModal');
            }));
            $('editUserForm').addEventListener('submit', async (e) => {
                e.preventDefault();
                $('editUserSave').disabled = true;
                try {
                    await api(USERS_URL + '/' + editing.id, {
                        method: 'PUT',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({
                            full_name: $('editFullName').value,
                            username: $('editUsername').value,
                            role: $('editRole').value,
                            barangay_assignment: $('editBarangay').value,
                            password: $('editPassword').value,
                        }),
                    });
                    window.location.reload();
                } catch (err) {
                    $('editUserError').textContent = err.message;
                    $('editUserError').classList.remove('hidden');
                    $('editUserSave').disabled = false;
                }
            });

            // One confirmation pop-up for both kinds of delete
            let onDelete = null;
            function askDelete({ title, name, text, blocked = false, run }) {
                closeModals();
                $('deleteTitle').textContent = title;
                $('deleteName').textContent = name;
                $('deleteText').textContent = text;
                $('deleteError').classList.add('hidden');
                $('deleteConfirm').disabled = blocked;
                onDelete = run;
                openModal('deleteModal');
            }
            $('deleteConfirm').addEventListener('click', async () => {
                $('deleteConfirm').disabled = true;
                try { await onDelete(); }
                catch (err) {
                    $('deleteError').textContent = err.message;
                    $('deleteError').classList.remove('hidden');
                    $('deleteConfirm').disabled = false;
                }
            });

            document.querySelectorAll('[data-delete-user]').forEach((btn) => btn.addEventListener('click', () => {
                const u = userOf(btn);
                const blocked = u.referrals > 0;
                askDelete({
                    title: blocked ? 'This account cannot be deleted' : 'Delete this user account?',
                    name: u.full_name + ' (@' + u.username + ')',
                    text: blocked
                        ? 'This account sent ' + plural(u.referrals, 'referral') + ', and those records need their sender. To block sign-ins, edit the account and change its password instead.'
                        : (u.cases ? plural(u.cases, 'bite case') + ' assigned to this account will no longer show who handled ' + (u.cases === 1 ? 'it' : 'them') + '; unfinished ones go back to the unclaimed pool. ' : '')
                            + 'This cannot be undone.',
                    blocked,
                    run: async () => {
                        await api(USERS_URL + '/' + u.id, { method: 'DELETE' });
                        window.location.reload();
                    },
                });
            }));

            // ---------------------------------------------------------- patients
            let patientPage = 1, patientLast = 1, patientTimer, patientRequest = 0;
            const patientUrl = (id) => PATIENTS_URL + '/' + encodeURIComponent(id);
            const iconButton = (icon, label, cls) => {
                const b = el('button', 'p-1.5 rounded-lg text-slate-400 transition-colors ' + cls);
                b.type = 'button'; b.title = label; b.setAttribute('aria-label', label);
                b.append(el('span', 'material-symbols-outlined text-[18px]', icon));
                return b;
            };

            function askDeletePatient(p) {
                askDelete({
                    title: 'Delete this patient?',
                    name: p.name + ' (' + p.id + ')',
                    text: 'This permanently deletes the patient, ' + plural(p.cases, 'bite case') + ' with all clinical records, the registrations, dose schedules and SMS logs. Reports and the map will no longer count them. This cannot be undone.',
                    run: async () => {
                        const data = await api(patientUrl(p.id), { method: 'DELETE' });
                        closeModals();
                        toast(data.message);
                        const shown = Number($('patientsCount').textContent.replace(/\D/g, ''));
                        $('patientsCount').textContent = Math.max(0, shown - 1).toLocaleString('en-US');
                        loadPatients();
                    },
                });
            }

            async function loadPatients() {
                const list = $('patientList');
                const request = ++patientRequest;   // a slow older search must not replace a newer one
                const params = new URLSearchParams({ page: patientPage, q: $('patientSearch').value.trim() });
                try {
                    const data = await api(PATIENTS_URL + '?' + params);
                    if (request !== patientRequest) return;
                    // the last patient of the last page was deleted
                    if (!data.patients.length && data.page > data.last_page) { patientPage = data.last_page; return loadPatients(); }
                    patientLast = data.last_page;
                    list.replaceChildren();
                    if (!data.patients.length) list.append(el('p', 'p-6 text-center text-xs text-slate-400', 'No patients found.'));
                    data.patients.forEach((p) => {
                        const row = el('div', 'flex flex-wrap items-center justify-between gap-x-4 gap-y-2 px-6 py-3.5 hover:bg-slate-50 transition-colors');
                        const left = el('div', 'flex items-center gap-3 min-w-0');
                        const info = el('div', 'min-w-0');
                        info.append(el('p', 'text-xs font-bold text-slate-800', p.name),
                            el('p', 'text-[11px] text-slate-500 font-medium', p.id),
                            el('p', 'text-[11px] text-slate-400 font-medium', p.age + ' yrs, ' + p.sex + ' \u00b7 Registered ' + p.registered));
                        left.append(el('div', 'w-9 h-9 shrink-0 rounded-full bg-blue-50 text-blue-700 font-bold flex items-center justify-center text-xs', p.name.slice(0, 2).toUpperCase()), info);
                        const right = el('div', 'flex items-center gap-2 ml-auto');
                        const view = iconButton('visibility', 'View ' + p.name, 'hover:text-blue-700 hover:bg-blue-50');
                        view.addEventListener('click', () => showPatient(p));
                        const del = iconButton('delete', 'Delete ' + p.name, 'hover:text-red-600 hover:bg-red-50');
                        del.addEventListener('click', () => askDeletePatient(p));
                        right.append(el('span', 'px-2.5 py-1 bg-slate-100 text-[10px] font-bold rounded uppercase text-slate-600', plural(p.cases, 'case')), view, del);
                        row.append(left, right);
                        list.append(row);
                    });
                    $('patientInfo').textContent = plural(data.total, 'patient');
                    $('patientPage').textContent = data.page + ' / ' + data.last_page;
                    $('patientPrev').disabled = data.page <= 1;
                    $('patientNext').disabled = data.page >= data.last_page;
                } catch (err) {
                    if (request === patientRequest) list.replaceChildren(el('p', 'p-6 text-center text-xs text-red-600', err.message));
                }
            }

            async function showPatient(p) {
                const body = $('patientBody');
                body.replaceChildren(el('p', 'text-xs text-slate-400 text-center py-6', 'Loading...'));
                openModal('patientModal');
                try {
                    const data = await api(patientUrl(p.id));
                    const head = el('div');
                    head.append(el('p', 'text-base font-extrabold text-slate-900', data.name), el('p', 'text-[11px] text-slate-500', data.id));
                    const grid = el('dl', 'grid grid-cols-2 gap-3');
                    Object.entries(data.details).forEach(([label, value]) => {
                        const cell = el('div', 'min-w-0');
                        cell.append(el('dt', 'text-[11px] text-slate-400', label), el('dd', 'text-xs font-bold text-slate-700 break-words', value === null || value === '' ? '-' : value));
                        grid.append(cell);
                    });
                    const cases = el('div', 'space-y-2');
                    cases.append(el('p', 'text-xs font-bold text-slate-700', 'Bite cases'));
                    if (!data.cases.length) cases.append(el('p', 'text-xs text-slate-400', 'No bite cases on record.'));
                    data.cases.forEach((c) => {
                        const row = el('div', 'flex items-center justify-between gap-3 bg-slate-50 rounded-xl px-4 py-3');
                        const info = el('div', 'min-w-0');
                        info.append(el('p', 'text-xs font-bold text-slate-800', 'Case #' + c.number + ' \u00b7 Category ' + c.category),
                            el('p', 'text-[11px] text-slate-500', c.date + ' \u00b7 ' + c.barangay + ' \u00b7 ' + (c.health_worker || 'No assigned health worker')));
                        row.append(info, el('span', 'shrink-0 px-2 py-0.5 rounded text-[10px] font-bold bg-white text-slate-600 border border-slate-200', c.outcome));
                        cases.append(row);
                    });
                    body.replaceChildren(head, grid, cases);
                } catch (err) { body.replaceChildren(el('p', 'text-xs text-red-600 text-center py-6', err.message)); }
            }

            function showTab(patients) {
                $('tabUsers').setAttribute('aria-selected', String(!patients));
                $('tabPatients').setAttribute('aria-selected', String(patients));
                $('panelUsers').classList.toggle('hidden', patients);
                $('panelPatients').classList.toggle('hidden', !patients);
                if (patients && !patientRequest) loadPatients();
            }
            $('tabUsers').addEventListener('click', () => showTab(false));
            $('tabPatients').addEventListener('click', () => showTab(true));
            $('patientSearch').addEventListener('input', () => { clearTimeout(patientTimer); patientTimer = setTimeout(() => { patientPage = 1; loadPatients(); }, 300); });
            $('patientPrev').addEventListener('click', () => { if (patientPage > 1) { patientPage--; loadPatients(); } });
            $('patientNext').addEventListener('click', () => { if (patientPage < patientLast) { patientPage++; loadPatients(); } });

            // ------------------------------------------------------ import bite cases
            const IMPORT_URL = @json(route('admin.system.import-cases'));
            const CHUNK_URL = @json(route('admin.system.import-cases.chunk'));
            const IMPORT_MAX = @json(\App\Support\BiteCaseImporter::MAX_FILE_BYTES);
            const IMPORT_CHUNK = @json(\App\Support\BiteCaseImporter::chunkBytes());   // always below the server's per-request upload limit
            const IMPORT_HINT = 'Click to choose a file (.xlsx or .csv, up to ' + Math.round(IMPORT_MAX / 1048576) + ' MB)';
            let uploaded = null;   // {file, id}: the copy already on the server (kept after "Check only", so importing needs no second upload)
            const importFile = $('importFile');
            const importCheck = $('importCheckOnly');
            const runImportBtn = $('runImport');
            const importResult = $('importResult');

            function syncImportButton() {
                const check = importCheck.checked;
                $('runImportLabel').textContent = check ? 'Check File' : 'Import Cases';
                $('runImportIcon').textContent = check ? 'fact_check' : 'upload';
                runImportBtn.disabled = !importFile.files.length;
            }
            function resetImport() {
                importFile.value = '';
                $('importFileName').textContent = IMPORT_HINT;
                importResult.classList.add('hidden');
                importResult.replaceChildren();
                importCheck.checked = true;
                uploaded = null;
                syncImportButton();
            }
            const fmt = (n) => Number(n).toLocaleString();
            const stat = (label, value, tone) => {
                const box = el('div', 'rounded-xl px-3 py-2.5 ' + tone);
                box.append(el('p', 'text-lg font-extrabold leading-none', fmt(value)), el('p', 'text-[10px] font-bold uppercase tracking-wider mt-1 opacity-80', label));
                return box;
            };
            function renderImport(r) {
                importResult.replaceChildren();
                importResult.classList.remove('hidden');

                const banner = el('div', 'rounded-xl px-4 py-3 text-xs font-bold flex items-start gap-2 ' + (r.dry_run ? 'bg-blue-50 text-blue-700' : 'bg-emerald-50 text-emerald-700'));
                banner.append(el('span', 'material-symbols-outlined text-[18px]', r.dry_run ? 'fact_check' : 'check_circle'),
                    el('span', 'leading-snug', r.dry_run
                        ? 'Check finished - nothing was saved. If the numbers look right, untick "Check only" and import.'
                        : fmt(r.imported) + ' case' + (r.imported === 1 ? '' : 's') + ' imported from ' + r.file + '.'));
                importResult.append(banner);

                const grid = el('div', 'grid grid-cols-2 sm:grid-cols-4 gap-2');
                grid.append(
                    stat(r.dry_run ? 'Ready to import' : 'Imported', r.imported, 'bg-emerald-50 text-emerald-700'),
                    stat('Already in system', r.duplicates, 'bg-slate-100 text-slate-600'),
                    stat('Skipped (problems)', r.failed, r.failed ? 'bg-red-50 text-red-700' : 'bg-slate-100 text-slate-600'),
                    stat('Rows read', r.total, 'bg-slate-100 text-slate-600'),
                );
                importResult.append(grid);

                const detail = [];
                if (r.date_from) detail.push('Bite dates from ' + r.date_from + ' to ' + r.date_to);
                detail.push(fmt(r.new_patients) + ' new patient' + (r.new_patients === 1 ? '' : 's') + (r.repeat_patients ? ', ' + fmt(r.repeat_patients) + ' repeat bite' + (r.repeat_patients === 1 ? '' : 's') + ' of existing patients' : ''));
                importResult.append(el('p', 'text-[11px] text-slate-500', detail.join(' \u00b7 ')));

                if (r.sheets && r.sheets.length > 1) {
                    const box = el('div', 'rounded-xl border border-slate-100 overflow-hidden');
                    const head = el('div', 'grid grid-cols-5 gap-2 px-4 py-2 bg-slate-50 text-[10px] font-bold text-slate-500 uppercase tracking-wider');
                    ['Tab', 'Rows', r.dry_run ? 'Ready' : 'Imported', 'Existing', 'Skipped'].forEach((t, i) => head.append(el('span', i ? 'text-right' : '', t)));
                    box.append(head);
                    const list = el('div', 'max-h-40 overflow-y-auto divide-y divide-slate-100');
                    r.sheets.forEach((s) => {
                        const line = el('div', 'grid grid-cols-5 gap-2 px-4 py-1.5 text-xs text-slate-600');
                        line.append(el('span', 'font-bold text-slate-700 truncate', s.name), el('span', 'text-right', fmt(s.total)),
                            el('span', 'text-right text-emerald-700 font-bold', fmt(s.imported)), el('span', 'text-right', fmt(s.duplicates)),
                            el('span', 'text-right ' + (s.failed ? 'text-red-600 font-bold' : ''), fmt(s.failed)));
                        list.append(line);
                    });
                    box.append(list);
                    importResult.append(box);
                }

                if (r.warnings && r.warnings.length) {
                    const box = el('div', 'rounded-xl bg-amber-50 border border-amber-100 px-4 py-3 space-y-1');
                    box.append(el('p', 'text-[11px] font-bold text-amber-700 uppercase tracking-wider', 'Notes'));
                    r.warnings.slice(0, 20).forEach((w) => box.append(el('p', 'text-xs text-amber-800 leading-snug', w)));
                    if (r.warnings.length > 20) box.append(el('p', 'text-xs text-amber-700', '... and ' + (r.warnings.length - 20) + ' more.'));
                    importResult.append(box);
                }

                if (r.error_count) {
                    const box = el('div', 'rounded-xl border border-red-100 overflow-hidden');
                    box.append(el('p', 'px-4 py-2 bg-red-50 text-[11px] font-bold text-red-700 uppercase tracking-wider',
                        'Rows skipped (' + fmt(r.error_count) + ') - fix these in the sheet and import again'));
                    const list = el('div', 'max-h-48 overflow-y-auto divide-y divide-slate-100');
                    r.errors.forEach((e) => {
                        const row = el('div', 'flex gap-3 px-4 py-2 text-xs');
                        row.append(el('span', 'font-bold text-slate-700 shrink-0 ' + (e.sheet ? 'w-28' : 'w-16'), (e.sheet ? e.sheet + ' · row ' : 'Row ') + e.row), el('span', 'text-slate-600', e.message));
                        list.append(row);
                    });
                    if (r.error_count > r.errors.length) list.append(el('p', 'px-4 py-2 text-xs text-slate-400', 'Showing the first ' + r.errors.length + ' of ' + fmt(r.error_count) + '.'));
                    box.append(list);
                    importResult.append(box);
                }
            }

            $('btnImport').addEventListener('click', () => { resetImport(); openModal('importModal'); });
            importCheck.addEventListener('change', syncImportButton);
            importFile.addEventListener('change', () => {
                const f = importFile.files[0];
                $('importFileName').textContent = f ? f.name + ' (' + (f.size / 1048576).toFixed(1) + ' MB)' : IMPORT_HINT;
                importResult.replaceChildren();
                importResult.classList.add('hidden');
                uploaded = null;
                const problem = !f ? null
                    : !/\.(xlsx|csv)$/i.test(f.name) ? '"' + f.name + '" is not an Excel (.xlsx) or .csv file. Older .xls files must be saved as .xlsx first.'
                    : f.size === 0 ? '"' + f.name + '" is empty.'
                    : f.size > IMPORT_MAX ? '"' + f.name + '" is ' + (f.size / 1048576).toFixed(1) + ' MB. The limit is ' + Math.round(IMPORT_MAX / 1048576) + ' MB - split the sheet into smaller files.'
                    : null;
                if (problem) {
                    importFile.value = '';
                    $('importFileName').textContent = IMPORT_HINT;
                    const box = el('div', 'rounded-xl px-4 py-3 text-xs font-bold bg-red-50 text-red-700 flex items-start gap-2');
                    box.append(el('span', 'material-symbols-outlined text-[18px]', 'error'), el('span', 'leading-snug', problem));
                    importResult.append(box);
                    importResult.classList.remove('hidden');
                }
                syncImportButton();
            });
            runImportBtn.addEventListener('click', async () => {
                const f = importFile.files[0];
                if (!f) return;
                const check = importCheck.checked;
                if (!check && !window.confirm('Import "' + f.name + '" into the system now?\n\nTip: run "Check only" first. A database backup beforehand is also a good idea.')) return;

                runImportBtn.disabled = true;
                importCheck.disabled = true;
                importResult.classList.add('hidden');
                try {
                    const id = await uploadFile(f);
                    const body = new FormData();
                    body.append('upload_id', id);
                    body.append('filename', f.name);
                    body.append('check_only', check ? '1' : '0');
                    $('runImportLabel').textContent = check ? 'Checking...' : 'Importing...';
                    if (!check) uploaded = null;   // the server deletes its copy after a real import
                    const data = await api(IMPORT_URL, { method: 'POST', body });
                    renderImport(data);
                    toast(check ? 'File checked - nothing was saved.' : fmt(data.imported) + ' bite cases imported.', true);
                    if (!check && data.imported) { importFile.value = ''; $('importFileName').textContent = 'Click to choose another file'; }
                } catch (e) {
                    importResult.replaceChildren();
                    const box = el('div', 'rounded-xl px-4 py-3 text-xs font-bold bg-red-50 text-red-700 flex items-start gap-2');
                    box.append(el('span', 'material-symbols-outlined text-[18px]', 'error'), el('span', 'leading-snug', e.message));
                    importResult.append(box);
                    importResult.classList.remove('hidden');
                    uploaded = null;
                }
                importCheck.disabled = false;
                syncImportButton();
            });

            // Sends the file in pieces of IMPORT_CHUNK bytes: each request stays under PHP's upload limits, whatever the file's size
            async function uploadFile(f) {
                if (uploaded && uploaded.file === f) return uploaded.id;
                const rnd = new Uint8Array(16);
                crypto.getRandomValues(rnd);
                const id = Array.from(rnd, (b) => b.toString(16).padStart(2, '0')).join('');
                let offset = 0;
                while (offset < f.size) {
                    const piece = f.slice(offset, offset + IMPORT_CHUNK);
                    const part = new FormData();
                    part.append('upload_id', id);
                    part.append('offset', String(offset));
                    part.append('chunk', piece, 'part');
                    $('runImportLabel').textContent = 'Uploading ' + Math.round(offset / f.size * 100) + '%';
                    await api(CHUNK_URL, { method: 'POST', body: part });
                    offset += piece.size;
                }
                uploaded = { file: f, id };
                return id;
            }
        })();
    </script>

                @php
            $user = Auth::user();

            // Job description per role (edit these)
            $roleDescriptions = [
                'Admin'         => 'Manages user accounts and system settings, oversees records and reports, monitors activity logs, and makes sure the system runs smoothly for all users.',
                'Staff'         => 'Handles administrative and clerical tasks, manages records and documents, assists clients, and supports the daily operations of the center.',
                'Health Worker' => 'Provides frontline health services, records and updates patient information, conducts health monitoring, and supports community health programs.',
                'BHW'           => 'Serves as the barangay-level health worker, refers patients to the center, and helps monitor the health of residents in the community.',
                'IT'            => 'Maintains the system and its database, manages technical issues and backups, and provides technical support to all users.',
            ];

            // Optional: custom description for a specific person, keyed by username
            $userDescriptions = [
                'thelmaeleccion' => 'Attending physician. Examines and treats patients, oversees health programs, and guides the health workers on patient care.',
                // 'adminusername' => 'Custom description here.',
            ];

            $jobDescription = $userDescriptions[$user->username]
                ?? $roleDescriptions[$user->role]
                ?? 'No job description available.';

            // Badge color per role
            $badgeClasses = match ($user->role) {
                'Admin'         => 'bg-violet-50 text-violet-700 ring-violet-200',
                'Staff'         => 'bg-sky-50 text-sky-700 ring-sky-200',
                'Health Worker' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
                'BHW'           => 'bg-amber-50 text-amber-700 ring-amber-200',
                'IT'            => 'bg-slate-100 text-slate-700 ring-slate-300',
                default         => 'bg-slate-100 text-slate-700 ring-slate-300',
            };
        @endphp

        <div id="profileModal"
            class="fixed inset-0 z-[100] hidden items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4 opacity-0 transition-opacity duration-200"
            onclick="if(event.target === this) closeProfileModal()">

            <div id="profileCard"
                class="bg-white w-full max-w-md rounded-2xl shadow-2xl overflow-hidden scale-95 translate-y-2 transition-all duration-200">

                <!-- Header -->
                <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
                    <h3 class="text-lg font-bold text-slate-800">My Profile</h3>
                    <button type="button" onclick="closeProfileModal()"
                            class="w-8 h-8 flex items-center justify-center rounded-full text-slate-400 hover:bg-slate-100 hover:text-slate-600 transition-colors cursor-pointer">
                        <span class="material-symbols-outlined text-[20px]">close</span>
                    </button>
                </div>

                <!-- Details -->
                <div class="p-6 space-y-3">

                    <div class="flex items-start gap-3 p-4 rounded-xl bg-slate-50 border border-slate-100">
                        <div class="w-10 h-10 shrink-0 rounded-lg bg-white shadow-sm flex items-center justify-center text-primary">
                            <span class="material-symbols-outlined text-[22px]">person</span>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Account Name</p>
                            <p class="text-sm font-semibold text-slate-800 break-words">{{ $user->full_name }}</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3 p-4 rounded-xl bg-slate-50 border border-slate-100">
                        <div class="w-10 h-10 shrink-0 rounded-lg bg-white shadow-sm flex items-center justify-center text-primary">
                            <span class="material-symbols-outlined text-[22px]">admin_panel_settings</span>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Role in the System</p>
                            <span class="mt-1 inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold ring-1 {{ $badgeClasses }}">
                                {{ $user->role }}
                            </span>
                        </div>
                    </div>

                    <div class="flex items-start gap-3 p-4 rounded-xl bg-slate-50 border border-slate-100">
                        <div class="w-10 h-10 shrink-0 rounded-lg bg-white shadow-sm flex items-center justify-center text-primary">
                            <span class="material-symbols-outlined text-[22px]">work</span>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Job Description</p>
                            <p class="text-sm text-slate-600 leading-relaxed">{{ $jobDescription }}</p>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex justify-end">
                    <button type="button" onclick="closeProfileModal()"
                            class="px-5 py-2 rounded-lg bg-primary text-white text-sm font-semibold hover:opacity-90 transition-opacity cursor-pointer">
                        Close
                    </button>
                </div>
            </div>
        </div>

        <script>
            function openProfileModal() {
                const modal = document.getElementById('profileModal');
                const card = document.getElementById('profileCard');
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                requestAnimationFrame(() => {
                    modal.classList.remove('opacity-0');
                    card.classList.remove('scale-95', 'translate-y-2');
                });
            }

            function closeProfileModal() {
                const modal = document.getElementById('profileModal');
                const card = document.getElementById('profileCard');
                modal.classList.add('opacity-0');
                card.classList.add('scale-95', 'translate-y-2');
                setTimeout(() => {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                }, 200);
            }

            document.addEventListener('keydown', e => {
                if (e.key === 'Escape') closeProfileModal();
            });
        </script>
            @include('partials.idle-timeout')
    </body>
</html>