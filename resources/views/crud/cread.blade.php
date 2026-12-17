<x-layouts::app :title="__('Dashboard')">

    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <!-- Dashboard content goes here -->
        <div class="relative h-full flex-1 overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 bg-black/5 dark:bg-[#161615]">
            <x-placeholder-pattern class="pointer-events-none absolute inset-0 size-full stroke-gray-900/20 dark:stroke-neutral-100/20" />

            <div class="flex items-center justify-center w-full transition-opacity opacity-100 duration-750 lg:grow starting:opacity-0">

                @if(count($fetch) > 0)
                    <!-- display user holdings -->
                    <main style="margin-top:11vh;" class="flex max-w-[340px] w-full flex-col-reverse lg:max-w-4xl lg:flex-row px-6">
                        <div class="text-[20px] leading-[20px] flex-1 p-3 pb-6 lg:p-10 bg-white dark:bg-[#161615] dark:text-[#EDEDEC]">
                            <h1 style="font-weight:900;font-size:3rem;margin-bottom:2rem;">{!! $fetch->implode('name', '<br>') !!}</h1>
                            <ul class="flex flex-col mb-4 lg:mb-6">
                                <li class="flex items-center gap-4 py-2 relative before:border-l before:border-[#e3e3e0] dark:before:border-[#3E3E3A] before:top-1/2 before:bottom-0 before:left-[0.4rem] before:absolute">
                                    <span class="relative py-1 bg-white dark:bg-[#161615]">
                                        <span class="flex items-center justify-center rounded-full bg-[#FDFDFC] dark:bg-[#161615] shadow-[0px_0px_1px_0px_rgba(0,0,0,0.03),0px_1px_2px_0px_rgba(0,0,0,0.06)] w-3.5 h-3.5 border dark:border-[#3E3E3A] border-[#e3e3e0]">
                                            <span class="rounded-full bg-[#dbdbd7] dark:bg-[#3E3E3A] w-1.5 h-1.5"></span>
                                        </span>
                                    </span>
                                    <span>
                                        Address
                                        <a href="" class="inline-flex items-center space-x-1 font-medium underline underline-offset-4 text-[#f53003] dark:text-[#FF4433] ms-1">
                                            <span>{!! $fetch->implode('address', '') !!}</span>
                                            <svg
                                                width="10"
                                                height="11"
                                                viewBox="0 0 10 11"
                                                fill="none"
                                                xmlns="http://www.w3.org/2000/svg"
                                                class="w-2.5 h-2.5"
                                            >
                                                <path
                                                    d="M7.70833 6.95834V2.79167H3.54167M2.5 8L7.5 3.00001"
                                                    stroke="currentColor"
                                                    stroke-linecap="square"
                                                />
                                            </svg>
                                        </a>
                                    </span>
                                </li>
                                <li class="flex items-center gap-4 py-2 relative before:border-l before:border-[#e3e3e0] dark:before:border-[#3E3E3A] before:bottom-1/2 before:top-0 before:start-[0.4rem] before:absolute">
                                    <span class="relative py-1 bg-white dark:bg-[#161615]">
                                        <span class="flex items-center justify-center rounded-full bg-[#FDFDFC] dark:bg-[#161615] shadow-[0px_0px_1px_0px_rgba(0,0,0,0.03),0px_1px_2px_0px_rgba(0,0,0,0.06)] w-3.5 h-3.5 border dark:border-[#3E3E3A] border-[#e3e3e0]">
                                            <span class="rounded-full bg-[#dbdbd7] dark:bg-[#3E3E3A] w-1.5 h-1.5"></span>
                                        </span>
                                    </span>
                                    <span>
                                        Website
                                        <a href="" class="inline-flex items-center space-x-1 font-medium underline underline-offset-4 text-[#f53003] dark:text-[#FF4433] ms-1">
                                            <span>{!! $fetch->implode('website', '') !!}</span>
                                            <svg
                                                width="10"
                                                height="11"
                                                viewBox="0 0 10 11"
                                                fill="none"
                                                xmlns="http://www.w3.org/2000/svg"
                                                class="w-2.5 h-2.5"
                                            >
                                                <path
                                                    d="M7.70833 6.95834V2.79167H3.54167M2.5 8L7.5 3.00001"
                                                    stroke="currentColor"
                                                    stroke-linecap="square"
                                                />
                                            </svg>
                                        </a>
                                    </span>
                                </li>
                                <li class="flex items-center gap-4 py-2 relative before:border-l before:border-[#e3e3e0] dark:before:border-[#3E3E3A] before:bottom-1/2 before:top-0 before:start-[0.4rem] before:absolute">
                                    <span class="relative py-1 bg-white dark:bg-[#161615]">
                                        <span class="flex items-center justify-center rounded-full bg-[#FDFDFC] dark:bg-[#161615] shadow-[0px_0px_1px_0px_rgba(0,0,0,0.03),0px_1px_2px_0px_rgba(0,0,0,0.06)] w-3.5 h-3.5 border dark:border-[#3E3E3A] border-[#e3e3e0]">
                                            <span class="rounded-full bg-[#dbdbd7] dark:bg-[#3E3E3A] w-1.5 h-1.5"></span>
                                        </span>
                                    </span>
                                    <span>
                                        Email
                                        <a href="" class="inline-flex items-center space-x-1 font-medium underline underline-offset-4 text-[#f53003] dark:text-[#FF4433] ms-1">
                                            <span>{!! $fetch->implode('email', '') !!}</span>
                                            <svg
                                                width="10"
                                                height="11"
                                                viewBox="0 0 10 11"
                                                fill="none"
                                                xmlns="http://www.w3.org/2000/svg"
                                                class="w-2.5 h-2.5"
                                            >
                                                <path
                                                    d="M7.70833 6.95834V2.79167H3.54167M2.5 8L7.5 3.00001"
                                                    stroke="currentColor"
                                                    stroke-linecap="square"
                                                />
                                            </svg>
                                        </a>
                                    </span>
                                </li>
                                <li class="flex items-center gap-4 py-2 relative before:border-l before:border-[#e3e3e0] dark:before:border-[#3E3E3A] before:bottom-1/2 before:top-0 before:start-[0.4rem] before:absolute">
                                    <span class="relative py-1 bg-white dark:bg-[#161615]">
                                        <span class="flex items-center justify-center rounded-full bg-[#FDFDFC] dark:bg-[#161615] shadow-[0px_0px_1px_0px_rgba(0,0,0,0.03),0px_1px_2px_0px_rgba(0,0,0,0.06)] w-3.5 h-3.5 border dark:border-[#3E3E3A] border-[#e3e3e0]">
                                            <span class="rounded-full bg-[#dbdbd7] dark:bg-[#3E3E3A] w-1.5 h-1.5"></span>
                                        </span>
                                    </span>
                                    <span>
                                        Phone
                                        <a href="" class="inline-flex items-center space-x-1 font-medium underline underline-offset-4 text-[#f53003] dark:text-[#FF4433] ms-1">
                                            <span>{!! $fetch->implode('phone', '') !!}</span>
                                            <svg
                                                width="10"
                                                height="11"
                                                viewBox="0 0 10 11"
                                                fill="none"
                                                xmlns="http://www.w3.org/2000/svg"
                                                class="w-2.5 h-2.5"
                                            >
                                                <path
                                                    d="M7.70833 6.95834V2.79167H3.54167M2.5 8L7.5 3.00001"
                                                    stroke="currentColor"
                                                    stroke-linecap="square"
                                                />
                                            </svg>
                                        </a>
                                    </span>
                                </li>
                                <li class="flex items-center gap-4 py-2 relative before:border-l before:border-[#e3e3e0] dark:before:border-[#3E3E3A] before:bottom-1/2 before:top-0 before:start-[0.4rem] before:absolute">
                                    <span class="relative py-1 bg-white dark:bg-[#161615]">
                                        <span class="flex items-center justify-center rounded-full bg-[#FDFDFC] dark:bg-[#161615] shadow-[0px_0px_1px_0px_rgba(0,0,0,0.03),0px_1px_2px_0px_rgba(0,0,0,0.06)] w-3.5 h-3.5 border dark:border-[#3E3E3A] border-[#e3e3e0]">
                                            <span class="rounded-full bg-[#dbdbd7] dark:bg-[#3E3E3A] w-1.5 h-1.5"></span>
                                        </span>
                                    </span>
                                    <span>
                                        Bio
                                        <a href="" class="inline-flex items-center space-x-1 font-medium underline underline-offset-4 text-[#f53003] dark:text-[#FF4433] ms-1">
                                            <span>{!! $fetch->implode('bio', '') !!}</span>
                                            <svg
                                                width="10"
                                                height="11"
                                                viewBox="0 0 10 11"
                                                fill="none"
                                                xmlns="http://www.w3.org/2000/svg"
                                                class="w-2.5 h-2.5"
                                            >
                                                <path
                                                    d="M7.70833 6.95834V2.79167H3.54167M2.5 8L7.5 3.00001"
                                                    stroke="currentColor"
                                                    stroke-linecap="square"
                                                />
                                            </svg>
                                        </a>
                                    </span>
                                </li>
                            </ul>
                            <ul class="flex gap-3 text-sm leading-normal">
                                <li>
                                    <a href="{{ route('edit', $fetch->first()->id) }}" style="background-color:green;border:none;margin-left:1rem;cursor:pointer" role="button"
                                    class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-sm leading-normal"
                                    >Edit</a>

                                    <button form="delete" type="submit" style="background-color:red; border:none; cursor:pointer;margin-left:1rem;"
                                        class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-sm leading-normal"
                                        onclick="return confirm('Delete this holding anyway?')"
                                    >Delete</button>
                                </li>
                            </ul>
                        </div>
                    </main>

                    <form id="dashboard" action="{{ route('dashboard') }}" method="GET" class="hidden">@csrf</form>
                    <form id="delete" action="{{ route('destroy', $fetch->first()->id) }}" method="POST" class="hidden">@csrf @method('DELETE')</form>
                @else

                    <!-- if holdings NOT EXIST, display form -->
                    <main style="place-items:center;padding-top:1rem;" class="pb-4 grid flex max-w-[335px] w-full flex-col-reverse lg:max-w-4xl lg:flex-row">
                        <div class="text-[14px] flex-1 bg-white dark:bg-[#161615] dark:text-[#EDEDEC]">

                            <h1 style="justify-self:start;font-weight:900;font-size:3rem;color:goldenrod">Add Listing</h1>
                            <ul class="flex flex-col mb-4 lg:mb-6">
                                <li class="flex items-center gap-4 py-2 relative before:border-l before:border-[#e3e3e0] dark:before:border-[#3E3E3A] before:top-1/2 before:bottom-0 before:left-[0.4rem] before:absolute">
                                    <span class="relative py-1 bg-white dark:bg-[#161615]">
                                        <span class="flex items-center justify-center rounded-full bg-[#FDFDFC] dark:bg-[#161615] shadow-[0px_0px_1px_0px_rgba(0,0,0,0.03),0px_1px_2px_0px_rgba(0,0,0,0.06)] w-3.5 h-3.5 border dark:border-[#3E3E3A] border-[#e3e3e0]">
                                            <span class="rounded-full bg-[#dbdbd7] dark:bg-[#3E3E3A] w-1.5 h-1.5"></span>
                                        </span>
                                    </span>
                                    <!-- Name -->
                                    <flux:input
                                        form="create"
                                        name="name"
                                        type="text"
                                        required
                                        autofocus
                                        :placeholder="old('name', $user->name)"
                                        autocomplete="name"
                                        style="padding-left:1rem;font-size:1rem;font-weight:700;line-height:2rem;width:50vw;background-color:transparent;border-radius:0.275rem;color:goldenrod"
                                        disabled
                                    />
                                </li>
                                <li class="flex items-center gap-4 py-2 relative before:border-l before:border-[#e3e3e0] dark:before:border-[#3E3E3A] before:bottom-1/2 before:top-0 before:start-[0.4rem] before:absolute">
                                    <span class="relative py-1 bg-white dark:bg-[#161615]">
                                        <span class="flex items-center justify-center rounded-full bg-[#FDFDFC] dark:bg-[#161615] shadow-[0px_0px_1px_0px_rgba(0,0,0,0.03),0px_1px_2px_0px_rgba(0,0,0,0.06)] w-3.5 h-3.5 border dark:border-[#3E3E3A] border-[#e3e3e0]">
                                            <span class="rounded-full bg-[#dbdbd7] dark:bg-[#3E3E3A] w-1.5 h-1.5"></span>
                                        </span>
                                    </span>
                                    <!-- email -->
                                    <flux:input
                                        form="create"
                                        name="email"
                                        :placeholder="old('email', $user->email)"
                                        type="email"
                                        required
                                        autofocus
                                        autocomplete="email"
                                        disabled
                                        style="padding-left:1rem;font-size:1rem;font-weight:700;line-height:2rem;width:50vw;background-color:transparent;border-radius:0.275rem;color:goldenrod"
                                    />
                                </li>
                                <li class="flex items-center gap-4 py-2 relative before:border-l before:border-[#e3e3e0] dark:before:border-[#3E3E3A] before:top-1/2 before:bottom-0 before:left-[0.4rem] before:absolute">
                                    <span class="relative py-1 bg-white dark:bg-[#161615]">
                                        <span class="flex items-center justify-center rounded-full bg-[#FDFDFC] dark:bg-[#161615] shadow-[0px_0px_1px_0px_rgba(0,0,0,0.03),0px_1px_2px_0px_rgba(0,0,0,0.06)] w-3.5 h-3.5 border dark:border-[#3E3E3A] border-[#e3e3e0]">
                                            <span class="rounded-full bg-[#dbdbd7] dark:bg-[#3E3E3A] w-1.5 h-1.5"></span>
                                        </span>
                                    </span>
                                    <!-- address -->
                                    <flux:input
                                        form="create"
                                        name="address"
                                        :value="old('address')"
                                        type="text"
                                        required
                                        autofocus
                                        autocomplete="address"
                                        placeholder="Where do you live?"
                                        style="padding-left:1rem;line-height:2rem;width:50vw;background-color:transparent;border-radius:0.275rem;"
                                    />
                                </li>
                                <li class="flex items-center gap-4 py-2 relative before:border-l before:border-[#e3e3e0] dark:before:border-[#3E3E3A] before:bottom-1/2 before:top-0 before:start-[0.4rem] before:absolute">
                                    <span class="relative py-1 bg-white dark:bg-[#161615]">
                                        <span class="flex items-center justify-center rounded-full bg-[#FDFDFC] dark:bg-[#161615] shadow-[0px_0px_1px_0px_rgba(0,0,0,0.03),0px_1px_2px_0px_rgba(0,0,0,0.06)] w-3.5 h-3.5 border dark:border-[#3E3E3A] border-[#e3e3e0]">
                                            <span class="rounded-full bg-[#dbdbd7] dark:bg-[#3E3E3A] w-1.5 h-1.5"></span>
                                        </span>
                                    </span>
                                    <!-- website -->
                                    <flux:input
                                        form="create"
                                        name="website"
                                        :value="old('website')"
                                        type="url"
                                        required
                                        autofocus
                                        autocomplete="website"
                                        placeholder="Let's know your website"
                                        style="padding-left:1rem;line-height:2rem;width:50vw;background-color:transparent;border-radius:0.275rem;"
                                    />
                                </li>
                                <li class="flex items-center gap-4 py-2 relative before:border-l before:border-[#e3e3e0] dark:before:border-[#3E3E3A] before:top-1/2 before:bottom-0 before:left-[0.4rem] before:absolute">
                                    <span class="relative py-1 bg-white dark:bg-[#161615]">
                                        <span class="flex items-center justify-center rounded-full bg-[#FDFDFC] dark:bg-[#161615] shadow-[0px_0px_1px_0px_rgba(0,0,0,0.03),0px_1px_2px_0px_rgba(0,0,0,0.06)] w-3.5 h-3.5 border dark:border-[#3E3E3A] border-[#e3e3e0]">
                                            <span class="rounded-full bg-[#dbdbd7] dark:bg-[#3E3E3A] w-1.5 h-1.5"></span>
                                        </span>
                                    </span>
                                    <!-- phone -->
                                    <flux:input
                                        form="create"
                                        name="tel"
                                        :value="old('tel')"
                                        type="tel"
                                        required
                                        autofocus
                                        autocomplete="tel"
                                        placeholder="Mobile number"
                                        style="padding-left:1rem;line-height:2rem;width:50vw;background-color:transparent;border-radius:0.275rem;"
                                    />
                                </li>
                                <li class="flex items-center gap-4 py-2 relative before:border-l before:border-[#e3e3e0] dark:before:border-[#3E3E3A] before:bottom-1/2 before:top-0 before:start-[0.4rem] before:absolute">
                                    <span class="relative py-1 bg-white dark:bg-[#161615]">
                                        <span class="flex items-center justify-center rounded-full bg-[#FDFDFC] dark:bg-[#161615] shadow-[0px_0px_1px_0px_rgba(0,0,0,0.03),0px_1px_2px_0px_rgba(0,0,0,0.06)] w-3.5 h-3.5 border dark:border-[#3E3E3A] border-[#e3e3e0]">
                                            <span class="rounded-full bg-[#dbdbd7] dark:bg-[#3E3E3A] w-1.5 h-1.5"></span>
                                        </span>
                                    </span>
                                    <!-- bio -->
                                    <flux:input
                                        form="create"
                                        name="bio"
                                        :value="old('bio')"
                                        type="text"
                                        required
                                        autofocus
                                        autocomplete="bio"
                                        placeholder="Showcase your bio"
                                        style="padding-left:1rem;line-height:2rem;width:50vw;background-color:transparent;border-radius:0.275rem;"
                                    />
                                </li>
                            </ul>
                            <ul class="flex gap-3 text-sm leading-normal">
                                <li>
                                    <button form="create" type="submit" style="background-color:rgb(112, 112, 198);border:none;cursor:pointer;color:#fff" class="inline-block dark:bg-[#eeeeec] dark:border-[#eeeeec] dark:text-[#1C1C1A] dark:hover:bg-white dark:hover:border-white hover:bg-black hover:border-black px-5 py-1.5 bg-[#1b1b18] rounded-sm border border-black text-white text-sm leading-normal">
                                        Create Holdings
                                    </button>
                                </li>
                            </ul>

                        </div>
                    </main>
                    <form method="POST" action="{{ route('store') }}" id="create">@csrf</form>

                @endif
            </div>
        </div>
    </div>

</x-layouts::app>
