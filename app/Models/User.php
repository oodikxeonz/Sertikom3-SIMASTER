<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'avatar', // TAMBAH INI
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Get the URL for the user's avatar.
     */
    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar && Storage::disk('public')->exists($this->avatar)) {
            return Storage::url($this->avatar);
        }
        
        // Default avatar berdasarkan inisial nama
        $initials = strtoupper(substr($this->name, 0, 2));
        $colors = ['blue', 'green', 'purple', 'orange', 'indigo', 'pink'];
        $colorIndex = crc32($this->email) % count($colors);
        $color = $colors[$colorIndex];
        
        return "https://ui-avatars.com/api/?name=" . urlencode($initials) . 
               "&color=FFFFFF&background=" . $this->getColorHex($color);
    }

    /**
     * Get color hex code for avatar.
     */
    private function getColorHex(string $color): string
    {
        $colors = [
            'blue' => '3B82F6',
            'green' => '10B981',
            'purple' => '8B5CF6',
            'orange' => 'F97316',
            'indigo' => '6366F1',
            'pink' => 'EC4899',
        ];
        
        return $colors[$color] ?? '6B7280';
    }

    /**
     * Get user's initials for avatar.
     */
    public function getInitialsAttribute(): string
    {
        $words = explode(' ', $this->name);
        $initials = '';
        
        if (count($words) >= 2) {
            $initials = strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
        } else {
            $initials = strtoupper(substr($this->name, 0, 2));
        }
        
        return $initials;
    }
}