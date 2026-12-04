<?php

namespace App\Events;

use App\Models\Notifikasi;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PesanKonsultasiBaru implements ShouldBroadcastNow
{
    use Dispatchable, SerializesModels;

    public Notifikasi $notifikasi;

    public function __construct(Notifikasi $notifikasi)
    {
        $this->notifikasi = $notifikasi;
    }

    public function broadcastOn(): array
    {
        if ($this->notifikasi->masyarakatId) {
            return [
                new PrivateChannel(
                    'notifikasi.masyarakat.' . $this->notifikasi->masyarakatId
                ),
            ];
        }

        if ($this->notifikasi->userId) {
            return [
                new PrivateChannel(
                    'notifikasi.user.' . $this->notifikasi->userId
                ),
            ];
        }

        return [];
    }

    public function broadcastAs(): string
    {
        return 'notifikasi.baru';
    }

    public function broadcastWith(): array
    {
        return [
            'id' => $this->notifikasi->id,
            'judul' => $this->notifikasi->judul,
            'pesan' => $this->notifikasi->pesan,
            'link' => $this->notifikasi->link,
            'jenis' => $this->notifikasi->jenis,
            'created_at' => $this->notifikasi->created_at?->toISOString(),
        ];
    }
}