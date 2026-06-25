<?php
namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class ResetPasswordNotification extends Notification
{
    use Queueable;

    public function __construct(public string $code)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('استعادة كلمة المرور')
            ->greeting('مرحباً!')
            ->line('لقد تلقينا طلباً لاستعادة كلمة المرور الخاصة بك.')
            ->line('كود التحقق الخاص بك هو:')
            ->line("**{$this->code}**")
            ->line('هذا الكود صالح لمدة 60 دقيقة.')
            ->line('إذا لم تطلب استعادة كلمة المرور، تجاهل هذه الرسالة.');
    }
}
