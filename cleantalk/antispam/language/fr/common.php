<?php

/**
*
* @package phpBB Extension - Anti-Spam by CleanTalk
* @author Сleantalk team (welcome@cleantalk.org)
* @copyright (C) 2014 СleanTalk team (https://cleantalk.org)
* @license GNU/GPL: http://www.gnu.org/copyleft/gpl.html
*
* Translated By : Papy [admin d'Instinct-Photo.fr]
*/

if (!defined('IN_PHPBB')) {
    exit;
}

if (empty($lang) || !is_array($lang)) {
    $lang = array();
}

$lang = array_merge($lang, array(
    'ACP_CLEANTALK_TITLE'                       => 'Antispam par CleanTalk',

    'ACP_CLEANTALK_SETTINGS'                    => 'Paramètres de protection anti-spam',
    'ACP_CLEANTALK_SETTINGS_SAVED'              => 'Les paramètres de protection anti-spam ont été sauvegardés avec succès !',

    'ACP_CLEANTALK_REGS_LABEL'                  => 'Vérifier les enregistrements',
    'ACP_CLEANTALK_REGS_DESCR'                  => 'Les robots Spam seront rejetés avec un exposé des motifs.',

    'ACP_CLEANTALK_GUESTS_LABEL'                => 'Modérer les invités',
    'ACP_CLEANTALK_GUESTS_DESCR'                => 'Les messages et les sujets des invités seront testés pour le spam. Les spams seront rejetés ou envoyés à l\'approbation.',

    'ACP_CLEANTALK_NUSERS_LABEL'                => 'Modérer les utilisateurs nouvellement enregistrés',
    'ACP_CLEANTALK_NUSERS_DESCR'                => 'Les messages et les sujets des nouveaux utilisateurs seront testés pour le spam. Les spams seront rejetés ou envoyés à l\'approbation.',

    'ACP_CLEANTALK_ALLUSERS_LABEL'              => 'Modérer tous les utilisateurs enregistrés',
    'ACP_CLEANTALK_ALLUSERS_DESCR'              => 'Les messages et les sujets de tous les utilisateurs enregistrés seront testés pour le spam, pas seulement les nouveaux inscrits. Les spams seront rejetés ou envoyés à l\'approbation.',

    'ACP_CLEANTALK_CCF_LABEL'                   => 'Vérifier les formulaires de contact',
    'ACP_CLEANTALK_CCF_DESCR'                   => 'Activer le test anti-spam pour les formulaires de contact. Peut générer des conflits !',

    'ACP_CLEANTALK_SFW_LABEL'                   => 'SpamFireWall',
    'ACP_CLEANTALK_SFW_DESCR'                   => 'Activer SpamFireWall. Réduit la charge du serveur Web et empêche les robots d\'accéder au site Web.',

    'ACP_CLEANTALK_APIKEY_LABEL'                => 'Clé d\'activation',
    'ACP_CLEANTALK_APIKEY_LABEL_PLACEHOLDER'    => 'Entrer la clé d\'activation',
    'ACP_CLEANTALK_APIKEY_DESCR'                => 'Pour obtenir une clé d\'activation, veuillez vous enregistrer sur le site ',
    'ACP_CLEANTALK_REG_NOTICE'                  => 'E-mail du forum',
    'ACP_CLEANTALK_REG_NOTICE2'                 => 'sera utilisé pour l\'enregistrement',
    'ACP_CLEANTALK_AGREEMENT'                   => 'Accord de licence',
    'ACP_CLEANTALK_APIKEY_IS_OK_LABEL'          => 'La clé est valide',
    'ACP_CLEANTALK_APIKEY_IS_BAD_LABEL'         => 'La clé n\'est pas valide',
    'ACP_CLEANTALK_APIKEY_GET_AUTO_BUTTON_LABEL'        => 'Obtenir la clé d\'activation automatiquement',
    'ACP_CLEANTALK_APIKEY_GET_MANUALLY_BUTTON_LABEL'    => 'Obtenir la clé d\'activation manuellement',
    'ACP_CLEANTALK_APIKEY_CP_LINK_BUTTON'       => 'Cliquez ici pour obtenir des statistiques anti-spam',
    'ACP_CLEANTALK_ACCOUNT_NAME_OB'             => 'Le compte sur cleantalk.org est',
    'ACP_CLEANTALK_TITLE__STATS'                => 'Statistique',
    'ACP_CLEANTALK_STATS__SFW_NETS'             => 'Nombre de réseaux de pare-feu Spam',
    'ACP_CLEANTALK_CHECKUSERS_TITLE'            => 'Vérifier si les utilisateurs reçoivent des spams',
    'ACP_CLEANTALK_CHECKUSERS_DESCRIPTION'      => 'Anti-spam par CleanTalk vérifiera tous les utilisateurs dans la base de données des listes noires et vous montrera les expéditeurs qui ont une activité de spam sur d\'autres sites Web. Cliquez simplement sur `Vérifier les utilisateurs pour le spam` pour commencer.',
    'ACP_CLEANTALK_CHECKUSERS_PAGES_TITLE'      => 'Pages:',
    'ACP_CLEANTALK_CHECKUSERS_BUTTON'           => 'Vérifier les utilisateurs pour le spam',
    'ACP_CLEANTALK_CHECKUSERS_NUMBER_DESCRIPTION' => 'Nombre d\'utilisateurs non contrôlés à vérifier. Laissez le champ vide pour réinitialiser les indicateurs et lancer un balayage complet.',
    'ACP_CHECKUSERS_DONE_2'                     => 'C\'est fait. Tous les utilisateurs ont été testés via la base de données des listes noires, 0 utilisateur de spam trouvé.',
    'ACP_CHECKUSERS_DONE_3'                     => 'Erreur. Pas de connexion avec la base de données de la liste noire.',
    'ACP_CHECKUSERS_USERNAME'                   => 'Nom d\'utilisateur',
    'ACP_CHECKUSERS_MESSAGES'                   => 'Messages',
    'ACP_CHECKUSERS_JOINED'                     => 'Ajoutés',
    'ACP_CHECKUSERS_EMAIL'                      => 'Email',
    'ACP_CHECKUSERS_IP'                         => 'IP',
    'ACP_CHECKUSERS_LASTVISIT'                  => 'Dernière visite',
    'ACP_CHECKUSERS_DELETEALL'                  => 'Supprimer tout',
    'ACP_CHECKUSERS_DELETEALL_DESCR'            => 'Tous les messages des utilisateurs supprimés seront également supprimés.',
    'ACP_CHECKUSERS_DELETESEL'                  => 'Supprimer la sélection',
    'ACP_CLEANTALK_MODERATE_IP'                 => 'Le service anti-spam est payé par votre hébergeur. Licence N°',
    'SFW_DIE_NOTICE_IP'                         => 'SpamFireWall est activé pour votre IP ',
    'SFW_DIE_MAKE_SURE_JS_ENABLED'              => 'Pour continuer à travailler avec le site Web, veuillez vous assurer que vous avez activé JavaScript.',
    'SFW_DIE_CLICK_TO_PASS'                     => 'Veuillez cliquer ci-dessous pour passer la protection,',
    'SFW_DIE_YOU_WILL_BE_REDIRECTED'            => 'Ou vous serez automatiquement redirigé vers la page demandée après 3 secondes.',

    'CLEANTALK_ERROR_MAIL'                      => 'Erreur lors de la connexion au service CleanTalk',
    'CLEANTALK_ERROR_LOG'                       => '<strong>Erreur lors de la connexion au service CleanTalk</strong><br />%s',
    'CLEANTALK_ERROR_CURL'                      => 'Erreur CURL : `%s`',
    'CLEANTALK_ERROR_NO_CURL'                   => 'Aucun support CURL compilé dans',
    'CLEANTALK_ERROR_ADDON'                     => ' ou désactivé allow_url_fopen dans php.ini.',
    'CLEANTALK_NOTIFICATION'                    => 'Etes vous sûr ?',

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
