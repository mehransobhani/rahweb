<?php

namespace App\Enums;

enum TicketStatusEnum: string
{
    case PENDING = 'pending';
    case ACCEPT_ADMIN_1 = 'accept_admin_1';
    case REJECT_ADMIN_1 = 'reject_admin_1';
    case ACCEPT_ADMIN_2 = 'accept_admin_2';
    case REJECT_ADMIN_2 = 'reject_admin_2';


    public function getLabel(): string
    {
        return match($this) {
            self::PENDING => 'در انتظار بررسی',
            self::ACCEPT_ADMIN_1 => 'تایید شده توسط ادمین اول',
            self::REJECT_ADMIN_1 => 'رد شده توسط ادمین اول',
            self::ACCEPT_ADMIN_2 => 'تایید شده توسط ادمین دوم',
            self::REJECT_ADMIN_2 => 'رد شده توسط ادمین دوم',
        };
    }
}
