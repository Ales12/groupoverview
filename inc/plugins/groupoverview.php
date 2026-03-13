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
        "version" => "2.0",
        "guid" => "",
        "codename" => "",
        "compatibility" => "*"
    );
}

function groupoverview_install()
{
    global $db, $mybb;

    $setting_group = array(
        'name' => 'groupoverview',
        'title' => 'Einstellung für die Gruppen- und Geschlechterübersicht',
        'description' => 'Hier kannst du Einstellen, welche Gruppen ausgelesen werden sollen, ob Spieler mit ausgezählt werden und Gäste die Gesamtübersicht ansehen können.',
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
<title>{$mybb->settings[\'bbname\']} - {$group_bread}</title>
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

    $db->delete_query("templates", "title LIKE '%groupoverview%'");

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

function groupoverview_index()
{
    global $db, $templates, $mybb, $lang, $groupoverview_index;

    // Sprachdatei laden
    $lang->load('groupoverview');

    // Einstellung, ob man User zählen soll und welche ausgeschlossen sind
    $yes_count_user = $mybb->settings['groupoverview_player'];
    $excluded_uid = $mybb->settings['groupoverview_excluded'];

    // Geschlechtsfid ziehen
    $gender_fid = $mybb->settings['groupoverview_gender'];

    // Gruppen und Gruppenfarben
    $groups = $mybb->settings['groupoverview_groups'];
    $groupcolours = $mybb->settings['groupoverview_groupcolors'];

    // Spieler auszählen 
    if ($yes_count_user == 1) {
        $count_users = 0;
        $query = $db->query("SELECT COUNT(*) AS count
    from " . TABLE_PREFIX . "users
    where as_uid = 0
    and uid not in ($excluded_uid)
    ");

        while ($get_count = $db->fetch_array($query)) {
            $count_users = $get_count['count'];
        }

        $count_player = $lang->sprintf($lang->groupoverview_player, $count_users);
    }

    // Charaktere zählen
    $charas_count = 0;
    $query = $db->query("SELECT COUNT(*) AS count
    from " . TABLE_PREFIX . "users
    where uid not in ($excluded_uid)
    ");

    while ($get_count = $db->fetch_array($query)) {
        $charas_count = $get_count['count'];
    }

    $count_charas = $lang->sprintf($lang->groupoverview_charas, $charas_count);

    // Geschlecht auszählen
    // hol erstmal alle Möglichen Geschlechter
    $get_genders = $db->fetch_field($db->query("SELECT type 
    FROM " . TABLE_PREFIX . "profilefields 
    WHERE fid = {$gender_fid}"), "type");
    $genders = explode("\n", $get_genders);

    // Einmal das select rausnehmen
    array_shift($genders);

    $gender_fid = "fid" . $gender_fid;

    foreach ($genders as $gender) {
        if ($gender == "keine Angabe" or $gender == "Keine Angabe") {
            continue;
        }
        
        $gendercounter = 0;
        // zähle die Geschlechter
        $query = $db->query("SELECT *
    FROM " . TABLE_PREFIX . "users u
    LEFT JOIN " . TABLE_PREFIX . "userfields uf
    on (u.uid = uf.ufid)
    ");

        while ($count = $db->fetch_array($query)) {
            if ($count[$gender_fid] == $gender) {
                $gendercounter++;
            }

        }

        $count_gender = $lang->sprintf($lang->groupoverview_count, $gendercounter, $gender);

        eval ("\$groupoverview_gender .= \"" . $templates->get("groupoverview_gender") . "\";");
    }


    // Gruppen :D erstmal alle Gruppen auslesen
    $select_groups = explode(",", $groups);

    foreach ($select_groups as $group) {

        $group_count = 0;
        // Gruppennamen raussuchen :D

        $groupname = $db->fetch_field($db->simple_select("usergroups", "title", "gid = {$group}"), "title");

        $count_groups = $db->query("SELECT COUNT(*) AS count
        FROM " . TABLE_PREFIX . "users
        where usergroup = {$group}
        ");

        while ($count = $db->fetch_array($count_groups)) {
            $group_count = $count['count'];
        }

        $count_group = $lang->sprintf($lang->groupoverview_count, $group_count, $groupname);

        // Gruppenfarben :D

        $groupcolors = $db->fetch_field($db->simple_select("usergroups", "namestyle", "gid = {$group}"), "namestyle");

        $count_group = str_replace('{username}', $count_group, $groupcolors);

        eval ("\$groupoverview_group .= \"" . $templates->get("groupoverview_group") . "\";");
    }

    eval ("\$groupoverview_index = \"" . $templates->get("groupoverview_index") . "\";");

}

$plugins->add_hook('misc_start', 'groupoverview');

// In the body of your plugin
function groupoverview()
{
    global $mybb, $templates, $db, $lang, $header, $headerinclude, $footer, $theme, $lang;
    $lang->load('groupoverview');

    if ($mybb->get_input('action') == 'groupoverview') {

        $allowguests = $mybb->settings['groupoverview_guests'];

        if ($allowguests == 0 && $mybb->user['uid'] == 0) {
            error_no_permission();
        }


        // Spieler Fid ziehen :D
        $player_fid = "fid" . $mybb->settings['groupoverview_player'];

        // groupid aus dem Link ziehen
        $group = $mybb->get_input('group');

        $row = $db->fetch_array($db->simple_select("usergroups", "*", "gid='{$group}'"));

        $group_title = $row['title'];

        $group_bread = $lang->sprintf($lang->groupoverview_bread, $group_title);

        add_breadcrumb($group_bread, "misc.php?action=groupoverview");

        // Multipage aufbauen
        $select = $db->query("SELECT COUNT(*) AS charas
        FROM " . TABLE_PREFIX . "users u
        LEFT JOIN " . TABLE_PREFIX . "userfields uf
        ON u.uid = uf.ufid
        WHERE u.usergroup = '{$group}'
        ORDER BY username ASC");

        $count = $db->fetch_field($select, "charas");
        $perpage = 12;
        $page = intval($mybb->input['page']);

        if ($page) {
            $start = ($page - 1) * $perpage;
        } else {
            $start = 0;
            $page = 1;
        }
        $end = $start + $perpage;
        $lower = $start + 1;
        $upper = $end;
        if ($upper > $count) {
            $upper = $count;
        }

        $url = "{$mybb->settings['bburl']}/misc.php?action=groupoverview&group={$group}";


        $multipage = multipage($count, $perpage, $page, $url);

        // Charaktere auslesen
        $select = $db->query("SELECT *
        FROM " . TABLE_PREFIX . "users u
        LEFT JOIN " . TABLE_PREFIX . "userfields uf
        ON u.uid = uf.ufid
        WHERE u.usergroup = '{$group}'
        ORDER BY username ASC LIMIT $start, $perpage  ");

        while ($row = $db->fetch_array($select)) {
            $player = "";
            $regdate = "";
            $lastvisit = "";

            $username = format_name($row['username'], $row['usergroup'], $row['displaygroup']);
            $user = build_profile_link($username, $row['uid']);


            if (!empty($row[$player_fid])) {
                $player = $row[$player_fid];
            } else {
                $player = "k/A";
            }
            $player = $lang->sprintf($lang->groupoverview_playby, $player);

            if (empty($row['avatar']) or $mybb->user['uid'] == '0') {
                $user_ava = "<img src='{$theme['imgdir']}/noavatar.png'>";
            } else {
                $user_ava = "<img src='{$row['avatar']}'>";
            }

            $row['regdate'] = date("d.m.Y", $row['regdate']);
            $row['lastvisit'] = date("d.m.Y", $row['lastvisit']);

            $regdate = $lang->sprintf($lang->groupoverview_reg, $row['regdate']);
            $lastvisit = $lang->sprintf($lang->groupoverview_lastseen, $row['lastvisit']);

            eval ("\$user_bit .= \"" . $templates->get("groupoverview_bit") . "\";");
        }

        // wenn es noch keine Accounts gibt, gib an, dass es noch nichts zum gucken gibt.
        if (empty($user_bit)) {
            $user_bit = $lang->groupoverview_no_charas;
        }

        // Using the misc_help template for the page wrapper
        eval ("\$page = \"" . $templates->get("groupoverview") . "\";");
        output_page($page);
    }
}
