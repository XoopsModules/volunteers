<h2><{$smarty.const._AM_VOLUNTEERS_TOP}></h2>
<{if $points}>
    <table class="outer">
        <thead>
        <tr>
            <th><{$smarty.const._AM_VOLUNTEERS_NAME}></th>
            <th><{$smarty.const._AM_VOLUNTEERS_POINTS}></th>
        </tr>
        </thead>
        <tbody>
        <{foreach $points as $row}>
            <tr>
                <td><{$row.member_id|member:'link'}></td>
                <td><{$row.points}></td>
            </tr>
        <{/foreach}>
        </tbody>
    </table>
<{else}>
    <p><{$smarty.const._AM_VOLUNTEERS_NONE}></p>
<{/if}>
