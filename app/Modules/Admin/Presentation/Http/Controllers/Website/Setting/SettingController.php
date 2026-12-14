<?php

declare(strict_types=1);

namespace App\Modules\Admin\Presentation\Http\Controllers\Website\Setting;

use App\Modules\Common\Presentation\Http\Controllers\Controller;
use App\Modules\Admin\Application\Contracts\Repositories\SettingRepositoryInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function __construct(
        private readonly SettingRepositoryInterface $settingRepository,
    ) {}

    public function index(string $section = 'account'): View
    {
        $validSections = ['account', 'appearance', 'website', 'seo'];
        if (! in_array($section, $validSections)) {
            abort(404);
        }

        // Load all settings
        $entities = $this->settingRepository->getAll();

        // Convert to convenient key-value pairs
        $settings = [];
        foreach ($entities as $entity) {
            if ($entity->getKeyName()) {
                $settings[$entity->getKeyName()] = $entity->getValue();
            }
        }

        // Current authenticated user
        $user = auth()->user();

        return view('pages.admin.setting.index', [
            'settings' => $settings,
            'user' => $user,
            'activeSection' => $section,
        ]);
    }

    public function saveBatch(Request $request, string $section): RedirectResponse
    {
        $validSections = ['account', 'appearance', 'website', 'seo'];
        if (! in_array($section, $validSections)) {
            abort(404);
        }

        // 1. Process Cache Clearing action
        if ($request->boolean('action_clear_cache')) {
            try {
                Artisan::call('cache:clear');
                Artisan::call('view:clear');
                Artisan::call('route:clear');

                $cacheResponse = redirect()->route('admin.setting.index', $section)->with('toast', [
                    'type' => 'success',
                    'message' => 'Dọn dẹp cache hệ thống thành công!',
                ]);
            } catch (\Exception $exception) {
                $cacheResponse = redirect()->back()->with('toast', [
                    'type' => 'danger',
                    'message' => 'Lỗi dọn dẹp cache: '.$exception->getMessage(),
                ]);
            }

            return $cacheResponse;
        }

        // 2. Process Profile Settings
        $user = auth()->user();
        if ($user) {
            // Update username, email, phone
            $userProfileData = [];
            if ($request->has('profile_username')) {
                $userProfileData['username'] = $request->input('profile_username');
            }
            if ($request->has('profile_email')) {
                $userProfileData['email'] = $request->input('profile_email');
            }
            if ($request->has('profile_phone')) {
                $userProfileData['phone'] = $request->input('profile_phone');
            }

            // Handle avatar upload
            if ($request->hasFile('profile_avatar')) {
                $file = $request->file('profile_avatar');
                $filename = time().'_'.$file->getClientOriginalName();
                // Store in public/uploads/avatars
                $file->move(public_path('uploads/avatars'), $filename);
                $userProfileData['user_avatar'] = '/uploads/avatars/'.$filename;
            }

            if (! empty($userProfileData)) {
                $user->update($userProfileData);
            }

            // 3. Process Password Change
            if ($request->filled('old_password') || $request->filled('new_password')) {
                $request->validate([
                    'old_password' => 'required',
                    'new_password' => 'required|min:6|same:confirm_password',
                ], [
                    'old_password.required' => 'Mật khẩu cũ không được để trống.',
                    'new_password.required' => 'Mật khẩu mới không được để trống.',
                    'new_password.min' => 'Mật khẩu mới phải có tối thiểu 6 ký tự.',
                    'new_password.same' => 'Mật khẩu xác nhận không khớp.',
                ]);

                if (! Hash::check($request->input('old_password'), $user->password)) {
                    return redirect()->back()->with('toast', [
                        'type' => 'danger',
                        'message' => 'Mật khẩu cũ không chính xác!',
                    ]);
                }

                $user->update([
                    'password' => Hash::make($request->input('new_password')),
                ]);
            }
        }

        // 4. Process System Settings Batch Save
        $systemSettings = $request->except([
            '_token',
            'action_clear_cache',
            'profile_username',
            'profile_email',
            'profile_phone',
            'profile_avatar',
            'old_password',
            'new_password',
            'confirm_password',
        ]);

        try {
            foreach ($systemSettings as $key => $value) {
                // Save setting value
                $this->settingRepository->updateValueByKey($key, $value);
            }

            $response = redirect()->route('admin.setting.index', $section)->with('toast', [
                'type' => 'success',
                'message' => 'Lưu cấu hình hệ thống thành công!',
            ]);
        } catch (\Exception $exception) {
            $response = redirect()->back()->withInput()->with('toast', [
                'type' => 'danger',
                'message' => 'Có lỗi xảy ra: '.$exception->getMessage(),
            ]);
        }

        return $response;
    }
}
