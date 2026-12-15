<?php

/**
*
* @package phpBB Extension - Anti-Spam by CleanTalk
* @author Сleantalk team (welcome@cleantalk.org)
* @copyright (C) 2014 СleanTalk team (https://cleantalk.org)
* @license GNU/GPL: http://www.gnu.org/copyleft/gpl.html
*
* Translated By : Raul [ThE KuKa]
*/

if (!defined('IN_PHPBB')) {
    exit;
}

if (empty($lang) || !is_array($lang)) {
    $lang = array();
}

$lang = array_merge($lang, array(
    'ACP_CLEANTALK_TITLE'                       => 'Anti-Spam by CleanTalk',

    'ACP_CLEANTALK_SETTINGS'                    => 'Spam protection settings',
    'ACP_CLEANTALK_SETTINGS_SAVED'              => 'Spam protection settings have been saved successfully!',

    'ACP_CLEANTALK_REGS_LABEL'                  => 'Check Registrations',
    'ACP_CLEANTALK_REGS_DESCR'                  => 'Spam-bots will be rejected with a statement of reasons.',

    'ACP_CLEANTALK_GUESTS_LABEL'                => 'Moderate Guests',
    'ACP_CLEANTALK_GUESTS_DESCR'                => 'Posts and topics from guests will be test for spam. Spam will be rejected or sent to approvement.',

    'ACP_CLEANTALK_NUSERS_LABEL'                => 'Moderate Newly Registered Users',
    'ACP_CLEANTALK_NUSERS_DESCR'                => 'Posts and topics from new users will be test for spam. Spam will be rejected or sent to approvement.',

    'ACP_CLEANTALK_ALLUSERS_LABEL'              => 'Moderate All Registered Users',
    'ACP_CLEANTALK_ALLUSERS_DESCR'              => 'Posts and topics from all registered users will be tested for spam, not only newly registered ones. Spam will be rejected or sent to approval.',

    'ACP_CLEANTALK_CCF_LABEL'                   => 'Check contact forms',
    'ACP_CLEANTALK_CCF_DESCR'                   => 'Enable anti-spam test for contact forms. May provide confliсts!',

    'ACP_CLEANTALK_SFW_LABEL'                   => 'SpamFireWall',
    'ACP_CLEANTALK_SFW_DESCR'                   => 'Enables SpamFireWall. Reduces webserver load and prevents bots to access the website.',

    'ACP_CLEANTALK_APIKEY_LABEL'                => 'Access key',
    'ACP_CLEANTALK_APIKEY_LABEL_PLACEHOLDER'    => 'Enter the access key',
    'ACP_CLEANTALK_APIKEY_DESCR'                => 'To get an access key please register at site ',
    'ACP_CLEANTALK_REG_NOTICE'                  => 'Board e-mail',
    'ACP_CLEANTALK_REG_NOTICE2'                 => 'will be used for registration',
    'ACP_CLEANTALK_AGREEMENT'                   => 'License agreement',
    'ACP_CLEANTALK_APIKEY_IS_OK_LABEL'          => 'Key is ok!',
    'ACP_CLEANTALK_APIKEY_IS_BAD_LABEL'         => 'Key is not valid!',
    'ACP_CLEANTALK_APIKEY_GET_AUTO_BUTTON_LABEL'        => 'Get Access key automatically',
    'ACP_CLEANTALK_APIKEY_GET_MANUALLY_BUTTON_LABEL'    => 'Get Access manually',
    'ACP_CLEANTALK_APIKEY_CP_LINK_BUTTON'       => 'Click here to get anti-spam statistics',
    'ACP_CLEANTALK_ACCOUNT_NAME_OB'             => 'Account at cleantalk.org is',
    'ACP_CLEANTALK_TITLE__STATS'                => 'Statistics',
    'ACP_CLEANTALK_STATS__SFW_NETS'             => 'Number of Spam Firewall Networks',
    'ACP_CLEANTALK_CHECKUSERS_TITLE'            => 'Check users for spam',
    'ACP_CLEANTALK_CHECKUSERS_DESCRIPTION'      => 'Anti-spam by CleanTalk will check all users against blacklists database and show you senders that have spam activity on other websites. Just click `Check users for spam` to start.',
    'ACP_CLEANTALK_CHECKUSERS_PAGES_TITLE'      => 'Pages:',
    'ACP_CLEANTALK_CHECKUSERS_BUTTON'           => 'Check users for spam',
    'ACP_CLEANTALK_CHECKUSERS_NUMBER_DESCRIPTION' => 'Number of unchecked users to check. Leave it blank to reset flags and start full scan.',
    'ACP_CHECKUSERS_DONE_2'                     => 'Done. All users tested via blacklists database, found 0 spam users.',
    'ACP_CHECKUSERS_DONE_3'                     => 'Error. No connection with blacklist database.',
    'ACP_CHECKUSERS_USERNAME'                   => 'Username',
    'ACP_CHECKUSERS_MESSAGES'                   => 'Messages',
    'ACP_CHECKUSERS_JOINED'                     => 'Joined',
    'ACP_CHECKUSERS_EMAIL'                      => 'Email',
    'ACP_CHECKUSERS_IP'                         => 'IP',
    'ACP_CHECKUSERS_LASTVISIT'                  => 'Last visit',
    'ACP_CHECKUSERS_DELETEALL'                  => 'Delete all',
    'ACP_CHECKUSERS_DELETEALL_DESCR'            => 'All posts of deleted users will be deleted, too.',
    'ACP_CHECKUSERS_DELETESEL'                  => 'Delete selected',
    'ACP_CLEANTALK_MODERATE_IP'                 => 'The anti-spam service is paid by your hosting provider. License #',
    'SFW_DIE_NOTICE_IP'                         => 'SpamFireWall is activated for your IP ',
    'SFW_DIE_MAKE_SURE_JS_ENABLED'              => 'To continue working with web site, please make sure that you have enabled JavaScript.',
    'SFW_DIE_CLICK_TO_PASS'                     => 'Please click bellow to pass protection,',
    'SFW_DIE_YOU_WILL_BE_REDIRECTED'            => 'Or you will be automatically redirected to the requested page after 3 seconds.',

    'CLEANTALK_ERROR_MAIL'                      => 'Error while connecting to CleanTalk service',
    'CLEANTALK_ERROR_LOG'                       => '<strong>Error while connecting to CleanTalk service</strong><br />%s',
    'CLEANTALK_ERROR_CURL'                      => 'CURL error: `%s`',
    'CLEANTALK_ERROR_NO_CURL'                   => 'No CURL support compiled in',
    'CLEANTALK_ERROR_ADDON'                     => ' or disabled allow_url_fopen in php.ini.',
    'CLEANTALK_NOTIFICATION'                    => 'Are you sure?',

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
