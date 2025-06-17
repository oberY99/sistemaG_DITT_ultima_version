<?php

namespace App\Session;

use Illuminate\Session\DatabaseSessionHandler as BaseDatabaseSessionHandler;

class DatabaseSessionHandler extends BaseDatabaseSessionHandler
{
    /**
     * Get the user ID from the session payload.
     */
    protected function getUserIdFromPayload($payload)
    {
        $data = unserialize($payload);
        
        if (isset($data['login_web_59ba36addc2b2f9401580f014c7f58ea4e30989d'])) {
            return $data['login_web_59ba36addc2b2f9401580f014c7f58ea4e30989d'];
        }
        
        return null;
    }

    /**
     * Perform an insert operation on the session ID.
     */
    protected function performInsert($sessionId, $payload)
    {
        $userId = $this->getUserIdFromPayload($payload);

        return $this->getQuery()->insert([
            'id' => $sessionId,
            'usuario_id' => $userId, // Usar usuario_id en lugar de user_id
            'ip_address' => request()->ip(),
            'user_agent' => substr(request()->header('User-Agent'), 0, 500),
            'payload' => base64_encode($payload),
            'last_activity' => $this->currentTime(),
        ]);
    }

    /**
     * Perform an update operation on the session ID.
     */
    protected function performUpdate($sessionId, $payload)
    {
        $userId = $this->getUserIdFromPayload($payload);

        return $this->getQuery()->where('id', $sessionId)->update([
            'usuario_id' => $userId, // Usar usuario_id en lugar de user_id
            'payload' => base64_encode($payload),
            'last_activity' => $this->currentTime(),
            'ip_address' => request()->ip(),
            'user_agent' => substr(request()->header('User-Agent'), 0, 500),
        ]);
    }
}