<?php

// SPDX-FileCopyrightText: 2018 Icinga GmbH <https://icinga.com>
// SPDX-License-Identifier: GPL-3.0-or-later

namespace Icinga\Module\Vspheredb;

use RuntimeException;

class SafeCacheDir
{
    protected static $currentUser;

    /**
     * Get the cache directory for the current process
     *
     * @return string Path with the current account name or its UID as the suffix
     *
     * @throws RuntimeException If the cache directory cannot be claimed or POSIX is unavailable
     */
    public static function getDirectory()
    {
        $directory = sprintf(
            '%s/%s-%s',
            sys_get_temp_dir(),
            'iwebVsphere',
            static::getCurrentUsername()
        );

        static::claimDirectory($directory);

        return $directory;
    }

    /**
     * @param $directory
     * @return string
     */
    public static function getSubDirectory($directory)
    {
        $subDir = static::getDirectory() . "/$directory";
        static::claimDirectory($subDir);

        return $subDir;
    }

    /**
     * Create a private cache directory or verify its ownership
     *
     * @param string $directory
     *
     * @return void
     *
     * @throws RuntimeException If the directory cannot be created or its owner cannot be verified
     */
    protected static function claimDirectory($directory)
    {
        if (file_exists($directory)) {
            if (fileowner($directory) !== static::getCurrentUid()) {
                throw new RuntimeException(sprintf(
                    '%s exists, but does not belong to %s',
                    $directory,
                    static::getCurrentUsername()
                ));
            }
        } else {
            if (! @mkdir($directory, 0700)) {
                throw new RuntimeException(sprintf(
                    'Could not create %s',
                    $directory
                ));
            }
        }
    }

    /**
     * Get the current account name
     *
     * @return string Account name or the effective UID as a string if name lookup fails
     *
     * @throws RuntimeException If the POSIX extension is unavailable
     */
    protected static function getCurrentUsername()
    {
        if (static::$currentUser === null) {
            static::$currentUser = static::uidToName(static::getCurrentUid());
        }

        return static::$currentUser;
    }

    /**
     * Get the effective UID of the current process
     *
     * @return int
     *
     * @throws RuntimeException If the POSIX extension is unavailable
     */
    protected static function getCurrentUid(): int
    {
        if (! function_exists('posix_geteuid')) {
            throw new RuntimeException('POSIX methods not available, is php-posix installed and enabled?');
        }

        return posix_geteuid();
    }

    /**
     * Resolve a UID to an account name
     *
     * @param int $uid
     *
     * @return string Account name or the UID as a string if name lookup fails
     */
    protected static function uidToName($uid)
    {
        $info = posix_getpwuid($uid);
        return $info === false ? (string) $uid : $info['name'];
    }
}
