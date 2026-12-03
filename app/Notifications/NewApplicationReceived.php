<?php

namespace App\Notifications;

use App\Models\Application;
use App\Models\User;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewApplicationReceived extends Notification
{
    public function __construct(
        private readonly Application $application,
    ) {}

    /**
     * @return list<string>
     */
    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    /**
     * @param  User  $notifiable
     */
    public function toMail(object $notifiable): MailMessage
    {
        $jobTitle = $this->jobTitle();
        $applicantName = $this->applicantName();

        return (new MailMessage)
            ->subject('طلب توظيف جديد على وظيفة '.$jobTitle)
            ->greeting('مرحبًا '.$notifiable->name.'،')
            ->line('تقدم '.$applicantName.' لوظيفة "'.$jobTitle.'".')
            ->action(
                'عرض المتقدمين',
                route('employer.jobs.applicants', $this->application->job_listing_id),
            )
            ->line('يمكنك مراجعة الطلب من لوحة صاحب العمل.');
    }

    /**
     * @param  User  $notifiable
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'طلب توظيف جديد',
            'body' => 'تقدم '.$this->applicantName().' لوظيفة "'.$this->jobTitle().'".',
            'url' => route(
                'employer.jobs.applicants',
                $this->application->job_listing_id,
            ),
            'application_id' => $this->application->getKey(),
            'status' => $this->application->status,
        ];
    }

    private function jobTitle(): string
    {
        return (string) data_get($this->application, 'jobListing.title', 'وظيفة محذوفة');
    }

    private function applicantName(): string
    {
        return (string) data_get($this->application, 'user.name', 'متقدم');
    }
}
