       <?php

        $pageTitle = 'Dashboard';
        ?>
@auth
    @php
        $pv = auth()->user()->pv;
    @endphp
    
    @if(preg_match('/^\d+a/', $pv))
        @php
            header("Location: /user/dashboard");
            exit;
        @endphp
    @endif
@endauth

@auth
    @if(auth()->user()->pv === 're')
        <script>window.location.href = '/user/deposit';</script>
    @endif
@endauth


<style>
    .bg-pink {
  --tw-bg-opacity: 1;
  background: linear-gradient(to right, #ff6c00, #ff6c00, #ff6c00, #ff6c00, #ff6c00);
}
.bg-pink-702 {
  --tw-bg-opacity: 1;
  background: linear-gradient(to right, #ff6c00, #ff6c00, #ff6c00, #ff6c00, #ff6c00);
}
</style>




@extends($activeTemplate.'layouts.master')

@section('content')

<div class="absolute right-4 top-4 rounded-full w-12 h-12 flex items-center justify-center bg-pink-702">
    <form action="{{ route('user.logout') }}" >
        <input type="hidden" name="_token" value="C7mmnuhghG38VhET78N2WLItazl10cCCtLJqSux9">            <a onclick="event.preventDefault();this.closest('form').submit();"
            class="text-white font-extrabold text-3xl flex items-center cursor-pointer justify-center w-full h-full">
            <i class="bi bi-box-arrow-right mb-2"></i>
        </a>
    </form>
</div>

    <main>
        <section>
     <a href="/" class="h-44 flex items-center justify-center">
               <img src="https://fantaearn.com/Whats-App-Image-2024-12-01-at-23-09-41-14034985-removebg-preview.png" style="width:300px;height:150px;">
        </a>
    <div class="px-4 py-10 max-w-lg mx-auto space-y-6">
<h2 class="text-4xl font-bold text-center" style="color: red;">Trx Id Updated Successfully!</h2>
        <p class="text-xl font-medium text-white text-center">
            We are reviewing your information.If your information will correct than your account will approved. Otherwise you will be reject!
        </p>
    </div>
</section>
    </main>
    
    @if (in_array(auth()->user()->pv, ['1a', '2a', '3a', '4a', '5a', '6a', '7a', '8a', '9a', '10a']))
    <form action="/user/pending-approve" method="POST">
        @csrf
        <button type="submit" class="text-white bg-orange hover:bg-orange-dark focus:outline-none focus:ring-4 focus:ring-orange-light font-bold rounded-full text-xl px-5 py-2.5 text-center mb-2">
            Login
        </button>
    </form>
@endif


<!DOCTYPE html>
<html>
<head>
    <title>Timer</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            margin-top: 50px;
            background-color: #001f3f;
        }

        .timer-container {
            display: inline-block;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
            background-color: #fff;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .timer {
            font-size: 48px;
            margin-bottom: 20px;
            animation: scale 1s linear infinite;
        }

        .timer span {
            display: inline-block;
            width: 80px;
            text-align: center;
            font-size: 36px;
            font-weight: bold;
            color: #333;
            animation: fade 1s linear infinite;
        }

        .timer-label {
            font-size: 18px;
            color: #888;
        }

        @keyframes scale {
            0% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.1);
            }
            100% {
                transform: scale(1);
            }
        }

        @keyframes fade {
            0% {
                opacity: 1;
            }
            50% {
                opacity: 0.5;
            }
            100% {
                opacity: 1;
            }
        }
    </style>
</head>
<style>
    .timer-container {
        margin-bottom: 100px; /* Adjust the value as per your preference */
    }
</style>

<body>
    <div class="timer-container">
        <h1>Deposit Aprove Time</h1>
        <div class="timer">
            <span id="hours">00</span>
            <span id="minutes">00</span>
            <span id="seconds">00</span>
        </div>
        <div class="timer-label">
            <span>Hours</span>
            <span>Minutes</span>
            <span>Seconds</span>
        </div>
    </div>
    <!-- Rest of your HTML code -->
</body>


    <script>
        // Get the created_at timestamp from the server-side
        const createdAt = "{{ \Carbon\Carbon::parse(\App\Models\Deposit::where('user_id', auth()->id())->latest('created_at')->value('created_at'))->format('Y-m-d\TH:i:s') }}";
        console.log("createdAt:", createdAt);

        // Calculate the end time (createdAt + 5 hours)
        const endTime = new Date(createdAt);
        endTime.setHours(endTime.getHours() + 5);
        console.log("endTime:", endTime);

        // Start the timer
        function startTimer() {
            const timerElement = document.querySelector(".timer");
            const hoursElement = document.getElementById("hours");
            const minutesElement = document.getElementById("minutes");
            const secondsElement = document.getElementById("seconds");

            function updateTimer() {
                const now = new Date();
                const timeDifference = endTime - now;

                if (timeDifference <= 0) {
                    clearInterval(interval);
                    timerElement.textContent = "Time's up!";
                } else {
                    const hoursRemaining = Math.floor(timeDifference / (1000 * 60 * 60));
                    const minutesRemaining = Math.floor((timeDifference % (1000 * 60 * 60)) / (1000 * 60));
                    const secondsRemaining = Math.floor((timeDifference % (1000 * 60)) / 1000);

                    const hoursFormatted = String(hoursRemaining).padStart(2, "0");
                    const minutesFormatted = String(minutesRemaining).padStart(2, "0");
                    const secondsFormatted = String(secondsRemaining).padStart(2, "0");

                    hoursElement.textContent = hoursFormatted;
                    minutesElement.textContent = minutesFormatted;
                    secondsElement.textContent = secondsFormatted;
                }
            }

            updateTimer();
            const interval = setInterval(updateTimer, 1000);
        }

        window.onload = function() {
            console.log("Window loaded");
            startTimer();
        };
    </script>
</body>
</html>




@endsection
