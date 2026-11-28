<?php

// Disallow direct access to this file for security reasons
if (!defined("IN_MYBB")) {
    die("Direct initialization of this file is not allowed.");
}


function groupoverview_info()
{
    return array(
        "name" => "Übersicht für Gruppen und Charaktergeschlechter",
        "description" => "Hier kannst du eine Übersicht generieren, bei der die Gruppen und Geschlechter auf dem Index gezählt werden und die Gruppenmitglieder in einer Übersicht dargestellt.",
        "website" => "",
        "author" => "Ales",
        "authorsite" => "https://github.com/Ales12",
        "version" => "1.0",
        "guid" => "",
        "codename" => "",
        "compatibility" => "18*"
    );
}

function groupoverview_install()
{
    global $db, $mybb;

    $setting_group = array(
        'name' => 'groupoverview',
        'title' => 'Einstellung für die Gruppen- und Geschlechterübersicht',
        'description' => 'This is my plugin and it does some things',
        'disporder' => 5, // The order your setting group will display
        'isdefault' => 0
    );

    $gid = $db->insert_query("settinggroups", $setting_group);
    $setting_array = array(
        'groupoverview_guests' => array(
            'title' => 'Gästezugang',
            'description' => 'Dürfen Gäste die Übersichten sehen?',
            'optionscode' => 'yesno',
            'value' => 1,
            'disporder' => 0
        ),
        // A text setting
        'groupoverview_gender' => array(
            'title' => 'FID für Charaktergeschlecht',
            'description' => 'Gebe hier die FID für das Profil ein, in welchem das Charaktergeschlecht ausgewählt wird:',
            'optionscode' => 'numeric',
            'value' => '3', // Default
            'disporder' => 1
        ),
        // A select box
        'groupoverview_groups' => array(
            'title' => 'Gruppenauswahl',
            'description' => 'Welche Gruppen sollen gezählt werden?:',
            'optionscode' => 'groupselect',
            'value' => 0,
            'disporder' => 2
        ),
        'groupoverview_player' => array(
            'title' => 'Spieler zählen',
            'description' => 'Soll die Anzahl der Spieler mit ausgezählt werden?',
            'optionscode' => 'yesno',
            'value' => 1,
            'disporder' => 4
        ),
        'groupoverview_excluded' => array(
            'title' => 'Ausgeschlossene UIDs',
            'description' => 'Welche UIDs sollen nicht mit bei den Usern gezählt werden?:',
            'optionscode' => 'text',
            'value' => '3,7', // Default
            'disporder' => 5
        ),
        'groupoverview_nick' => array(
            'title' => 'FID für Spielername',
            'description' => 'Gebe hier die FID für das Profil ein, in welchem das Spielername eingetragen wird wird:',
            'optionscode' => 'numeric',
            'value' => '1', // Default
            'disporder' => 6
        ),


    );

    foreach ($setting_array as $name => $setting) {
        $setting['name'] = $name;
        $setting['gid'] = $gid;

        $db->insert_query('settings', $setting);
    }


    $insert_array = array(
        'title' => 'groupoverview',
        'template' => $db->escape_string('<html>
<head>
<title>{$mybb->settings[\'bbname\']} - {$group_title}</title>
{$headerinclude}
</head>
<body>
{$header}
<table border="0" cellspacing="{$theme[\'borderwidth\']}" cellpadding="{$theme[\'tablespace\']}" class="tborder">
<tr>
<td class="thead"><strong>{$group_title}</strong></td>
</tr>
<tr>
<td class="trow1" align="center">	{$multipage}
	<div class="groupview_flex">
{$user_bit}
	</div>
	{$multipage}</td>
</tr>
</table>
{$footer}
</body>
</html>'),
        'sid' => '-1',
        'version' => '',
        'dateline' => TIME_NOW
    );
    $db->insert_query("templates", $insert_array);

    $insert_array = array(
        'title' => 'groupoverview_bit',
        'template' => $db->escape_string('<div class="groupview_box">
	<div class="groupview_charaname">{$user}</div>
	<div class="groupview_player">{$player}</div>
	<div class="groupview_avatar">{$user_ava}</div>	
	<div class="groupview_info">{$regdate}</div>
	<div class="groupview_info">{$lastvisit}</div>
</div>'),
        'sid' => '-1',
        'version' => '',
        'dateline' => TIME_NOW
    );
    $db->insert_query("templates", $insert_array);

    $insert_array = array(
        'title' => 'groupoverview_gender',
        'template' => $db->escape_string('{$count_gender}'),
        'sid' => '-1',
        'version' => '',
        'dateline' => TIME_NOW
    );
    $db->insert_query("templates", $insert_array);

    $insert_array = array(
        'title' => 'groupoverview_group',
        'template' => $db->escape_string('<a href="misc.php?action=groupoverview&group={$group}">{$count_group}</a>'),
        'sid' => '-1',
        'version' => '',
        'dateline' => TIME_NOW
    );
    $db->insert_query("templates", $insert_array);

    $insert_array = array(
        'title' => 'groupoverview_index',
        'template' => $db->escape_string('<tr>
<td class="tcat"><span class="smalltext"><strong>{$lang->groupoverview}</strong></span></td>
</tr>
<tr>
<td class="trow1"><span class="smalltext">
	{$count_player}
	{$count_charas}
	{$groupoverview_group}
	{$groupoverview_gender}</span></td>
</tr>'),
        'sid' => '-1',
        'version' => '',
        'dateline' => TIME_NOW
    );
    $db->insert_query("templates", $insert_array);
    $css = array(
        'name' => 'groupoverview.css',
        'tid' => 10,
        'attachedto' => '',
        "stylesheet" => '.groupview_flex{
	display: flex;
	flex-wrap: wrap;
	align-items: center;
}

.groupview_box{
	width: 25%;
	margin: 10px;
	text-align: center;	
}

.groupview_charaname{
	font-size: 18px;
	margin: 2px auto;
	text-align:center;
}

.groupview_player{
	font-size: 11px;
	margin: 5px auto;
}

.groupview_avatar{
	margin: 5px auto;	
}

.groupview_info{
		background: #0072BC;
		text-align: center;
	font-size: 10px;
	color: #fff;
	padding:  5px;
	margin: 2px auto;
}

.groupview_nochara{
	text-align: center;
	width: 100%;
	padding: 10px;
}
        ',
        'cachefile' => $db->escape_string(str_replace('/', '', 'groupoverview.css')),
        'lastmodified' => time()
    );

    require_once MYBB_ADMIN_DIR . "inc/functions_themes.php";

    $sid = $db->insert_query("themestylesheets", $css);
    $db->update_query("themestylesheets", array("cachefile" => "css.php?stylesheet=" . $sid), "sid = '" . $sid . "'", 1);

    $tids = $db->simple_select("themes", "tid");
    while ($theme = $db->fetch_array($tids)) {
        update_theme_stylesheet_list($theme['tid']);
    }
    // Don't forget this!
    rebuild_settings();

}

function groupoverview_is_installed()
{

    global $mybb;
    if (isset($mybb->settings['groupoverview_groups'])) {
        return true;
    }

    return false;

}

function groupoverview_uninstall()
{
    global $db;

    $db->delete_query('settings', "name IN ('groupoverview_gender','groupoverview_groups','groupoverview_player','groupoverview_nick','groupoverview_excluded','groupoverview_guests')");
    $db->delete_query('settinggroups', "name = 'groupoverview'");
    require_once MYBB_ADMIN_DIR . "inc/functions_themes.php";
    $db->delete_query("themestylesheets", "name = 'groupoverview.css'");
    $query = $db->simple_select("themes", "tid");
    while ($theme = $db->fetch_array($query)) {
        update_theme_stylesheet_list($theme['tid']);
    }

    $db->delete_query("templates", "title IN ('groupoverview','groupoverview_bit','groupoverview_gender','groupoverview_group','groupoverview_index')");

    // Don't forget this
    rebuild_settings();

}

function groupoverview_activate()
{
    require MYBB_ROOT . "/inc/adminfunctions_templates.php";
    find_replace_templatesets("index_boardstats", "#" . preg_quote('{$whosonline}') . "#i", '{$whosonline}{$groupoverview_index}	');
}

function groupoverview_deactivate()
{
    require MYBB_ROOT . "/inc/adminfunctions_templates.php";
    find_replace_templatesets("index_boardstats", "#" . preg_quote('{$groupoverview_index}') . "#i", '', 0);
}


// Index zählen :D

$plugins->add_hook("index_start", "groupoverview_index");

function groupoverview_ids($value)
{
    return array_values(array_unique(array_filter(array_map('intval', explode(',', (string)$value)), function ($id) {
        return $id > 0;
    })));
}

function groupoverview_selected_groups()
{
    global $db, $mybb;
    $setting = (string)($mybb->settings['groupoverview_groups'] ?? '');
    $ids = groupoverview_ids($setting);
    if ($setting !== '-1' && !$ids) { return array(); }
    $where = $setting === '-1' ? '' : 'gid IN (' . implode(',', $ids) . ')';
    $query = $db->simple_select('usergroups', 'gid,title,namestyle', $where, array('order_by' => 'title'));
    $groups = array();
    while ($row = $db->fetch_array($query)) {
        $groups[(int)$row['gid']] = $row;
    }
    if ($setting !== '-1') {
        $ordered = array();
        foreach ($ids as $id) {
            if (isset($groups[$id])) { $ordered[$id] = $groups[$id]; }
        }
        return $ordered;
    }
    return $groups;
}

function groupoverview_index()
{
    global $db, $templates, $mybb, $lang, $groupoverview_index;
    $groupoverview_index = $groupoverview_group = $groupoverview_gender = $count_player = '';
    $lang->load('groupoverview');

    $excluded_uid = groupoverview_ids($mybb->settings['groupoverview_excluded'] ?? '');
    $where = $excluded_uid ? 'uid NOT IN (' . implode(',', $excluded_uid) . ')' : '';
    $yes_count_user = !empty($mybb->settings['groupoverview_player']);
    $has_switcher = $yes_count_user && $db->field_exists('as_uid', 'users');
    $columns = 'COUNT(*) AS charas';
    if ($has_switcher) {
        $columns .= ', COALESCE(SUM(CASE WHEN as_uid = 0 THEN 1 ELSE 0 END), 0) AS players';
    }
    $totals = $db->fetch_array($db->simple_select('users', $columns, $where));
    $charas_count = (int)($totals['charas'] ?? 0);
    $count_charas = $lang->sprintf($lang->groupoverview_charas, $charas_count);
    if ($yes_count_user) {
        $count_users = $has_switcher ? (int)($totals['players'] ?? 0) : $charas_count;
        $count_player = $lang->sprintf($lang->groupoverview_player, $count_users);
    }

    // Gruppen und Geschlechter wie bisher unabhängig von ausgeschlossenen UIDs zählen.
    $gender_id = (int)($mybb->settings['groupoverview_gender'] ?? 0);
    $gender_fid = 'fid' . $gender_id;
    if ($gender_id > 0 && $db->field_exists($gender_fid, 'userfields')) {
        $type = (string)$db->fetch_field($db->simple_select('profilefields', 'type', "fid = {$gender_id}"), 'type');
        $genders = preg_split('/\r\n|\n|\r/', $type);
        array_shift($genders);
        $gender_counts = array();
        $query = $db->query("SELECT uf.{$gender_fid} AS gender, COUNT(*) AS total
            FROM " . TABLE_PREFIX . "users u
            INNER JOIN " . TABLE_PREFIX . "userfields uf ON u.uid = uf.ufid
            GROUP BY uf.{$gender_fid}");
        while ($row = $db->fetch_array($query)) {
            $gender_counts[(string)$row['gender']] = (int)$row['total'];
        }
        $gender_template = $templates->get('groupoverview_gender');
        foreach ($genders as $gender) {
            $gender = trim($gender);
            if ($gender === '') { continue; }
            $gendercounter = $gender_counts[$gender] ?? 0;
            $count_gender = $lang->sprintf($lang->groupoverview_count, $gendercounter, htmlspecialchars_uni($gender));
            eval("\$groupoverview_gender .= \"" . $gender_template . "\";");
        }
    }

    $groups = groupoverview_selected_groups();
    if ($groups) {
        $group_counts = array();
        $query = $db->query("SELECT usergroup, COUNT(*) AS total FROM " . TABLE_PREFIX . "users
            WHERE usergroup IN (" . implode(',', array_keys($groups)) . ") GROUP BY usergroup");
        while ($row = $db->fetch_array($query)) {
            $group_counts[(int)$row['usergroup']] = (int)$row['total'];
        }
        $group_template = $templates->get('groupoverview_group');
        foreach ($groups as $group => $row) {
            $group_count = $group_counts[$group] ?? 0;
            $groupname = htmlspecialchars_uni($row['title']);
            $count_group = $lang->sprintf($lang->groupoverview_count, $group_count, $groupname);
            $groupcolors = $row['namestyle'] ?: '{username}';
            $count_group = str_replace('{username}', $count_group, $groupcolors);
            eval("\$groupoverview_group .= \"" . $group_template . "\";");
        }
    }
    eval("\$groupoverview_index = \"" . $templates->get('groupoverview_index') . "\";");
}

$plugins->add_hook('misc_start', 'groupoverview');

function groupoverview()
{
    global $mybb, $templates, $db, $lang, $header, $headerinclude, $footer, $theme;
    if ($mybb->get_input('action') !== 'groupoverview') { return; }
    $lang->load('groupoverview');

    if (empty($mybb->settings['groupoverview_guests']) && empty($mybb->user['uid'])) {
        error_no_permission();
    }
    $group = $mybb->get_input('group', MyBB::INPUT_INT);
    $groups = groupoverview_selected_groups();
    if (!isset($groups[$group])) {
        error_no_permission();
    }
    $group_title = htmlspecialchars_uni($groups[$group]['title']);
    $group_bread = $lang->sprintf($lang->groupoverview_bread, $group_title);
    add_breadcrumb($group_bread, "misc.php?action=groupoverview&group={$group}");

    $player_fid = 'fid' . (int)($mybb->settings['groupoverview_nick'] ?? 0);
    $has_player_field = $db->field_exists($player_fid, 'userfields');
    $count = (int)$db->fetch_field($db->simple_select('users', 'COUNT(*) AS charas', "usergroup = {$group}"), 'charas');
    $perpage = 12;
    $page = max(1, min(max(1, (int)ceil($count / $perpage)), $mybb->get_input('page', MyBB::INPUT_INT)));
    $start = ($page - 1) * $perpage;
    $url = "misc.php?action=groupoverview&group={$group}";
    $multipage = multipage($count, $perpage, $page, $url);
    $user_bit = '';

    // Profilfelder bleiben für bestehende, individuell angepasste Templates verfügbar.
    $select = $db->query("SELECT u.*, uf.* FROM " . TABLE_PREFIX . "users u
        LEFT JOIN " . TABLE_PREFIX . "userfields uf ON u.uid = uf.ufid
        WHERE u.usergroup = {$group}
        ORDER BY u.username ASC LIMIT {$start}, {$perpage}");
    $bit_template = $templates->get('groupoverview_bit');
    while ($row = $db->fetch_array($select)) {
        $username = format_name(htmlspecialchars_uni($row['username']), $row['usergroup'], $row['displaygroup']);
        $user = build_profile_link($username, (int)$row['uid']);
        $player = $has_player_field && !empty($row[$player_fid]) ? htmlspecialchars_uni($row[$player_fid]) : 'k/A';
        $player = $lang->sprintf($lang->groupoverview_playby, $player);

        $avatar_url = empty($row['avatar']) || empty($mybb->user['uid'])
            ? $theme['imgdir'] . '/noavatar.png' : $row['avatar'];
        $user_ava = '<img src="' . htmlspecialchars_uni($avatar_url) . '" alt="" />';
        $row['regdate'] = date('d.m.Y', (int)$row['regdate']);
        $row['lastvisit'] = date('d.m.Y', (int)$row['lastvisit']);
        $regdate = $lang->sprintf($lang->groupoverview_reg, $row['regdate']);
        $lastvisit = $lang->sprintf($lang->groupoverview_lastseen, $row['lastvisit']);
        eval("\$user_bit .= \"" . $bit_template . "\";");
    }
    if ($user_bit === '') { $user_bit = $lang->groupoverview_no_charas; }
    eval("\$page = \"" . $templates->get('groupoverview') . "\";");
    output_page($page);
}
