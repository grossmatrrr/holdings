<x-layouts::app :title="__('Dashboard')">

    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <div class="relative h-full flex-1 overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 bg-black/5 dark:bg-[#161615]">
            <x-placeholder-pattern class="pointer-events-none absolute inset-0 size-full stroke-gray-900/20 dark:stroke-neutral-100/20" />

            <div class="flex items-center justify-center w-full transition-opacity opacity-100 duration-750 lg:grow starting:opacity-0">
                <!-- edit form -->
                <main class="flex max-w-[335px] w-full flex-col-reverse lg:max-w-4xl lg:flex-row">
                    <div class="text-[13px] leading-[20px] flex-1 p-3 pb-6 lg:p-10 bg-white dark:bg-[#161615] dark:text-[#EDEDEC]">
                        <h1 style="font-weight:900;font-size:3rem;margin-bottom:2rem;color:goldenrod">Edit</h1>
                        <ul class="flex flex-col mb-4 lg:mb-6" style="font-weight:500">
                            <li class="flex items-center gap-4 py-2 relative before:border-l before:border-[#e3e3e0] dark:before:border-[#3E3E3A] before:top-1/2 before:bottom-0 before:left-[0.4rem] before:absolute">
                                <span class="relative py-1 bg-white dark:bg-[#161615]">
                                    <span class="flex items-center justify-center rounded-full bg-[#FDFDFC] dark:bg-[#161615] shadow-[0px_0px_1px_0px_rgba(0,0,0,0.03),0px_1px_2px_0px_rgba(0,0,0,0.06)] w-3.5 h-3.5 border dark:border-[#3E3E3A] border-[#e3e3e0]">
                                        <span class="rounded-full bg-[#dbdbd7] dark:bg-[#3E3E3A] w-1.5 h-1.5"></span>
                                    </span>
                                </span>
                                <!-- Name -->
                                <flux:input
                                    form="update"
                                    name="name"
                                    type="text"
                                    required
                                    autofocus
                                    :value="$fetch->name"
                                    autocomplete="name"
                                    style="padding-left:1rem;font-weight:700;line-height:2rem;width:50vw;background-color:transparent;border-radius:0.275rem;"
                                />
                            </li>
                            <li class="flex items-center gap-4 py-2 relative before:border-l before:border-[#e3e3e0] dark:before:border-[#3E3E3A] before:bottom-1/2 before:top-0 before:start-[0.4rem] before:absolute">
                                <span class="relative py-1 bg-white dark:bg-[#161615]">
                                    <span class="flex items-center justify-center rounded-full bg-[#FDFDFC] dark:bg-[#161615] shadow-[0px_0px_1px_0px_rgba(0,0,0,0.03),0px_1px_2px_0px_rgba(0,0,0,0.06)] w-3.5 h-3.5 border dark:border-[#3E3E3A] border-[#e3e3e0]">
                                        <span class="rounded-full bg-[#dbdbd7] dark:bg-[#3E3E3A] w-1.5 h-1.5"></span>
                                    </span>
                                </span>
                                <!-- address -->
                                <flux:input
                                    form="update"
                                    name="address"
                                    :value="$fetch->address"
                                    type="text"
                                    required
                                    autofocus
                                    autocomplete="address"
                                    style="padding-left:1rem;line-height:2rem;width:50vw;background-color:transparent;border-radius:0.275rem;"
                                />
                            </li>
                            <li class="flex items-center gap-4 py-2 relative before:border-l before:border-[#e3e3e0] dark:before:border-[#3E3E3A] before:top-1/2 before:bottom-0 before:left-[0.4rem] before:absolute">
                                <span class="relative py-1 bg-white dark:bg-[#161615]">
                                    <span class="flex items-center justify-center rounded-full bg-[#FDFDFC] dark:bg-[#161615] shadow-[0px_0px_1px_0px_rgba(0,0,0,0.03),0px_1px_2px_0px_rgba(0,0,0,0.06)] w-3.5 h-3.5 border dark:border-[#3E3E3A] border-[#e3e3e0]">
                                        <span class="rounded-full bg-[#dbdbd7] dark:bg-[#3E3E3A] w-1.5 h-1.5"></span>
                                    </span>
                                </span>
                                <!-- website -->
                                <flux:input
                                    form="update"
                                    name="website"
                                    :value="$fetch->website"
                                    type="url"
                                    required
                                    autofocus
                                    autocomplete="website"
                                    placeholder="Let's know your website"
                                    style="padding-left:1rem;line-height:2rem;width:50vw;background-color:transparent;border-radius:0.275rem;"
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
                                    form="update"
                                    name="email"
                                    :value="$fetch->email"
                                    type="email"
                                    required
                                    autofocus
                                    autocomplete="email"
                                    style="padding-left:1rem;font-size:1rem;font-weight:700;line-height:2rem;width:50vw;background-color:transparent;border-radius:0.275rem;"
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
                                    form="update"
                                    name="tel"
                                    :value="$fetch->phone"
                                    type="tel"
                                    required
                                    autofocus
                                    autocomplete="tel"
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
                                    form="update"
                                    name="bio"
                                    :value="$fetch->bio"
                                    type="text"
                                    required
                                    autofocus
                                    autocomplete="bio"
                                    style="padding-left:1rem;line-height:2rem;width:50vw;background-color:transparent;border-radius:0.275rem;"
                                />
                            </li>
                        </ul>
                        <ul class="flex gap-3 text-sm leading-normal">
                            <li>
                                <button form="update" type="submit" style="background-color:rgb(112, 112, 198);border:none;cursor:pointer;color:#fff" class="inline-block dark:bg-[#eeeeec] dark:border-[#eeeeec] dark:text-[#1C1C1A] dark:hover:bg-white dark:hover:border-white hover:bg-black hover:border-black px-5 py-1.5 bg-[#1b1b18] rounded-sm border border-black text-white text-sm leading-normal"
                                onclick="return confirm('Changes cannot be undone. Are you sure you want to update this holding?');">
                                    Update
                                </button>
                            </li>
                        </ul>
                    </div>
                </main>
                <form id="update" action="{{ route('update', $fetch->id) }}" method="POST" class="hidden">@csrf @method('PUT')</form>
            </div>
        </div>
    </div>

</x-layouts::app>
