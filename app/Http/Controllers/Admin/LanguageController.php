<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Language;
use Illuminate\Support\Facades\File;


class LanguageController extends Controller
{

    public function langManage($lang = false)
    {
        $pageTitle = 'Language Manager';
        $languages = Language::orderBy('is_default','desc')->get();
        return view('admin.language.lang', compact('pageTitle', 'languages'));
    }

    public function langStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:40',
            'code' => 'required|string|max:40|unique:languages|regex:/^[a-z]{2,5}$/'
        ]);

        // Sanitize language code to prevent path traversal
        $langCode = strtolower(preg_replace('/[^a-z]/', '', $request->code));
        
        if (strlen($langCode) < 2 || strlen($langCode) > 5) {
            $notify[] = ['error', 'Invalid language code format'];
            return back()->withNotify($notify);
        }

        $sourceFile = resource_path('lang/en.json');
        if (!file_exists($sourceFile)) {
            $notify[] = ['error', 'Source language file not found'];
            return back()->withNotify($notify);
        }

        $data = file_get_contents($sourceFile);
        $json_file = $langCode . '.json';
        $path = resource_path('lang/') . $json_file;

        // Validate the path is within expected directory
        $realPath = realpath(dirname($path));
        $expectedPath = realpath(resource_path('lang'));
        
        if (!$realPath || !$expectedPath || strpos($realPath, $expectedPath) !== 0) {
            $notify[] = ['error', 'Invalid file path'];
            return back()->withNotify($notify);
        }

        File::put($path, $data);

        $language = new Language();

        if ($request->is_default) {
            $lang = $language->where('is_default', 1)->first();
            if ($lang) {
                $lang->is_default = 0;
                $lang->save();
            }
        }
        
        $language->name = $request->name;
        $language->code = $langCode;
        $language->is_default = $request->is_default ? 1 : 0;
        $language->save();

        $notify[] = ['success', 'Language added successfully'];
        return back()->withNotify($notify);
    }

    public function langUpdate(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
        ]);

        $language = Language::findOrFail($id);

        if (!$request->is_default) {
            $defaultLang = Language::where('is_default', 1)->where('id','!=',$id)->exists();
            if (!$defaultLang) {
                $notify[] = ['error','You\'ve to set another language as default before unset this'];
                return back()->withNotify($notify);
            }
        }

        $language->name = $request->name;
        $language->is_default = $request->is_default ? 1 : 0;
        $language->save();

        if ($request->is_default) {
            $lang = Language::where('is_default', 1)->where('id','!=',$language->id)->first();
            if ($lang) {
                $lang->is_default = 0;
                $lang->save();
            }
        }

        $notify[] = ['success', 'Update successfully'];
        return back()->withNotify($notify);
    }

    public function langDelete($id)
    {
        $lang = Language::find($id);
        fileManager()->removeFile(resource_path('lang/') . $lang->code . '.json');
        $lang->delete();
        $notify[] = ['success', 'Language deleted successfully'];
        return back()->withNotify($notify);
    }

    public function langEdit($id)
    {
        $lang = Language::find($id);
        $pageTitle = "Update " . $lang->name . " Keywords";
        $json = file_get_contents(resource_path('lang/') . $lang->code . '.json');
        $list_lang = Language::all();


        if (empty($json)) {
            $notify[] = ['error', 'File not found'];
            return back()->withNotify($notify);
        }
        $json = json_decode($json);

        return view('admin.language.edit_lang', compact('pageTitle', 'json', 'lang', 'list_lang'));
    }

    public function langImport(Request $request)
    {
        $request->validate([
            'toLangid' => 'required|exists:languages,id',
            'id' => 'required|exists:languages,id'
        ]);

        $tolang = Language::findOrFail($request->toLangid);
        $fromLang = Language::findOrFail($request->id);
        
        // Validate file paths to prevent directory traversal
        $fromPath = resource_path('lang/') . $fromLang->code . '.json';
        $toPath = resource_path('lang/') . $tolang->code . '.json';
        
        $langDir = realpath(resource_path('lang'));
        $fromRealPath = realpath($fromPath);
        $toRealPath = realpath(dirname($toPath));
        
        if (!$fromRealPath || !$toRealPath || 
            strpos($fromRealPath, $langDir) !== 0 || 
            strpos($toRealPath, $langDir) !== 0) {
            return response()->json(['error' => 'Invalid file path'], 400);
        }

        if (!file_exists($fromPath)) {
            return response()->json(['error' => 'Source language file not found'], 404);
        }

        $json = file_get_contents($fromPath);
        $json_arr = json_decode($json, true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            return response()->json(['error' => 'Invalid JSON in source file'], 400);
        }

        file_put_contents($toPath, json_encode($json_arr, JSON_PRETTY_PRINT));

        return response()->json(['success' => 'Language imported successfully']);
    }

    public function storeLanguageJson(Request $request, $id)
    {
        $lang = Language::findOrFail($id);
        $request->validate([
            'key' => 'required|string|max:255|regex:/^[a-zA-Z0-9_.-]+$/',
            'value' => 'required|string|max:1000'
        ]);

        $filePath = resource_path('lang/') . $lang->code . '.json';
        
        // Validate file path
        $langDir = realpath(resource_path('lang'));
        $realPath = realpath(dirname($filePath));
        
        if (!$realPath || strpos($realPath, $langDir) !== 0) {
            $notify[] = ['error', 'Invalid file path'];
            return back()->withNotify($notify);
        }

        if (!file_exists($filePath)) {
            $notify[] = ['error', 'Language file not found'];
            return back()->withNotify($notify);
        }

        $items = file_get_contents($filePath);
        $itemData = json_decode($items, true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            $notify[] = ['error', 'Invalid JSON in language file'];
            return back()->withNotify($notify);
        }

        $reqKey = trim($request->key);

        if (array_key_exists($reqKey, $itemData)) {
            $notify[] = ['error', "Key already exists"];
            return back()->withNotify($notify);
        }

        $itemData[$reqKey] = trim($request->value);
        
        if (file_put_contents($filePath, json_encode($itemData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))) {
            $notify[] = ['success', "Language key added successfully"];
        } else {
            $notify[] = ['error', "Failed to save language file"];
        }
        
        return back()->withNotify($notify);
    }
    public function deleteLanguageJson(Request $request, $id)
    {
        $this->validate($request, [
            'key' => 'required',
            'value' => 'required'
        ]);

        $key = $request->key;
        $lang = Language::find($id);
        $data = file_get_contents(resource_path('lang/') . $lang->code . '.json');

        $json_arr = json_decode($data, true);
        unset($json_arr[$key]);

        file_put_contents(resource_path('lang/'). $lang->code . '.json', json_encode($json_arr));
        $notify[] = ['success', "Language key deleted successfully"];
        return back()->withNotify($notify);
    }
    public function updateLanguageJson(Request $request, $id)
    {
        $lang = Language::findOrFail($id);
        $request->validate([
            'key' => 'required|string|max:255|regex:/^[a-zA-Z0-9_.-]+$/',
            'value' => 'required|string|max:1000'
        ]);

        $filePath = resource_path('lang/') . $lang->code . '.json';
        
        // Validate file path
        $langDir = realpath(resource_path('lang'));
        $realPath = realpath(dirname($filePath));
        
        if (!$realPath || strpos($realPath, $langDir) !== 0) {
            $notify[] = ['error', 'Invalid file path'];
            return back()->withNotify($notify);
        }

        if (!file_exists($filePath)) {
            $notify[] = ['error', 'Language file not found'];
            return back()->withNotify($notify);
        }

        $data = file_get_contents($filePath);
        $json_arr = json_decode($data, true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            $notify[] = ['error', 'Invalid JSON in language file'];
            return back()->withNotify($notify);
        }

        $key = trim($request->key);
        $json_arr[$key] = trim($request->value);

        if (file_put_contents($filePath, json_encode($json_arr, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))) {
            $notify[] = ['success', 'Language key updated successfully'];
        } else {
            $notify[] = ['error', 'Failed to save language file'];
        }

        return back()->withNotify($notify);
    }

}
