<?php
declare(strict_types=1);

// OpenVPN Server Portal & Administration UI for YunoHost.
// Authenticated via YunoHost SSOwat (fastcgi_params_with_auth -> REMOTE_USER).

define('APP_ID', str_starts_with('__APP__', '__') ? (getenv('OVPN_TEST_APP') ?: 'openvpn-server') : '__APP__');
define('APP_VERSION', str_starts_with('__VERSION__', '__') ? '2.6.14~ynh1' : '__VERSION__');
define('APP_INSTALL_DIR', str_starts_with('__INSTALL_DIR__', '__') ? (getenv('OVPN_TEST_DIR') ?: '/var/www/openvpn-server') : '__INSTALL_DIR__');
define('APP_PATH', str_starts_with('__PATH__', '__') ? (getenv('OVPN_TEST_PATH') ?: '') : '__PATH__');
define('APP_DOMAIN', str_starts_with('__DOMAIN__', '__') ? (getenv('OVPN_TEST_DOMAIN') ?: 'vpn.example.org') : '__DOMAIN__');

const CONF_DIR       = APP_INSTALL_DIR . '/conf';
const SETTINGS_FILE  = CONF_DIR . '/settings.json';
const SERVER_CONF    = CONF_DIR . '/server.conf';
const CLIENT_OVPN    = CONF_DIR . '/client-base.ovpn';
const HISTORY_FILE   = CONF_DIR . '/history/versions.json';
const ADMINS_FILE    = CONF_DIR . '/admins.json';
const CSRF_FILE      = CONF_DIR . '/.csrf_secret';

const PKI_CA_CRT     = APP_INSTALL_DIR . '/pki/pki/ca.crt';
const PKI_SERVER_CRT = APP_INSTALL_DIR . '/pki/pki/issued/server.crt';
const PKI_TA_KEY     = APP_INSTALL_DIR . '/pki/ta.key';

const RUNTIME_DIR    = APP_INSTALL_DIR . '/runtime';
const STATUS_LOG     = RUNTIME_DIR . '/status.log';
const MGMT_SOCK      = RUNTIME_DIR . '/mgmt.sock';
const CTL_REQ_FILE   = RUNTIME_DIR . '/ctl.request.json';
const CTL_RES_FILE   = RUNTIME_DIR . '/ctl.result.json';
const CTL_TRIGGER    = RUNTIME_DIR . '/ctl.trigger';

define('OVPN_LOG_FILE', getenv('OVPN_TEST_LOG') ?: ('/var/log/' . APP_ID . '/openvpn.log'));

const USER_RE = '/^[a-z0-9_.-]+$/i';
const LANGS   = ['en' => 'English', 'fr' => 'Français', 'ru' => 'Русский'];

const STRINGS = [
    'en' => [
        'app_title'            => 'OpenVPN Server',
        'tagline'              => 'Secure remote access gateway',
        'signed_in_as'         => 'Signed in as %s',
        'role_admin'           => 'Administrator',
        'role_user'            => 'User',
        'tab_user'             => 'My VPN Access',
        'tab_admin'            => 'Administration',
        'online'               => 'Online',
        'offline'              => 'Stopped',
        'copied'               => 'Copied!',
        'err_403_sso'          => '403 — Please sign in through the YunoHost portal.',
        'err_403_admin'        => '403 — Administrator privileges are required for this action.',
        'err_400_csrf'         => '400 — Invalid security token. Reload the page and try again.',
        // User view
        'card_export'          => 'Export OpenVPN Configuration',
        'export_desc'          => 'Download a single self-contained .ovpn profile with all required certificates bundled inside. Sign in using your YunoHost username and password.',
        'btn_download_ovpn'    => 'Download .ovpn Profile',
        'btn_copy_ovpn'        => 'Copy .ovpn Text',
        'lbl_server'           => 'VPN Server',
        'lbl_port_proto'       => 'Port / Protocol',
        'lbl_username'         => 'Username',
        'lbl_auth'             => 'Authentication',
        'val_auth_ldap'        => 'YunoHost password (LDAP)',
        'lbl_routing'          => 'Traffic Routing',
        'val_full_tunnel'      => 'Full tunnel (all internet traffic)',
        'val_split_tunnel'     => 'Split tunnel (VPN subnet only)',
        'btn_copy'             => 'Copy',
        'my_sessions_title'    => 'My Active VPN Sessions',
        'my_sessions_none'     => 'You have no active VPN connections right now.',
        'card_guides'          => 'How to Connect on Your Device',
        'guide_step_1'         => '1. Download the <code>.ovpn</code> configuration file above.',
        'guide_win'            => 'Install <strong>OpenVPN Connect</strong> from openvpn.net, click <em>Import Profile → File</em>, select the downloaded <code>.ovpn</code> file, and enter your YunoHost username &amp; password.',
        'guide_mac'            => 'Install <strong>OpenVPN Connect</strong> or <strong>Tunnelblick</strong>, double-click the downloaded <code>.ovpn</code> file to import it, and connect with your YunoHost credentials.',
        'guide_linux'          => 'Import via NetworkManager Settings → VPN → Import from file, or run in terminal:',
        'guide_android'        => 'Install <strong>OpenVPN for Android</strong> (Arne Schwabe) or <strong>OpenVPN Connect</strong>, tap <em>Import</em>, pick the <code>.ovpn</code> file, and enter your YunoHost credentials.',
        'guide_ios'            => 'Install <strong>OpenVPN Connect</strong> from the App Store, share/open the downloaded <code>.ovpn</code> file in OpenVPN Connect, tap <em>Add</em>, and sign in.',
        // Admin view — stats
        'stats_title'          => 'Live Connection Statistics',
        'btn_refresh_stats'    => 'Refresh Stats',
        'lbl_auto_refresh'     => 'Auto-refresh (10s)',
        'btn_restart_svc'      => 'Restart Service',
        'confirm_restart'      => 'Restart the OpenVPN service? Active clients will briefly reconnect.',
        'stat_status'          => 'Service Status',
        'stat_active_conns'    => 'Active Connections',
        'stat_unique_users'    => 'Connected Users',
        'stat_traffic_rx'      => 'Total Received (RX)',
        'stat_traffic_tx'      => 'Total Sent (TX)',
        'stat_subnet'          => 'Tunnel Network',
        'th_user'              => 'User',
        'th_real_ip'           => 'Client Endpoint',
        'th_vpn_ip'            => 'VPN IP',
        'th_rx_tx'             => 'RX / TX',
        'th_connected_since'   => 'Connected',
        'th_cipher'            => 'Cipher',
        'th_actions'           => 'Action',
        'btn_disconnect'       => 'Disconnect',
        'confirm_disconnect'   => 'Disconnect this client session?',
        'no_active_clients'    => 'No clients are currently connected to the VPN.',
        // Admin view — config editor
        'cfg_title'            => 'Server Configuration',
        'cfg_subtitle'         => 'Modify settings and apply them immediately. If an invalid option prevents OpenVPN from starting, the previous working configuration is restored automatically.',
        'mode_guided'          => 'Guided Settings',
        'mode_raw'             => 'Raw server.conf',
        'f_vpn_host'           => 'Public VPN Hostname or IP',
        'f_port'               => 'Listening Port',
        'f_protocol'           => 'Protocol',
        'f_subnet'             => 'Tunnel Subnet IPv4',
        'f_netmask'            => 'Tunnel Netmask',
        'f_dns_provider'       => 'Pushed DNS Resolvers',
        'f_custom_dns'         => 'Custom DNS Servers (comma-separated IPv4)',
        'f_tls_mode'           => 'TLS Control Channel Protection',
        'f_cipher'             => 'Data Ciphers (colon-separated)',
        'f_default_route'      => 'Route all client internet traffic through VPN (redirect-gateway def1)',
        'f_duplicate_cn'       => 'Allow multiple simultaneous devices per user (duplicate-cn)',
        'f_client_to_client'   => 'Allow VPN clients to communicate with each other (client-to-client)',
        'f_advanced'           => 'Advanced Options & Custom Directives',
        'f_keepalive_ping'     => 'Keepalive Ping (s)',
        'f_keepalive_timeout'  => 'Keepalive Timeout (s)',
        'f_mtu'                => 'Custom TUN MTU (optional)',
        'f_extra_server'       => 'Extra Server Directives (appended to server.conf)',
        'f_extra_client'       => 'Extra Client Directives (appended to exported .ovpn)',
        'f_raw_server'         => 'Raw server.conf Content',
        'raw_hint'             => 'Inline certificate blocks (<ca>, <cert>, <key>, <tls-crypt>/<tls-auth>) are preserved and refreshed automatically on certificate renewal. Systemd manages status, management socket, and log output.',
        'btn_sync_raw'         => 'Reset Raw Editor from Guided Settings',
        'f_version_note'       => 'Change Note (optional, shown in version history)',
        'ph_version_note'      => 'e.g. Switch to TCP 443 or update DNS resolvers',
        'btn_save_apply'       => 'Save & Apply Configuration',
        // Admin view — version history
        'hist_title'           => 'Configuration Version History (Last 3 Versions)',
        'hist_subtitle'        => 'Up to 3 recent working configurations are retained so you can inspect or roll back in one click.',
        'badge_current'        => 'Current',
        'btn_inspect_conf'     => 'Inspect server.conf',
        'btn_restore_ver'      => 'Restore & Apply',
        'confirm_restore_ver'  => 'Restore this configuration version and restart OpenVPN?',
        'hist_empty'           => 'No configuration snapshots recorded yet.',
        // Admin view — certificates
        'cert_title'           => 'Certificates & TLS Keys',
        'cert_subtitle'        => 'Inspect PKI expiration dates, renew the server certificate without breaking user profiles, or regenerate the entire PKI.',
        'cert_ca'              => 'Certificate Authority (CA)',
        'cert_server'          => 'Server Certificate',
        'cert_ta'              => 'TLS Static Key (ta.key)',
        'cert_subject'         => 'Common Name',
        'cert_expires'         => 'Expires',
        'cert_fingerprint'     => 'SHA-256 Fingerprint',
        'days_left'            => '%d days left',
        'cert_expired'         => 'Expired',
        'ta_present'           => 'Present (%s active)',
        'ta_missing'           => 'Missing',
        'btn_renew_srv'        => 'Renew Server Certificate',
        'hint_renew_srv'       => 'Recommended for routine renewal: issues a fresh server certificate signed by the existing CA. Existing client .ovpn files keep working.',
        'confirm_renew_srv'    => 'Renew the OpenVPN server certificate and restart the service? Existing user .ovpn profiles will continue to work.',
        'btn_regen_all'        => 'Regenerate Full PKI (CA + Server + TLS Key)',
        'hint_regen_all'       => 'Use only if keys were compromised: replaces CA, server certificate, and TLS key. Every user will have to download a new .ovpn file.',
        'confirm_regen_all'    => 'WARNING: Regenerating the full PKI will invalidate ALL previously downloaded .ovpn files! Continue?',
        // Admin view — logs
        'logs_title'           => 'Recent OpenVPN Server Logs',
        'logs_empty'           => 'No log entries available.',
    ],
    'fr' => [
        'app_title'            => 'Serveur OpenVPN',
        'tagline'              => 'Passerelle VPN auto-hébergée',
        'signed_in_as'         => 'Connecté en tant que %s',
        'role_admin'           => 'Administrateur',
        'role_user'            => 'Utilisateur',
        'tab_user'             => 'Mon accès VPN',
        'tab_admin'            => 'Administration',
        'online'               => 'En ligne',
        'offline'              => 'Arrêté',
        'copied'               => 'Copié !',
        'err_403_sso'          => '403 — Veuillez vous connecter via le portail YunoHost.',
        'err_403_admin'        => '403 — Droits administrateur requis pour cette opération.',
        'err_400_csrf'         => '400 — Jeton de sécurité invalide. Rechargez la page et réessayez.',
        'card_export'          => 'Exporter la configuration OpenVPN',
        'export_desc'          => 'Téléchargez votre fichier .ovpn autonome (certificats inclus). Connectez-vous avec votre identifiant et mot de passe YunoHost.',
        'btn_download_ovpn'    => 'Télécharger le profil .ovpn',
        'btn_copy_ovpn'        => 'Copier le contenu .ovpn',
        'lbl_server'           => 'Serveur VPN',
        'lbl_port_proto'       => 'Port / Protocole',
        'lbl_username'         => 'Identifiant',
        'lbl_auth'             => 'Authentification',
        'val_auth_ldap'        => 'Mot de passe YunoHost (LDAP)',
        'lbl_routing'          => 'Routage du trafic',
        'val_full_tunnel'      => 'Tunnel complet (tout le trafic internet)',
        'val_split_tunnel'     => 'Tunnel partiel (sous-réseau VPN uniquement)',
        'btn_copy'             => 'Copier',
        'my_sessions_title'    => 'Mes sessions VPN actives',
        'my_sessions_none'     => 'Aucune connexion VPN active pour votre compte actuellement.',
        'card_guides'          => 'Configurer votre appareil',
        'guide_step_1'         => '1. Téléchargez le fichier <code>.ovpn</code> ci-dessus.',
        'guide_win'            => 'Installez <strong>OpenVPN Connect</strong> depuis openvpn.net, cliquez sur <em>Import Profile → File</em>, sélectionnez le fichier <code>.ovpn</code> et saisissez vos identifiants YunoHost.',
        'guide_mac'            => 'Installez <strong>OpenVPN Connect</strong> ou <strong>Tunnelblick</strong>, double-cliquez sur le fichier <code>.ovpn</code> et connectez-vous avec votre compte YunoHost.',
        'guide_linux'          => 'Importez via NetworkManager → VPN → Importer depuis un fichier, ou exécutez :',
        'guide_android'        => 'Installez <strong>OpenVPN for Android</strong> ou <strong>OpenVPN Connect</strong>, importez le fichier <code>.ovpn</code> et entrez vos identifiants YunoHost.',
        'guide_ios'            => 'Installez <strong>OpenVPN Connect</strong> depuis l’App Store, ouvrez le fichier <code>.ovpn</code> avec l’application et connectez-vous.',
        'stats_title'          => 'Statistiques des connexions en direct',
        'btn_refresh_stats'    => 'Actualiser',
        'lbl_auto_refresh'     => 'Auto-actualisation (10s)',
        'btn_restart_svc'      => 'Redémarrer le service',
        'confirm_restart'      => 'Redémarrer le service OpenVPN ? Les clients actifs seront brièvement reconnectés.',
        'stat_status'          => 'État du service',
        'stat_active_conns'    => 'Connexions actives',
        'stat_unique_users'    => 'Utilisateurs connectés',
        'stat_traffic_rx'      => 'Total reçu (RX)',
        'stat_traffic_tx'      => 'Total envoyé (TX)',
        'stat_subnet'          => 'Sous-réseau VPN',
        'th_user'              => 'Utilisateur',
        'th_real_ip'           => 'Adresse cliente',
        'th_vpn_ip'            => 'IP VPN',
        'th_rx_tx'             => 'RX / TX',
        'th_connected_since'   => 'Connecté',
        'th_cipher'            => 'Chiffrement',
        'th_actions'           => 'Action',
        'btn_disconnect'       => 'Déconnecter',
        'confirm_disconnect'   => 'Déconnecter cette session cliente ?',
        'no_active_clients'    => 'Aucun client n’est actuellement connecté au VPN.',
        'cfg_title'            => 'Configuration du serveur',
        'cfg_subtitle'         => 'Modifiez et appliquez la configuration en direct. En cas d’erreur au démarrage d’OpenVPN, la version fonctionnelle précédente est restaurée automatiquement.',
        'mode_guided'          => 'Mode guidé',
        'mode_raw'             => 'Édition brute server.conf',
        'f_vpn_host'           => 'Nom d’hôte ou IP publique du VPN',
        'f_port'               => 'Port d’écoute',
        'f_protocol'           => 'Protocole',
        'f_subnet'             => 'Sous-réseau IPv4 du tunnel',
        'f_netmask'            => 'Masque réseau',
        'f_dns_provider'       => 'Résolveurs DNS poussés',
        'f_custom_dns'         => 'Serveurs DNS personnalisés (IPv4 séparées par des virgules)',
        'f_tls_mode'           => 'Protection du canal TLS',
        'f_cipher'             => 'Chiffrements de données (data-ciphers)',
        'f_default_route'      => 'Faire passer tout le trafic internet des clients par le VPN (redirect-gateway def1)',
        'f_duplicate_cn'       => 'Autoriser plusieurs appareils simultanés par utilisateur (duplicate-cn)',
        'f_client_to_client'   => 'Autoriser la communication directe entre clients VPN (client-to-client)',
        'f_advanced'           => 'Options avancées et directives personnalisées',
        'f_keepalive_ping'     => 'Keepalive Ping (s)',
        'f_keepalive_timeout'  => 'Keepalive Timeout (s)',
        'f_mtu'                => 'MTU TUN personnalisé (optionnel)',
        'f_extra_server'       => 'Directives serveur supplémentaires',
        'f_extra_client'       => 'Directives client supplémentaires (.ovpn)',
        'f_raw_server'         => 'Contenu brut de server.conf',
        'raw_hint'             => 'Les blocs de certificats (<ca>, <cert>, <key>, <tls-crypt>/<tls-auth>) sont mis à jour automatiquement lors du renouvellement.',
        'btn_sync_raw'         => 'Réinitialiser depuis les paramètres guidés',
        'f_version_note'       => 'Note de modification (optionnelle)',
        'ph_version_note'      => 'ex. Passage en TCP 443',
        'btn_save_apply'       => 'Enregistrer et appliquer',
        'hist_title'           => 'Historique des configurations (3 dernières versions)',
        'hist_subtitle'        => 'Les 3 dernières versions fonctionnelles sont conservées pour restauration en un clic.',
        'badge_current'        => 'Actuelle',
        'btn_inspect_conf'     => 'Voir server.conf',
        'btn_restore_ver'      => 'Restaurer cette version',
        'confirm_restore_ver'  => 'Restaurer cette version de configuration et redémarrer OpenVPN ?',
        'hist_empty'           => 'Aucune version enregistrée.',
        'cert_title'           => 'Certificats et clés TLS',
        'cert_subtitle'        => 'Vérifiez la validité des certificats, renouvelez le certificat serveur sans invalider les profils clients, ou régénérez toute la PKI.',
        'cert_ca'              => 'Autorité de certification (CA)',
        'cert_server'          => 'Certificat serveur',
        'cert_ta'              => 'Clé statique TLS (ta.key)',
        'cert_subject'         => 'Nom commun (CN)',
        'cert_expires'         => 'Expiration',
        'cert_fingerprint'     => 'Empreinte SHA-256',
        'days_left'            => '%d jours restants',
        'cert_expired'         => 'Expiré',
        'ta_present'           => 'Présente (%s actif)',
        'ta_missing'           => 'Absente',
        'btn_renew_srv'        => 'Renouveler le certificat serveur',
        'hint_renew_srv'       => 'Recommandé : génère un nouveau certificat serveur signé par la CA existante. Les fichiers .ovpn des utilisateurs restent valides.',
        'confirm_renew_srv'    => 'Renouveler le certificat serveur et redémarrer OpenVPN ? Les fichiers .ovpn existants continueront de fonctionner.',
        'btn_regen_all'        => 'Régénérer toute la PKI (CA + Serveur + Clé TLS)',
        'hint_regen_all'       => 'En cas de compromission uniquement : remplace la CA, le certificat serveur et la clé TLS. Tous les utilisateurs devront retélécharger leur fichier .ovpn.',
        'confirm_regen_all'    => 'ATTENTION : Régénérer toute la PKI invalidera TOUS les profils .ovpn existants ! Continuer ?',
        'logs_title'           => 'Journaux récents du serveur OpenVPN',
        'logs_empty'           => 'Aucune entrée de journal disponible.',
    ],
    'ru' => [
        'app_title'            => 'OpenVPN Сервер',
        'tagline'              => 'Шлюз защищённого удалённого доступа',
        'signed_in_as'         => 'Вы вошли как %s',
        'role_admin'           => 'Администратор',
        'role_user'            => 'Пользователь',
        'tab_user'             => 'Мой доступ к VPN',
        'tab_admin'            => 'Администрирование',
        'online'               => 'Работает',
        'offline'              => 'Остановлен',
        'copied'               => 'Скопировано!',
        'err_403_sso'          => '403 — Пожалуйста, войдите через портал YunoHost.',
        'err_403_admin'        => '403 — Для этого действия требуются права администратора.',
        'err_400_csrf'         => '400 — Недействительный токен безопасности. Обновите страницу.',
        'card_export'          => 'Экспорт конфигурации OpenVPN',
        'export_desc'          => 'Скачайте готовый самодостаточный файл .ovpn (все сертификаты уже встроены внутрь). Для подключения используйте ваш логин и пароль YunoHost.',
        'btn_download_ovpn'    => 'Скачать профиль .ovpn',
        'btn_copy_ovpn'        => 'Скопировать текст .ovpn',
        'lbl_server'           => 'VPN-сервер',
        'lbl_port_proto'       => 'Порт / Протокол',
        'lbl_username'         => 'Логин',
        'lbl_auth'             => 'Авторизация',
        'val_auth_ldap'        => 'Пароль YunoHost (LDAP)',
        'lbl_routing'          => 'Маршрутизация',
        'val_full_tunnel'      => 'Весь интернет-трафик через VPN',
        'val_split_tunnel'     => 'Только подсеть VPN (split tunnel)',
        'btn_copy'             => 'Копировать',
        'my_sessions_title'    => 'Мои активные сессии VPN',
        'my_sessions_none'     => 'Сейчас у вашей учётной записи нет активных подключений.',
        'card_guides'          => 'Как подключиться на вашем устройстве',
        'guide_step_1'         => '1. Скачайте файл <code>.ovpn</code> с помощью кнопки выше.',
        'guide_win'            => 'Установите <strong>OpenVPN Connect</strong> с сайта openvpn.net, выберите <em>Import Profile → File</em>, укажите скачанный файл <code>.ovpn</code> и введите логин и пароль YunoHost.',
        'guide_mac'            => 'Установите <strong>OpenVPN Connect</strong> или <strong>Tunnelblick</strong>, дважды кликните по файлу <code>.ovpn</code> и войдите с учётными данными YunoHost.',
        'guide_linux'          => 'Импортируйте профиль через NetworkManager → VPN → Импорт из файла или выполните в терминале:',
        'guide_android'        => 'Установите <strong>OpenVPN for Android</strong> или <strong>OpenVPN Connect</strong>, импортируйте файл <code>.ovpn</code> и укажите логин и пароль YunoHost.',
        'guide_ios'            => 'Установите <strong>OpenVPN Connect</strong> из App Store, откройте скачанный файл <code>.ovpn</code> в приложении и подключитесь.',
        'stats_title'          => 'Статистика текущих подключений',
        'btn_refresh_stats'    => 'Обновить',
        'lbl_auto_refresh'     => 'Автообновление (10с)',
        'btn_restart_svc'      => 'Перезапустить сервис',
        'confirm_restart'      => 'Перезапустить сервис OpenVPN? Активные клиенты переподключатся.',
        'stat_status'          => 'Статус сервиса',
        'stat_active_conns'    => 'Активных сессий',
        'stat_unique_users'    => 'Пользователей онлайн',
        'stat_traffic_rx'      => 'Принято всего (RX)',
        'stat_traffic_tx'      => 'Отправлено всего (TX)',
        'stat_subnet'          => 'Подсеть туннеля',
        'th_user'              => 'Пользователь',
        'th_real_ip'           => 'Адрес клиента',
        'th_vpn_ip'            => 'VPN IP',
        'th_rx_tx'             => 'RX / TX',
        'th_connected_since'   => 'В сети',
        'th_cipher'            => 'Шифр',
        'th_actions'           => 'Действие',
        'btn_disconnect'       => 'Отключить',
        'confirm_disconnect'   => 'Разорвать эту клиентскую сессию?',
        'no_active_clients'    => 'Сейчас нет подключённых VPN-клиентов.',
        'cfg_title'            => 'Настройка конфигурации сервера',
        'cfg_subtitle'         => 'Изменяйте и применяйте настройки прямо из браузера. Если из-за ошибки OpenVPN не сможет запуститься, автоматически вернётся предыдущая рабочая версия.',
        'mode_guided'          => 'Основные настройки',
        'mode_raw'             => 'Редактор server.conf',
        'f_vpn_host'           => 'Публичный домен или IP VPN-сервера',
        'f_port'               => 'Порт сервера',
        'f_protocol'           => 'Протокол',
        'f_subnet'             => 'IPv4-подсеть туннеля',
        'f_netmask'            => 'Маска подсети',
        'f_dns_provider'       => 'DNS-серверы для клиентов',
        'f_custom_dns'         => 'Свои DNS-серверы (IPv4 через запятую)',
        'f_tls_mode'           => 'Защита управляющего канала TLS',
        'f_cipher'             => 'Шифры канала данных (data-ciphers)',
        'f_default_route'      => 'Направлять весь интернет-трафик клиентов через VPN (redirect-gateway def1)',
        'f_duplicate_cn'       => 'Разрешить несколько устройств одновременно для одного пользователя (duplicate-cn)',
        'f_client_to_client'   => 'Разрешить прямой обмен трафиком между клиентами VPN (client-to-client)',
        'f_advanced'           => 'Дополнительные параметры и директивы',
        'f_keepalive_ping'     => 'Keepalive Ping (сек)',
        'f_keepalive_timeout'  => 'Keepalive Timeout (сек)',
        'f_mtu'                => 'Свой TUN MTU (необязательно)',
        'f_extra_server'       => 'Дополнительные директивы сервера (server.conf)',
        'f_extra_client'       => 'Дополнительные директивы клиента (.ovpn)',
        'f_raw_server'         => 'Прямое редактирование server.conf',
        'raw_hint'             => 'Блоки сертификатов (<ca>, <cert>, <key>, <tls-crypt>/<tls-auth>) автоматически обновляются при перевыпуске сертификатов.',
        'btn_sync_raw'         => 'Сформировать из основных настроек',
        'f_version_note'       => 'Комментарий к версии (необязательно)',
        'ph_version_note'      => 'напр. Переход на TCP 443 или смена DNS',
        'btn_save_apply'       => 'Сохранить и применить',
        'hist_title'           => 'История версий конфигурации (последние 3 версии)',
        'hist_subtitle'        => 'Хранятся 3 последние рабочие версии конфигурации для быстрого отката в один клик.',
        'badge_current'        => 'Активна',
        'btn_inspect_conf'     => 'Показать server.conf',
        'btn_restore_ver'      => 'Восстановить и применить',
        'confirm_restore_ver'  => 'Восстановить выбранную версию конфигурации и перезапустить OpenVPN?',
        'hist_empty'           => 'История версий пока пуста.',
        'cert_title'           => 'Сертификаты и ключи TLS',
        'cert_subtitle'        => 'Контроль срока действия сертификатов, продление серверного сертификата без замены клиентских .ovpn или полный перевыпуск PKI.',
        'cert_ca'              => 'Корневой сертификат (CA)',
        'cert_server'          => 'Сертификат сервера',
        'cert_ta'              => 'Статический ключ TLS (ta.key)',
        'cert_subject'         => 'Common Name (CN)',
        'cert_expires'         => 'Действует до',
        'cert_fingerprint'     => 'Отпечаток SHA-256',
        'days_left'            => 'осталось %d дн.',
        'cert_expired'         => 'Истёк',
        'ta_present'           => 'Создан (режим %s)',
        'ta_missing'           => 'Отсутствует',
        'btn_renew_srv'        => 'Продлить сертификат сервера',
        'hint_renew_srv'       => 'Рекомендуется для планового обновления: выпускает новый сертификат сервера от текущего CA. Старые файлы .ovpn у пользователей продолжат работать.',
        'confirm_renew_srv'    => 'Перевыпустить сертификат сервера и перезапустить OpenVPN? Клиентские профили .ovpn менять не потребуется.',
        'btn_regen_all'        => 'Пересоздать весь PKI (CA + Сервер + TLS-ключ)',
        'hint_regen_all'       => 'Только при компрометации ключей: заменяет CA, сертификат сервера и ta.key. Всем пользователям нужно будет скачать новый .ovpn файл.',
        'confirm_regen_all'    => 'ВНИМАНИЕ: Полное пересоздание PKI сделает недействительными ВСЕ ранее скачанные .ovpn профили! Продолжить?',
        'logs_title'           => 'Последние записи журнала OpenVPN',
        'logs_empty'           => 'Журнал пуст.',
    ],
];

function h(?string $s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function base_path(): string
{
    return rtrim(APP_PATH, '/');
}

function pick_lang(): string
{
    $chosen = $_GET['lang'] ?? null;
    if (is_string($chosen) && array_key_exists($chosen, LANGS)) {
        setcookie('ovpn_lang', $chosen, [
            'expires'  => time() + 31536000,
            'path'     => (base_path() ?: '/'),
            'samesite' => 'Lax',
            'secure'   => !empty($_SERVER['HTTPS']),
        ]);
        return $chosen;
    }
    $saved = $_COOKIE['ovpn_lang'] ?? null;
    if (is_string($saved) && array_key_exists($saved, LANGS)) {
        return $saved;
    }
    foreach (explode(',', $_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? '') as $part) {
        $code = strtolower(substr(trim(explode(';', $part)[0]), 0, 2));
        if (array_key_exists($code, LANGS)) {
            return $code;
        }
    }
    return 'en';
}

function t(string $key, string|int ...$args): string
{
    global $lang;
    $table = STRINGS;
    $s = $table[$lang][$key] ?? $table['en'][$key] ?? $key;
    return $args ? vsprintf($s, $args) : $s;
}

function current_sso_user(): string
{
    $u = $_SERVER['REMOTE_USER'] ?? $_SERVER['HTTP_YNH_USER'] ?? '';
    if ($u === '' && PHP_SAPI === 'cli-server') {
        $u = (string) (getenv('OVPN_TEST_USER') ?: '');
    }
    return trim((string) $u);
}

function is_user_admin(string $user): bool
{
    if ($user === '' || !preg_match(USER_RE, $user)) {
        return false;
    }
    if (PHP_SAPI === 'cli-server' && getenv('OVPN_TEST_IS_ADMIN') !== false) {
        return getenv('OVPN_TEST_IS_ADMIN') === '1';
    }
    if (function_exists('ldap_connect')) {
        $conn = @ldap_connect('ldap://127.0.0.1:389');
        if ($conn !== false) {
            @ldap_set_option($conn, LDAP_OPT_PROTOCOL_VERSION, 3);
            @ldap_set_option($conn, LDAP_OPT_NETWORK_TIMEOUT, 2);
            if (@ldap_bind($conn)) {
                $escUser = function_exists('ldap_escape')
                    ? ldap_escape($user, '', LDAP_ESCAPE_FILTER)
                    : preg_replace('/[^a-zA-Z0-9_.-]/', '', $user);
                $permDn = 'cn=' . APP_ID . '.admin,ou=permission,dc=yunohost,dc=org';

                $sr1 = @ldap_search($conn, 'ou=users,dc=yunohost,dc=org', sprintf('(&(uid=%s)(permission=%s))', $escUser, $permDn), ['uid']);
                if ($sr1 !== false && @ldap_count_entries($conn, $sr1) > 0) {
                    @ldap_unbind($conn);
                    return true;
                }
                $sr2 = @ldap_search($conn, 'ou=groups,dc=yunohost,dc=org', sprintf('(&(cn=admins)(memberUid=%s))', $escUser), ['cn']);
                if ($sr2 !== false && @ldap_count_entries($conn, $sr2) > 0) {
                    @ldap_unbind($conn);
                    return true;
                }
                @ldap_unbind($conn);
                return false;
            }
        }
    }
    if (is_readable(ADMINS_FILE)) {
        $list = json_decode((string) file_get_contents(ADMINS_FILE), true);
        if (is_array($list) && in_array($user, $list, true)) {
            return true;
        }
    }
    return false;
}

function csrf_secret(): string
{
    if (is_readable(CSRF_FILE)) {
        $s = trim((string) file_get_contents(CSRF_FILE));
        if (strlen($s) >= 32) {
            return $s;
        }
    }
    $s = bin2hex(random_bytes(32));
    if (is_dir(CONF_DIR) && is_writable(CONF_DIR)) {
        @file_put_contents(CSRF_FILE, $s . "\n", LOCK_EX);
        @chmod(CSRF_FILE, 0600);
    }
    return $s;
}

function csrf_token(string $user): string
{
    return hash_hmac('sha256', APP_ID . ':' . $user, csrf_secret());
}

function load_settings(): array
{
    $defaults = [
        'mode'                => 'guided',
        'vpn_host'            => APP_DOMAIN,
        'port'                => 1194,
        'protocol'            => 'udp',
        'subnet'              => '10.8.0.0',
        'netmask'             => '255.255.255.0',
        'default_route'       => true,
        'dns_provider'        => 'google',
        'custom_dns'          => '',
        'cipher'              => 'AES-256-GCM:AES-128-GCM:CHACHA20-POLY1305',
        'tls_mode'            => 'tls-crypt',
        'client_to_client'    => false,
        'duplicate_cn'        => true,
        'keepalive_ping'      => 10,
        'keepalive_timeout'   => 120,
        'mtu'                 => '',
        'extra_server_config' => '',
        'extra_client_config' => '',
        'raw_server_config'   => '',
    ];
    if (is_readable(SETTINGS_FILE)) {
        $data = json_decode((string) file_get_contents(SETTINGS_FILE), true);
        if (is_array($data)) {
            $defaults = array_merge($defaults, $data);
        }
    }
    if ($defaults['raw_server_config'] === '' && is_readable(SERVER_CONF)) {
        $defaults['raw_server_config'] = (string) file_get_contents(SERVER_CONF);
    }
    return $defaults;
}

function load_history(): array
{
    if (!is_readable(HISTORY_FILE)) {
        return [];
    }
    $items = json_decode((string) file_get_contents(HISTORY_FILE), true);
    return is_array($items) ? $items : [];
}

function format_bytes(int|float $bytes): string
{
    $units = ['B', 'KB', 'MB', 'GB', 'TB'];
    $val = max(0.0, (float) $bytes);
    $idx = 0;
    while ($val >= 1024.0 && $idx < count($units) - 1) {
        $val /= 1024.0;
        $idx++;
    }
    return ($idx === 0 ? (string) (int) $val : number_format($val, 2)) . ' ' . $units[$idx];
}

function format_duration(int $sinceTs): string
{
    if ($sinceTs <= 0) {
        return '—';
    }
    $diff = max(0, time() - $sinceTs);
    $d = intdiv($diff, 86400);
    $h = intdiv($diff % 86400, 3600);
    $m = intdiv($diff % 3600, 60);
    $s = $diff % 60;
    if ($d > 0) {
        return sprintf('%dd %dh %dm', $d, $h, $m);
    }
    if ($h > 0) {
        return sprintf('%dh %dm', $h, $m);
    }
    if ($m > 0) {
        return sprintf('%dm %ds', $m, $s);
    }
    return sprintf('%ds', $s);
}

function is_service_online(): bool
{
    if (PHP_SAPI === 'cli-server' && getenv('OVPN_TEST_ONLINE') !== false) {
        return getenv('OVPN_TEST_ONLINE') === '1';
    }
    if (file_exists(MGMT_SOCK)) {
        $fp = @stream_socket_client('unix://' . MGMT_SOCK, $errno, $errstr, 0.5);
        if ($fp !== false) {
            @fwrite($fp, "quit\n");
            @fclose($fp);
            return true;
        }
    }
    if (is_readable(STATUS_LOG)) {
        $mtime = @filemtime(STATUS_LOG);
        if ($mtime !== false && (time() - $mtime) < 25) {
            return true;
        }
    }
    return false;
}

function parse_openvpn_status(): array
{
    $online = is_service_online();
    $clients = [];
    $totalRx = 0;
    $totalTx = 0;
    $updatedAt = null;

    if ($online && is_readable(STATUS_LOG)) {
        $lines = @file(STATUS_LOG, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
        foreach ($lines as $line) {
            if (str_starts_with($line, 'TIME,')) {
                $parts = str_getcsv($line);
                $updatedAt = $parts[1] ?? null;
                continue;
            }
            if (str_starts_with($line, 'CLIENT_LIST,')) {
                // status-version 2 columns:
                // 0:CLIENT_LIST, 1:Common Name, 2:Real Address, 3:Virtual Address,
                // 4:Virtual IPv6 Address, 5:Bytes Received, 6:Bytes Sent,
                // 7:Connected Since, 8:Connected Since (time_t), 9:Username, 10:Client ID, 11:Peer ID, 12:Data Channel Cipher
                $cols = str_getcsv($line);
                $cn = trim($cols[1] ?? '');
                $user = trim($cols[9] ?? '');
                if ($user === '' || $user === 'UNDEF') {
                    $user = $cn;
                }
                $realAddr = trim($cols[2] ?? '');
                $vpnIp = trim($cols[3] ?? '');
                $rx = (int) ($cols[5] ?? 0);
                $tx = (int) ($cols[6] ?? 0);
                $sinceStr = trim($cols[7] ?? '');
                $sinceTs = (int) ($cols[8] ?? 0);
                $cipher = trim($cols[12] ?? 'AES-256-GCM');

                $totalRx += $rx;
                $totalTx += $tx;
                $clients[] = [
                    'username'       => $user !== '' ? $user : 'unknown',
                    'common_name'    => $cn,
                    'real_address'   => $realAddr,
                    'vpn_ip'         => $vpnIp,
                    'bytes_rx'       => $rx,
                    'bytes_tx'       => $tx,
                    'rx_human'       => format_bytes($rx),
                    'tx_human'       => format_bytes($tx),
                    'connected_at'   => $sinceStr,
                    'connected_ts'   => $sinceTs,
                    'duration_human' => format_duration($sinceTs),
                    'cipher'         => $cipher,
                ];
            }
        }
    }

    $uniqueUsers = count(array_unique(array_column($clients, 'username')));
    return [
        'online'         => $online,
        'updated_at'     => $updatedAt,
        'active_count'   => count($clients),
        'unique_users'   => $uniqueUsers,
        'total_rx'       => $totalRx,
        'total_tx'       => $totalTx,
        'total_rx_human' => format_bytes($totalRx),
        'total_tx_human' => format_bytes($totalTx),
        'clients'        => $clients,
    ];
}

function inspect_cert(string $path): array
{
    if (!is_readable($path)) {
        return ['exists' => false];
    }
    $pem = (string) file_get_contents($path);
    if (preg_match('/(-----BEGIN CERTIFICATE-----.*?-----END CERTIFICATE-----)/s', $pem, $m)) {
        $pem = $m[1];
    }
    $parsed = @openssl_x509_parse($pem);
    if (!is_array($parsed)) {
        return ['exists' => false];
    }
    $validTo = (int) ($parsed['validTo_time_t'] ?? 0);
    $validFrom = (int) ($parsed['validFrom_time_t'] ?? 0);
    $daysLeft = (int) floor(($validTo - time()) / 86400);
    $fpRaw = @openssl_x509_fingerprint($pem, 'sha256') ?: '';
    $fpFormatted = $fpRaw !== '' ? strtoupper(implode(':', str_split($fpRaw, 2))) : '—';
    return [
        'exists'      => true,
        'cn'          => (string) ($parsed['subject']['CN'] ?? '—'),
        'serial'      => (string) ($parsed['serialNumberHex'] ?? $parsed['serialNumber'] ?? '—'),
        'valid_from'  => $validFrom > 0 ? gmdate('Y-m-d', $validFrom) : '—',
        'valid_to'    => $validTo > 0 ? gmdate('Y-m-d', $validTo) : '—',
        'days_left'   => $daysLeft,
        'fingerprint' => $fpFormatted,
    ];
}

function read_recent_logs(int $maxLines = 60): string
{
    if (!is_readable(OVPN_LOG_FILE)) {
        return '';
    }
    $fp = @fopen(OVPN_LOG_FILE, 'rb');
    if ($fp === false) {
        return '';
    }
    @fseek($fp, 0, SEEK_END);
    $size = (int) @ftell($fp);
    $readBytes = min($size, 32768);
    if ($readBytes <= 0) {
        @fclose($fp);
        return '';
    }
    @fseek($fp, -$readBytes, SEEK_END);
    $chunk = (string) @fread($fp, $readBytes);
    @fclose($fp);
    $lines = explode("\n", trim($chunk));
    return implode("\n", array_slice($lines, -$maxLines));
}

function build_user_ovpn(string $username): string
{
    $raw = is_readable(CLIENT_OVPN) ? (string) file_get_contents(CLIENT_OVPN) : '';
    $header = sprintf(
        "# OpenVPN Profile for %s@%s\n# Server: %s\n# Generated: %s\n\n",
        $username,
        APP_DOMAIN,
        APP_DOMAIN,
        gmdate('Y-m-d H:i:s \U\T\C')
    );
    return $header . ltrim($raw);
}

function dispatch_privileged_action(string $action, array $payload, string $author): array
{
    if (PHP_SAPI === 'cli-server' && getenv('OVPN_TEST_CTL_BIN')) {
        $reqId = bin2hex(random_bytes(8));
        $req = [
            'request_id' => $reqId,
            'action'     => $action,
            'author'     => $author,
            'payload'    => $payload,
        ];
        @mkdir(RUNTIME_DIR, 0750, true);
        file_put_contents(CTL_REQ_FILE, json_encode($req, JSON_PRETTY_PRINT), LOCK_EX);
        $cmd = escapeshellcmd((string) getenv('OVPN_TEST_CTL_BIN')) . ' process-request 2>&1';
        exec($cmd);
        if (is_readable(CTL_RES_FILE)) {
            $res = json_decode((string) file_get_contents(CTL_RES_FILE), true);
            if (is_array($res)) {
                return $res;
            }
        }
    }

    if (!is_dir(RUNTIME_DIR) || !is_writable(RUNTIME_DIR)) {
        return ['ok' => false, 'message' => 'Runtime directory is not writable.'];
    }

    $reqId = bin2hex(random_bytes(12));
    $req = [
        'request_id'   => $reqId,
        'action'       => $action,
        'author'       => $author,
        'requested_at' => gmdate('Y-m-d\TH:i:s\Z'),
        'payload'      => $payload,
    ];

    $tmp = CTL_REQ_FILE . '.tmp.' . $reqId;
    if (@file_put_contents($tmp, json_encode($req, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . "\n", LOCK_EX) === false) {
        return ['ok' => false, 'message' => 'Failed to queue administrative request.'];
    }
    @chmod($tmp, 0600);
    @rename($tmp, CTL_REQ_FILE);
    @file_put_contents(CTL_TRIGGER, $reqId . "\n", LOCK_EX);

    $deadline = microtime(true) + 25.0;
    while (microtime(true) < $deadline) {
        usleep(150000);
        clearstatcache(true, CTL_RES_FILE);
        if (!is_readable(CTL_RES_FILE)) {
            continue;
        }
        $res = json_decode((string) @file_get_contents(CTL_RES_FILE), true);
        if (is_array($res) && ($res['request_id'] ?? '') === $reqId) {
            return $res;
        }
    }

    return [
        'ok'      => false,
        'message' => 'Timed out waiting for the background controller unit (' . APP_ID . '-ctl.path). Verify systemd path unit status.',
    ];
}

// ============================================================================
// Request Handling
// ============================================================================

$lang = pick_lang();
$user = current_sso_user();

if ($user === '' || !preg_match(USER_RE, $user)) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=UTF-8');
    echo t('err_403_sso');
    exit;
}

$isAdmin = is_user_admin($user);
$reqUriPath = (string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$isAdminRoute = str_ends_with(rtrim($reqUriPath, '/'), '/admin') || (($_GET['tab'] ?? '') === 'admin');

if (str_ends_with(rtrim($reqUriPath, '/'), '/admin') && !$isAdmin) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=UTF-8');
    echo t('err_403_admin');
    exit;
}

$action = (string) ($_GET['action'] ?? '');

// Profile .ovpn file download (any authenticated user)
if ($action === 'download') {
    $ovpnContent = build_user_ovpn($user);
    $safeHost = preg_replace('/[^a-zA-Z0-9._-]/', '_', APP_DOMAIN);
    $safeUser = preg_replace('/[^a-zA-Z0-9._-]/', '_', $user);
    $filename = sprintf('%s-%s.ovpn', $safeHost, $safeUser);

    header('Content-Type: application/x-openvpn-profile; charset=UTF-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Content-Length: ' . strlen($ovpnContent));
    header('Cache-Control: no-store, no-cache, must-revalidate');
    echo $ovpnContent;
    exit;
}

// Live JSON stats endpoint (admin only)
if ($action === 'stats_json') {
    if (!$isAdmin) {
        http_response_code(403);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode(['error' => t('err_403_admin')]);
        exit;
    }
    header('Content-Type: application/json; charset=UTF-8');
    header('Cache-Control: no-store');
    echo json_encode(parse_openvpn_status(), JSON_UNESCAPED_SLASHES);
    exit;
}

$flash = null;
$activeTab = ($isAdmin && $isAdminRoute) ? 'admin' : 'user';
$csrf = csrf_token($user);

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (!$isAdmin) {
        http_response_code(403);
        header('Content-Type: text/plain; charset=UTF-8');
        echo t('err_403_admin');
        exit;
    }
    $postedToken = (string) ($_POST['csrf_token'] ?? '');
    if (!hash_equals($csrf, $postedToken)) {
        http_response_code(400);
        header('Content-Type: text/plain; charset=UTF-8');
        echo t('err_400_csrf');
        exit;
    }

    $activeTab = 'admin';
    $adminAction = (string) ($_POST['admin_action'] ?? '');

    if ($adminAction === 'apply_config') {
        $payload = [
            'mode'                => (string) ($_POST['mode'] ?? 'guided'),
            'vpn_host'            => trim((string) ($_POST['vpn_host'] ?? APP_DOMAIN)),
            'port'                => (int) ($_POST['port'] ?? 1194),
            'protocol'            => (string) ($_POST['protocol'] ?? 'udp'),
            'subnet'              => trim((string) ($_POST['subnet'] ?? '10.8.0.0')),
            'netmask'             => trim((string) ($_POST['netmask'] ?? '255.255.255.0')),
            'default_route'       => isset($_POST['default_route']),
            'dns_provider'        => (string) ($_POST['dns_provider'] ?? 'google'),
            'custom_dns'          => trim((string) ($_POST['custom_dns'] ?? '')),
            'tls_mode'            => (string) ($_POST['tls_mode'] ?? 'tls-crypt'),
            'cipher'              => trim((string) ($_POST['cipher'] ?? 'AES-256-GCM:AES-128-GCM:CHACHA20-POLY1305')),
            'duplicate_cn'        => isset($_POST['duplicate_cn']),
            'client_to_client'    => isset($_POST['client_to_client']),
            'keepalive_ping'      => (int) ($_POST['keepalive_ping'] ?? 10),
            'keepalive_timeout'   => (int) ($_POST['keepalive_timeout'] ?? 120),
            'mtu'                 => trim((string) ($_POST['mtu'] ?? '')),
            'extra_server_config' => (string) ($_POST['extra_server_config'] ?? ''),
            'extra_client_config' => (string) ($_POST['extra_client_config'] ?? ''),
            'raw_server_config'   => (string) ($_POST['raw_server_config'] ?? ''),
            'version_note'        => trim((string) ($_POST['version_note'] ?? '')),
        ];
        $flash = dispatch_privileged_action('apply_config', $payload, $user);
    } elseif ($adminAction === 'rollback_config') {
        $verId = trim((string) ($_POST['version_id'] ?? ''));
        $flash = dispatch_privileged_action('rollback_config', ['version_id' => $verId], $user);
    } elseif ($adminAction === 'renew_server_cert') {
        $flash = dispatch_privileged_action('renew_server_cert', [], $user);
    } elseif ($adminAction === 'regenerate_all_certs') {
        $flash = dispatch_privileged_action('regenerate_all_certs', [], $user);
    } elseif ($adminAction === 'disconnect_client') {
        $target = trim((string) ($_POST['target'] ?? ''));
        $flash = dispatch_privileged_action('disconnect_client', ['target' => $target], $user);
    } elseif ($adminAction === 'restart_service') {
        $flash = dispatch_privileged_action('restart_service', [], $user);
    }
}

$settings    = load_settings();
$stats       = parse_openvpn_status();
$userOvpn    = build_user_ovpn($user);
$mySessions  = array_values(array_filter($stats['clients'], static fn(array $c): bool => strcasecmp($c['username'], $user) === 0));

$history     = $isAdmin ? load_history() : [];
$caCert      = $isAdmin ? inspect_cert(PKI_CA_CRT) : [];
$srvCert     = $isAdmin ? inspect_cert(PKI_SERVER_CRT) : [];
$taPresent   = $isAdmin && is_readable(PKI_TA_KEY);
$recentLogs  = $isAdmin ? read_recent_logs(60) : '';
$activeSrv   = ($isAdmin && is_readable(SERVER_CONF)) ? (string) file_get_contents(SERVER_CONF) : '';

$baseUrl     = base_path();
$homeHref    = ($baseUrl !== '' ? $baseUrl : '') . '/';
$adminHref   = ($baseUrl !== '' ? $baseUrl : '') . '/admin';
$dlHref      = $homeHref . '?action=download';
$safeOvpnFn  = preg_replace('/[^a-zA-Z0-9._-]/', '_', APP_DOMAIN . '-' . $user . '.ovpn');
?>
<!DOCTYPE html>
<html lang="<?= h($lang) ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= h(t('app_title')) ?> — <?= h(APP_DOMAIN) ?></title>
  <style>
    :root {
      --bg: #0f172a;
      --surface: #1e293b;
      --surface-alt: #0b1324;
      --border: #334155;
      --text: #f1f5f9;
      --muted: #94a3b8;
      --primary: #3b82f6;
      --primary-hover: #2563eb;
      --success: #10b981;
      --success-bg: rgba(16, 185, 129, 0.14);
      --warning: #f59e0b;
      --warning-bg: rgba(245, 158, 11, 0.15);
      --danger: #ef4444;
      --danger-bg: rgba(239, 68, 68, 0.15);
      --radius: 12px;
      --mono: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
      --sans: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    }
    * { box-sizing: border-box; }
    body {
      margin: 0;
      font-family: var(--sans);
      background: radial-gradient(circle at top, #172554 0%, var(--bg) 42%);
      color: var(--text);
      line-height: 1.5;
      min-height: 100vh;
    }
    .container {
      max-width: 1120px;
      margin: 0 auto;
      padding: 24px 18px 56px;
    }
    header.topbar {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      padding-bottom: 18px;
      border-bottom: 1px solid var(--border);
      margin-bottom: 22px;
    }
    .brand {
      display: flex;
      align-items: center;
      gap: 14px;
    }
    .brand-icon {
      width: 44px;
      height: 44px;
      border-radius: 11px;
      background: linear-gradient(135deg, #2563eb, #06b6d4);
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 6px 18px rgba(37, 99, 235, 0.35);
      flex-shrink: 0;
    }
    .brand h1 {
      margin: 0;
      font-size: 1.3rem;
      font-weight: 700;
      letter-spacing: -0.01em;
    }
    .brand p {
      margin: 2px 0 0;
      color: var(--muted);
      font-size: 0.88rem;
    }
    .topbar-right {
      display: flex;
      align-items: center;
      flex-wrap: wrap;
      gap: 10px;
    }
    .pill {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 5px 11px;
      border-radius: 999px;
      font-size: 0.8rem;
      font-weight: 600;
      border: 1px solid var(--border);
      background: var(--surface);
    }
    .pill-online { color: #34d399; background: var(--success-bg); border-color: rgba(16, 185, 129, 0.35); }
    .pill-offline { color: #f87171; background: var(--danger-bg); border-color: rgba(239, 68, 68, 0.35); }
    .pill-warn { color: #fbbf24; background: var(--warning-bg); border-color: rgba(245, 158, 11, 0.35); }
    .pill-admin { color: #93c5fd; background: rgba(59, 130, 246, 0.16); border-color: rgba(59, 130, 246, 0.35); }
    .dot { width: 8px; height: 8px; border-radius: 50%; background: currentColor; }
    .lang-switch {
      display: inline-flex;
      border: 1px solid var(--border);
      border-radius: 8px;
      overflow: hidden;
      background: var(--surface);
    }
    .lang-switch a {
      color: var(--muted);
      text-decoration: none;
      padding: 5px 9px;
      font-size: 0.78rem;
      font-weight: 600;
    }
    .lang-switch a.active {
      background: var(--primary);
      color: #fff;
    }
    nav.tabs {
      display: flex;
      gap: 8px;
      margin-bottom: 22px;
      border-bottom: 1px solid var(--border);
      padding-bottom: 12px;
    }
    nav.tabs a, nav.tabs button {
      appearance: none;
      border: 1px solid var(--border);
      background: var(--surface);
      color: var(--muted);
      padding: 9px 16px;
      border-radius: 9px;
      font-size: 0.92rem;
      font-weight: 600;
      cursor: pointer;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      transition: all 0.15s ease;
    }
    nav.tabs .active {
      background: var(--primary);
      border-color: var(--primary);
      color: #fff;
    }
    .card {
      background: rgba(30, 41, 59, 0.92);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      padding: 22px;
      margin-bottom: 20px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
    }
    .card-header {
      display: flex;
      flex-wrap: wrap;
      align-items: flex-start;
      justify-content: space-between;
      gap: 12px;
      margin-bottom: 16px;
    }
    .card h2 {
      margin: 0;
      font-size: 1.12rem;
      font-weight: 700;
    }
    .card-desc {
      margin: 4px 0 0;
      color: var(--muted);
      font-size: 0.9rem;
    }
    .alert {
      padding: 14px 18px;
      border-radius: 10px;
      margin-bottom: 20px;
      border: 1px solid var(--border);
      font-size: 0.92rem;
    }
    .alert-ok {
      background: var(--success-bg);
      border-color: rgba(16, 185, 129, 0.45);
      color: #a7f3d0;
    }
    .alert-err {
      background: var(--danger-bg);
      border-color: rgba(239, 68, 68, 0.45);
      color: #fecaca;
    }
    .btn-row {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      align-items: center;
    }
    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      padding: 10px 16px;
      border-radius: 9px;
      font-size: 0.9rem;
      font-weight: 600;
      border: 1px solid var(--border);
      background: var(--surface-alt);
      color: var(--text);
      text-decoration: none;
      cursor: pointer;
      transition: background 0.15s, border-color 0.15s;
    }
    .btn:hover { border-color: #64748b; background: #162036; }
    .btn-primary { background: var(--primary); border-color: var(--primary); color: #fff; }
    .btn-primary:hover { background: var(--primary-hover); border-color: var(--primary-hover); }
    .btn-danger { background: rgba(239, 68, 68, 0.16); border-color: rgba(239, 68, 68, 0.45); color: #fca5a5; }
    .btn-danger:hover { background: rgba(239, 68, 68, 0.28); }
    .btn-sm { padding: 6px 11px; font-size: 0.8rem; border-radius: 7px; }
    .kv-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(215px, 1fr));
      gap: 12px;
      margin-top: 18px;
    }
    .kv-box {
      background: var(--surface-alt);
      border: 1px solid var(--border);
      border-radius: 9px;
      padding: 12px 14px;
    }
    .kv-label {
      font-size: 0.76rem;
      text-transform: uppercase;
      letter-spacing: 0.04em;
      color: var(--muted);
      margin-bottom: 4px;
    }
    .kv-val {
      font-family: var(--mono);
      font-size: 0.92rem;
      font-weight: 600;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
      word-break: break-all;
    }
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(165px, 1fr));
      gap: 12px;
      margin-bottom: 18px;
    }
    .stat-card {
      background: var(--surface-alt);
      border: 1px solid var(--border);
      border-radius: 10px;
      padding: 14px;
    }
    .stat-card .val {
      font-size: 1.32rem;
      font-weight: 700;
      margin-top: 4px;
      font-family: var(--mono);
    }
    .table-wrap { overflow-x: auto; }
    table {
      width: 100%;
      border-collapse: collapse;
      font-size: 0.88rem;
    }
    th, td {
      text-align: left;
      padding: 10px 12px;
      border-bottom: 1px solid var(--border);
      white-space: nowrap;
    }
    th {
      color: var(--muted);
      font-weight: 600;
      font-size: 0.78rem;
      text-transform: uppercase;
      letter-spacing: 0.04em;
    }
    td.mono { font-family: var(--mono); font-size: 0.84rem; }
    .empty-state {
      text-align: center;
      padding: 22px;
      color: var(--muted);
      background: var(--surface-alt);
      border-radius: 9px;
      border: 1px dashed var(--border);
      font-size: 0.9rem;
    }
    .form-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
      gap: 14px;
      margin-bottom: 16px;
    }
    .field label {
      display: block;
      font-size: 0.84rem;
      font-weight: 600;
      margin-bottom: 6px;
      color: #cbd5e1;
    }
    .field input[type="text"],
    .field input[type="number"],
    .field select,
    .field textarea {
      width: 100%;
      background: var(--surface-alt);
      color: var(--text);
      border: 1px solid var(--border);
      border-radius: 8px;
      padding: 9px 11px;
      font-size: 0.9rem;
      font-family: inherit;
    }
    .field textarea, .mono-input {
      font-family: var(--mono);
      font-size: 0.84rem;
      line-height: 1.45;
    }
    .field input:focus, .field select:focus, .field textarea:focus {
      outline: none;
      border-color: var(--primary);
    }
    .checks {
      display: flex;
      flex-direction: column;
      gap: 10px;
      margin: 14px 0;
      padding: 14px;
      border-radius: 9px;
      background: var(--surface-alt);
      border: 1px solid var(--border);
    }
    .check-row {
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 0.9rem;
      cursor: pointer;
    }
    .check-row input { width: 17px; height: 17px; accent-color: var(--primary); }
    .mode-toggle {
      display: inline-flex;
      background: var(--surface-alt);
      border: 1px solid var(--border);
      border-radius: 9px;
      padding: 3px;
      margin-bottom: 16px;
    }
    .mode-toggle button {
      border: 0;
      background: transparent;
      color: var(--muted);
      padding: 7px 14px;
      border-radius: 7px;
      font-weight: 600;
      font-size: 0.86rem;
      cursor: pointer;
    }
    .mode-toggle button.active {
      background: var(--primary);
      color: #fff;
    }
    .hist-list {
      display: flex;
      flex-direction: column;
      gap: 12px;
    }
    .hist-item {
      background: var(--surface-alt);
      border: 1px solid var(--border);
      border-radius: 10px;
      padding: 14px 16px;
    }
    .hist-top {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
    }
    .hist-meta {
      font-size: 0.82rem;
      color: var(--muted);
      margin-top: 4px;
    }
    details summary {
      cursor: pointer;
      color: #93c5fd;
      font-size: 0.86rem;
      font-weight: 600;
      margin-top: 8px;
      user-select: none;
    }
    pre.codeblock {
      background: #070d19;
      border: 1px solid var(--border);
      border-radius: 8px;
      padding: 12px;
      overflow-x: auto;
      font-family: var(--mono);
      font-size: 0.8rem;
      color: #cbd5e1;
      max-height: 320px;
      margin: 10px 0 0;
    }
    .cert-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
      gap: 14px;
      margin-bottom: 16px;
    }
    .cert-box {
      background: var(--surface-alt);
      border: 1px solid var(--border);
      border-radius: 10px;
      padding: 15px;
    }
    .cert-box h3 {
      margin: 0 0 10px;
      font-size: 0.96rem;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
    }
    .cert-row {
      font-size: 0.83rem;
      margin-bottom: 6px;
      color: var(--muted);
    }
    .cert-row strong { color: var(--text); font-family: var(--mono); font-weight: 500; word-break: break-all; }
    .os-tabs {
      display: flex;
      flex-wrap: wrap;
      gap: 6px;
      margin: 12px 0;
    }
    .os-tabs button {
      border: 1px solid var(--border);
      background: var(--surface-alt);
      color: var(--muted);
      padding: 6px 13px;
      border-radius: 7px;
      font-weight: 600;
      font-size: 0.84rem;
      cursor: pointer;
    }
    .os-tabs button.active {
      border-color: var(--primary);
      color: #fff;
      background: rgba(59, 130, 246, 0.22);
    }
    .hidden { display: none !important; }
    footer {
      text-align: center;
      color: var(--muted);
      font-size: 0.8rem;
      margin-top: 28px;
    }
  </style>
</head>
<body>
<div class="container">
  <header class="topbar">
    <div class="brand">
      <div class="brand-icon" aria-hidden="true">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
          <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
        </svg>
      </div>
      <div>
        <h1><?= h(t('app_title')) ?></h1>
        <p><?= h(t('tagline')) ?> · <?= h(APP_DOMAIN) ?></p>
      </div>
    </div>

    <div class="topbar-right">
      <span id="global-status-pill" class="pill <?= $stats['online'] ? 'pill-online' : 'pill-offline' ?>">
        <span class="dot"></span>
        <span id="global-status-text"><?= h($stats['online'] ? t('online') : t('offline')) ?></span>
      </span>

      <span class="pill <?= $isAdmin ? 'pill-admin' : '' ?>">
        <?= h(t('signed_in_as', $user)) ?> (<?= h($isAdmin ? t('role_admin') : t('role_user')) ?>)
      </span>

      <div class="lang-switch">
        <?php foreach (LANGS as $code => $label): ?>
          <a href="?<?= h(http_build_query(array_merge($_GET, ['lang' => $code]))) ?>" class="<?= $lang === $code ? 'active' : '' ?>">
            <?= h(strtoupper($code)) ?>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </header>

  <?php if ($isAdmin): ?>
    <nav class="tabs" aria-label="Sections">
      <a href="<?= h($homeHref) ?>" class="<?= $activeTab === 'user' ? 'active' : '' ?>" data-tab-btn="user">
        <?= h(t('tab_user')) ?>
      </a>
      <a href="<?= h($adminHref) ?>" class="<?= $activeTab === 'admin' ? 'active' : '' ?>" data-tab-btn="admin">
        <?= h(t('tab_admin')) ?>
      </a>
    </nav>
  <?php endif; ?>

  <?php if (is_array($flash)): ?>
    <div class="alert <?= !empty($flash['ok']) ? 'alert-ok' : 'alert-err' ?>">
      <div><strong><?= h((string) ($flash['message'] ?? '')) ?></strong></div>
      <?php if (!empty($flash['log'])): ?>
        <details>
          <summary>OpenVPN diagnostic output</summary>
          <pre class="codeblock"><?= h((string) $flash['log']) ?></pre>
        </details>
      <?php endif; ?>
    </div>
  <?php endif; ?>

  <!-- ===================================================================== -->
  <!-- USER VIEW: PROFILE EXPORT, CONNECTION DETAILS & SETUP GUIDES          -->
  <!-- ===================================================================== -->
  <section id="panel-user" class="<?= $activeTab === 'user' ? '' : 'hidden' ?>">
    <div class="card">
      <div class="card-header">
        <div>
          <h2><?= h(t('card_export')) ?></h2>
          <p class="card-desc"><?= h(t('export_desc')) ?></p>
        </div>
      </div>

      <div class="btn-row">
        <a class="btn btn-primary" href="<?= h($dlHref) ?>">
          <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
          <?= h(t('btn_download_ovpn')) ?> (<?= h($safeOvpnFn) ?>)
        </a>
        <button type="button" class="btn" data-copy-target="ovpn-raw-profile">
          <?= h(t('btn_copy_ovpn')) ?>
        </button>
      </div>
      <textarea id="ovpn-raw-profile" class="hidden" readonly><?= h($userOvpn) ?></textarea>

      <div class="kv-grid">
        <div class="kv-box">
          <div class="kv-label"><?= h(t('lbl_server')) ?></div>
          <div class="kv-val">
            <span><?= h((string) $settings['vpn_host']) ?></span>
            <button type="button" class="btn btn-sm" data-copy-text="<?= h((string) $settings['vpn_host']) ?>"><?= h(t('btn_copy')) ?></button>
          </div>
        </div>
        <div class="kv-box">
          <div class="kv-label"><?= h(t('lbl_port_proto')) ?></div>
          <div class="kv-val">
            <span><?= h((string) $settings['port']) ?> / <?= h(strtoupper((string) $settings['protocol'])) ?></span>
          </div>
        </div>
        <div class="kv-box">
          <div class="kv-label"><?= h(t('lbl_username')) ?></div>
          <div class="kv-val">
            <span><?= h($user) ?></span>
            <button type="button" class="btn btn-sm" data-copy-text="<?= h($user) ?>"><?= h(t('btn_copy')) ?></button>
          </div>
        </div>
        <div class="kv-box">
          <div class="kv-label"><?= h(t('lbl_auth')) ?></div>
          <div class="kv-val" style="font-family:var(--sans);font-size:0.88rem;">
            <span><?= h(t('val_auth_ldap')) ?></span>
          </div>
        </div>
        <div class="kv-box">
          <div class="kv-label"><?= h(t('lbl_routing')) ?></div>
          <div class="kv-val" style="font-family:var(--sans);font-size:0.88rem;">
            <span><?= h(!empty($settings['default_route']) ? t('val_full_tunnel') : t('val_split_tunnel')) ?></span>
          </div>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-header">
        <h2><?= h(t('my_sessions_title')) ?></h2>
      </div>
      <?php if (empty($mySessions)): ?>
        <div class="empty-state"><?= h(t('my_sessions_none')) ?></div>
      <?php else: ?>
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th><?= h(t('th_real_ip')) ?></th>
                <th><?= h(t('th_vpn_ip')) ?></th>
                <th><?= h(t('th_rx_tx')) ?></th>
                <th><?= h(t('th_connected_since')) ?></th>
                <th><?= h(t('th_cipher')) ?></th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($mySessions as $sess): ?>
                <tr>
                  <td class="mono"><?= h($sess['real_address']) ?></td>
                  <td class="mono"><?= h($sess['vpn_ip']) ?></td>
                  <td class="mono">↓ <?= h($sess['rx_human']) ?> · ↑ <?= h($sess['tx_human']) ?></td>
                  <td><?= h($sess['duration_human']) ?></td>
                  <td class="mono"><?= h($sess['cipher']) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>

    <div class="card">
      <div class="card-header">
        <h2><?= h(t('card_guides')) ?></h2>
      </div>
      <p style="margin:0 0 10px;font-size:0.9rem;color:#cbd5e1;"><?= t('guide_step_1') ?></p>
      <div class="os-tabs" role="tablist">
        <button type="button" class="active" data-os-btn="win">Windows</button>
        <button type="button" data-os-btn="mac">macOS</button>
        <button type="button" data-os-btn="linux">Linux</button>
        <button type="button" data-os-btn="android">Android</button>
        <button type="button" data-os-btn="ios">iOS</button>
      </div>
      <div data-os-pane="win" style="font-size:0.9rem;color:#cbd5e1;"><?= t('guide_win') ?></div>
      <div data-os-pane="mac" class="hidden" style="font-size:0.9rem;color:#cbd5e1;"><?= t('guide_mac') ?></div>
      <div data-os-pane="linux" class="hidden" style="font-size:0.9rem;color:#cbd5e1;">
        <div><?= t('guide_linux') ?></div>
        <pre class="codeblock">nmcli connection import type openvpn file ~/Downloads/<?= h($safeOvpnFn) ?>

nmcli connection modify "<?= h( pathinfo($safeOvpnFn, PATHINFO_FILENAME) ) ?>" +vpn.data "username=<?= h($user) ?>"
nmcli --ask connection up "<?= h( pathinfo($safeOvpnFn, PATHINFO_FILENAME) ) ?>"</pre>
      </div>
      <div data-os-pane="android" class="hidden" style="font-size:0.9rem;color:#cbd5e1;"><?= t('guide_android') ?></div>
      <div data-os-pane="ios" class="hidden" style="font-size:0.9rem;color:#cbd5e1;"><?= t('guide_ios') ?></div>
    </div>
  </section>

  <?php if ($isAdmin): ?>
  <!-- ===================================================================== -->
  <!-- ADMIN VIEW: STATS, CONFIG EDITOR, VERSION ROLLBACK, CERTIFICATES      -->
  <!-- ===================================================================== -->
  <section id="panel-admin" class="<?= $activeTab === 'admin' ? '' : 'hidden' ?>">

    <!-- 1. LIVE CONNECTION STATS -->
    <div class="card">
      <div class="card-header">
        <div>
          <h2><?= h(t('stats_title')) ?></h2>
        </div>
        <div class="btn-row">
          <label class="check-row" style="font-size:0.83rem;color:var(--muted);margin-right:6px;">
            <input type="checkbox" id="toggle-autorefresh">
            <?= h(t('lbl_auto_refresh')) ?>
          </label>
          <button type="button" class="btn btn-sm" id="btn-refresh-stats"><?= h(t('btn_refresh_stats')) ?></button>
          <form method="post" action="<?= h($adminHref) ?>" style="margin:0;" onsubmit="return confirm(<?= h((string) json_encode(t('confirm_restart'))) ?>);">
            <input type="hidden" name="csrf_token" value="<?= h($csrf) ?>">
            <input type="hidden" name="admin_action" value="restart_service">
            <button type="submit" class="btn btn-sm"><?= h(t('btn_restart_svc')) ?></button>
          </form>
        </div>
      </div>

      <div class="stats-grid">
        <div class="stat-card">
          <div class="kv-label"><?= h(t('stat_status')) ?></div>
          <div class="val" id="stat-val-status" style="color: <?= $stats['online'] ? '#34d399' : '#f87171' ?>;">
            <?= h($stats['online'] ? t('online') : t('offline')) ?>
          </div>
        </div>
        <div class="stat-card">
          <div class="kv-label"><?= h(t('stat_active_conns')) ?></div>
          <div class="val" id="stat-val-conns"><?= (int) $stats['active_count'] ?></div>
        </div>
        <div class="stat-card">
          <div class="kv-label"><?= h(t('stat_unique_users')) ?></div>
          <div class="val" id="stat-val-users"><?= (int) $stats['unique_users'] ?></div>
        </div>
        <div class="stat-card">
          <div class="kv-label"><?= h(t('stat_traffic_rx')) ?></div>
          <div class="val" id="stat-val-rx"><?= h($stats['total_rx_human']) ?></div>
        </div>
        <div class="stat-card">
          <div class="kv-label"><?= h(t('stat_traffic_tx')) ?></div>
          <div class="val" id="stat-val-tx"><?= h($stats['total_tx_human']) ?></div>
        </div>
        <div class="stat-card">
          <div class="kv-label"><?= h(t('stat_subnet')) ?></div>
          <div class="val" style="font-size:1rem;"><?= h((string) $settings['subnet']) ?></div>
        </div>
      </div>

      <div id="clients-container">
        <?php if (empty($stats['clients'])): ?>
          <div class="empty-state" id="no-clients-msg"><?= h(t('no_active_clients')) ?></div>
        <?php else: ?>
          <div class="table-wrap">
            <table id="clients-table">
              <thead>
                <tr>
                  <th><?= h(t('th_user')) ?></th>
                  <th><?= h(t('th_real_ip')) ?></th>
                  <th><?= h(t('th_vpn_ip')) ?></th>
                  <th><?= h(t('th_rx_tx')) ?></th>
                  <th><?= h(t('th_connected_since')) ?></th>
                  <th><?= h(t('th_cipher')) ?></th>
                  <th><?= h(t('th_actions')) ?></th>
                </tr>
              </thead>
              <tbody id="clients-tbody">
                <?php foreach ($stats['clients'] as $c): ?>
                  <tr>
                    <td><strong><?= h($c['username']) ?></strong></td>
                    <td class="mono"><?= h($c['real_address']) ?></td>
                    <td class="mono"><?= h($c['vpn_ip']) ?></td>
                    <td class="mono">↓ <?= h($c['rx_human']) ?> · ↑ <?= h($c['tx_human']) ?></td>
                    <td title="<?= h($c['connected_at']) ?>"><?= h($c['duration_human']) ?></td>
                    <td class="mono"><?= h($c['cipher']) ?></td>
                    <td>
                      <form method="post" action="<?= h($adminHref) ?>" style="margin:0;" onsubmit="return confirm(<?= h((string) json_encode(t('confirm_disconnect'))) ?>);">
                        <input type="hidden" name="csrf_token" value="<?= h($csrf) ?>">
                        <input type="hidden" name="admin_action" value="disconnect_client">
                        <input type="hidden" name="target" value="<?= h($c['real_address'] !== '' ? $c['real_address'] : $c['common_name']) ?>">
                        <button type="submit" class="btn btn-danger btn-sm"><?= h(t('btn_disconnect')) ?></button>
                      </form>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <!-- 2. WEB CONFIGURATION EDITOR & APPLY -->
    <div class="card">
      <div class="card-header">
        <div>
          <h2><?= h(t('cfg_title')) ?></h2>
          <p class="card-desc"><?= h(t('cfg_subtitle')) ?></p>
        </div>
      </div>

      <form method="post" action="<?= h($adminHref) ?>" id="config-form">
        <input type="hidden" name="csrf_token" value="<?= h($csrf) ?>">
        <input type="hidden" name="admin_action" value="apply_config">
        <input type="hidden" name="mode" id="cfg-mode-input" value="<?= h((string) $settings['mode']) ?>">

        <div class="mode-toggle" role="tablist">
          <button type="button" data-cfg-mode="guided" class="<?= ($settings['mode'] ?? 'guided') !== 'raw' ? 'active' : '' ?>">
            <?= h(t('mode_guided')) ?>
          </button>
          <button type="button" data-cfg-mode="raw" class="<?= ($settings['mode'] ?? 'guided') === 'raw' ? 'active' : '' ?>">
            <?= h(t('mode_raw')) ?>
          </button>
        </div>

        <div class="form-grid">
          <div class="field">
            <label for="f_vpn_host"><?= h(t('f_vpn_host')) ?></label>
            <input type="text" id="f_vpn_host" name="vpn_host" required value="<?= h((string) $settings['vpn_host']) ?>">
          </div>
          <div class="field">
            <label for="f_port"><?= h(t('f_port')) ?></label>
            <input type="number" id="f_port" name="port" min="1" max="65535" required value="<?= (int) $settings['port'] ?>">
          </div>
          <div class="field">
            <label for="f_protocol"><?= h(t('f_protocol')) ?></label>
            <select id="f_protocol" name="protocol">
              <option value="udp" <?= ($settings['protocol'] ?? 'udp') === 'udp' ? 'selected' : '' ?>>UDP (Recommended)</option>
              <option value="tcp" <?= ($settings['protocol'] ?? 'udp') === 'tcp' ? 'selected' : '' ?>>TCP</option>
            </select>
          </div>
        </div>

        <!-- GUIDED SETTINGS PANE -->
        <div id="cfg-pane-guided" class="<?= ($settings['mode'] ?? 'guided') === 'raw' ? 'hidden' : '' ?>">
          <div class="form-grid">
            <div class="field">
              <label for="f_subnet"><?= h(t('f_subnet')) ?></label>
              <input type="text" id="f_subnet" name="subnet" class="mono-input" value="<?= h((string) $settings['subnet']) ?>">
            </div>
            <div class="field">
              <label for="f_netmask"><?= h(t('f_netmask')) ?></label>
              <input type="text" id="f_netmask" name="netmask" class="mono-input" value="<?= h((string) $settings['netmask']) ?>">
            </div>
            <div class="field">
              <label for="f_dns_provider"><?= h(t('f_dns_provider')) ?></label>
              <select id="f_dns_provider" name="dns_provider">
                <option value="google" <?= ($settings['dns_provider'] ?? '') === 'google' ? 'selected' : '' ?>>Google (8.8.8.8, 8.8.4.4)</option>
                <option value="cloudflare" <?= ($settings['dns_provider'] ?? '') === 'cloudflare' ? 'selected' : '' ?>>Cloudflare (1.1.1.1, 1.0.0.1)</option>
                <option value="quad9" <?= ($settings['dns_provider'] ?? '') === 'quad9' ? 'selected' : '' ?>>Quad9 (9.9.9.9, 149.112.112.112)</option>
                <option value="custom" <?= ($settings['dns_provider'] ?? '') === 'custom' ? 'selected' : '' ?>>Custom IPv4 DNS</option>
                <option value="none" <?= ($settings['dns_provider'] ?? '') === 'none' ? 'selected' : '' ?>>Do not push DNS</option>
              </select>
            </div>
            <div class="field <?= ($settings['dns_provider'] ?? '') === 'custom' ? '' : 'hidden' ?>" id="custom-dns-wrap">
              <label for="f_custom_dns"><?= h(t('f_custom_dns')) ?></label>
              <input type="text" id="f_custom_dns" name="custom_dns" placeholder="1.1.1.1, 9.9.9.9" value="<?= h((string) $settings['custom_dns']) ?>">
            </div>
            <div class="field">
              <label for="f_tls_mode"><?= h(t('f_tls_mode')) ?></label>
              <select id="f_tls_mode" name="tls_mode">
                <option value="tls-crypt" <?= ($settings['tls_mode'] ?? 'tls-crypt') === 'tls-crypt' ? 'selected' : '' ?>>tls-crypt (Encrypts + authenticates handshake)</option>
                <option value="tls-auth" <?= ($settings['tls_mode'] ?? '') === 'tls-auth' ? 'selected' : '' ?>>tls-auth (HMAC authentication only)</option>
              </select>
            </div>
            <div class="field">
              <label for="f_cipher"><?= h(t('f_cipher')) ?></label>
              <input type="text" id="f_cipher" name="cipher" class="mono-input" value="<?= h((string) $settings['cipher']) ?>">
            </div>
          </div>

          <div class="checks">
            <label class="check-row">
              <input type="checkbox" name="default_route" value="1" <?= !empty($settings['default_route']) ? 'checked' : '' ?>>
              <span><?= h(t('f_default_route')) ?></span>
            </label>
            <label class="check-row">
              <input type="checkbox" name="duplicate_cn" value="1" <?= !empty($settings['duplicate_cn']) ? 'checked' : '' ?>>
              <span><?= h(t('f_duplicate_cn')) ?></span>
            </label>
            <label class="check-row">
              <input type="checkbox" name="client_to_client" value="1" <?= !empty($settings['client_to_client']) ? 'checked' : '' ?>>
              <span><?= h(t('f_client_to_client')) ?></span>
            </label>
          </div>

          <details style="margin-bottom:16px;">
            <summary><?= h(t('f_advanced')) ?></summary>
            <div class="form-grid" style="margin-top:12px;">
              <div class="field">
                <label for="f_keepalive_ping"><?= h(t('f_keepalive_ping')) ?></label>
                <input type="number" id="f_keepalive_ping" name="keepalive_ping" min="1" max="300" value="<?= (int) $settings['keepalive_ping'] ?>">
              </div>
              <div class="field">
                <label for="f_keepalive_timeout"><?= h(t('f_keepalive_timeout')) ?></label>
                <input type="number" id="f_keepalive_timeout" name="keepalive_timeout" min="10" max="3600" value="<?= (int) $settings['keepalive_timeout'] ?>">
              </div>
              <div class="field">
                <label for="f_mtu"><?= h(t('f_mtu')) ?></label>
                <input type="number" id="f_mtu" name="mtu" min="1200" max="9000" placeholder="1500" value="<?= h((string) $settings['mtu']) ?>">
              </div>
            </div>
            <div class="form-grid">
              <div class="field">
                <label for="f_extra_server"><?= h(t('f_extra_server')) ?></label>
                <textarea id="f_extra_server" name="extra_server_config" rows="4" placeholder='push "route 192.168.1.0 255.255.255.0"'><?= h((string) $settings['extra_server_config']) ?></textarea>
              </div>
              <div class="field">
                <label for="f_extra_client"><?= h(t('f_extra_client')) ?></label>
                <textarea id="f_extra_client" name="extra_client_config" rows="4" placeholder="reneg-sec 0"><?= h((string) $settings['extra_client_config']) ?></textarea>
              </div>
            </div>
          </details>
        </div>

        <!-- RAW SERVER.CONF PANE -->
        <div id="cfg-pane-raw" class="<?= ($settings['mode'] ?? 'guided') === 'raw' ? '' : 'hidden' ?>" style="margin-bottom:16px;">
          <div class="field">
            <label for="f_raw_server"><?= h(t('f_raw_server')) ?></label>
            <p style="margin:0 0 8px;font-size:0.82rem;color:var(--muted);"><?= h(t('raw_hint')) ?></p>
            <textarea id="f_raw_server" name="raw_server_config" rows="18"><?= h((string) ($settings['raw_server_config'] ?: $activeSrv)) ?></textarea>
          </div>
        </div>

        <div class="form-grid" style="align-items:end;">
          <div class="field">
            <label for="f_version_note"><?= h(t('f_version_note')) ?></label>
            <input type="text" id="f_version_note" name="version_note" maxlength="120" placeholder="<?= h(t('ph_version_note')) ?>">
          </div>
          <div>
            <button type="submit" class="btn btn-primary" style="width:100%;padding:11px 18px;">
              <?= h(t('btn_save_apply')) ?>
            </button>
          </div>
        </div>
      </form>
    </div>

    <!-- 3. CONFIGURATION VERSION HISTORY (KEEP 3 VERSIONS + ROLLBACK) -->
    <div class="card">
      <div class="card-header">
        <div>
          <h2><?= h(t('hist_title')) ?></h2>
          <p class="card-desc"><?= h(t('hist_subtitle')) ?></p>
        </div>
      </div>

      <?php if (empty($history)): ?>
        <div class="empty-state"><?= h(t('hist_empty')) ?></div>
      <?php else: ?>
        <div class="hist-list">
          <?php foreach ($history as $idx => $ver):
            $sum = is_array($ver['summary'] ?? null) ? $ver['summary'] : [];
            $isCurrent = ($idx === 0);
          ?>
            <div class="hist-item">
              <div class="hist-top">
                <div style="display:flex;align-items:center;flex-wrap:wrap;gap:8px;">
                  <span class="pill">#<?= (int) ($ver['number'] ?? ($idx + 1)) ?></span>
                  <?php if ($isCurrent): ?>
                    <span class="pill pill-online"><?= h(t('badge_current')) ?></span>
                  <?php endif; ?>
                  <strong><?= h((string) ($ver['note'] ?? '')) ?></strong>
                </div>
                <?php if (!$isCurrent): ?>
                  <form method="post" action="<?= h($adminHref) ?>" style="margin:0;" onsubmit="return confirm(<?= h((string) json_encode(t('confirm_restore_ver'))) ?>);">
                    <input type="hidden" name="csrf_token" value="<?= h($csrf) ?>">
                    <input type="hidden" name="admin_action" value="rollback_config">
                    <input type="hidden" name="version_id" value="<?= h((string) ($ver['id'] ?? '')) ?>">
                    <button type="submit" class="btn btn-sm btn-primary"><?= h(t('btn_restore_ver')) ?></button>
                  </form>
                <?php endif; ?>
              </div>
              <div class="hist-meta">
                <?= h((string) ($ver['created_at'] ?? '')) ?> · by <strong><?= h((string) ($ver['author'] ?? 'system')) ?></strong>
                <?php if (!empty($sum)): ?>
                  · <?= h(strtoupper((string) ($sum['protocol'] ?? 'udp'))) ?>/<?= (int) ($sum['port'] ?? 1194) ?>
                  · <?= h((string) ($sum['subnet'] ?? '')) ?>
                  · DNS: <?= h((string) ($sum['dns_provider'] ?? '')) ?>
                  · Mode: <?= h((string) ($sum['mode'] ?? 'guided')) ?>
                <?php endif; ?>
              </div>
              <?php if (!empty($ver['server_conf'])): ?>
                <details>
                  <summary><?= h(t('btn_inspect_conf')) ?></summary>
                  <pre class="codeblock"><?= h((string) $ver['server_conf']) ?></pre>
                </details>
              <?php endif; ?>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

    <!-- 4. CERTIFICATE LIFECYCLE MANAGEMENT -->
    <div class="card">
      <div class="card-header">
        <div>
          <h2><?= h(t('cert_title')) ?></h2>
          <p class="card-desc"><?= h(t('cert_subtitle')) ?></p>
        </div>
      </div>

      <div class="cert-grid">
        <?php foreach ([['label' => t('cert_ca'), 'data' => $caCert], ['label' => t('cert_server'), 'data' => $srvCert]] as $cinfo):
          $cd = $cinfo['data'];
          $days = (int) ($cd['days_left'] ?? -1);
          $badgeClass = $days > 60 ? 'pill-online' : ($days >= 0 ? 'pill-warn' : 'pill-offline');
        ?>
          <div class="cert-box">
            <h3>
              <span><?= h($cinfo['label']) ?></span>
              <?php if (!empty($cd['exists'])): ?>
                <span class="pill <?= $badgeClass ?>">
                  <?= h($days >= 0 ? t('days_left', $days) : t('cert_expired')) ?>
                </span>
              <?php endif; ?>
            </h3>
            <?php if (!empty($cd['exists'])): ?>
              <div class="cert-row"><?= h(t('cert_subject')) ?>: <strong><?= h($cd['cn']) ?></strong></div>
              <div class="cert-row"><?= h(t('cert_expires')) ?>: <strong><?= h($cd['valid_from']) ?> → <?= h($cd['valid_to']) ?></strong></div>
              <div class="cert-row"><?= h(t('cert_fingerprint')) ?>:<br><strong><?= h($cd['fingerprint']) ?></strong></div>
            <?php else: ?>
              <div class="cert-row"><?= h(t('ta_missing')) ?></div>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>

        <div class="cert-box">
          <h3>
            <span><?= h(t('cert_ta')) ?></span>
            <span class="pill <?= $taPresent ? 'pill-online' : 'pill-offline' ?>">
              <?= h($taPresent ? t('ta_present', (string) ($settings['tls_mode'] ?? 'tls-crypt')) : t('ta_missing')) ?>
            </span>
          </h3>
          <p style="font-size:0.83rem;color:var(--muted);margin:8px 0 0;">
            2048-bit OpenVPN static key bundled inline in both server configuration and exported client <code>.ovpn</code> profiles.
          </p>
        </div>
      </div>

      <div class="form-grid">
        <div class="cert-box">
          <p style="margin:0 0 12px;font-size:0.84rem;color:var(--muted);"><?= h(t('hint_renew_srv')) ?></p>
          <form method="post" action="<?= h($adminHref) ?>" style="margin:0;" onsubmit="return confirm(<?= h((string) json_encode(t('confirm_renew_srv'))) ?>);">
            <input type="hidden" name="csrf_token" value="<?= h($csrf) ?>">
            <input type="hidden" name="admin_action" value="renew_server_cert">
            <button type="submit" class="btn btn-primary"><?= h(t('btn_renew_srv')) ?></button>
          </form>
        </div>

        <div class="cert-box">
          <p style="margin:0 0 12px;font-size:0.84rem;color:var(--muted);"><?= h(t('hint_regen_all')) ?></p>
          <form method="post" action="<?= h($adminHref) ?>" style="margin:0;" onsubmit="return confirm(<?= h((string) json_encode(t('confirm_regen_all'))) ?>);">
            <input type="hidden" name="csrf_token" value="<?= h($csrf) ?>">
            <input type="hidden" name="admin_action" value="regenerate_all_certs">
            <button type="submit" class="btn btn-danger"><?= h(t('btn_regen_all')) ?></button>
          </form>
        </div>
      </div>
    </div>

    <!-- 5. SERVER LOGS -->
    <div class="card">
      <details>
        <summary style="font-size:1rem;color:var(--text);margin:0;"><?= h(t('logs_title')) ?></summary>
        <?php if ($recentLogs === ''): ?>
          <div class="empty-state" style="margin-top:12px;"><?= h(t('logs_empty')) ?></div>
        <?php else: ?>
          <pre class="codeblock"><?= h($recentLogs) ?></pre>
        <?php endif; ?>
      </details>
    </div>

  </section>
  <?php endif; ?>

  <footer>
    OpenVPN Server (<?= h(APP_VERSION) ?>)
  </footer>
</div>

<script>
(() => {
  const copiedLabel = <?= json_encode(t('copied')) ?>;

  async function copyText(text, btn) {
    try {
      await navigator.clipboard.writeText(text);
    } catch {
      const ta = document.createElement('textarea');
      ta.value = text;
      document.body.appendChild(ta);
      ta.select();
      document.execCommand('copy');
      ta.remove();
    }
    if (btn) {
      const prev = btn.textContent;
      btn.textContent = copiedLabel;
      setTimeout(() => { btn.textContent = prev; }, 1600);
    }
  }

  document.querySelectorAll('[data-copy-text]').forEach((btn) => {
    btn.addEventListener('click', () => copyText(btn.getAttribute('data-copy-text') || '', btn));
  });
  document.querySelectorAll('[data-copy-target]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const el = document.getElementById(btn.getAttribute('data-copy-target') || '');
      if (el) copyText(el.value || el.textContent || '', btn);
    });
  });

  // OS guide tabs
  document.querySelectorAll('[data-os-btn]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const target = btn.getAttribute('data-os-btn');
      document.querySelectorAll('[data-os-btn]').forEach((b) => b.classList.toggle('active', b === btn));
      document.querySelectorAll('[data-os-pane]').forEach((p) => {
        p.classList.toggle('hidden', p.getAttribute('data-os-pane') !== target);
      });
    });
  });

  // Config mode toggle (Guided vs Raw)
  const modeInput = document.getElementById('cfg-mode-input');
  const paneGuided = document.getElementById('cfg-pane-guided');
  const paneRaw = document.getElementById('cfg-pane-raw');
  document.querySelectorAll('[data-cfg-mode]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const mode = btn.getAttribute('data-cfg-mode') || 'guided';
      if (modeInput) modeInput.value = mode;
      document.querySelectorAll('[data-cfg-mode]').forEach((b) => b.classList.toggle('active', b === btn));
      if (paneGuided) paneGuided.classList.toggle('hidden', mode === 'raw');
      if (paneRaw) paneRaw.classList.toggle('hidden', mode !== 'raw');
    });
  });

  // Custom DNS field visibility
  const dnsSelect = document.getElementById('f_dns_provider');
  const customDnsWrap = document.getElementById('custom-dns-wrap');
  if (dnsSelect && customDnsWrap) {
    dnsSelect.addEventListener('change', () => {
      customDnsWrap.classList.toggle('hidden', dnsSelect.value !== 'custom');
    });
  }

  // Live AJAX stats refresh
  const refreshBtn = document.getElementById('btn-refresh-stats');
  const autoCheck = document.getElementById('toggle-autorefresh');
  const statsUrl = <?= json_encode($homeHref . '?action=stats_json') ?>;
  const onlineTxt = <?= json_encode(t('online')) ?>;
  const offlineTxt = <?= json_encode(t('offline')) ?>;
  const noClientsTxt = <?= json_encode(t('no_active_clients')) ?>;
  const disconnectTxt = <?= json_encode(t('btn_disconnect')) ?>;
  const confirmDiscTxt = <?= json_encode(t('confirm_disconnect')) ?>;
  const adminPostUrl = <?= json_encode($adminHref) ?>;
  const csrfToken = <?= json_encode($csrf) ?>;
  const thLabels = <?= json_encode([
      t('th_user'), t('th_real_ip'), t('th_vpn_ip'),
      t('th_rx_tx'), t('th_connected_since'), t('th_cipher'), t('th_actions'),
  ]) ?>;

  function esc(s) {
    const d = document.createElement('div');
    d.textContent = String(s ?? '');
    return d.innerHTML;
  }

  async function refreshStats() {
    try {
      const res = await fetch(statsUrl, { cache: 'no-store', credentials: 'same-origin' });
      if (!res.ok) return;
      const data = await res.json();

      const pill = document.getElementById('global-status-pill');
      const pillTxt = document.getElementById('global-status-text');
      const stStatus = document.getElementById('stat-val-status');
      const stConns = document.getElementById('stat-val-conns');
      const stUsers = document.getElementById('stat-val-users');
      const stRx = document.getElementById('stat-val-rx');
      const stTx = document.getElementById('stat-val-tx');
      const container = document.getElementById('clients-container');

      if (pill && pillTxt) {
        pill.className = 'pill ' + (data.online ? 'pill-online' : 'pill-offline');
        pillTxt.textContent = data.online ? onlineTxt : offlineTxt;
      }
      if (stStatus) {
        stStatus.textContent = data.online ? onlineTxt : offlineTxt;
        stStatus.style.color = data.online ? '#34d399' : '#f87171';
      }
      if (stConns) stConns.textContent = String(data.active_count ?? 0);
      if (stUsers) stUsers.textContent = String(data.unique_users ?? 0);
      if (stRx) stRx.textContent = String(data.total_rx_human ?? '0 B');
      if (stTx) stTx.textContent = String(data.total_tx_human ?? '0 B');

      if (container && Array.isArray(data.clients)) {
        if (data.clients.length === 0) {
          container.innerHTML = `<div class="empty-state">${esc(noClientsTxt)}</div>`;
        } else {
          const rows = data.clients.map((c) => {
            const target = c.real_address || c.common_name || '';
            return `<tr>
              <td><strong>${esc(c.username)}</strong></td>
              <td class="mono">${esc(c.real_address)}</td>
              <td class="mono">${esc(c.vpn_ip)}</td>
              <td class="mono">↓ ${esc(c.rx_human)} · ↑ ${esc(c.tx_human)}</td>
              <td title="${esc(c.connected_at)}">${esc(c.duration_human)}</td>
              <td class="mono">${esc(c.cipher)}</td>
              <td>
                <form method="post" action="${esc(adminPostUrl)}" style="margin:0;">
                  <input type="hidden" name="csrf_token" value="${esc(csrfToken)}">
                  <input type="hidden" name="admin_action" value="disconnect_client">
                  <input type="hidden" name="target" value="${esc(target)}">
                  <button type="submit" class="btn btn-danger btn-sm" data-confirm-disc="1">${esc(disconnectTxt)}</button>
                </form>
              </td>
            </tr>`;
          }).join('');
          container.innerHTML = `<div class="table-wrap"><table><thead><tr>${thLabels.map((h) => `<th>${esc(h)}</th>`).join('')}</tr></thead><tbody>${rows}</tbody></table></div>`;
          container.querySelectorAll('[data-confirm-disc]').forEach((b) => {
            b.addEventListener('click', (ev) => {
              if (!confirm(confirmDiscTxt)) ev.preventDefault();
            });
          });
        }
      }
    } catch {
      // Ignore transient network errors
    }
  }

  if (refreshBtn) {
    refreshBtn.addEventListener('click', refreshStats);
  }
  let timer = null;
  if (autoCheck) {
    autoCheck.addEventListener('change', () => {
      if (timer) { clearInterval(timer); timer = null; }
      if (autoCheck.checked) {
        refreshStats();
        timer = setInterval(refreshStats, 10000);
      }
    });
  }
})();
</script>
</body>
</html>
