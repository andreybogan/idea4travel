<?php

namespace app\helpers;

use app\Models\program\Program;
use app\Models\User;
use app\services\Mailer;

/**
 * Class MailHelpers содерижит шаблоны писем.
 * @package app\helpers
 */
class MailHelpers
{
    /**
     * ПРИМЕР МЕТОДА ОТПРАВЛЯЮЩЕГО ПИСЬМО.
     * @param User $user
     * @param Program $program
     * @param $message
     */
    public static function sendEmailToPartnerProgramRejectModeration(User $user, Program $program, $message)
    {
        $subject = "Программа {$program->name} отклонена";
        $message = "
					<h2>Здравствуйте, {$user->last_name} {$user->first_name}</h2>
					<p>Программа " . $program->name . ", которую вы отправляли на модерацию отклонена по следующей причине:</p>
					<p>{$message}</p>
					<p>Для того чтобы опубликовать тур вам необходимо исправить ошибки и отправить программу на модерацию.</p>
					<p><a href=\"https://" . $_SERVER['HTTP_HOST'] . "/programs/edit/" . $program->id . "\">Исправить программу</a></p>
					";
        Mailer::mail($user->email, $subject, $message);
    }

}
