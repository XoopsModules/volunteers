<?php

declare(strict_types=1);

use Xmf\Query\QueryBuilder;

require dirname(__DIR__, 3) . '/include/cp_header.php';

$db     = $xoops->db();
$result = $db->query('SELECT member_id, points FROM ' . $db->prefix('volunteers_points') . ' ORDER BY points DESC, member_id LIMIT 50');
$points = [];
while ($db->isResultSet($result) && $row = $db->fetchArray($result)) {
    $points[] = $row;
}

$page = $xoops->header('volunteers_admin.tpl');
$page->assign(['points' => $points]);
$xoops->admin()->home(numbers: [
    _AM_VOLUNTEERS_MEMBERS => count($points),
    _AM_VOLUNTEERS_POINTS  => (int) array_sum(array_column($points, 'points')),
]);
$xoops->footer();
