<?php

declare(strict_types=1);

namespace Dotclear\Plugin\FrontendWebauthn;

use Dotclear\App;
use Dotclear\Database\Statement\DeleteStatement;
use Dotclear\Helper\Process\TraitProcess;
use Exception;

/**
 * @brief       FrontendWebauthn install class.
 * @ingroup     FrontendWebauthn
 *
 * @author      Jean-Christian Paul Denis
 * @copyright   AGPL-3.0
 */
class Install
{
    use TraitProcess;

    public static function init(): bool
    {
        return self::status(My::checkContext(My::INSTALL));
    }

    public static function process(): bool
    {
        if (!self::status()) {
            return false;
        }

        try {
            // Before 0.7, frontend passkeys were stored with the backend ones and could be used to sign in backend.
            // They can not be told apart, so all passkeys are deleted, users must register them again.
            $old_version = App::version()->getVersion(My::id());
            if ($old_version !== '' && version_compare($old_version, '0.7', '<')) {
                $sql = new DeleteStatement();
                $sql
                    ->from(App::db()->con()->prefix() . App::credential()::CREDENTIAL_TABLE_NAME)
                    ->where('credential_type = ' . $sql->quote('webauthn'))
                    ->delete();
            }

            return true;
        } catch (Exception $exception) {
            App::error()->add($exception->getMessage());

            return false;
        }
    }
}
