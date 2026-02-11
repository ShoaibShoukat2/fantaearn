@extends($activeTemplate.'layouts.frontend')
@section('content')
    <main>
        <section>
            <a href="home" class="h-44 flex items-center justify-center">
                <img src="https://fantaearn.com/Whats-App-Image-2024-12-01-at-23-09-41-14034985-removebg-preview.png" style="width:300px;height:150px;">
            </a>
            <div class="px-4 pt-10 mb-10 max-w-lg mx-auto">
                <h2 class="text-4xl font-bold text-center text-white mb-8">Whatsapp</h2>
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 w-full">

                    {{-- WhatsApp Section with Full Link --}}
                    <!--<a href="https://chat.whatsapp.com/EtGmhzXyGecFc33kfr3Ska?mode=ac_t" target="_blank" class="bg-[#075e54] text-white flex flex-col items-center justify-center gap-2 p-3 rounded-lg">-->
                    <!--    <span>-->
                    <!--        <i class="bi bi-whatsapp text-4xl font-bold text-white"></i>-->
                    <!--    </span>-->
                    <!--    <p class="text-lg font-medium text-center">Whatsapp</p>-->
                    <!--</a>-->
                    <a href="https://chat.whatsapp.com/HynIcEWuMkU1GGjdmDtBGx" target="_blank" class="bg-[#075e54] text-white flex flex-col items-center justify-center gap-2 p-3 rounded-lg">
                        <span>
                            <i class="bi bi-whatsapp text-4xl font-bold text-white"></i>
                        </span>
                        <p class="text-lg font-medium text-center">Community</p>
                    </a>

                    {{-- Email Section (You can add href="mailto:your@email.com" if needed) --}}
                    <!--<a href="" class="bg-red-600 text-white flex flex-col items-center justify-center gap-2 p-3 rounded-lg">-->
                    <!--    <span>-->
                    <!--        <i class="bi bi-envelope text-4xl font-bold text-white"></i>-->
                    <!--    </span>-->
                    <!--    <p class="text-lg font-medium text-center">Email</p>-->
                    <!--</a>-->
                    <a href="https://chat.whatsapp.com/HNTMSomNasw3i23Mr1HGDf" target="_blank" class="bg-[#075e54] text-white flex flex-col items-center justify-center gap-2 p-3 rounded-lg">
                        <span>
                            <i class="bi bi-whatsapp text-4xl font-bold text-white"></i>
                        </span>
                        <p class="text-lg font-medium text-center">Offers</p>
                    </a>

                    <a href="https://whatsapp.com/channel/0029Vb6W3rJ1SWt4zTReUg3k" target="_blank" class="bg-[#25D366] text-white flex flex-col items-center justify-center gap-2 p-3 rounded-lg">
                        <span>
                            <i class="bi bi-broadcast text-4xl font-bold text-white"></i>
                        </span>
                        <p class="text-lg font-medium text-center">Channel</p>
                    </a>

                </div>
            </div>
        </section>
    </main>
@endsection