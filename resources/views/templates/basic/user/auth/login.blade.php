@extends($activeTemplate.'layouts.frontend')
@section('content')
@php
    $loginCaption = getContent('login.content',true);
@endphp

<style>
    
    
    .bg-333 {
  --tw-bg-opacity: 1;
  background: linear-gradient(to right, #ff6c00, #ff6c00, #ff6c00, #ff6c00, #ff6c00);
}


</style>

    <main>
        <section>
      <a href="home" class="h-44 flex items-center justify-center">
           <img src="https://fantaearn.com/Whats-App-Image-2024-12-01-at-23-09-41-14034985-removebg-preview.png" style="width:300px;height:150px;">
        </a>
    <div class="px-4 py-10 max-w-lg mx-auto">
        <h2 class="text-2xl font-bold text-center text-white mb-8">Login</h2>
            <form class="action-form loginForm verify-gcaptcha" action="{{ route('user.login') }}" method="post">
                @csrf
            <div class="mb-6">
                <label for="username" class="block mb-2 text-xl font-bold text-white">Username or email</label>
                <input type="username" id="username" name="username" :value="" required autofocus
                    class="bg-333 text-gray-100 text-l rounded-lg focus:ring-0 focus:border-0 border-0 placeholder:text-gray-100 block w-full p-2.5"
                    placeholder="Enter Your Username or email" required />
                            </div>
            <div class="mb-6">
                <label for="password" class="block mb-2 text-xl font-bold text-white">Password</label>
                <input type="password" name="password" required autocomplete="current-password"
                    placeholder="Enter Your Password..."
                    class="bg-333 text-gray-100 text-l rounded-lg focus:ring-0 focus:border-0 border-0 placeholder:text-gray-100 block w-full p-2.5"
                    required />
                            </div>
            <div class="flex items-center justify-between mt-4">
                                <a class="underline text-l text-white  rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                    href="/user/register">
                    SignUp?
                </a>
            </div>
            <span class="flex items-center justify-center mt-4">
                <button type="submit"
                    class="text-white bg-333 hover:bg-purple-800 focus:outline-none focus:ring-4 focus:ring-purple-300 font-bold rounded-full text-xl px-5 py-2.5 text-center mb-2 dark:bg-purple-600 dark:hover:bg-purple-700 dark:focus:ring-purple-900">
                    Login
                </button>
            </span>
        </form>
    </div>
</section>
    </main>

@endsection
