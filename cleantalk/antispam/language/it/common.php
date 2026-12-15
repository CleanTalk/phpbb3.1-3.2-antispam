<?php

/**
*
* @package phpBB Extension - Anti-Spam by CleanTalk
* @author Сleantalk team (welcome@cleantalk.org)
* @copyright (C) 2014 СleanTalk team (https://cleantalk.org)
* @license GNU/GPL: http://www.gnu.org/copyleft/gpl.html
*
* Translated By : Lord Phobos
*/

if (!defined('IN_PHPBB')) {
    exit;
}

if (empty($lang) || !is_array($lang)) {
    $lang = array();
}

$lang = array_merge($lang, array(
    'ACP_CLEANTALK_TITLE'                       => 'Anti-Spam by CleanTalk',
    'ACP_CLEANTALK_SETTINGS'                    => 'Impostazioni di protezione dallo spam',
    'ACP_CLEANTALK_SETTINGS_SAVED'              => 'Le impostazioni di protezione dallo spam sono state salvate con successo!',

    'ACP_CLEANTALK_REGS_LABEL'                  => 'Controlla Registrazioni',
    'ACP_CLEANTALK_REGS_DESCR'                  => 'Gli Spam-bots saranno rifiutati con una dichiarazione di ragioni.',

    'ACP_CLEANTALK_GUESTS_LABEL'                => 'Modera Ospiti',
    'ACP_CLEANTALK_GUESTS_DESCR'                => 'Post e topic dagli utenti verranno controllati per lo spam. Lo spam sarà rifiutato o inviato per l’approvazione.',

    'ACP_CLEANTALK_NUSERS_LABEL'                => 'Modera i Nuovi Utenti Registrati',
    'ACP_CLEANTALK_NUSERS_DESCR'                => 'Post e topic dei nuovi utenti registrati verranno controllati per lo spam. Lo spam sarà rifiutato o inviato per l’approvazione.',

    'ACP_CLEANTALK_ALLUSERS_LABEL'              => 'Modera tutti gli utenti registrati',
    'ACP_CLEANTALK_ALLUSERS_DESCR'              => 'Post e topic di tutti gli utenti registrati verranno controllati per lo spam, non solo quelli appena registrati. Lo spam sarà rifiutato o inviato per l’approvazione.',

    'ACP_CLEANTALK_CCF_LABEL'                   => 'Controllare i moduli di contatto',
    'ACP_CLEANTALK_CCF_DESCR'                   => 'Attivare l’antispam test per il modulo di contatto. Attenzione, possibili conflitti!',

    'ACP_CLEANTALK_SFW_LABEL'                   => 'SpamFireWall',
    'ACP_CLEANTALK_SFW_DESCR'                   => 'Include SpamFireWall. Questo non darà bot andare sul sito e consentirà di ridurre il carico sul server web.',

    'ACP_CLEANTALK_APIKEY_LABEL'                => 'Chiave d’accesso',
    'ACP_CLEANTALK_APIKEY_LABEL_PLACEHOLDER'    => 'Immettere la chiave di accesso',
    'ACP_CLEANTALK_APIKEY_DESCR'                => 'Per ottenere una chiave d’accesso si prega di registrarsi al sito ',
    'ACP_CLEANTALK_REG_NOTICE'                  => 'E-mail del forum',
    'ACP_CLEANTALK_REG_NOTICE2'                 => 'sarà utilizzato per la registrazione',
    'ACP_CLEANTALK_AGREEMENT'                   => 'Il contratto di licenza',
    'ACP_CLEANTALK_APIKEY_IS_OK_LABEL'          => 'La chiave è valido.',
    'ACP_CLEANTALK_APIKEY_IS_BAD_LABEL'         => 'La chiave non è valida!',
    'ACP_CLEANTALK_APIKEY_GET_AUTO_BUTTON_LABEL'        => 'Ottenere la chiave automaticamente',
    'ACP_CLEANTALK_APIKEY_GET_MANUALLY_BUTTON_LABEL'    => 'Ottenere la chiave manualmente',
    'ACP_CLEANTALK_APIKEY_CP_LINK_BUTTON'       => 'Vai in pannello di controllo CleanTalk',
    'ACP_CLEANTALK_ACCOUNT_NAME_OB'             => 'Account at cleantalk.org è',
    'ACP_CLEANTALK_TITLE__STATS'                => 'Statistiche',
    'ACP_CLEANTALK_STATS__SFW_NETS'             => 'Numero di reti Spam Firewall',
    'ACP_CLEANTALK_CHECKUSERS_TITLE'            => 'Verificare utenti spam',
    'ACP_CLEANTALK_CHECKUSERS_DESCRIPTION'      => 'Antispam da CleanTalk controllerà tutti gli utenti in lista nera e vi mostrerà chi ha dimostrato di spam attività su altri siti.',
    'ACP_CLEANTALK_CHECKUSERS_PAGES_TITLE'      => 'Pagina:',
    'ACP_CLEANTALK_CHECKUSERS_BUTTON'           => 'Verificare spam',
    'ACP_CLEANTALK_CHECKUSERS_NUMBER_DESCRIPTION' => 'Numero di utenti non controllati da controllare. Lasciare vuoto per reimpostare le opzioni e avviare la scansione completa.',
    'ACP_CHECKUSERS_DONE_2'                     => 'Fine. Tutti gli utenti testati per spam, abbiamo trovato 0 risultati',
    'ACP_CHECKUSERS_DONE_3'                     => 'Errore. Non c’è connessione con il database degli elenchi.',
    'ACP_CHECKUSERS_USERNAME'                   => 'L’utente',
    'ACP_CHECKUSERS_MESSAGES'                   => 'Messaggi',
    'ACP_CHECKUSERS_JOINED'                     => 'Aderito',
    'ACP_CHECKUSERS_EMAIL'                      => 'Email',
    'ACP_CHECKUSERS_IP'                         => 'IP',
    'ACP_CHECKUSERS_LASTVISIT'                  => 'Ultima visita',
    'ACP_CHECKUSERS_DELETEALL'                  => 'Rimuovere tutti i',
    'ACP_CHECKUSERS_DELETEALL_DESCR'            => 'Tutti i post di utenti selezionati saranno cancellati',
    'ACP_CHECKUSERS_DELETESEL'                  => 'Rimuovi selezionati',
    'ACP_CLEANTALK_MODERATE_IP'                 => 'Il servizio anti-spam è pagato dal vostro fornitore di hosting. Licenza #',
    'SFW_DIE_NOTICE_IP'                         => 'SpamFireWall incluso per il vostro IP',
    'SFW_DIE_MAKE_SURE_JS_ENABLED'              => 'Che sarebbe continuare con il sito web, assicurarsi che avete abilitato JavaScript.',
    'SFW_DIE_CLICK_TO_PASS'                     => 'Clicca qui sotto che togliere il blocco',
    'SFW_DIE_YOU_WILL_BE_REDIRECTED'            => 'Sarete automaticamente reindirizzati su richiesta pagina 3 secondi.',

    'CLEANTALK_ERROR_MAIL'                      => 'L’errore di lavorare con il servizio CleanTalk',
    'CLEANTALK_ERROR_LOG'                       => '<strong>L’errore di lavorare con il servizio CleanTalk</strong><br />%s',
    'CLEANTALK_ERROR_CURL'                      => 'CURL errore: `%s`',
    'CLEANTALK_ERROR_NO_CURL'                   => 'Non c’è il supporto CURL',
    'CLEANTALK_ERROR_ADDON'                     => ' o l’impostazione allow_url_fopen in php.ini.',
    'CLEANTALK_NOTIFICATION'                    => 'Sei sicuro?',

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
