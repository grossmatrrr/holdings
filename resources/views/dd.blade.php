<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Admin Dashboard</title>

        <script src="https://cdn.tailwindcss.com"></script>
        <script>
          tailwind.config = { darkMode: 'class' }
        </script>
        <script src="https://unpkg.com/lucide@latest"></script>

        <style>
          :root { color-scheme: light; }
          .dark { color-scheme: dark; }
          body { font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; }
          .nav-link.active { background: rgb(239 246 255); color: rgb(37 99 235); }
          .dark .nav-link.active { background: rgb(30 58 138 / .35); color: rgb(147 197 253); }
          .nav-link.active .nav-icon { color: inherit; }
          .page { display: none; }
          .page.active { display: block; }
          .soft-shadow { box-shadow: 0 8px 30px rgba(15, 23, 42, .05); }
          .progress-track { background: rgb(226 232 240); }
          .dark .progress-track { background: rgb(51 65 85); }
          .sidebar-overlay { display: none; }
          @media (max-width: 1023px) {
            #sidebar { transform: translateX(-100%); transition: transform .25s ease; }
            #sidebar.open { transform: translateX(0); }
            .sidebar-overlay.show { display: block; }
          }
        </style>
    </head>

    <body class="bg-white dark:bg-zinc-900 text-slate-800 dark:text-slate-100">
        <div id="sidebarOverlay" class="sidebar-overlay fixed inset-0 z-30 bg-slate-950/50 lg:hidden" onclick="toggleSidebar()"></div>

        <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 flex w-72 flex-col border-r border-slate-200 bg-white px-5 py-6 dark:border-slate-800 dark:bg-black lg:translate-x-0">
          <div class="mb-9 flex items-center gap-3 px-2">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-600 text-white"><i data-lucide="layers" class="h-5 w-5"></i></div>
            <div><div class="text-lg font-bold tracking-tight">e<span class="text-blue-600">Holdings</span></div><div class="text-xs text-slate-500 dark:text-slate-400">bookListings</div></div>
            <button class="ml-auto rounded-lg p-2 text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800 lg:hidden" onclick="toggleSidebar()" aria-label="Close menu"><i data-lucide="x" class="h-5 w-5"></i></button>
          </div>

          <div class="mb-3 px-3 text-[11px] font-semibold uppercase tracking-[.15em] text-slate-400">Workspace</div>
          <nav class="space-y-1" aria-label="Main navigation">
            <button class="nav-link active flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left text-sm font-medium text-slate-600 transition hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800" data-page="dashboard"><i data-lucide="layout-dashboard" class="nav-icon h-5 w-5"></i>Dashboard</button>
            <div style="margin-top: 10rem;margin-bottom: 0.75rem;" class="mb-3 mt-8 px-3 text-[11px] font-semibold uppercase tracking-[.15em] text-slate-400">Management</div>
            <a href="/" class="nav-link flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left text-sm font-medium text-slate-600 transition hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800" data-page="dashboard"><i data-lucide="house" class="nav-icon h-5 w-5"></i>Home</a>
            <button class="nav-link flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left text-sm font-medium text-slate-600 transition hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800" data-page="users"><i data-lucide="users" class="nav-icon h-5 w-5"></i>User</button>
            <button class="nav-link flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left text-sm font-medium text-slate-600 transition hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800" data-page="settings"><i data-lucide="settings" class="nav-icon h-5 w-5"></i>Settings</button>
          </nav>

          <!-- logout menu -->
          <div style="position:fixed;bottom:1rem;margin:0 auto;width:calc(100% - 2rem);">
            <div class="flex items-center gap-2 border-t border-slate-200 px-2 pt-5 dark:border-slate-800">
              <img src="https://i.pravatar.cc/100?img=47" alt="Profile" class="h-12 w-12 rounded-full object-cover">
              <div class="min-w-0 flex-1"><div class="font-bold" style="color:goldenrod;font-size:1rem;margin-bottom:.1rem;">{!! $fetch->implode('name', '')  !!}</div></div>
              
              <div class="relative" id="profileDropdown">
                <button id="profileDropdownButton" type="button" aria-label="Profile settings"
                    aria-haspopup="true" aria-expanded="false" aria-controls="profileDropdownMenu"
                    class="rounded-lg p-2 text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800">
                    <i data-lucide="ellipsis" class="h-5 w-5"></i>
                </button>
                <div id="profileDropdownMenu" role="menu" hidden
                    class="absolute bottom-full right-0 z-50 mb-2 w-64 rounded-xl border border-slate-200 bg-white p-2 text-slate-800 shadow-lg dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
                    <div class="flex items-center gap-3 px-2 py-2">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blue-100 text-sm font-semibold text-blue-700 dark:bg-blue-950 dark:text-blue-300">
                            {{ auth()->user()->initials() }}
                        </div>
                        <div class="min-w-0">
                            <div class="truncate text-sm font-medium">{{ auth()->user()->name }}</div>
                            <div class="truncate text-xs text-slate-500 dark:text-slate-400">{{ auth()->user()->email }}</div>
                        </div>
                    </div>
                    <div class="my-1 border-t border-slate-200 dark:border-slate-700"></div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" role="menuitem" data-test="logout-button"
                            class="w-full rounded-lg px-3 py-2 text-left text-sm text-rose-600 hover:bg-rose-50 dark:text-rose-400 dark:hover:bg-slate-800">
                            <i data-lucide="log-out" class="mr-2 inline h-4 w-4"></i>{{ __('Log out') }}
                        </button>
                    </form>
                </div>
              </div>
            </div>
          </div>

        </aside>

        <main class="min-h-screen lg:ml-72">
          <header style="margin:auto 2rem; border:none;background:transparent" class="sticky top-0 z-20 border-b border-slate-200 bg-white/90 backdrop-blur dark:border-slate-800 dark:bg-slate-900/90">
            <div class="flex h-[76px] items-center gap-4">
              <button onclick="toggleSidebar()" class="rounded-lg p-2 text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800 lg:hidden" aria-label="Open menu"><i data-lucide="menu" class="h-5 w-5"></i></button>
              <!-- search bar -->
              <div class="min-w-0 flex-1">
                <div class="relative max-w-md">
                  <i data-lucide="search" class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"></i>
                  <input id="globalSearch" type="search" placeholder="Search anything..." class="w-full rounded-xl border border-slate-200 bg-slate-50 py-2.5 pl-10 pr-4 text-sm outline-none transition focus:border-blue-400 focus:ring-2 focus:ring-blue-100 dark:border-slate-700 dark:bg-slate-800 dark:focus:ring-blue-950">
                </div>
              </div>
              <!-- light/dark -->
              <button onclick="toggleTheme()" id="themeButton" class="rounded-xl border border-slate-200 p-2.5 text-slate-500 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800" aria-label="Toggle theme"><i id="themeIcon" data-lucide="moon" class="h-5 w-5"></i></button>
              <!-- notifications -->
              <button onclick="showToast('You are all caught up!')" class="relative rounded-xl border border-slate-200 p-2.5 text-slate-500 hover:bg-slate-100 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800" aria-label="Notifications"><i data-lucide="bell" class="h-5 w-5"></i><span class="absolute right-2 top-2 h-2 w-2 rounded-full bg-rose-500 ring-2 ring-white dark:ring-slate-900"></span></button>
              <!-- user profile -->
            </div>
          </header>

          <div class="px-4 py-7 sm:px-7 lg:px-9">
            <!-- DASHBOARD -->
            <section id="page-dashboard" class="page active">

                @if(count($fetch) > 0)

                    <!-- display user holdings -->
                    <div class="mb-7 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                        <div><h1 class="text-2xl font-bold tracking-tight sm:text-3xl" style="font-weight:800;color:goldenrod;">Hey, {!! $fetch->implode('name', '') !!}</h1><p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Here's what's happening with your workspace today.</p></div>
                        <!-- Create holdings button -->
                        <button onclick="openTaskModal()" class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 pt-2.5 pb-3 font-semibold text-white shadow-sm transition hover:bg-blue-700">Create Listing</button>
                    </div>

                    <div class="grid gap-5 xl:grid-cols-3">
                        <!-- grid overview -->
                        <div class="soft-shadow rounded-2xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900 xl:col-span-2">
                            <div class="mb-6 flex items-center justify-between"><div><h2 class="font-semibold">Overview</h2><p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Progress across your active holdings</p></div><button onclick="navigate('stats')" class="text-xs font-semibold text-blue-600 hover:underline">View report</button></div>
                            <div class="space-y-5">
                                <div><div class="mb-2 flex justify-between text-sm"><span class="font-medium">Website redesign</span><span class="text-slate-500">78%</span></div><div class="progress-track h-2 rounded-full"><div class="h-2 w-[78%] rounded-full bg-blue-600"></div></div></div>
                                <div><div class="mb-2 flex justify-between text-sm"><span class="font-medium">Mobile application</span><span class="text-slate-500">56%</span></div><div class="progress-track h-2 rounded-full"><div class="h-2 w-[56%] rounded-full bg-violet-500"></div></div></div>
                                <div><div class="mb-2 flex justify-between text-sm"><span class="font-medium">Marketing campaign</span><span class="text-slate-500">92%</span></div><div class="progress-track h-2 rounded-full"><div class="h-2 w-[92%] rounded-full bg-emerald-500"></div></div></div>
                            </div>
                        </div>
                        <!-- grid chart -->
                        <div class="soft-shadow rounded-2xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
                            <h2 class="font-semibold">Task distribution</h2><p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Current task status</p>
                            <div class="mx-auto my-6 flex h-40 w-40 items-center justify-center rounded-full" style="background:conic-gradient(#2563eb 0 38%,#8b5cf6 38% 67%,#f59e0b 67% 84%,#10b981 84% 100%)"><div class="flex h-28 w-28 flex-col items-center justify-center rounded-full bg-white dark:bg-slate-900"><span class="text-3xl font-bold">32</span><span class="text-xs text-slate-500">Total tasks</span></div></div>
                        </div>
                    </div>

                @else

                    <!-- if  user holdings NOT EXIST, display form -->
                    <div>You dont have any holdings.</div>
                
                @endif

            </section>

            <!-- USERS -->
            <section id="page-users" class="page">
                <div class="mb-7 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                    <div><h1 class="mt-1 text-3xl font-bold">Preferences</h1><p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Manage your profile and holdings preferences.</p></div>
                    <!-- Create holdings button -->
                    <button onclick="openTaskModal()" class="inline-flex items-center justify-end gap-2 rounded-xl bg-blue-600 px-6 pt-2.5 pb-3 font-semibold text-white shadow-sm transition hover:bg-blue-700">Edit</button>
                </div>
                
                <div class="space-y-5"><div id="profile" class="soft-shadow rounded-2xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <input value="" placeholder="Full name" type="text" class="mt-2 w-full rounded-xl border border-slate-200 bg-transparent px-3 py-2.5 font-normal outline-none focus:border-blue-500 dark:border-slate-700">
                        <input value="" placeholder="Address" type="text" class="mt-2 w-full rounded-xl border border-slate-200 bg-transparent px-3 py-2.5 font-normal outline-none focus:border-blue-500 dark:border-slate-700">
                        <input value="" placeholder="Website" type="url" class="mt-2 w-full rounded-xl border border-slate-200 bg-transparent px-3 py-2.5 font-normal outline-none focus:border-blue-500 dark:border-slate-700">
                        <input value="" placeholder="johndoe@example.com" type="email" class="mt-2 w-full rounded-xl border border-slate-200 bg-transparent px-3 py-2.5 font-normal outline-none focus:border-blue-500 dark:border-slate-700">
                        <input value="" placeholder="Mobile number" type="tel" class="mt-2 w-full rounded-xl border border-slate-200 bg-transparent px-3 py-2.5 font-normal outline-none focus:border-blue-500 dark:border-slate-700">
                        <input value="" placeholder="A brief intro about yourself" type="bio" class="mt-2 w-full rounded-xl border border-slate-200 bg-transparent px-3 py-2.5 font-normal outline-none focus:border-blue-500 dark:border-slate-700"></label>
                        <button onclick="showToast('Sure you want to save the changes?')" class="mt-5 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">Save changes</button>
                    </div>
            </section>

            <!-- SETTINGS -->
            <section id="page-settings" class="page">
              <div class="mb-7"><p class="text-sm text-slate-500 dark:text-slate-400">Management / Settings</p><h1 class="mt-1 text-3xl font-bold">Settings</h1><p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Manage your profile and workspace preferences.</p></div>
              <div class="grid gap-5 xl:grid-cols-[220px_1fr]"><div class="soft-shadow h-fit rounded-2xl border border-slate-200 bg-white p-3 dark:border-slate-800 dark:bg-slate-900"><a href="#profile" class="block rounded-lg bg-blue-50 px-3 py-2.5 text-sm font-medium text-blue-700 dark:bg-blue-950 dark:text-blue-300">Profile</a><a href="#preferences" class="block rounded-lg px-3 py-2.5 text-sm text-slate-600 hover:bg-slate-50 dark:text-slate-300 dark:hover:bg-slate-800">Preferences</a><a href="#security" class="block rounded-lg px-3 py-2.5 text-sm text-slate-600 hover:bg-slate-50 dark:text-slate-300 dark:hover:bg-slate-800">Security</a></div>
                <div class="space-y-5"><div id="profile" class="soft-shadow rounded-2xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900"><h2 class="font-semibold">Profile information</h2><p class="mb-5 mt-1 text-xs text-slate-500">Update your personal details.</p><div class="grid gap-4 sm:grid-cols-2"><label class="text-sm font-medium">Full name<input value="Miranda Smith" class="mt-2 w-full rounded-xl border border-slate-200 bg-transparent px-3 py-2.5 font-normal outline-none focus:border-blue-500 dark:border-slate-700"></label><label class="text-sm font-medium">Email address<input value="miranda@example.com" type="email" class="mt-2 w-full rounded-xl border border-slate-200 bg-transparent px-3 py-2.5 font-normal outline-none focus:border-blue-500 dark:border-slate-700"></label><label class="text-sm font-medium">Job title<input value="Lead designer" class="mt-2 w-full rounded-xl border border-slate-200 bg-transparent px-3 py-2.5 font-normal outline-none focus:border-blue-500 dark:border-slate-700"></label><label class="text-sm font-medium">Department<input value="Product & Design" class="mt-2 w-full rounded-xl border border-slate-200 bg-transparent px-3 py-2.5 font-normal outline-none focus:border-blue-500 dark:border-slate-700"></label></div><button onclick="showToast('Profile changes saved in this demo.')" class="mt-5 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">Save changes</button></div>
                <div id="preferences" class="soft-shadow rounded-2xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900"><h2 class="font-semibold">Appearance</h2><p class="mb-4 mt-1 text-xs text-slate-500">Choose how your dashboard looks.</p><div class="flex flex-wrap items-center justify-between gap-3"><div><p class="text-sm font-medium">Dark mode</p><p class="text-xs text-slate-500">Switch between light and dark themes.</p></div><button onclick="toggleTheme()" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-medium hover:bg-slate-50 dark:border-slate-700 dark:hover:bg-slate-800">Toggle theme</button></div></div>
                <div id="security" class="soft-shadow rounded-2xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900"><h2 class="font-semibold">Security</h2><p class="mb-4 mt-1 text-xs text-slate-500">Manage your account security.</p><div class="flex items-center justify-between gap-3"><div><p class="text-sm font-medium">Two-factor authentication</p><p class="text-xs text-slate-500">Add an extra layer of account protection.</p></div><span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-medium text-amber-700 dark:bg-amber-950 dark:text-amber-300">Not enabled</span></div></div></div></div>
            </section>

          </div>

          <footer style="" class="border-t border-slate-200 px-4 py-5 text-center text-xs text-slate-400 dark:border-slate-800 sm:px-7 lg:px-9">© 2026 AusbyHoldings Ltd. All rights reserved.</footer>
        </main>

        <!-- Create task modal -->
        <div id="taskModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/50 p-4">
          <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl dark:bg-slate-900">
            <div class="mb-5 flex items-center justify-between"><div><h2 class="text-lg font-bold">Add Holdings</h2><p class="text-xs text-slate-500">Add a new holding to your Listing.</p></div><button onclick="closeTaskModal()" class="rounded-lg p-2 text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800"><i data-lucide="x" class="h-5 w-5"></i></button></div>
            <form id="taskForm" class="space-y-4">
                <input type="text" name="address" id="taskName" required placeholder="Address" class="mt-2 w-full rounded-xl border border-slate-200 bg-transparent px-3 py-2.5 text-sm outline-none focus:border-blue-500 dark:border-slate-700">
                <input type="url" name="website" id="address" required placeholder="Website" class="mt-2 w-full rounded-xl border border-slate-200 bg-transparent px-3 py-2.5 text-sm outline-none focus:border-blue-500 dark:border-slate-700">
                <input type="tel" name="phone" id="phone" required placeholder="Phone Number" class="mt-2 w-full rounded-xl border border-slate-200 bg-transparent px-3 py-2.5 text-sm outline-none focus:border-blue-500 dark:border-slate-700">
                <input type="text" name="bio" id="bio" required placeholder="Bio" class="mt-2 w-full rounded-xl border border-slate-200 bg-transparent px-3 py-2.5 text-sm outline-none focus:border-blue-500 dark:border-slate-700">

                <div class="grid grid-cols-2 gap-3">
                    <div style="display:flex;justify-content:end;" class="gap-2 pt-2">
                        <button type="button" onclick="closeTaskModal()" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-medium dark:border-slate-700">Cancel</button>
                        <button type="submit" class="rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">Create task</button>
                    </div>
                </form>
          </div>
        </div>
        <div id="toast" class="fixed bottom-5 right-5 z-[60] hidden rounded-xl bg-slate-900 px-4 py-3 text-sm text-white shadow-xl"></div>

        <script>
            const pages = ['dashboard','work','plan','stats','documents','users','settings'];
            const tasks = [
              {name:'Finalize homepage design',desc:'Complete the landing page UI and responsive states.',status:'Backlog',type:'Design',due:'Dec 08',person:'Alex Morgan',avatar:12},
              {name:'Set up API endpoints',desc:'Connect the new dashboard endpoints.',status:'Backlog',type:'Development',due:'Dec 10',person:'James Wilson',avatar:11},
              {name:'Prepare campaign assets',desc:'Export the social media campaign graphics.',status:'In Progress',type:'Marketing',due:'Dec 06',person:'Annie Taylor',avatar:5},
              {name:'User testing session',desc:'Collect feedback from the beta group.',status:'In Progress',type:'Research',due:'Dec 09',person:'David Brown',avatar:60},
              {name:'Review checkout flow',desc:'Check the latest checkout experience.',status:'Review',type:'Product',due:'Dec 05',person:'Alex Morgan',avatar:12},
              {name:'Update brand guidelines',desc:'Apply the approved typography updates.',status:'Completed',type:'Design',due:'Dec 02',person:'Annie Taylor',avatar:5}
            ];
            const columns = ['Backlog','In Progress','Review','Completed'];
            const badgeStyles = {'Backlog':'bg-blue-50 text-blue-700 dark:bg-blue-950 dark:text-blue-300','In Progress':'bg-violet-50 text-violet-700 dark:bg-violet-950 dark:text-violet-300','Review':'bg-amber-50 text-amber-700 dark:bg-amber-950 dark:text-amber-300','Completed':'bg-emerald-50 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300'};
            function navigate(page) {
              if (!pages.includes(page)) return;
              document.querySelectorAll('.page').forEach(el => el.classList.remove('active'));
              document.getElementById('page-' + page).classList.add('active');
              document.querySelectorAll('.nav-link').forEach(el => el.classList.toggle('active', el.dataset.page === page));
              const titles = {dashboard:'Dashboard',work:'Work management',plan:'Project planning',stats:'Performance analytics',documents:'Documents',users:'Team members',settings:'Settings'};
              document.title = titles[page] + ' | Nexus Admin';
              if (window.innerWidth < 1024) toggleSidebar(false);
              window.scrollTo({top:0,behavior:'smooth'});
            }
            document.querySelectorAll('.nav-link').forEach(btn => btn.addEventListener('click', () => navigate(btn.dataset.page)));
            const profileDropdown = document.getElementById('profileDropdown');
            const profileDropdownButton = document.getElementById('profileDropdownButton');
            const profileDropdownMenu = document.getElementById('profileDropdownMenu');
            function setProfileDropdownOpen(open) {
              profileDropdownMenu.hidden = !open;
              profileDropdownButton.setAttribute('aria-expanded', String(open));
            }
            profileDropdownButton.addEventListener('click', () => {
              setProfileDropdownOpen(profileDropdownMenu.hidden);
            });
            document.addEventListener('click', event => {
              if (!profileDropdown.contains(event.target)) setProfileDropdownOpen(false);
            });
            document.addEventListener('keydown', event => {
              if (event.key === 'Escape') {
                setProfileDropdownOpen(false);
                profileDropdownButton.focus();
              }
            });
            function toggleSidebar(force) {
              const sidebar = document.getElementById('sidebar'), overlay = document.getElementById('sidebarOverlay');
              const open = force === undefined ? !sidebar.classList.contains('open') : force;
              sidebar.classList.toggle('open', open); overlay.classList.toggle('show', open);
            }
            function applyTheme(dark) {
              document.documentElement.classList.toggle('dark', dark);
              document.getElementById('themeIcon').setAttribute('data-lucide', dark ? 'sun' : 'moon');
              localStorage.setItem('nexus-theme', dark ? 'dark' : 'light');
              lucide.createIcons();
            }
            function toggleTheme() { applyTheme(!document.documentElement.classList.contains('dark')); }
            function showToast(message) {
              const toast = document.getElementById('toast'); toast.textContent = message; toast.classList.remove('hidden');
              clearTimeout(window.toastTimer); window.toastTimer = setTimeout(() => toast.classList.add('hidden'), 2800);
            }
            function openTaskModal() { const m=document.getElementById('taskModal'); m.classList.remove('hidden'); m.classList.add('flex'); setTimeout(()=>document.getElementById('taskName').focus(),50); }
            function closeTaskModal() { const m=document.getElementById('taskModal'); m.classList.add('hidden'); m.classList.remove('flex'); }
            function renderTasks() {
              const kanban = document.getElementById('kanban');
              kanban.innerHTML = columns.map(status => {
                const list = tasks.filter(t => t.status === status);
                return `<div class="rounded-2xl bg-slate-100/80 p-3 dark:bg-slate-900/70"><div class="mb-3 flex items-center justify-between px-1"><div class="flex items-center gap-2"><span class="font-semibold">${status}</span><span class="rounded-full bg-white px-2 py-0.5 text-xs text-slate-500 dark:bg-slate-800">${list.length}</span></div><button onclick="openTaskModal();document.getElementById('taskStatus').value='${status}'" class="rounded-lg p-1.5 text-slate-500 hover:bg-white dark:hover:bg-slate-800" aria-label="Add task"><i data-lucide="plus" class="h-4 w-4"></i></button></div>
                  <div class="space-y-3">${list.length ? list.map(t => `<article class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-800 dark:bg-slate-900"><div class="mb-2 flex items-start justify-between gap-2"><span class="text-sm font-semibold">${escapeHTML(t.name)}</span><button onclick="deleteTask(${tasks.indexOf(t)})" class="shrink-0 text-slate-400 hover:text-rose-500" aria-label="Delete task"><i data-lucide="trash-2" class="h-4 w-4"></i></button></div><p class="mb-3 text-xs leading-5 text-slate-500 dark:text-slate-400">${escapeHTML(t.desc || 'No description provided.')}</p><span class="rounded-full px-2.5 py-1 text-[11px] font-medium ${badgeStyles[t.status]}">${t.type || 'General'}</span><div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3 dark:border-slate-800"><div class="flex items-center gap-2"><img src="https://i.pravatar.cc/80?img=${t.avatar || 47}" class="h-7 w-7 rounded-full" alt=""><span class="text-xs text-slate-500">${escapeHTML(t.person || 'Unassigned')}</span></div><span class="text-xs text-slate-500">${escapeHTML(t.due || 'No due date')}</span></div><select onchange="moveTask(${tasks.indexOf(t)},this.value)" aria-label="Change task status" class="mt-3 w-full rounded-lg border border-slate-200 bg-slate-50 px-2 py-1.5 text-xs dark:border-slate-700 dark:bg-slate-800"><option ${t.status==='Backlog'?'selected':''}>Backlog</option><option ${t.status==='In Progress'?'selected':''}>In Progress</option><option ${t.status==='Review'?'selected':''}>Review</option><option ${t.status==='Completed'?'selected':''}>Completed</option></select></article>`).join('') : '<div class="rounded-xl border border-dashed border-slate-300 p-5 text-center text-xs text-slate-400 dark:border-slate-700">No tasks here yet</div>'}</div></div>`;
              }).join('');
              document.getElementById('workBadge').textContent = tasks.filter(t=>t.status!=='Completed').length;
              document.getElementById('activeTaskCount').textContent = tasks.filter(t=>t.status!=='Completed').length;
              const recent = document.getElementById('recentTasks');
              recent.innerHTML = tasks.slice(0,4).map(t => `<tr class="border-t border-slate-100 dark:border-slate-800"><td class="px-5 py-3 font-medium">${escapeHTML(t.name)}</td><td class="px-5 py-3"><div class="flex items-center gap-2"><img src="https://i.pravatar.cc/80?img=${t.avatar||47}" class="h-7 w-7 rounded-full" alt="">${escapeHTML(t.person||'Unassigned')}</div></td><td class="px-5 py-3"><span class="rounded-full px-2.5 py-1 text-xs font-medium ${badgeStyles[t.status]}">${t.status}</span></td><td class="px-5 py-3 text-slate-500">${escapeHTML(t.due||'—')}</td></tr>`).join('');
              lucide.createIcons();
            }
            function moveTask(index,status) { tasks[index].status=status; renderTasks(); showToast('Task status updated.'); }
            function deleteTask(index) { if(confirm('Delete this task?')) { tasks.splice(index,1); renderTasks(); showToast('Task deleted.'); } }
            function escapeHTML(str) { return String(str).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c])); }
            document.getElementById('taskForm').addEventListener('submit', e => {
              e.preventDefault();
              const name=document.getElementById('taskName').value.trim();
              if(!name) return;
              tasks.unshift({name,desc:document.getElementById('taskDescription').value.trim(),status:document.getElementById('taskStatus').value,type:'General',due:document.getElementById('taskDue').value || 'Not set',person:'Miranda Smith',avatar:47});
              renderTasks(); e.target.reset(); closeTaskModal(); navigate('work'); showToast('New task created.');
            });
            document.getElementById('globalSearch').addEventListener('keydown', e => {
              if(e.key==='Enter') {
                const q=e.target.value.trim().toLowerCase();
                if(!q) return;
                const match=tasks.find(t=>t.name.toLowerCase().includes(q)||t.desc.toLowerCase().includes(q));
                if(match) { navigate('work'); showToast('Found task: '+match.name); }
                else showToast('No matching task found in the task list.');
              }
            });
            document.getElementById('taskModal').addEventListener('click', e => { if(e.target.id==='taskModal') closeTaskModal(); });
            const savedTheme = localStorage.getItem('nexus-theme');
            applyTheme(savedTheme ? savedTheme === 'dark' : window.matchMedia('(prefers-color-scheme: dark)').matches);
            renderTasks();
            lucide.createIcons();
        </script>
    </body>
</html>
