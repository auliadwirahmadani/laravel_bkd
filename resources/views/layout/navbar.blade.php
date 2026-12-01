<nav class="bg-white border-b border-gray-200">
    <div class="container mx-auto px-4 h-14 flex items-center justify-between">
        <a href="{{ url('/') }}" class="font-bold text-gray-900">
            {{ config('app.name', 'Absensi') }}
        </a>

        <div class="hidden md:flex items-center gap-6 text-sm">
            <a href="{{ url('/') }}" class="text-gray-600 hover:text-gray-900">Beranda</a>
            <a href="{{ route('users.index') }}" class="text-gray-600 hover:text-gray-900">Users</a>
        </div>

        <button id="btn-menu" type="button" class="md:hidden text-gray-600 hover:text-gray-900 text-sm font-medium">
            Menu
        </button>
    </div>

    <div id="nav-mobile" class="hidden md:hidden border-t border-gray-200 px-4 py-2 space-y-1 text-sm">
        <a href="{{ url('/') }}" class="block py-1 text-gray-600 hover:text-gray-900">Beranda</a>
        <a href="{{ route('users.index') }}" class="block py-1 text-gray-600 hover:text-gray-900">Users</a>
    </div>
</nav>

@push('scripts')
<script>
    const btnMenu = document.getElementById('btn-menu');
    const navMobile = document.getElementById('nav-mobile');

    if (btnMenu && navMobile) {
        btnMenu.addEventListener('click', () => {
            navMobile.classList.toggle('hidden');
        });
    }
</script>
@endpush
