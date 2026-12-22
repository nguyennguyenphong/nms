<?php

namespace App\Modules\User\Presentation\Http\Controllers\Website\EmailSubscriber;

use App\Models\EmailSubscriber;
use App\Modules\Admin\Application\Services\ExportTemplate\ExportTemplateRenderService;
use App\Modules\Common\Presentation\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class SubscriptionController extends Controller
{
    /**
     * Handle AJAX email registrations for newsletters/updates.
     */
    public function subscribe(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|max:255',
            'name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
        ], [
            'email.required' => 'Vui lòng nhập địa chỉ email.',
            'email.email' => 'Địa chỉ email không đúng định dạng.',
            'email.max' => 'Địa chỉ email quá dài.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $email = strtolower(trim($request->input('email')));

        // Check if subscriber already exists
        $subscriber = EmailSubscriber::where('email', $email)->first();

        if ($subscriber) {
            if ($subscriber->status === 'unsubscribed') {
                $subscriber->status = 'active';
                $subscriber->unsubscribed_at = null;
                $subscriber->subscribed_at = now();
                $subscriber->save();

                return response()->json([
                    'success' => true,
                    'message' => 'Đăng ký nhận tin lại thành công!',
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Email này đã đăng ký nhận tin từ trước.',
            ], 409);
        }

        // Create new subscriber
        EmailSubscriber::create([
            'email' => $email,
            'name' => $request->input('name') ?? explode('@', $email)[0],
            'phone' => $request->input('phone'),
            'subscription_type' => $request->input('subscription_type', 'all'),
            'frequency' => $request->input('frequency', 'weekly'),
            'status' => 'active',
            'unsubscribe_token' => Str::random(48),
            'subscribed_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Đăng ký nhận tin thành công! Cảm ơn bạn đã quan tâm.',
        ]);
    }

    /**
     * One-click unsubscribe handler from email links.
     */
    public function unsubscribe(string $token)
    {
        $subscriber = EmailSubscriber::query()
            ->where('unsubscribe_token', $token)
            ->first();

        if (! $subscriber) {
            $html = app(ExportTemplateRenderService::class)->renderHtml(
                ['emails.unsubscribed', 'emails-unsubscribed', 'unsubscribed'],
                [
                    'success' => false,
                    'message' => 'Liên kết hủy đăng ký không hợp lệ hoặc đã hết hạn.',
                ],
                'emails.unsubscribed',
            );

            return response($html, 404);
        }

        $subscriber->processUnsubscribe();

        $html = app(ExportTemplateRenderService::class)->renderHtml(
            ['emails.unsubscribed', 'emails-unsubscribed', 'unsubscribed'],
            [
                'success' => true,
                'message' => 'Quý vị đã hủy đăng ký nhận email thành công. Quý vị sẽ không còn nhận các bản tin định kỳ từ hệ thống.',
            ],
            'emails.unsubscribed',
        );

        return response($html);
    }
}
