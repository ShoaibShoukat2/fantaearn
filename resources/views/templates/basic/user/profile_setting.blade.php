@extends($activeTemplate.'layouts.master')
@section('content')
<style>
    .bg-pink {
        --tw-bg-opacity: 1;
        background: linear-gradient(to right, #ff6c00, #ff6c00, #ff6c00, #ff6c00, #ff6c00);
    }
</style>
<main>
    <section>
        <div class="px-4 pt-10 mb-10 max-w-lg mx-auto">
            <h2 class="text-4xl font-bold text-center text-white mb-8">Profile</h2>
            <div class="w-full bg-pink rounded-lg py-6">
                <div class="flex flex-col items-center">
                    <div class="w-28 h-28 mb-3 rounded-full shadow-lg border-4 border-white">
                        <img class="w-full h-full rounded-full object-cover" 
                             src="https://i.postimg.cc/hPqNjtTC/fanta-removebg-preview.png" 
                             style="width:170px;height:120px;" />
                    </div>

                    <h5 class="mb-1 text-xl font-bold break-all text-white">{{$user->first_name}} {{$user->last_name}}</h5>
                    <span class="text-lg text-white break-all">{{$user->email}}</span>
                    <span class="text-lg text-white break-all">{{$user->mobile}}</span>
                    <span class="text-lg text-white break-all">Level: {{$user->level}}</span>
                    <span class="text-lg text-white break-all">Daily Limit: {{$user->daily_limit}}</span>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection