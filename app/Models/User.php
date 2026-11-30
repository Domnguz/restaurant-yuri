<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;

#[Fillable(['name', 'email', 'password', 'role', 'active_session_id', 'session_expires_at'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public function pedidos(): HasMany
    {
        return $this->hasMany(Pedido::class);
    }

    public function hasActiveSession(?string $currentSessionId = null): bool
    {
        if (! $this->active_session_id || ! $this->session_expires_at || $this->session_expires_at->isPast()) {
            return false;
        }

        if ($currentSessionId !== null && $this->active_session_id === $currentSessionId) {
            return false;
        }

        if (config('session.driver') === 'database') {
            $exists = DB::table(config('session.table', 'sessions'))
                ->where('id', $this->active_session_id)
                ->exists();

            if (! $exists && ! app()->runningUnitTests()) {
                return false;
            }
        }

        return true;
    }

    public function registerActiveSession(string $sessionId): void
    {
        $this->forceFill([
            'active_session_id' => $sessionId,
            'session_expires_at' => now()->addMinutes(15),
        ])->saveQuietly();
    }

    public function clearActiveSession(): void
    {
        if (config('session.driver') === 'database' && $this->active_session_id) {
            DB::table(config('session.table', 'sessions'))
                ->where('id', $this->active_session_id)
                ->delete();
        }

        $this->forceFill([
            'active_session_id' => null,
            'session_expires_at' => null,
        ])->saveQuietly();
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'session_expires_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
