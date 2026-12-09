<?php

namespace App\Modules\System\Services;

use App\Modules\Settings\Services\SettingsService;
use App\Modules\System\Models\NotificationTemplate;
use App\Modules\System\Models\SmsLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CommunicationService
{
    public function __construct(private readonly SettingsService $settings) {}

    /**
     * @param  array<string, string|int|float>  $variables
     */
    public function sendSmsFromTemplate(string $phone, string $templateKey, array $variables = [], ?string $locale = null): SmsLog
    {
        $template = NotificationTemplate::query()->where('key', $templateKey)->where('is_active', true)->first();
        $vars = array_merge(['company_name' => $this->settings->companyName($locale)], $variables);
        $message = $template !== null
            ? $template->render($vars, $locale)
            : (string) ($variables['fallback_message'] ?? "Update from {$vars['company_name']}");

        return $this->sendSms($phone, $message, $templateKey);
    }

    public function sendSms(string $phone, string $message, ?string $templateKey = null): SmsLog
    {
        $provider = (string) $this->settings->get('sms_provider', 'log');
        $apiKey = (string) $this->settings->get('sms_api_key', '');
        $senderId = (string) $this->settings->get('sms_sender_id', 'SAFARBD');
        $cleanPhone = preg_replace('/[^0-9+]/', '', trim($phone)) ?? $phone;

        $status = 'sent';
        $responseBody = 'Logged locally';

        if ((bool) $this->settings->get('sms_enabled', true) && $provider !== 'log' && filled($apiKey)) {
            try {
                $response = match ($provider) {
                    'sslwireless' => Http::timeout(10)->post('https://smsplus.sslwireless.com/api/v3/send-sms', [
                        'api_token' => $apiKey,
                        'sid' => $senderId,
                        'msisdn' => $cleanPhone,
                        'sms' => $message,
                        'csms_id' => uniqid('tams_', true),
                    ]),
                    'bulksmsbd' => Http::timeout(10)->get('http://bulksmsbd.net/api/smsapi', [
                        'api_key' => $apiKey,
                        'senderid' => $senderId,
                        'number' => $cleanPhone,
                        'message' => $message,
                    ]),
                    'mimsms' => Http::timeout(10)->post('https://api.mimsms.com/api/SmsSending/SMS', [
                        'ApiKey' => $apiKey,
                        'SenderName' => $senderId,
                        'MobileNumber' => $cleanPhone,
                        'Message' => $message,
                    ]),
                    default => null,
                };

                if ($response !== null) {
                    $status = $response->successful() ? 'sent' : 'failed';
                    $responseBody = substr($response->body(), 0, 500);
                }
            } catch (\Throwable $e) {
                $status = 'failed';
                $responseBody = $e->getMessage();
            }
        } else {
            Log::info("[SMS:{$provider}] To {$cleanPhone}: {$message}");
        }

        return SmsLog::query()->create([
            'branch_id' => Auth::user()?->branch_id,
            'provider' => $provider,
            'recipient_phone' => $cleanPhone,
            'message' => $message,
            'template_key' => $templateKey,
            'status' => $status,
            'provider_response' => $responseBody,
            'sent_by' => Auth::id(),
            'sent_at' => now(),
        ]);
    }

    /**
     * @param  array<string, string|int|float>  $variables
     */
    public function whatsappLink(string $phone, string $templateKey, array $variables = [], ?string $locale = null): string
    {
        $template = NotificationTemplate::query()->where('key', $templateKey)->first();
        $vars = array_merge(['company_name' => $this->settings->companyName($locale)], $variables);
        $text = $template !== null ? $template->render($vars, $locale) : "Assalamu Alaikum from {$vars['company_name']}";
        $digits = preg_replace('/[^0-9]/', '', $phone) ?? '';

        return "https://wa.me/{$digits}?text=".rawurlencode($text);
    }
}
