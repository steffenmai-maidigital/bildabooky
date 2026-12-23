<?php

namespace App\Support;

use RuntimeException;

/**
 * Die Sicherung vor einem Löschen ist gescheitert: Es wurde nichts gelöscht.
 *
 * The backup before a deletion failed: nothing was deleted.
 */
class BackupFailed extends RuntimeException
{
}
