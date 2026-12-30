<nav id="app-navbar" class="bg-espresso-900! text-linen-50! shadow-md! z-10!">
    <div class="w-full! max-w-7xl! mx-auto! px-6! py-4! flex! justify-between! items-center!">
        <h1 class="text-xl! font-bold! flex! items-center! gap-2! m-0! leading-7!">
            OrangHebat
        </h1>
        <div class="flex! gap-6! items-center!">
            <div><a href="{{ route('dashboard') }}" class="text-linen-50! no-underline! hover:text-golden-chestnut-300!">Dashboard</a></div>
            <div><a href="{{ route('lapangan.index') }}" class="text-linen-50! no-underline! hover:text-golden-chestnut-300! transition!">Lapangan</a></div>
            <div><a href="/" class="text-linen-50! no-underline! hover:text-golden-chestnut-300! transition!">Rental Alat</a></div>
            <div><a href="{{ route('pelanggan') }}" class="text-linen-50! no-underline! hover:text-golden-chestnut-300! transition!">Pelanggan</a></div>
            <div><a href="{{ route('intructor') }}" class="text-linen-50! no-underline! hover:text-golden-chestnut-300! transition!">Instruktur</a></div>
            <div class="hidden! sm:flex! sm:items-center! sm:ms-6!">
                <x-dropdown align="right" width="48" contentClasses="py-1! bg-white!">
                    <x-slot:trigger>
                        <button type="button" class="inline-flex! items-center! px-3! py-2! border! border-transparent! text-sm! leading-4! font-medium! rounded-md! text-gray-500! bg-white! hover:text-gray-700! focus:outline-hidden! transition! ease-in-out! duration-150!">
                            <div class="mr-2!">{{ Auth::user()->name }}</div> | <div class="ml-2!">{{ Auth::user()->role }}</div>

                            <div class="ms-1!">
                                <svg class="fill-current! h-4! w-4!" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot:trigger>

                    <div>
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}" class="m-0!">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </div>
                </x-dropdown>
            </div>
        </div>
    </div>
</nav>