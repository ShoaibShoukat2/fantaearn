<?php

namespace App\Http\Controllers\User\Auth;

use App\Http\Controllers\Controller;
use App\Models\AdminNotification;
use App\Models\User;
use App\Models\UserLogin;
use App\Models\Transaction; // ✅ Required for wallet entry
use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    use RegistersUsers;

    public function __construct()
    {
        $this->middleware('guest')->except('checkUser');
        $this->middleware('registration.status')->except('registrationNotAllowed');
        $this->activeTemplate = activeTemplate();
    }

    public function showRegistrationForm(Request $request)
    {
        $pageTitle = 'Register';
        $info = json_decode(json_encode(getIpInfo()), true);
        $mobileCode = @implode(',', $info['code']);
        $countries = json_decode(file_get_contents(resource_path('views/partials/country.json')));

        // Handle referral code from multiple sources
        $referralCode = null;
        
        // First check query parameter
        if ($request->has('ref')) {
            $referralCode = $request->get('ref');
            session()->put('ref', $referralCode);
        }
        
        // Then check session (in case it was set by /ref/{ref} route)
        if (!$referralCode && session()->has('ref')) {
            $referralCode = session()->get('ref');
        }
        
        // Make sure session is saved
        if ($referralCode) {
            session()->put('ref', $referralCode);
            session()->save();
        }

        return view($this->activeTemplate . 'user.auth.register', compact(
            'pageTitle',
            'mobileCode',
            'countries'
        ));
    }

    protected function validator(array $data)
    {
        $general = gs();
        $passwordValidation = Password::min(6);

        if ($general->secure_password) {
            $passwordValidation = $passwordValidation->mixedCase()->numbers()->symbols()->uncompromised();
        }

        $agree = 'nullable';
        if ($general->agree) {
            $agree = 'required';
        }

        $countryData = (array) json_decode(file_get_contents(resource_path('views/partials/country.json')));
        $countryCodes = implode(',', array_keys($countryData));
        $mobileCodes = implode(',', array_column($countryData, 'dial_code'));
        $countries = implode(',', array_column($countryData, 'country'));

        return Validator::make($data, [
            'email' => 'required|string|email|unique:users',
            'mobile' => 'required|regex:/^([0-9]*)$/',
            'password' => ['required', 'confirmed', $passwordValidation],
            'username' => 'required|unique:users|regex:/^[A-Za-z]+/',
            'captcha' => 'sometimes|required',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'inviter_code' => 'required|exists:users,ref',
        ]);
    }

    protected function create(array $data)
    {
        function generateCode()
        {
            $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
            $code = '';
            $max = strlen($characters) - 1;
            for ($i = 0; $i < 10; $i++) {
                $code .= $characters[mt_rand(0, $max)];
            }
            return $code;
        }
        $usernameCode = generateCode();
        $general = gs();
        $referBy = session()->get('ref'); // Get referral code from session
        $referUser = ($data['inviter_code']) ? User::where('ref', $data['inviter_code'])->first() : null;
        $user = new User();
        $user->email = strtolower(trim($data['email']));
        $user->password = Hash::make($data['password']);
        $user->username = trim($data['username']);
        $user->ref_by = $referUser ? $referUser->id : 0; // Use 0 if no referrer
        $user->mobile = $data['mobile_code'] . $data['mobile'];
        $user->first_name = $data['first_name'];
        $user->last_name = $data['last_name'];
        $user->address = ['address' => '', 'state' => '', 'zip' => '', 'city' => ''];
        $user->country_code = 'PK';
        $user->status = 1;
        $user->kv = $general->kv ? 0 : 1;
        $user->ev = $general->ev ? 0 : 1;
        $user->ref = $usernameCode;
        $user->sv = $general->sv ? 0 : 1;
        $user->ts = 0;
        $user->tv = 1;
        $user->reg_step = 1;
        $user->save();
        $adminNotification = new AdminNotification();
        $adminNotification->user_id = $user->id;
        $adminNotification->title = 'New member registered';
        $adminNotification->click_url = urlPath('admin.users.detail', $user->id);
        $adminNotification->save();

        $ip = getRealIP();
        $exist = UserLogin::where('user_ip', $ip)->first();
        $userLogin = new UserLogin();
        if ($exist) {
            $userLogin->longitude = $exist->longitude;
            $userLogin->latitude = $exist->latitude;
            $userLogin->city = $exist->city;
            $userLogin->country_code = $exist->country_code;
            $userLogin->country = $exist->country;
        } else {
            $info = json_decode(json_encode(getIpInfo()), true);
            $userLogin->longitude = @implode(',', $info['long']);
            $userLogin->latitude = @implode(',', $info['lat']);
            $userLogin->city = @implode(',', $info['city']);
            $userLogin->country_code = @implode(',', $info['code']);
            $userLogin->country = @implode(',', $info['country']);
        }

        $userAgent = osBrowser();
        $userLogin->user_id = $user->id;
        $userLogin->user_ip = $ip;
        $userLogin->browser = @$userAgent['browser'];
        $userLogin->os = @$userAgent['os_platform'];
        $userLogin->save();

        return $user;
    }

    public function checkUser(Request $request)
    {
        $exist['data'] = false;
        $exist['type'] = null;
        if ($request->email) {
            $exist['data'] = User::where('email', $request->email)->exists();
            $exist['type'] = 'email';
        }
        if ($request->mobile) {
            $exist['data'] = User::where('mobile', $request->mobile)->exists();
            $exist['type'] = 'mobile';
        }
        if ($request->username) {
            $exist['data'] = User::where('username', $request->username)->exists();
            $exist['type'] = 'username';
        }
        return response($exist);
    }

    public function registered()
    {
        return to_route('user.home');
    }
}
