<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Extension;
use Illuminate\Http\Request;

class ExtensionController extends Controller
{
    public function index()
    {
        $pageTitle = 'Extensions';
        $extensions = Extension::orderBy('status','desc')->get();
        return view('admin.extension.index', compact('pageTitle', 'extensions'));
    }

    public function update(Request $request, $id)
    {
        $extension = Extension::findOrFail($id);
        
        // Build validation rules securely
        $validation_rules = [];
        $allowedFields = [];
        
        if (is_array($extension->shortcode) || is_object($extension->shortcode)) {
            foreach ($extension->shortcode as $key => $val) {
                // Sanitize field names to prevent injection
                $sanitizedKey = preg_replace('/[^a-zA-Z0-9_]/', '', $key);
                if ($sanitizedKey && strlen($sanitizedKey) <= 50) {
                    $validation_rules[$sanitizedKey] = 'required|string|max:1000';
                    $allowedFields[] = $sanitizedKey;
                }
            }
        }

        if (empty($validation_rules)) {
            $notify[] = ['error', 'No valid fields to update'];
            return back()->withNotify($notify);
        }

        $request->validate($validation_rules);

        $shortcode = json_decode(json_encode($extension->shortcode), true);
        
        // Only update allowed fields
        foreach ($allowedFields as $key) {
            if (isset($shortcode[$key]) && $request->has($key)) {
                $shortcode[$key]['value'] = $request->input($key);
            }
        }

        $extension->shortcode = $shortcode;
        $extension->save();
        
        $notify[] = ['success', $extension->name . ' updated successfully'];
        return back()->withNotify($notify);
    }

    public function status($id)
    {
        $extension = Extension::findOrFail($id);
        if ($extension->status == 1) {
            $extension->status = 0;
            $notify[] = ['success', $extension->name . ' activated successfully'];
        }else{
            $extension->status = 1;
            $notify[] = ['success', $extension->name . ' activated successfully'];
        }
        $extension->save();
        return back()->withNotify($notify);
    }
}
