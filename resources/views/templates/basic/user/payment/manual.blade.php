@extends($activeTemplate.'layouts.master')

@section('content')
<style>
    .bg-pink {
        background: linear-gradient(to right, #ff6c00, #ff6c00, #ff6c00);
    }
    .bg-pink-702 {
        background: linear-gradient(to right, #ff6c00, #ff6c00, #ff6c00);
    }
</style>

<!-- Logout Button -->
<div class="absolute right-4 top-4 rounded-full w-12 h-12 flex items-center justify-center bg-pink-702">
    <form action="{{ route('user.logout') }}" method="POST">
        @csrf
        <a onclick="event.preventDefault(); this.closest('form').submit();"
           class="text-white font-extrabold text-3xl flex items-center cursor-pointer justify-center w-full h-full">
            <i class="bi bi-box-arrow-right mb-2"></i>
        </a>
    </form>
</div>

<main>
    <section>

        <!-- Logo -->
        <a href="{{ route('home') }}" class="h-44 flex items-center justify-center">
            <img src="https://fantaearn.com/Whats-App-Image-2024-12-01-at-23-09-41-14034985-removebg-preview.png"
                 style="width:300px;height:150px;">
        </a>

        <div class="px-4 py-10 max-w-lg mx-auto space-y-6">

            <!-- Gateway Title & Amount -->
            <div class="bg-pink p-4 rounded-lg text-center text-white">
                <h1 class="text-2xl font-bold">
                  @php echo $data->gateway->description @endphp
                </h1>

                <h2 class="text-xl font-semibold mt-2">
                    Amount: Rs {{ showAmount($data->amount) }}
                </h2>
            </div>

            <!-- Manual Deposit Form -->
            <div>
                <form action="{{ route('user.deposit.manual.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <x-viser-form 
                        identifier="id" 
                        identifierValue="{{ $gateway->form_id }}">
                    </x-viser-form>

                    <span class="flex items-center justify-center mt-6">
                        <button type="submit"
                            class="text-white bg-pink hover:bg-orange-600 focus:outline-none focus:ring-4 focus:ring-orange-300 font-bold rounded-full text-xl px-6 py-3">
                            Submit
                        </button>
                    </span>
                </form>
            </div>

        </div>
    </section>
</main>
@endsection
