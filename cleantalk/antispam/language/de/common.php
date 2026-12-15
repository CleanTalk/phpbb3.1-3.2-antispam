<?php

/**
*
* @package phpBB Extension - Anti-Spam by CleanTalk
* @author Сleantalk team (welcome@cleantalk.org)
* @copyright (C) 2014 СleanTalk team (https://cleantalk.org)
* @license GNU/GPL: http://www.gnu.org/copyleft/gpl.html
*
*/

if (!defined('IN_PHPBB')) {
    exit;
}

if (empty($lang) || !is_array($lang)) {
    $lang = array();
}

$lang = array_merge($lang, array(
    'ACP_CLEANTALK_TITLE'                       => 'Antispam von CleanTalk',


    'ACP_CLEANTALK_SETTINGS'                    => 'SPAM-Schutz Einstellungen',
    'ACP_CLEANTALK_SETTINGS_SAVED'              => 'SPAM-Schutz-Einstellungen wurden erfolgreich gespeichert!',

    'ACP_CLEANTALK_REGS_LABEL'                  => 'Prüfe Registrierungen',
    'ACP_CLEANTALK_REGS_DESCR'                  => 'SPAM-Bots werden mit einer Begrüdung abgewiesen.',

    'ACP_CLEANTALK_GUESTS_LABEL'                => 'Moderiere Gäste',
    'ACP_CLEANTALK_GUESTS_DESCR'                => 'Beiträge und Themen von Gästen werden auf SPAM geprüft. SPAM wird abgelehnt oder zur Prüfung weitergeleitet.',

    'ACP_CLEANTALK_NUSERS_LABEL'                => 'Moderiere neu registrierte Benutzer',
    'ACP_CLEANTALK_NUSERS_DESCR'                => 'Beiträge und Themen von neuen Benutzern werden auf SPAM geprüft. SPAM wird abgelehnt oder zur Prüfung weitergeleitet.',

    'ACP_CLEANTALK_ALLUSERS_LABEL'              => 'Alle registrierten Benutzer moderieren',
    'ACP_CLEANTALK_ALLUSERS_DESCR'              => 'Beiträge und Themen von allen registrierten Benutzern werden auf SPAM geprüft, nicht nur von neu registrierten. SPAM wird abgelehnt oder zur Prüfung weitergeleitet.',

    'ACP_CLEANTALK_CCF_LABEL'                   => 'Kontaktformulare überprüfen',
    'ACP_CLEANTALK_CCF_DESCR'                   => 'Aktiviert Antispam für das Kontaktformular. Achtung, Konflikte sind möglich!',

    'ACP_CLEANTALK_SFW_LABEL'                   => 'SpamFireWall',
    'ACP_CLEANTALK_SFW_DESCR'                   => 'Aktiviert Spam FireWall. Reduziert die Webserverlast und verhindert, dass Bots auf die Website zugreifen.',

    'ACP_CLEANTALK_APIKEY_LABEL'                => 'Zugangsschlüssel',
    'ACP_CLEANTALK_APIKEY_LABEL_PLACEHOLDER'    => 'Geben Sie den Hauptschlüssel',
    'ACP_CLEANTALK_APIKEY_DESCR'                => 'Um ein Zugangsschlüssel zu bekommen, registriere dich auf der Seite ',
    'ACP_CLEANTALK_REG_NOTICE'                  => 'Board e-mail',
    'ACP_CLEANTALK_REG_NOTICE2'                 => 'wird für die Registrierung verwendet',
    'ACP_CLEANTALK_AGREEMENT'                   => 'Lizenzvereinbarung',
    'ACP_CLEANTALK_APIKEY_IS_OK_LABEL'          => 'Schlüssel ist ok!',
    'ACP_CLEANTALK_APIKEY_IS_BAD_LABEL'         => 'Schlüssel ist nicht gültig!',
    'ACP_CLEANTALK_APIKEY_GET_AUTO_BUTTON_LABEL'        => 'Zugangsschlüssel automatisch holen',
    'ACP_CLEANTALK_APIKEY_GET_MANUALLY_BUTTON_LABEL'    => 'Zugangsschlüssel manuell holen',
    'ACP_CLEANTALK_APIKEY_CP_LINK_BUTTON'       => 'Klicken Sie hier, um Anti-Spam-Statistiken abzurufen',
    'ACP_CLEANTALK_ACCOUNT_NAME_OB'             => 'Konto bei cleantalk.org ist',
    'ACP_CLEANTALK_TITLE__STATS'                => 'Statistik',
    'ACP_CLEANTALK_STATS__SFW_NETS'             => 'Anzahl der Spam-Firewall-Netzwerke',
    'ACP_CLEANTALK_CHECKUSERS_TITLE'            => 'Prüfe Benutzer auf SPAM',
    'ACP_CLEANTALK_CHECKUSERS_DESCRIPTION'      => 'Antispam von CleanTalk wird Benutzer in der Sperrlisten-Daten prüfen und alle anzeigen, welche SPAM-Aktivitäten auf anderen Webseiten gezeigt haben. Klicke auf `Prüfe Benutzer auf SPAM`, um den Vorgang zu starten.',
    'ACP_CLEANTALK_CHECKUSERS_PAGES_TITLE'      => 'Seite:',
    'ACP_CLEANTALK_CHECKUSERS_BUTTON'           => 'Prüfe Benutzer auf SPAM',
    'ACP_CLEANTALK_CHECKUSERS_NUMBER_DESCRIPTION' => 'Anzahl der zu überprüfenden Benutzer. Lassen Sie es leer zu reset flags und starten volle scan.',
    'ACP_CHECKUSERS_DONE_2'                     => 'Fertig. Alle Benutzer wurden in der Sperrlisten-Datenbank geprüft und es wurde dort kein Benutzer gefunden.',
    'ACP_CHECKUSERS_DONE_3'                     => 'Fehler. Keine Verbindung zur Blacklist-Datenbank.',
    'ACP_CHECKUSERS_USERNAME'                   => 'Benutzername',
    'ACP_CHECKUSERS_MESSAGES'                   => 'Nachricht',
    'ACP_CHECKUSERS_JOINED'                     => 'Registriert',
    'ACP_CHECKUSERS_EMAIL'                      => 'E-Mail',
    'ACP_CHECKUSERS_IP'                         => 'IP',
    'ACP_CHECKUSERS_LASTVISIT'                  => 'Letzter Besuch',
    'ACP_CHECKUSERS_DELETEALL'                  => 'Lösche alle Benutzer',
    'ACP_CHECKUSERS_DELETEALL_DESCR'            => 'Alle Beiträge der gelöschten Benutzer werden auch gelöscht.',
    'ACP_CHECKUSERS_DELETESEL'                  => 'Lösche ausgewählte Benutzer',
    'ACP_CLEANTALK_MODERATE_IP'                 => 'Der Anti-spam-Dienst wird von Ihrem hosting-Anbieter bezahlt. Lizenz #',
    'SFW_DIE_NOTICE_IP'                         => 'Spam FireWall ist für Ihre IP aktiviert',
    'SFW_DIE_MAKE_SURE_JS_ENABLED'              => 'Stellen Sie sicher, dass JavaScript aktiviert ist, damit Sie mit der Website weiterarbeiten können.',
    'SFW_DIE_CLICK_TO_PASS'                     => 'Bitte klicken Sie unten, um den Schutz zu bestehen,',
    'SFW_DIE_YOU_WILL_BE_REDIRECTED'            => 'Oder Sie werden nach 3 Sekunden automatisch auf die angeforderte Seite weitergeleitet.',

    'CLEANTALK_ERROR_MAIL'                      => 'Fehler beim verbinden zum CleanTalk Service',
    'CLEANTALK_ERROR_LOG'                       => '<strong>Fehler beim verbinden zum CleanTalk Service</strong><br />%s',
    'CLEANTALK_ERROR_CURL'                      => 'CURL-Fehler: `%s`',
    'CLEANTALK_ERROR_NO_CURL'                   => 'Keine CURL-Unterstützung in kompiliert',
    'CLEANTALK_ERROR_ADDON'                     => 'oder deaktiviere allow_url_fopen in der php.ini.',
    'CLEANTALK_NOTIFICATION'                    => 'Sind Sie sicher?',

    'ACP_CLEANTALK_STATS__LAST_SPAM_REQUEST_TIME' => 'Last spam check request to server was at',
    'ACP_CLEANTALK_STATS__AVERAGE_REQUEST_TIME' => 'Average request time for past 7 days (seconds)',
    'ACP_CLEANTALK_STATS__LAST_SFW_BLOCK_IP' => 'Last time SpamFireWall was triggered for IP',
    'ACP_CLEANTALK_STATS__LAST_SFW_BLOCK_TIME' => 'Last time SpamFireWall was triggered at',
    'ACP_CLEANTALK_STATS__SFW_LAST_TIME_UPDATED' => 'SpamFireWall was updated at',
    'ACP_CLEANTALK_STATS__SFW_LAST_TIME_SEND_LOGS' => 'SpamFireWall sent logs at',

    'ACP_CLEANTALK_BOT_DETECTOR_LABEL'          => 'Use CleanTalk JavaScript library',
    'ACP_CLEANTALK_BOT_DETECTOR_DESCR'          => 'This option includes CleanTalk external JavaScript library to collect visitor information. You should flush the pages cache to make the changes work.',

    'ACP_CLEANTALK_PRIVACY_LEGEND'              => 'Privacy',
    'ACP_CLEANTALK_DATA_NOTICE'                 => 'To check registrations, posts and contact forms for spam, the extension sends the e-mail address, IP address, browser user agent, username and message text of the submitter, as well as the page address and referrer, to CleanTalk servers. The request can also include selected HTTP headers (such as the preferred browser language), IP address information from proxies, the previous referrer, the browser time zone, when the page was loaded and how long it took to submit the form, the number of fields in the spam-check data, the results of JavaScript and cookie checks, and a Bot Detector event token when available. SpamFireWall sends the IP address, browser user agent and visited addresses of blocked visitors. The data is used only for spam checking.',
    'ACP_CLEANTALK_PRIVACY_LINK'                => 'CleanTalk Privacy Policy',
    'ACP_CLEANTALK_PRIVACY_CONFIRM_LABEL'       => 'Users are informed',
    'ACP_CLEANTALK_PRIVACY_CONFIRM_DESCR'       => 'Spam protection works only when this option is enabled. It also adds a section about CleanTalk to the Privacy Policy of your board.',
    'ACP_CLEANTALK_PRIVACY_CONFIRM'             => 'I have informed my users that submissions are checked by CleanTalk (privacy policy updated)',
    'ACP_CLEANTALK_PRIVACY_NOT_CONFIRMED'       => 'Spam protection is paused. No data is sent to CleanTalk until you confirm that your users are informed.',

    'CLEANTALK_PRIVACY_POLICY_TITLE'            => 'Spam protection by CleanTalk',
    'CLEANTALK_PRIVACY_POLICY_CHECKS'           => 'When you register, post or submit a form on “%1$s”, your e-mail address, IP address, browser user agent, username and message text, as well as the address of the page and the referring page, are sent to CleanTalk servers to check the submission for spam. The request can also include selected HTTP headers (such as the preferred browser language), IP address information from proxies, the previous referrer, the browser time zone, when the page was loaded and how long it took to submit the form, the number of fields in the spam-check data, the results of JavaScript and cookie checks, and a Bot Detector event token when available.',
    'CLEANTALK_PRIVACY_POLICY_SFW'              => 'To stop known spam bots, the IP address of every visitor is compared with a CleanTalk blacklist stored on this board. The IP address, browser user agent and visited addresses of visitors who were blocked or had to pass the check are periodically sent to CleanTalk.',
    'CLEANTALK_PRIVACY_POLICY_BOT_DETECTOR'     => 'To protect the forum from bots, the CleanTalk Bot Detector receives the page URL, the referral source, your IP address, and information about your browser. It also receives technical signals about your interactions with the page, including mouse movements, scrolling, and interactions with forms. The Bot Detector does not send the contents of form fields to CleanTalk.',
    'CLEANTALK_PRIVACY_POLICY_COOKIES'          => 'The spam check sets cookies, for example to confirm that JavaScript and cookies are enabled in your browser.',
    'CLEANTALK_PRIVACY_POLICY_PURPOSE'          => 'This data is used only to protect “%1$s” from spam. CleanTalk processes it according to its privacy policy:',

    'CLEANTALK_REQUIREMENTS_PHP'                => 'Anti-Spam by CleanTalk requires PHP %s or newer.',
));
