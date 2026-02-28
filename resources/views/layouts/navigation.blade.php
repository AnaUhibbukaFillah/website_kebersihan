<nav x-data="{ open: false }" class="bg-white border-b-8 border-black">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20 items-center">
            
            <div class="flex items-center">
                <a href="{{ route('dashboard') }}" class="bg-[#FFD700] border-4 border-black px-4 py-1 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-none transition-all">
                    <span class="text-2xl font-[1000] uppercase italic tracking-tighter">
                        SMKN 1 MAJA<span class="text-blue-600">.</span>
                    </span>
                </a>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="64">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-4 py-2 border-4 border-black text-sm font-[1000] uppercase bg-white shadow-[6px_6px_0px_0px_rgba(0,0,0,1)] hover:translate-x-[3px] hover:translate-y-[3px] hover:shadow-none transition-all">
                            <div>{{ Auth::user()->name }} ({{ Auth::user()->role }})</div>
                            <div class="ms-1">
                                <svg class="fill-current h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="p-3 bg-[#FFD700] border-b-4 border-black font-[1000] uppercase text-center text-sm tracking-tighter">
                            PINDAH AKUN CEPAT
                        </div>
                        
                        <div class="max-h-80 overflow-y-auto bg-white">
                            @php $semua_user = \App\Models\User::all(); @endphp
                            @foreach($semua_user as $user)
                                <x-dropdown-link :href="route('switch.account', $user->id)" 
                                    class="flex justify-between items-center border-b-4 border-black p-4 hover:bg-blue-50 transition-colors {{ Auth::id() == $user->id ? 'bg-yellow-50' : '' }}">
                                    <span class="font-black uppercase text-xs tracking-tight">{{ $user->name }}</span>
                                    <span class="text-[10px] px-2 py-1 border-2 border-black font-[1000] shadow-[2px_2px_0px_0px_rgba(0,0,0,1)] {{ $user->role == 'admin' ? 'bg-blue-400' : 'bg-gray-300' }}">
                                        {{ strtoupper($user->role) }}
                                    </span>
                                </x-dropdown-link>
                            @endforeach
                        </div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full bg-red-500 text-white font-[1000] uppercase text-center py-4 hover:bg-red-600 transition-all italic tracking-widest text-base">
                                LOGOUT RESMI
                            </button>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>
        </div>
    </div>
</nav>