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

<style>
    .bg-pink {
  --tw-bg-opacity: 1;
  background: linear-gradient(to right, #ff6c00, #ff6c00, #ff6c00, #ff6c00, #ff6c00);
}
</style>




<style>
    
.bg-by {
  --tw-bg-opacity: 1;
  background: linear-gradient(to right, #ff6c00, #ff6c00, #ff6c00, #ff6c00);
}

</style>

<form class="needs-validation" action="{{ route('user.withdraw.money') }}" method="post">
  @csrf
  <main>
    <input type="hidden" name="method_code">
    <input type="hidden" name="currency">
    <section>
      <a href="home" class="h-44 flex items-center justify-center">
        <img src="https://fantaearn.com/Whats-App-Image-2024-12-01-at-23-09-41-14034985-removebg-preview.png" style="width:300px;height:150px;">
        </a>
       <div class="px-4 pt-10 mb-10 max-w-lg mx-auto">
    <label for="method_code" class="block mb-2 text-xl font-bold text-white"></label>
      <div class="px-4 pt-10 mb-10 max-w-lg mx-auto">
        <label for="method_code" class="block mb-2 text-xl font-bold text-white">Method</label>
        <select name="method_code" id="method_code" class="bg-pink text-black-100 text-xl rounded-lg focus:ring-0 focus:border-0 border-0 placeholder:text-gray-100 block w-full p-2.5" required>
          <option value="">@lang('Select One')</option>
          @foreach($withdrawMethod as $data)
          <option value="{{ $data->id }}" data-resource="{{ $data }}">{{__($data->name)}}</option>
          @endforeach
        </select>
      </div>

      <div class="px-4 pt-10 mb-10 max-w-lg mx-auto">
                <label for="amount" class="block mb-2 text-xl font-bold text-white">Amount</label>
                <input type="number" id="amount" name="amount"
                    class="bg-by text-gray-100 text-xl rounded-lg focus:ring-0 focus:border-0 border-0 placeholder:text-gray-100 block w-full p-2.5"
                    placeholder="Enter Amount..." required />
            </div>
      <div class="mb-4 flex justify-center">
        <button type="submit" style="background-color: #ff6c00;" class="text-white hover:bg-purple-800 focus:outline-none focus:ring-4 focus:ring-purple-300 font-bold rounded-full text-xl px-5 py-2.5 text-center mb-2 dark:bg-purple-600 dark:hover:bg-purple-700 dark:focus:ring-purple-900">
          Submit
        </button>
      </div>
    </section>
  </main>
</form>
 
      

<script src="/assets/global/js/jquery-3.6.0.min.js"></script>


@endsection

