<style>
    
    
.bg-custom-1 {
  --tw-bg-opacity: 1;
  background: linear-gradient(to right, #ff6c00, #ff6c00, #ff6c00, #ff6c00, #ff6c00);
}



    
</style>
    @auth
@if (!empty(auth()->user()->pv) && !request()->is('user/deposit/manual'))
            <section>
        <div class="fixed z-50 w-full h-16 max-w-lg -translate-x-1/2 bg-custom-1 rounded-full bottom-2 left-1/2">
            <div class="grid h-full max-w-lg grid-cols-5 mx-auto">
                <a href="/user/dashboard"
                    class="inline-flex flex-col items-center justify-center px-5 rounded-r-full group">
                    <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" class="text-white font-extrabold"
                        fill="currentColor" class="bi bi-house-door" viewBox="0 0 16 16">
                        <path
                            d="M8.354 1.146a.5.5 0 0 0-.708 0l-6 6A.5.5 0 0 0 1.5 7.5v7a.5.5 0 0 0 .5.5h4.5a.5.5 0 0 0 .5-.5v-4h2v4a.5.5 0 0 0 .5.5H14a.5.5 0 0 0 .5-.5v-7a.5.5 0 0 0-.146-.354L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293L8.354 1.146ZM2.5 14V7.707l5.5-5.5 5.5 5.5V14H10v-4a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0-.5.5v4H2.5Z" />
                    </svg>
                </a>
                <a href="" class="inline-flex flex-col items-center justify-center px-5 rounded-r-full group">
                    <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" class="text-white font-extrabold"
                        fill="currentColor" class="bi bi-bell" viewBox="0 0 16 16">
                        <path
                            d="M8 16a2 2 0 0 0 2-2H6a2 2 0 0 0 2 2zM8 1.918l-.797.161A4.002 4.002 0 0 0 4 6c0 .628-.134 2.197-.459 3.742-.16.767-.376 1.566-.663 2.258h10.244c-.287-.692-.502-1.49-.663-2.258C12.134 8.197 12 6.628 12 6a4.002 4.002 0 0 0-3.203-3.92L8 1.917zM14.22 12c.223.447.481.801.78 1H1c.299-.199.557-.553.78-1C2.68 10.2 3 6.88 3 6c0-2.42 1.72-4.44 4.005-4.901a1 1 0 1 1 1.99 0A5.002 5.002 0 0 1 13 6c0 .88.32 4.2 1.22 6z" />
                    </svg>
                </a>
                <a href="/user/wallet"
                    class="inline-flex flex-col items-center justify-center px-5 rounded-r-full group bg-custom-1 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" class="text-white font-extrabold"
                        fill="currentColor" class="bi bi-currency-dollar" viewBox="0 0 16 16">
                        <path
                            d="M4 10.781c.148 1.667 1.513 2.85 3.591 3.003V15h1.043v-1.216c2.27-.179 3.678-1.438 3.678-3.3 0-1.59-.947-2.51-2.956-3.028l-.722-.187V3.467c1.122.11 1.879.714 2.07 1.616h1.47c-.166-1.6-1.54-2.748-3.54-2.875V1H7.591v1.233c-1.939.23-3.27 1.472-3.27 3.156 0 1.454.966 2.483 2.661 2.917l.61.162v4.031c-1.149-.17-1.94-.8-2.131-1.718H4zm3.391-3.836c-1.043-.263-1.6-.825-1.6-1.616 0-.944.704-1.641 1.8-1.828v3.495l-.2-.05zm1.591 1.872c1.287.323 1.852.859 1.852 1.769 0 1.097-.826 1.828-2.2 1.939V8.73l.348.086z" />
                    </svg>
                </a>
                <a href="/contact"
                    class="inline-flex flex-col items-center justify-center px-5 rounded-r-full group">
                    <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" class="text-white font-extrabold"
                        fill="currentColor" class="bi bi-headset" viewBox="0 0 16 16">
                        <path
                            d="M8 1a5 5 0 0 0-5 5v1h1a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V6a6 6 0 1 1 12 0v6a2.5 2.5 0 0 1-2.5 2.5H9.366a1 1 0 0 1-.866.5h-1a1 1 0 1 1 0-2h1a1 1 0 0 1 .866.5H11.5A1.5 1.5 0 0 0 13 12h-1a1 1 0 0 1-1-1V8a1 1 0 0 1 1-1h1V6a5 5 0 0 0-5-5z" />
                    </svg>
                </a>
                <a href="/user/profile-setting"
                    class="inline-flex flex-col items-center justify-center px-5 rounded-r-full group">
                    <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" class="text-white font-extrabold"
                        fill="currentColor" class="bi bi-person-fill" viewBox="0 0 16 16">
                        <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1H3Zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" />
                    </svg>
                </a>
            </div>
        </div>
    </section>
    @endif
@endauth
