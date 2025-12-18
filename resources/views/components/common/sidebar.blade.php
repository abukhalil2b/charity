@php
use Illuminate\Support\Facades\DB;

$loggedUser = auth()->user();

$askCount = 0;

$askCount = DB::table('ask_user_permissions')
->where('user_id', $loggedUser->id)
->whereNull('done_at')
->whereNull('rejected_at')
->count();

@endphp
<div :class="{ 'dark text-white-dark': $store.app.semidark }">
    <nav x-data="sidebar" class="sidebar fixed min-h-screen h-full top-0 bottom-0 w-[260px] shadow-[5px_0_25px_0_rgba(94,92,154,0.1)] z-50 transition-all duration-300">
        <div class="bg-white dark:bg-[#0e1726] h-full">
            <div class="flex justify-between items-center px-4 py-3">
                <a href="/" class="main-logo flex items-center shrink-0">
                    <img class="w-8 ml-[5px] flex-none" src="/assets/images/logo.svg" alt="image" />
                    <span class="text-2xl ltr:ml-1.5 rtl:mr-1.5  font-semibold  align-middle lg:inline dark:text-white-light">VRISTO</span>
                </a>
                <a href="javascript:;" class="collapse-icon w-8 h-8 rounded-full flex items-center hover:bg-gray-500/10 dark:hover:bg-dark-light/10 dark:text-white-light transition duration-300 rtl:rotate-180" @click="$store.app.toggleSidebar()">
                    <x-icon.double-arrow />
                </a>
            </div>
            <ul class="perfect-scrollbar relative font-semibold space-y-0.5 h-[calc(100vh-80px)] overflow-y-auto overflow-x-hidden  p-4 py-0" x-data="{ activeDropdown: null }">

                <li class="nav-item">
                    <ul>
                        <li class="nav-item">
                            <a href="{{ route('dashboard') }}" class="group">
                                <div class="flex items-center">
                                    <x-icon.menu />
                                    <span class="ltr:pl-3 rtl:pr-3 text-black dark:text-[#506690] dark:group-hover:text-white-dark">
                                    قائمة سير الاجراء
                                    </span>
                                </div>
                            </a>
                        </li>

                    </ul>
                </li>

                <li class="nav-item">
                    <ul>
                        <li class="nav-item">
                            <a href="{{ route('ask.index') }}" class="group">
                                <div class="flex items-center">
                                    <x-icon.menu />
                                    <span class="ltr:pl-3 rtl:pr-3 text-black dark:text-[#506690] dark:group-hover:text-white-dark">
                                    الطلبات
                                    </span>
                                    <span class="mx-2 rounded-full flex justify-center items-center border border-red-700 text-red-700 w-5 h-5">{{ $askCount }}</span>
                                </div>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item">
                    <ul>
                        <li class="nav-item">
                            <a href="{{ route('admin.ask.rejected_index') }}" class="group">
                                <div class="flex items-center">
                                    <x-icon.menu />
                                    <span class="ltr:pl-3 rtl:pr-3 text-black dark:text-[#506690] dark:group-hover:text-white-dark">
                                    الطلبات المرفوضة
                                    </span>
                                </div>
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>
</div>
<script>
    document.addEventListener("alpine:init", () => {
        Alpine.data("sidebar", () => ({
            init() {
                const selector = document.querySelector('.sidebar ul a[href="' + window.location
                    .pathname + '"]');
                if (selector) {
                    selector.classList.add('active');
                    const ul = selector.closest('ul.sub-menu');
                    if (ul) {
                        let ele = ul.closest('li.menu').querySelectorAll('.nav-link');
                        if (ele) {
                            ele = ele[0];
                            setTimeout(() => {
                                ele.click();
                            });
                        }
                    }
                }
            },
        }));
    });
</script>