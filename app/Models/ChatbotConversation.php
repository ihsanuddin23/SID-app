<?php
// app/Models/ChatbotConversation.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatbotConversation extends Model
{
    use HasFactory;

    protected $fillable = [
        'session_id',
        'user_message',
        'bot_response',
        'intent',
        'confidence',
    ];

    protected $casts = [
        'bot_response' => 'array',
        'confidence' => 'float',
    ];

    /**
     * Mendapatkan pesan bot yang mudah dibaca
     */
    public function getBotMessageAttribute()
    {
        if (is_string($this->bot_response)) {
            $response = json_decode($this->bot_response, true);
        } else {
            $response = $this->bot_response;
        }

        return $response['message'] ?? '';
    }

    /**
     * Mendapatkan intent yang mudah dibaca
     */
    public function getIntentNameAttribute()
    {
        $intents = [
            'salam' => 'Salam/Pembuka',
            'surat_pindah' => 'Surat Keterangan Pindah',
            'surat_miskin' => 'Surat Keterangan Miskin',
            'surat_pengantar' => 'Surat Keterangan Pengantar',
            'cek_status' => 'Cek Status Surat',
        ];

        return $intents[$this->intent] ?? $this->intent;
    }

    /**
     * Mendapatkan surat yang terkait dengan percakapan ini
     */
    public function letter()
    {
        return ChatbotLetter::where('session_id', $this->session_id)->first();
    }
}
