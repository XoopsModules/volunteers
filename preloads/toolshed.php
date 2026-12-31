<?php

declare(strict_types=1);

use XoopsModules\Toolshed\ToolBorrowed;

/** Counts a point for everybody who lends a tool. */
final class VolunteersToolshedPreload extends XoopsPreloadItem
{
    public static function eventToolshedToolBorrowed(ToolBorrowed $event): void
    {
        $xoopsDB = $GLOBALS['xoopsDB'];
        $xoopsDB->exec(sprintf(
            'INSERT INTO %s (member_id, points) VALUES (%u, 1) ON DUPLICATE KEY UPDATE points = points + 1',
            $xoopsDB->prefix('volunteers_points'),
            $event->ownerId,
        ));
    }
}
