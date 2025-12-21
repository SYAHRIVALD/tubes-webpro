<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Enrollment;

class EnrollmentRequested extends Notification implements ShouldQueue
{
    use Queueable;

    protected $enrollment;

    public function __construct(Enrollment $enrollment)
    {
        $this->enrollment = $enrollment;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject("Permintaan Enrollment Baru - {$this->enrollment->mahasiswa->user->name}")
            ->greeting("Halo {$notifiable->name}!")
            ->line("Mahasiswa **{$this->enrollment->mahasiswa->user->name}** ({$this->enrollment->mahasiswa->nim}) mengajukan permintaan enrollment untuk mata kuliah Anda.")
            ->line("**Mata Kuliah:** {$this->enrollment->matkul->nama}")
            ->action('Tinjau Permintaan', route('dosen.enrollments.index'))
            ->line('Silakan tinjau dan berikan keputusan atas permintaan ini.')
            ->salutation('Salam, Sistem Presensi');
    }

    public function toDatabase($notifiable)
    {
        return [
            'type' => 'enrollment_requested',
            'enrollment_id' => $this->enrollment->id,
            'mahasiswa_name' => $this->enrollment->mahasiswa->user->name,
            'mahasiswa_nim' => $this->enrollment->mahasiswa->nim,
            'matkul_name' => $this->enrollment->matkul->nama,
            'message' => "Permintaan enrollment dari {$this->enrollment->mahasiswa->user->name} untuk {$this->enrollment->matkul->nama}"
        ];
    }
}
