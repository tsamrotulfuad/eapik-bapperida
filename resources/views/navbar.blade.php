<nav class="py-2 bg-body-tertiary">
    <div class="container d-flex flex-wrap">
        <ul class="nav me-auto">
            <li class="nav-item">
                <a href="/" class="nav-link link-body-emphasis px-3 active" aria-current="page">Home</a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link link-body-emphasis px-3">Dokumen</a>
            </li>
            <li class="nav-item">
                <a href="{{ route('kajian') }}" class="nav-link link-body-emphasis px-3">Kajian</a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link link-body-emphasis px-3">Riset</a>
            </li>
            <li class="nav-item">
                <a href="{{ route('inovasi') }}" class="nav-link link-body-emphasis px-3">Inovasi</a>
            </li>
            <li class="nav-item">
                <a href="{{ route('infografis') }}" class="nav-link link-body-emphasis px-3">Infografis</a>
            </li>
            {{-- <li class="nav-item">
                <a href="#" class="nav-link link-body-emphasis px-3">Kemiskinan</a>
            </li> --}}
        </ul>
        <ul class="nav">
            {{-- <li class="nav-item">
                <a href="#" class="nav-link link-body-emphasis px-2">Login</a>
            </li> --}}
        </ul>

    </div>
</nav>