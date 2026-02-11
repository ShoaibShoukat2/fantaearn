@extends($activeTemplate.'layouts.master')
@section('content')
@if (empty(auth()->user()->pv))
    <?php
        header("Location: /user/deposit");
        exit;
    ?>
@endif
@auth
    @if(auth()->user()->plan_id == 0)
        <?php
            header("Location: /user/pending");
            exit;
        ?>
    @endif
@endauth
@php
  use App\Models\User;
  use Illuminate\Support\Facades\Auth;

  $authUser = Auth::user();

  $userCount = User::where('ref_by', $authUser->id)
      ->whereHas('deposit', function ($query) {
          $query->where('status', 1);
      })
      ->count();
@endphp

    <main>
        <section>
      <a href="home" class="h-44 flex items-center justify-center">
         <img src="https://fantaearn.com/Whats-App-Image-2024-12-01-at-23-09-41-14034985-removebg-preview.png" style="width:300px;height:150px;">
        </a>

    <div class="w-full max-w-lg mx-auto py-12 px-4">
        <h2 class="text-4xl font-bold text-center text-white mb-16">Team</h2>
        <div class="flex items-center justify-between mb-4">
            <h5 class="text-2xl font-bold leading-none text-white">Total Members</h5>
            <p class="text-xl font-medium text-white hover:underline ">
                 {{ $userCount }}
            </p>
        </div>
        
        <div class="flex items-center justify-between mb-4">
            <h5 class="text-2xl font-bold leading-none text-white">Your Level</h5>
            <p class="text-xl font-medium text-white hover:underline ">
                 {{ $user->level }}
            </p>
        </div>
        
        <div class="flex items-center justify-between mb-4">
            <h5 class="text-2xl font-bold leading-none text-white">Daily Task Limit</h5>
            <p class="text-xl font-medium text-white hover:underline ">
                 {{ $user->daily_limit }}
            </p>
        </div>
        
        <div class="flow-root">
            <h5 class="text-2xl font-bold leading-none text-white mb-4">Referred Users</h5>
            <ul role="list" class="divide-y divide-gray-200">
                @forelse ($refUsers as $referredUser)
                    <li class="py-3 sm:py-4">
                        <div class="flex items-center space-x-4">
                            <div class="flex-1 min-w-0">
                                <p class="text-lg font-medium text-white truncate">
                                    {{ $referredUser->fullname }}
                                </p>
                                <p class="text-sm text-gray-400 truncate">
                                    Email: {{ $referredUser->email ? $referredUser->email : 'No email' }}
                                </p>
                            </div>
                            
                            <div class="inline-flex items-center text-base font-semibold text-white">
                                Level: {{ $referredUser->level }}
                            </div>
                        </div>
                    </li>
                @empty
                    <li class="py-3 sm:py-4">
                        <p class="text-lg text-white text-center">No referred users found.</p>
                    </li>
                @endforelse
            </ul>
            <!-- Pagination Links -->
            <div class="mt-6">
                {{ $refUsers->links() }}
            </div>
        </div>
        
        <div class="flow-root">
            <ul role="list" class="divide-y divide-gray-200 ">
                            </ul>
        </div>
    </div>

</section>
    </main>
@endsection
@push('style')
<style type="text/css">
    .copytextDiv{
        border:1px solid #00000021;
        cursor: pointer;
    }
    #referralURL{
        border-right: 1px solid #00000021;
    }
    .bg-success-custom{
        background-color: #28a7456e!important;
    }
    .brd-success-custom{
        border: 1px dashed #28a745;
    }
</style>
@endpush
@push('script')
<script type="text/javascript">
    (function ($) {
        "use strict";
        $('#copyBoard').click(function(){
            var copyText = document.getElementById("referralURL");
            copyText.select();
            copyText.setSelectionRange(0, 99999);
            /*For mobile devices*/
            document.execCommand("copy");
            iziToast.success({message: "Copied: " + copyText.value, position: "topRight"});
        });
    })(jQuery);
</script>
@endpush
