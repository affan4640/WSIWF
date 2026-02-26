<!-- Navbar -->
    <nav class="fixed top-0 z-50 flex items-center justify-between w-full py-4 px-6 md:px-16 lg:px-24 xl:px-32 backdrop-blur">
        <a href="#!">
            <img class="h-8.5 w-auto" src="./assets/logo.svg" alt="logo" />
        </a>

        <div class="hidden md:flex items-center gap-8 transition duration-500">
            <a href="#!" class="hover:text-pink-500 transition">
                Home
            </a>
            <a href="#features" class="hover:text-pink-500 transition">
                Features
            </a>
            <a href="#testimonials" class="hover:text-pink-500 transition">
                Testimonials
            </a>
            <a href="#pricing" class="hover:text-pink-500 transition">
                Pricing
            </a>
        </div>

        <button class="hidden md:block px-6 py-2.5 bg-pink-600 hover:bg-pink-700 active:scale-95 transition-all rounded-full">
            <a href="{{route(name:'admin')}}">Admin</a>
        </button>
        <button id="open-menu" class="md:hidden active:scale-90 transition">
            <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-menu-icon lucide-menu"><path d="M4 5h16"/><path d="M4 12h16"/><path d="M4 19h16"/></svg>
        </button>
    </nav>
    <div id="mobile-navlinks" class="fixed inset-0 z-100 bg-black/40 backdrop-blur flex flex-col items-center justify-center text-lg gap-8 md:hidden transition-transform duration-400 -translate-x-full">
        <a href="#!">
            Home
        </a>
        <a href="#features">
            Features
        </a>
        <a href="#testimonials">
            Testimonials
        </a>
        <a href="#pricing">
            Pricing
        </a>
        <button id="close-menu" class="active:ring-3 active:ring-white aspect-square size-10 p-1 items-center justify-center bg-pink-600 hover:bg-pink-700 transition text-white rounded-md flex">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-x-icon lucide-x"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
        </button>
    </div>