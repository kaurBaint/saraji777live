<div id="app-loader" class="loader-overlay" hidden>
    <div class="loader"></div>
</div>

<header class="header">
    {{-- Back Button --}}
    <a href="javascript:void(0)" onclick="window.history.back()" class="back-link">
        <div class="toggle-button-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 128 128">
                <path d="M84 108a3.988 3.988 0 0 1-2.828-1.172l-40-40a3.997 3.997 0 0 1 0-5.656l40-40c1.563-1.563 4.094-1.563 5.656 0s1.563 4.094 0 5.656L49.656 64l37.172 37.172a3.997 3.997 0 0 1 0 5.656A3.988 3.988 0 0 1 84 108z" fill="orange"></path>
            </svg>
        </div>
        &nbsp;&nbsp;&nbsp; <h3>Back</h3>
    </a>

    {{-- Wallet Balance --}}
    <div class="leftHeader">
        @if(session('user_data')['status'] == 1)
            <span>{{ $apiData['data']['wallet'] }}</span>&nbsp;
            <a href="{{ route('add_funds') }}">
                <div class="wall-ic">
                    <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 512 512">
                        <path d="M451.284 469.456H60.716c-20.816 0-37.691-16.875-37.691-37.691v-325.22c0-20.816 16.875-37.691 37.691-37.691h390.568c20.816 0 37.691 16.875 37.691 37.691v325.22c0 20.816-16.875 37.691-37.691 37.691z" fill="Orange"/>
                        <path d="M23.025 258.595v173.17c0 20.816 16.875 37.692 37.692 37.692h390.567c20.816 0 37.691-16.875 37.691-37.691V258.595c0-12.857-10.423-23.28-23.28-23.28H46.305c-12.857 0-23.28 10.422-23.28 23.28z" fill="#yellow"/>
                    </svg>
                </div>
            </a>
        @endif
    </div>
</header>