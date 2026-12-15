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
    'ACP_CLEANTALK_TITLE'                       => 'Antispam por CleanTalk',


    'ACP_CLEANTALK_SETTINGS'                    => 'Ajustes de protección Spam',
    'ACP_CLEANTALK_SETTINGS_SAVED'              => '¡Los ajustes de protección Spam se han guardado correctamente!',

    'ACP_CLEANTALK_REGS_LABEL'                  => 'Comprobar registros',
    'ACP_CLEANTALK_REGS_DESCR'                  => 'Los robots Spam serán rechazadas con una exposición de motivos.',

    'ACP_CLEANTALK_GUESTS_LABEL'                => 'Moderar invitados',
    'ACP_CLEANTALK_GUESTS_DESCR'                => 'Mensajes y temas de los invitados estarán a prueba en busca de Spam. Los correos no deseados serán rechazados, o enviados para ser aprobados.',

    'ACP_CLEANTALK_NUSERS_LABEL'                => 'Moderar nuevos usuarios registrados',
    'ACP_CLEANTALK_NUSERS_DESCR'                => 'Mensajes y temas de los nuevos usuarios estarán a prueba en busca de Spam. Los correos no deseados serán rechazados, o enviados para ser aprobados.',

    'ACP_CLEANTALK_ALLUSERS_LABEL'              => 'Moderar a todos los usuarios registrados',
    'ACP_CLEANTALK_ALLUSERS_DESCR'              => 'Los mensajes y temas de todos los usuarios registrados se comprobarán en busca de spam, no solo de los recién registrados. El spam será rechazado o enviado para su aprobación.',

    'ACP_CLEANTALK_CCF_LABEL'                   => 'Comprobar que formularios de contacto',
    'ACP_CLEANTALK_CCF_DESCR'                   => 'Activar el filtro antispam de prueba para el formulario de contacto. Atención, puede haber conflictos!',

    'ACP_CLEANTALK_SFW_LABEL'                   => 'SpamFireWall',
    'ACP_CLEANTALK_SFW_DESCR'                   => 'Enables SpamFireWall. Reduces webserver load and prevents bots to access the website.',

    'ACP_CLEANTALK_APIKEY_LABEL'                => 'Llave de acceso',
    'ACP_CLEANTALK_APIKEY_LABEL_PLACEHOLDER'    => 'Escriba la clave de acceso',
    'ACP_CLEANTALK_APIKEY_DESCR'                => 'Para obtener una clave de acceso, por favor registrese en el sitio ',
    'ACP_CLEANTALK_REG_NOTICE'                  => 'Board e-mail',
    'ACP_CLEANTALK_REG_NOTICE2'                 => 'will be used for registration',
    'ACP_CLEANTALK_AGREEMENT'                   => 'License agreement',
    'ACP_CLEANTALK_APIKEY_IS_OK_LABEL'          => 'Key is ok!',
    'ACP_CLEANTALK_APIKEY_IS_BAD_LABEL'         => 'Key is not valid!',
    'ACP_CLEANTALK_APIKEY_GET_AUTO_BUTTON_LABEL'        => 'Get Access key automatically',
    'ACP_CLEANTALK_APIKEY_GET_MANUALLY_BUTTON_LABEL'    => 'Get Access manually',
    'ACP_CLEANTALK_APIKEY_CP_LINK_BUTTON'       => 'Click here to get anti-spam statistics',
    'ACP_CLEANTALK_ACCOUNT_NAME_OB'             => 'Cuenta en cleantalk.org es',
    'ACP_CLEANTALK_TITLE__STATS'                => 'Estadísticas',
    'ACP_CLEANTALK_STATS__SFW_NETS'             => 'Número de redes Spam Firewall',
    'ACP_CLEANTALK_CHECKUSERS_TITLE'            => 'Comprobar usuarios de Spam',
    'ACP_CLEANTALK_CHECKUSERS_DESCRIPTION'      => 'Anti-Spam por CleanTalk comprobará todos los usuarios de la base de datos contra las listas negras y le mostrará los remitentes de correo no deseado que tienen actividad en otros sitios web. Simplemente haga clic `Comprobar usuarios de Spam` para comenzar.',
    'ACP_CLEANTALK_CHECKUSERS_PAGES_TITLE'      => 'Página:',
    'ACP_CLEANTALK_CHECKUSERS_BUTTON'           => 'Comprobar usuarios de Spam',
    'ACP_CLEANTALK_CHECKUSERS_NUMBER_DESCRIPTION' => 'Número de usuarios sin marcar para comprobar. Déjelo en blanco para restablecer las banderas y comenzar el análisis completo.',
    'ACP_CHECKUSERS_DONE_2'                     => 'Hecho. Todos los usuarios de la base de datos han sido probados a través de listas negras, se encontraron 0 usuarios de Spam.',
    'ACP_CHECKUSERS_DONE_3'                     => 'Error. No hay conexión con la base de datos de lista negra.',
    'ACP_CHECKUSERS_USERNAME'                   => 'Nombre de usuario',
    'ACP_CHECKUSERS_MESSAGES'                   => 'Mensajes',
    'ACP_CHECKUSERS_JOINED'                     => 'Ingreso',
    'ACP_CHECKUSERS_EMAIL'                      => 'Email',
    'ACP_CHECKUSERS_IP'                         => 'IP',
    'ACP_CHECKUSERS_LASTVISIT'                  => 'Última visita',
    'ACP_CHECKUSERS_DELETEALL'                  => 'Borrar todo',
    'ACP_CHECKUSERS_DELETEALL_DESCR'            => 'También se borrarán todos los mensajes de los usuarios borrados.',
    'ACP_CHECKUSERS_DELETESEL'                  => 'Borrar lo seleccionado',
    'ACP_CLEANTALK_MODERATE_IP'                 => 'El Servicio anti-spam es pagado por su proveedor de alojamiento. Licencia #',
    'SFW_DIE_NOTICE_IP'                         => 'SpamFireWall is activated for your IP ',
    'SFW_DIE_MAKE_SURE_JS_ENABLED'              => 'To continue working with web site, please make sure that you have enabled JavaScript.',
    'SFW_DIE_CLICK_TO_PASS'                     => 'Please click bellow to pass protection,',
    'SFW_DIE_YOU_WILL_BE_REDIRECTED'            => 'Or you will be automatically redirected to the requested page after 3 seconds.',

    'CLEANTALK_ERROR_MAIL'                      => 'Error al conectar con el servicio CleanTalk',
    'CLEANTALK_ERROR_LOG'                       => '<strong>Error al conectar con el servicio CleanTalk</strong><br />%s',
    'CLEANTALK_ERROR_CURL'                      => 'CURL error: `%s`',
    'CLEANTALK_ERROR_NO_CURL'                   => 'No CURL support compiled in',
    'CLEANTALK_ERROR_ADDON'                     => ' or disabled allow_url_fopen in php.ini.',
    'CLEANTALK_NOTIFICATION'                    => '¿Está usted seguro?',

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
