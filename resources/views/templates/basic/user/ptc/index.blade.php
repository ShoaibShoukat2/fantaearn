@extends($activeTemplate.'layouts.master')
@section('content')
@if (empty(auth()->user()->pv))
    <script>window.location = "/user/deposit";</script>
@elseif (in_array(auth()->user()->pv, ['rt']))
    <script>window.location = "/user/pending";</script>
@endif
<main>
    <section>
        <a href="#" class="h-44 flex items-center justify-center">
            <img src="https://fantaearn.com/fanta-ads.png" style="width:300px;height:150px;">
        </a>

        <div class="px-4 pt-10 mb-10 max-w-lg mx-auto">
            <h2 class="text-2xl font-bold text-center text-white mb-8">Fanta <br> Work Room</h2>
            <h4 class="text-2xl font-bold text-center text-white mb-10">
                Click on Bottle to complete the Task
            </h4>

            <!-- ADS LOCKED MESSAGE -->
            @if(isset($lockMessage))
                <div class="bg-red-700 border-4 border-red-400 text-white px-8 py-12 rounded-2xl text-center shadow-2xl animate-pulse">
                    <h3 class="text-4xl font-bold mb-6">
                        Ads Locked
                    </h3>
                    <div class="text-xl leading-relaxed space-y-3">
                        {!! $lockMessage !!}
                    </div>
                    <div class="mt-8 p-6 bg-yellow-500 text-black rounded-xl font-bold text-xl">
                        Complete the referral requirement above to unlock ads instantly!
                    </div>
                </div>

            @else
                <!-- NORMAL ADS DISPLAY -->
                @forelse($ads as $ad)
                    <div class="flex flex-col items-center justify-center my-10">
                        <a href="{{ route('user.ptc.show', encrypt($ad->id.'|'.auth()->user()->id)) }}"
                           class="transition transform hover:scale-110 hover:rotate-2 duration-300 shadow-2xl rounded-2xl overflow-hidden">
                            <img src="https://i.postimg.cc/hPqNjtTC/fanta-removebg-preview.png"
                                 style="width:300px;height:150px; filter: drop-shadow(0 15px 30px rgba(0,0,0,0.6));">
                        </a>
                    </div>
                @empty
                    <div class="text-center py-16">
                        <p class="text-yellow-300 text-2xl font-bold">No tasks available right now.</p>
                        <p class="text-gray-400 mt-3">Check back later!</p>
                    </div>
                @endforelse
            @endif


            <!-- LEVEL PROGRESS + MOTIVATION BAR (Always Visible) -->
            <div class="bg-gradient-to-r from-purple-900 via-pink-800 to-red-800 rounded-2xl p-6 mb-10 shadow-2xl border-4 border-yellow-500">
                <h3 class="text-3xl font-bold text-yellow-300 text-center mb-4">
                    Level {{ auth()->user()->level }} / 12
                </h3>

                <div class="text-center text-white space-y-3 mb-5">
                    <p class="text-xl">Total Referrals: <strong class="text-yellow-400">{{ $referralsCount }}</strong></p>
                    <p class="text-xl">Task Limit: <strong class="text-green-400">{{ auth()->user()->daily_limit }}</strong></p>
                </div>

                @if($nextLevel)
                    <div class="bg-black bg-opacity-70 rounded-xl p-5 border-2 border-yellow-600">
                        <p class="text-yellow-300 font-bold text-lg text-center">
                            Next Level {{ $nextLevel['level'] }} → {{ $nextLevel['referrals_required'] }} Referrals
                        </p>
                        <p class="text-center text-gray-200 mt-4">
                            Only <strong class="text-yellow-400">{{ $nextLevel['referrals_required'] - $referralsCount }}</strong> more referrals needed!<br>
                            
                        </p>
                    </div>
                @else
                    <div class="mt-5 bg-gradient-to-r from-yellow-500 to-orange-600 rounded-xl p-6 text-black font-bold text-2xl text-center shadow-lg">
                        MAX LEVEL UNLOCKED! You're a Fanta Legend!
                    </div>
                @endif

                <div class="mt-6 p-5 bg-white text-black rounded-xl font-mono text-center break-all shadow-lg">
                    <p class="text-sm mb-1">Your Referral Code:</p>
                    <strong class="text-blue-700 text-lg">{{ auth()->user()->ref }}</strong>
                </div>
            </div>
            <!-- END LEVEL BAR -->
        </div>
    </section>
</main>
@endsection