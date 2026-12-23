<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\User;

class Account
{
    public static function passwordRules(): array
    {
        return ['bail','required','string','min:8','max:72',
            'regex:/\A(?=.*\p{Lu})(?=.*\p{Nd})(?=.*[\p{P}\p{S}])/us',
            function ($attribute, $value, $fail) {
                if (strlen($value) > 72) $fail(__('Use at most 72 bytes for your password. Some characters take multiple bytes.'));
            },
            'confirmed'];
    }

    public const PASSWORD_HINT = 'Include at least one uppercase letter, one number and one special character such as !, @ or #.';

    public function changePassword(Request $request)
    {
        $data = $request->validate([
            'current_password'=>['bail','required','string','current_password'],
            'password'=>[...self::passwordRules(),'different:current_password'],
        ], [
            'password.regex'=>__(self::PASSWORD_HINT),
            'password.different'=>__('Choose a password different from your current one.'),
            'password.confirmed'=>__('The new passwords do not match.'),
        ]);

        $user = $request->user();
        $user->password = $data['password'];
        $user->setRememberToken(\Illuminate\Support\Str::random(60));
        $user->save();
        $request->session()->regenerate(true);
        return redirect()->route('profile')->with('ok',__('Password changed. Use your new password the next time you sign in.'));
    }

    public function profile(Request $request)
    {
        $user = $request->user();
        $request->merge(['username'=>User::normalizeUsername($request->input('username'))]);
        $changingLogin = $request->username !== $user->username || $request->email !== $user->email;
        $data = $request->validate([
            'name'=>'required|string|max:80',
            'username'=>User::usernameRules($user),
            'email'=>['required','email','max:200',Rule::unique('users')->ignore($user)],
            'current_password'=>[$changingLogin ? 'required' : 'nullable','string','current_password'],
        ]);
        unset($data['current_password']);
        $user->update($data);
        return back()->with('ok',__('Profile updated.'));
    }

    public function appearance(Request $request)
    {
        $request->user()->update($request->validate(['theme'=>'required|in:system,light,dark']));
        return redirect()->route('dashboard')->with('ok',__('Appearance saved. You can change it anytime in Settings.'));
    }

    public function settings(Request $request)
    {
        $request->user()->update($request->validate([
            'default_currency'=>'required|in:MYR,IDR',
            'ui_locale'=>'sometimes|required|in:en,id,ms,zh_CN',
            'report_locale'=>'sometimes|required|in:en,id,ms,zh_CN',
            'theme'=>'sometimes|required|in:system,light,dark',
        ]));
        app()->setLocale($request->user()->ui_locale ?? 'en');
        return back()->with('ok',__('Settings saved.'));
    }
}
