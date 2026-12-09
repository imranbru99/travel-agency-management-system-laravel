<?php

namespace Database\Seeders;

use App\Modules\System\Models\NotificationTemplate;
use Illuminate\Database\Seeder;

class NotificationTemplatesSeeder extends Seeder
{
    public function run(): void
    {
        $templates = [
            [
                'key' => 'visa_status_updated',
                'name' => 'Visa Status Updated (SMS)',
                'channel' => 'sms',
                'body_en' => 'Dear {customer_name}, your visa file {file_number} status is now: {status}. Track online or call {company_name}.',
                'body_bn' => 'প্রিয় {customer_name}, আপনার ভিসা ফাইল {file_number}-এর বর্তমান অবস্থা: {status}। - {company_name}',
                'variables' => ['customer_name', 'file_number', 'status', 'company_name'],
            ],
            [
                'key' => 'payment_receipt',
                'name' => 'Money Receipt Confirmation (SMS)',
                'channel' => 'sms',
                'body_en' => 'Thank you {customer_name}! Payment of {amount} received (Receipt {receipt_number}). Balance due: {due_amount}. - {company_name}',
                'body_bn' => 'ধন্যবাদ {customer_name}! {amount} গ্রহণ করা হয়েছে (রসিদ {receipt_number})। বকেয়া: {due_amount}। - {company_name}',
                'variables' => ['customer_name', 'amount', 'receipt_number', 'due_amount', 'company_name'],
            ],
            [
                'key' => 'due_reminder',
                'name' => 'Payment Due Reminder (WhatsApp)',
                'channel' => 'whatsapp',
                'body_en' => 'Assalamu Alaikum {customer_name}, this is a gentle reminder that {due_amount} is due on your account with {company_name}. Please reply if you need bank/bKash details.',
                'body_bn' => 'আসসালামু আলাইকুম {customer_name}, {company_name}-এ আপনার {due_amount} বকেয়া রয়েছে। পরিশোধের জন্য আমাদের সাথে যোগাযোগ করুন।',
                'variables' => ['customer_name', 'due_amount', 'company_name'],
            ],
            [
                'key' => 'umrah_departure_broadcast',
                'name' => 'Umrah Group Departure Notice (WhatsApp)',
                'channel' => 'whatsapp',
                'body_en' => 'Assalamu Alaikum {customer_name}, our Umrah group {group_name} departs on {departure_date}. Please bring your original passport, vaccine card, and pilgrim ID card.',
                'body_bn' => 'আসসালামু আলাইকুম {customer_name}, আমাদের উমরাহ গ্রুপ {group_name} আগামী {departure_date} তারিখে যাত্রা করবে। পাসপোর্ট ও আইডি কার্ড সাথে রাখুন।',
                'variables' => ['customer_name', 'group_name', 'departure_date'],
            ],
            [
                'key' => 'passport_expiry_alert',
                'name' => 'Passport Validity Warning (Email)',
                'channel' => 'email',
                'subject' => 'Important: Passport Validity Below 6 Months',
                'body_en' => 'Dear {customer_name}, your passport expires on {expiry_date}. Most embassies require at least 6 months validity.',
                'body_bn' => 'প্রিয় {customer_name}, আপনার পাসপোর্টের মেয়াদ {expiry_date} তারিখে শেষ হবে। অনুগ্রহ করে নবায়ন করুন।',
                'variables' => ['customer_name', 'expiry_date'],
            ],
        ];

        foreach ($templates as $tpl) {
            NotificationTemplate::query()->updateOrCreate(
                ['key' => $tpl['key']],
                [...$tpl, 'is_active' => true]
            );
        }
    }
}
