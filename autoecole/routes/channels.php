<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('user.{userId}', function ($user, string $userId) {
    return (string) $user->Id_Utilisateur === (string) $userId;
});
