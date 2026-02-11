<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Frontend;
use App\Models\Plan;
use App\Rules\FileTypeValidate;
use Illuminate\Http\Request;
use Image;

class GeneralSettingController extends Controller
{
    public function index()
    {
        $pageTitle = 'General Setting';
        $timezones = json_decode(file_get_contents(resource_path('views/admin/partials/timezone.json')));
        $plans = Plan::where('status', 1)->get();
        return view('admin.setting.general', compact('pageTitle', 'timezones', 'plans'));
    }

    public function levels()
    {
        $pageTitle = "Package Levels Management";
        $plans = Plan::where('status', 1)->get();
        return view('admin.setting.level-system', compact('pageTitle', 'plans'));
    }
    
    public function getLevels(Request $request)
    {
        $plan = Plan::where('id', $request->plan)->first();
        
        return response()->json([
            'levels' => json_decode($plan->levels, true) ?? []
        ]);
    }
    
    public function updateLevels(Request $request)
    {
        $request->validate([
            'plan_id' => 'required|exists:plans,id'
        ]);
    
        $plan = Plan::findOrFail($request->plan_id);
        $plan->update([
            'levels' => $request->levels
        ]);
        
        updateUsersLevelByPlan($plan->id);
    
        return response()->json([
            'success' => true,
            'message' => 'Levels updated successfully'
        ]);
    }

    public function update(Request $request)
    {
        // Get valid timezones first
        $validTimezones = timezone_identifiers_list();
        
        $request->validate([
            'site_name' => 'required|string|max:40',
            'cur_text' => 'required|string|max:40',
            'cur_sym' => 'required|string|max:40',
            'base_color' => 'nullable|regex:/^[a-f0-9]{6}$/i',
            'secondary_color' => 'nullable|regex:/^[a-f0-9]{6}$/i',
            'registration_bonus' => 'required|gte:0',
            'bt_fixed' => 'required|gte:0',
            'bt_percent' => 'required|gte:0',
            'default_plan' => 'required',
            'timezone' => 'required|string',
        ]);

        $defaultPlan = $request->default_plan;
        if ($defaultPlan > 0) {
            $plan = Plan::where('status', 1)->findOrFail($defaultPlan);
            $defaultPlan = $plan->id;
        }

        $general = gs();
        $general->site_name = $request->site_name;
        $general->cur_text = $request->cur_text;
        $general->cur_sym = $request->cur_sym;
        $general->base_color = $request->base_color;
        $general->secondary_color = $request->secondary_color;
        $general->registration_bonus = $request->registration_bonus;
        $general->bt_fixed = $request->bt_fixed;
        $general->bt_percent = $request->bt_percent;
        $general->default_plan = $defaultPlan;
        $general->save();

        // Secure timezone configuration - validate against allowed timezones
        if (in_array($request->timezone, $validTimezones)) {
            $timezoneFile = config_path('timezone.php');
            $safeTimezone = var_export($request->timezone, true);
            $content = "<?php\n\n\$timezone = {$safeTimezone};\n";
            file_put_contents($timezoneFile, $content);
        } else {
            $notify[] = ['error', 'Invalid timezone selected'];
            return back()->withNotify($notify);
        }
        
        $notify[] = ['success', 'General setting updated successfully'];
        return back()->withNotify($notify);
    }

    public function systemConfiguration()
    {
        $pageTitle = 'System Configuration';
        return view('admin.setting.configuration', compact('pageTitle'));
    }

    public function systemConfigurationSubmit(Request $request)
    {
        $general = gs();
        $general->kv = $request->kv ? 1 : 0;
        $general->ev = $request->ev ? 1 : 0;
        $general->en = $request->en ? 1 : 0;
        $general->sv = $request->sv ? 1 : 0;
        $general->sn = $request->sn ? 1 : 0;
        $general->force_ssl = $request->force_ssl ? 1 : 0;
        $general->secure_password = $request->secure_password ? 1 : 0;
        $general->registration = $request->registration ? 1 : 0;
        $general->agree = $request->agree ? 1 : 0;
        $general->balance_transfer = $request->balance_transfer ? 1 : 0;
        $general->save();
        $notify[] = ['success', 'System configuration updated successfully'];
        return back()->withNotify($notify);
    }


    public function logoIcon()
    {
        $pageTitle = 'Logo & Favicon';
        return view('admin.setting.logo_icon', compact('pageTitle'));
    }

    public function logoIconUpdate(Request $request)
    {
        $request->validate([
            'logo' => ['image', new FileTypeValidate(['jpg', 'jpeg', 'png'])],
            'favicon' => ['image', new FileTypeValidate(['png'])],
        ]);
        if ($request->hasFile('logo')) {
            try {
                $path = getFilePath('logoIcon');
                if (!file_exists($path)) {
                    mkdir($path, 0755, true);
                }
                Image::make($request->logo)->save($path . '/logo.png');
            } catch (\Exception $exp) {
                $notify[] = ['error', 'Couldn\'t upload the logo'];
                return back()->withNotify($notify);
            }
        }

        if ($request->hasFile('favicon')) {
            try {
                $path = getFilePath('logoIcon');
                if (!file_exists($path)) {
                    mkdir($path, 0755, true);
                }
                $size = explode('x', getFileSize('favicon'));
                Image::make($request->favicon)->resize($size[0], $size[1])->save($path . '/favicon.png');
            } catch (\Exception $exp) {
                $notify[] = ['error', 'Couldn\'t upload the favicon'];
                return back()->withNotify($notify);
            }
        }
        $notify[] = ['success', 'Logo & favicon updated successfully'];
        return back()->withNotify($notify);
    }

    public function customCss()
    {
        $pageTitle = 'Custom CSS';
        $file = activeTemplate(true) . 'css/custom.css';
        $file_content = @file_get_contents($file);
        return view('admin.setting.custom_css', compact('pageTitle', 'file_content'));
    }


    public function customCssSubmit(Request $request)
    {
        $request->validate([
            'css' => 'required|string|max:100000', // Limit CSS size
        ]);
        
        // Sanitize CSS content to prevent XSS
        $css = $request->css;
        
        // Remove potentially dangerous CSS properties and values
        $dangerousPatterns = [
            '/javascript:/i',
            '/expression\s*\(/i',
            '/behavior\s*:/i',
            '/binding\s*:/i',
            '/@import/i',
            '/url\s*\(\s*["\']?\s*javascript:/i',
            '/url\s*\(\s*["\']?\s*data:/i',
        ];
        
        foreach ($dangerousPatterns as $pattern) {
            $css = preg_replace($pattern, '', $css);
        }
        
        $file = activeTemplate(true) . 'css/custom.css';
        $directory = dirname($file);
        
        // Ensure directory exists and is within allowed path
        if (!file_exists($directory)) {
            mkdir($directory, 0755, true);
        }
        
        // Validate file path to prevent directory traversal
        $realPath = realpath($directory);
        $expectedPath = realpath(resource_path('views/templates'));
        
        if ($realPath && $expectedPath && strpos($realPath, $expectedPath) === 0) {
            file_put_contents($file, $css);
            $notify[] = ['success', 'CSS updated successfully'];
        } else {
            $notify[] = ['error', 'Invalid file path'];
        }
        
        return back()->withNotify($notify);
    }

    public function maintenanceMode()
    {
        $pageTitle = 'Maintenance Mode';
        $maintenance = Frontend::where('data_keys', 'maintenance.data')->firstOrFail();
        return view('admin.setting.maintenance', compact('pageTitle', 'maintenance'));
    }

    public function maintenanceModeSubmit(Request $request)
    {
        $request->validate([
            'description' => 'required'
        ]);
        $general = gs();
        $general->maintenance_mode = $request->status ? 1 : 0;
        $general->save();

        $maintenance = Frontend::where('data_keys', 'maintenance.data')->firstOrFail();
        $maintenance->data_values = [
            'description' => $request->description,
        ];
        $maintenance->save();

        $notify[] = ['success', 'Maintenance mode updated successfully'];
        return back()->withNotify($notify);
    }

    public function cookie()
    {
        $pageTitle = 'GDPR Cookie';
        $cookie = Frontend::where('data_keys', 'cookie.data')->firstOrFail();
        return view('admin.setting.cookie', compact('pageTitle', 'cookie'));
    }

    public function cookieSubmit(Request $request)
    {
        $request->validate([
            'short_desc' => 'required|string|max:255',
            'description' => 'required',
        ]);
        $cookie = Frontend::where('data_keys', 'cookie.data')->firstOrFail();
        $cookie->data_values = [
            'short_desc' => $request->short_desc,
            'description' => $request->description,
            'status' => $request->status ? 1 : 0,
        ];
        $cookie->save();
        $notify[] = ['success', 'Cookie policy updated successfully'];
        return back()->withNotify($notify);
    }

    public function adsSetting()
    {
        $pageTitle = 'Advertisements Setting';
        return view('admin.setting.ads', compact('pageTitle'));
    }

    public function adsSettingSubmit(Request $request)
    {
        $general = gs();
        $general->ads_setting = [
            'ad_price' => $request->ad_price,
            'amount_for_user' => $request->amount_for_user,
        ];
        $general->user_ads_post = $request->user_ads_post ? 1 : 0;
        $general->ad_auto_approve = $request->ad_auto_approve ? 1 : 0;
        $general->save();

        $notify[] = ['success', 'Ads setting updated successfully'];
        return back()->withNotify($notify);
    }
}
