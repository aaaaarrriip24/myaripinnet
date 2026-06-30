<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\NotificationLog;
use App\Models\Setting;
use App\Notifications\WhatsappManager;

class NotificationService
{
    public function __construct(private WhatsappManager $whatsapp) {}

    /**
     * Render a template and deliver it to the customer over the given channels.
     * Best-effort: every attempt is recorded in notification_logs and never throws.
     *
     * @param  array<int, string>  $channels  subset of ['wa', 'email']
     */
    public function notify(Customer $customer, string $template, array $data = [], array $channels = ['wa']): void
    {
        $message = $this->render($template, array_merge($data, ['name' => $customer->name]));
        $subject = $data['subject'] ?? 'Notifikasi '.Setting::get('company_name', 'Billing');

        foreach ($channels as $channel) {
            match ($channel) {
                'email' => $this->sendEmail($customer, $template, $message, $subject),
                default => $this->sendWhatsapp($customer, $template, $message),
            };
        }
    }

    private function sendWhatsapp(Customer $customer, string $template, string $message): void
    {
        if (empty($customer->phone)) {
            $this->log('wa', '-', $template, $message, 'skipped', 'Nomor HP kosong', $customer->id);

            return;
        }

        try {
            $result = $this->whatsapp->driver()->send($this->normalizePhone($customer->phone), $message);
            $this->log('wa', $customer->phone, $template, $message, $result['ok'] ? 'sent' : 'failed',
                $result['ok'] ? null : json_encode($result['response']), $customer->id);
        } catch (\Throwable $e) {
            $this->log('wa', $customer->phone, $template, $message, 'failed', $e->getMessage(), $customer->id);
        }
    }

    private function sendEmail(Customer $customer, string $template, string $message, string $subject): void
    {
        if (empty($customer->email)) {
            $this->log('email', '-', $template, $message, 'skipped', 'Email kosong', $customer->id);

            return;
        }

        try {
            app('mailer')->raw($message, function ($mail) use ($customer, $subject) {
                $mail->to($customer->email)->subject($subject);
            });
            $this->log('email', $customer->email, $template, $message, 'sent', null, $customer->id);
        } catch (\Throwable $e) {
            $this->log('email', $customer->email, $template, $message, 'failed', $e->getMessage(), $customer->id);
        }
    }

    private function render(string $template, array $data): string
    {
        $text = $this->templates()[$template] ?? $template;

        foreach ($data as $key => $value) {
            $text = str_replace('{'.$key.'}', (string) $value, $text);
        }

        return $text;
    }

    /**
     * Built-in templates. Placeholders use {key}. Company name is injected.
     *
     * @return array<string, string>
     */
    private function templates(): array
    {
        $company = Setting::get('company_name', 'ISP');

        return [
            'invoice_created' => "Halo {name},\nTagihan *{invoice_no}* sebesar *{total}* telah terbit.\nJatuh tempo: {due_date}.\n\nMohon lakukan pembayaran sebelum jatuh tempo. Terima kasih.\n— {$company}",
            'payment_received' => "Halo {name},\nPembayaran sebesar *{amount}* untuk tagihan {invoice_no} telah kami terima.\nTerima kasih.\n— {$company}",
            'isolated' => "Halo {name},\nLayanan internet Anda untuk sementara *dinonaktifkan* karena terdapat tagihan yang belum dibayar.\nMohon segera melakukan pembayaran agar layanan aktif kembali.\n— {$company}",
        ];
    }

    private function normalizePhone(string $phone): string
    {
        $digits = preg_replace('/\D/', '', $phone);

        if (str_starts_with($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        }

        return $digits;
    }

    private function log(string $channel, string $recipient, string $template, string $payload, string $status, ?string $error, int $customerId): void
    {
        NotificationLog::create([
            'channel' => $channel,
            'recipient' => $recipient,
            'template' => $template,
            'payload' => $payload,
            'status' => $status,
            'error' => $error,
            'sent_at' => $status === 'sent' ? now() : null,
            'customer_id' => $customerId,
        ]);
    }
}
