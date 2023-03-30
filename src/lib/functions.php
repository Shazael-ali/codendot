<?php

use app\components\AppAsset;
use app\components\TmpTransfer;
use hisorange\BrowserDetect\Parser as Browser;
use yii\db\ActiveQuery;
use app\forms\LoginForm;
use app\lib\Jwt;
use app\models\Session;
use app\components\Cms;
use app\components\System;
use yii\helpers\Console;
use yii\helpers\Inflector;
use yii\helpers\Json;
use yii\helpers\Url;
use yii\helpers\VarDumper;
use yii\queue\Queue;
use app\models\Seo;
use yii\web\View;

function appJsFile($name)
{
    $mode = match (envName()) {
        'dev' => 'development',
        'prod' => 'production',
    };
    $version = 0;
    $filename = alias('@public/' . $mode . '/' . $name . '.js');
    if (is_file($filename)) {
        $version = filemtime($filename);
        view()->registerJsFile(alias('@web/' . $mode . '/' . $name . '.js?v=' . $version), [
            'async' => true, 'defer' => true, 'type' => 'module',
        ], $name);
    }

    $filename = alias('@public/' . $mode . '/style.css');
    if (is_file($filename)) {
        $version = filemtime($filename);
        view()->registerCssFile(alias('@web/' . $mode . '/style.css?v=' . $version), [
            'depends' => AppAsset::class,
        ], $name);
    }
}

function postLocals()
{
    return [post('en'), post('ar')];
}

function inMaintenanceMode()
{
    return YII_MAINTENANCE;
}

function tiersMeta(): array
{
    return require alias("@config/tiers.php");
}

function tier(string $id = null): array
{
    if (!$id) {
        $id = controller()->module->id;
    }

    $meta = tiersMeta();
    $default = $meta['default'] ?? "frontend";
    $sites = $meta['sites'] ?? [];

    if (!isset($sites[$id])) {
        $id = $default;
    }

    if (isset($sites[$id])) {
        $sites[$id]['id'] = $id;
        return $sites[$id];
    }

    throw new \Exception("There are no tier for $id");
}

function baseUrls($tier = null)
{
    return [
        'codendot' => baseUrl(),
        'admin' => baseUrl() . "/cnd-admin",
        'api' => baseUrl() . '/api',
        'api-admin' => baseUrl() . '/cnd-admin/api',
    ];
}

function baseUrl()
{
    return Url::base(true);
}

function createUrl($path, $args = [])
{
    $path = (array)$path;
    if ($args !== []) {
        $path = array_merge($path, $args);
    }
    return Url::to($path, true);
}

function appName(): string
{
    return app()->name;
}

function cms(): Cms
{
    return app()->cms;
}

function setSettings(): System
{
    return app()->system;
}

function fileVersion(string $path)
{
    $filename = alias($path);
    if (is_file($filename)) {
        return filemtime($filename);
    }

    return null;
}

function isJson(string $string): bool
{
    if (is_string($string)) {
        try {
            json_decode($string);
        } catch (\Exception $e) {
            return false;
        }

        return JSON_ERROR_NONE === json_last_error();
    }

    return false;
}

function sendEmail(string|array $receiver, string $title, string $view, array $params = [], $sender = 'support'): void
{
    mailer()->compose([
        // 'text' => '@resources/mail/' . $view . '/text.php',
        'html' => '@resources/mail/' . $view . '/html.php',
    ], $params)
        ->setTo($receiver)
        ->setFrom([param($sender . 'Email') => param($sender . 'Name')])
        ->setSubject($title)
        ->send();
}

function devEmail(string $title, string $message): void
{
    \Yii::$app->mailer->compose()
        ->setFrom(\Yii::$app->params['senderEmail'])
        ->setTo(['jawdat@codendot.com', 'jawdat.sobh@gmail.com', 'jawdat.sobh@hotmail.com'])
        ->setSubject($title)
        ->setHtmlBody($message)
        ->send();
}

function createJwtToken(): ?array
{
    if (isAuth()) {
        $user = identity();
        $token = new Jwt();
        return $token->create([
            'uid' => $user->id,
            'auth_key' => $user->generateAuthKey(),
            'type' => $user->type,
        ]);
    }
    return null;
}

function preLogin(string $tier)
{
    $model = new LoginForm();
    $model->username = post('username');
    $model->password = post('password');
    $model->tier = $tier;
    if ($model->login()) {
        return createJwtToken();
    }
    error('Login Error', $model->getErrors());
}

function login(string | array $redirect)
{
    $token = new Jwt();
    $key = post('token');
    $redirectUrl = post('redirectUrl', Url::to($redirect));
    if ($token->validate($key)) {
        $value = $token->get('auth_key');
        $session = Session::find()->where(['token' => $value])->one();
        if ($session && user()->login($session->user, 3600 * 24 * param('jwt.expiration.days', 30))) {
            session()->set('tier', tier()['id']);
            session()->set('session_id', $session->id);
            session()->set('token', $key);
            flash("success", "Welcome " . identity()->profile?->name ?? identity()->username);
            return $redirectUrl;
        }
    }
    return null;
}

function logout()
{
    $token = new Jwt();
    $key = session()->get('token');
    if (is_string($key) && $token->validate($key)) {
        $value = $token->get('auth_key');
        Session::logout(identity(), $value);
    }
    session()->remove('token');
    session()->remove('session_id');
    session()->remove('tier');
    user()->logout();
}

function initJavascriptData(array $tier)
{
    response()->headers->set('Content-Type', 'application/javascript');
    $fct = include alias('@config/js-data.php');
    $rand = rand(1000, 5000);
    $values = str_split(base64_encode(Json::encode($fct($tier))));
    $data = Json::encode(array_reduce($values, function ($list, $value) use ($rand) {
        $list[] = $rand - ord($value);
        return $list;
    }, [$rand]));

    return <<< JS
            window.zxcvbnm = {$data};
        JS;
}

function queue(): Queue
{
    return app()->queue;
}

function shortName(mixed $obj): string
{
    return (new \ReflectionClass($obj))->getShortName();
}

function assetUrl(string $path): string
{
    $publishedPath = assetManager()->publish($path, ['forceCopy' => true]);

    return isset($publishedPath[1]) ? Url::to($publishedPath[1], true) : null;
}

function styleTag($path)
{
    $publishedPath = assetManager()->publish($path);
    $styleUrl = Url::to($publishedPath[1], true);

    return '<link href="' . $styleUrl . '" rel="stylesheet">';
}

function sql(ActiveQuery $query)
{
    return $query->prepare(db()->queryBuilder)->createCommand()->rawSql;
}

function output(mixed $data, int $depth = 10, bool $highlight = true)
{
    return '<pre>' . VarDumper::dumpAsString($data, $depth, $highlight) . '</pre>';
}

function debug($content)
{
    return '<pre class="pre-debug">' . print_r($content, true) . '</pre>';
}

function twigPaths(): array
{
    return [
        'resources' => '@Resources/twig',
    ];
}

function isConsole(): bool
{
    return 'cli' == php_sapi_name();
}

function error($title, $details = [], $send = true, $code = 500)
{
    $debug = debug_backtrace();
    $list = [];
    foreach ($debug as $item) {
        if (isset($item['file'], $item['line'])) {
            $list[] = [
                'file' => $item['file'],
                'line' => $item['line'],
            ];
        }
    }
    if (isConsole()) {
        $screenSize = Console::getScreenSize();
        if (is_array($screenSize) && !empty($screenSize)) {
            echo str_repeat('#', $screenSize[0]) . "\n";
        }
        echo '# ' . Console::ansiFormat($title, [Console::BOLD, Console::FG_RED]) . "\n";
        if (is_array($details) && !empty($details)) {
            echo '# ' . Console::ansiFormat('Error Details: ', [Console::FG_YELLOW]) . "\n";
            foreach ($details as $i => $item) {
                if (!is_int($i)) {
                    echo '# ' . Console::ansiFormat($i, [Console::FG_BLUE]) . ": \n";
                }
                echo '# ' . Console::ansiFormat((is_array($item) ? ' -> ' . implode(', ', $item) : $item), [Console::FG_RED]) . "\n";
            }
        }
        if (!empty($list) && is_array($list)) {
            echo '# ' . Console::ansiFormat('Error Trace: ', [Console::FG_YELLOW]) . "\n";
            foreach ($list as $item) {
                echo '# ' . Console::ansiFormat('[line ' . $item['line'] . ']', [Console::FG_GREEN]) . Console::ansiFormat(' - ', [Console::FG_YELLOW]) . Console::ansiFormat($item['file'], [Console::FG_GREY]) . "\n";
            }
        }
        if (is_array($screenSize) && !empty($screenSize)) {
            echo str_repeat('#', $screenSize[0]) . "\n\n\n";
        }
    } else {
        $response = response();
        $response->statusCode = $code;
        $response->statusText = $title;
        $response->content = Json::encode(['title' => $title, 'details' => $details]);
        $response->format = 'json';
        if ($send) {
            $response->send();
            exit(1);
        }
    }
}

/**
 * Decrypt data from a CryptoJS json encoding string.
 *
 * @param mixed $passphrase
 * @param mixed $jsonString
 */
function cryptoJsAesDecrypt($passphrase, $jsonString): mixed
{
    $jsondata = json_decode($jsonString, true);
    $salt = hex2bin($jsondata['s']);
    $ct = base64_decode($jsondata['ct']);
    $iv = hex2bin($jsondata['iv']);
    $concatedPassphrase = $passphrase . $salt;
    $md5 = [];
    $md5[0] = md5($concatedPassphrase, true);
    $result = $md5[0];
    for ($i = 1; $i < 3; ++$i) {
        $md5[$i] = md5($md5[$i - 1] . $concatedPassphrase, true);
        $result .= $md5[$i];
    }
    $key = substr($result, 0, 32);
    $data = openssl_decrypt($ct, 'aes-256-cbc', $key, true, $iv);

    return json_decode($data, true);
}

/**
 * Encrypt value to a cryptojs compatiable json encoding string.
 *
 * @param mixed $passphrase
 * @param mixed $value
 *
 * @return string
 */
function cryptoJsAesEncrypt($passphrase, $value): string|false
{
    $salt = openssl_random_pseudo_bytes(8);
    $salted = '';
    $dx = '';
    while (strlen($salted) < 48) {
        $dx = md5($dx . $passphrase . $salt, true);
        $salted .= $dx;
    }
    $key = substr($salted, 0, 32);
    $iv = substr($salted, 32, 16);
    $encrypted_data = openssl_encrypt(json_encode($value), 'aes-256-cbc', $key, true, $iv);
    $data = ['ct' => base64_encode($encrypted_data), 'iv' => bin2hex($iv), 's' => bin2hex($salt)];

    return json_encode($data);
}

function crudRules(string $controller): array
{
    return [
        'class' => 'yii\rest\UrlRule',
        'controller' => $controller,
        'tokens' => [
            '{id}' => '<id:\\w+>',
            '{count}' => '<count:\\w+>',
        ],
        'pluralize' => true,
        'prefix' => tier()['type'],
        'extraPatterns' => [
            'POST' => 'create',
            'PUT {id}' => 'update',
            'PATCH {id}' => 'update',
            'DELETE {id}' => 'delete',
            'GET {id}' => 'view',
            'GET {count}' => 'index',
        ],
    ];
}

function debugFile($name, $content, $extension = 'txt')
{
    $dir = alias('@runtime');
    $names = array_filter(explode('/', $name));
    $path = [];
    if (count($names) > 1) {
        for ($i = 0; $i < count($names) - 1; ++$i) {
            $name = Inflector::slug($names[$i]);
            $path[] = $name;
            $dir = $dir . DIRECTORY_SEPARATOR . $name;
            if (!is_dir($dir)) {
                mkdir($dir, 0777);
            }
        }
    }
    $name = Inflector::slug(end($names));
    $path[] = $name . '.' . $extension;
    if (is_array($content)) {
        $content = Json::encode($content, JSON_PRETTY_PRINT);
    }
    if (file_put_contents($dir . DIRECTORY_SEPARATOR . $name . '.' . $extension, $content)) {
        return implode(DIRECTORY_SEPARATOR, $path);
    }

    return null;
}

function php()
{
    ob_start();
    phpinfo();
    $phpinfo = ob_get_contents();
    ob_end_clean();

    return preg_replace('%^.*<body>(.*)</body>.*$%ms', '$1', $phpinfo);
}

function userAgent(): string
{
    return Browser::userAgent();
}

function isMobile(): bool
{
    return Browser::isMobile();
}

function isTablet(): bool
{
    return Browser::isTablet();
}

function isDesktop(): bool
{
    return Browser::isDesktop();
}

function isBot(): bool
{
    return Browser::isBot();
}

function browserName(): string
{
    return Browser::browserName();
}

function browserFamily(): string
{
    return Browser::browserFamily();
}

function browserVersion(): string
{
    return Browser::browserVersion();
}

function browserVersionMajor(): int
{
    return Browser::browserVersionMajor();
}

function browserVersionMinor(): int
{
    return Browser::browserVersionMinor();
}

function browserVersionPatch(): int
{
    return Browser::browserVersionPatch();
}

function browserEngine(): string
{
    return Browser::browserEngine();
}

function platformName(): string
{
    return Browser::platformName();
}

function platformFamily(): string
{
    return Browser::platformFamily();
}

function platformVersion(): int
{
    return Browser::platformVersion();
}

function platformVersionMajor(): int
{
    return Browser::platformVersionMajor();
}

function platformVersionMinor(): int
{
    return Browser::platformVersionMinor();
}

function platformVersionPatch(): int
{
    return Browser::platformVersionPatch();
}

function isWindows(): bool
{
    return Browser::isWindows();
}

function isLinux(): bool
{
    return Browser::isLinux();
}

function isMac(): bool
{
    return Browser::isMac();
}

function isAndroid(): bool
{
    return Browser::isAndroid();
}

function deviceFamily(): string
{
    return Browser::deviceFamily();
}

function deviceModel(): string
{
    return Browser::deviceModel();
}

function mobileGrade(): string
{
    return Browser::mobileGrade();
}

function isChrome(): bool
{
    return Browser::isChrome();
}

function isFirefox(): bool
{
    return Browser::isFirefox();
}

function isOpera(): bool
{
    return Browser::isOpera();
}

function isSafari(): bool
{
    return Browser::isSafari();
}

function isIE(): bool
{
    return Browser::isIE();
}

function isIEVersion(int $version, string $operator = '='): bool
{
    return Browser::isIEVersion($version, $operator);
}

function isEdge(): bool
{
    return Browser::isEdge();
}

function isInApp(): bool
{
    return Browser::isInApp();
}

function cliOut(...$lines)
{
    if (php_sapi_name() == 'cli') {
        foreach ($lines as $line) {
            echo print_r($line, true) . "\n";
        }
    }
}

//menus

function navMenu()
{
    $menu = [
        [
            'label' => 'Our Work',
            'url' => Url::to(['/frontend/default/index'], true),
            'sub' => []
        ],
        [
            'label' => 'Contact us',
            'url' => Url::to(['/frontend/default/contact'], true),
            'sub' => []
        ],
    ];
    return $menu;
}


function sideMenu()
{
    $menu = [
        [
            'label' => 'Home',
            'url' => Url::to(['/frontend/default/index'], true),
            'sub' => []
        ],
        [
            'label' => 'Projects',
            'url' => '#',
            // 'sub' => [
            //     [
            //         'label' => 'Websites',
            //         'url' => Url::to(['/frontend/projects/websites'], true),
            //         'sub' => []
            //     ], [
            //         'label' => 'Mobile Apps',
            //         'url' => Url::to(['/frontend/projects/mobile-apps'], true),
            //         'sub' => []
            //     ],
            //     [
            //         'label' => 'Branding',
            //         'url' => Url::to(['/frontend/projects/branding'], true),
            //         'sub' => []
            //     ],
            // ]
        ],
        [
            'label' => 'About',
            'url' => Url::to(['/frontend/default/about'], true),
            'sub' => []
        ],
        [
            'label' => 'Services',
            'url' => Url::to(['/frontend/default/services'], true),
            // 'sub' => [
            //     [
            //         'label' => 'Web & Mobile Development',
            //         'url' => Url::to(['/frontend/services/index'], true),
            //         'sub' => []
            //     ], [
            //         'label' => 'SEO & SEM',
            //         'url' => '#',
            //         'sub' => [
            //             [
            //                 'label' => 'batata',
            //                 'url' => Url::to(['/frontend/services/index'], true),
            //                 'sub' => []
            //             ],
            //         ]
            //     ],
            //     [
            //         'label' => 'UX/UI Services',
            //         'url' => Url::to(['/frontend/services/index'], true),
            //         'sub' => []
            //     ],
            //     [
            //         'label' => 'Customized Solutions',
            //         'url' => Url::to(['/frontend/services/index'], true),
            //         'sub' => []
            //     ],
            //     [
            //         'label' => 'eCommerce',
            //         'url' => Url::to(['/frontend/services/index'], true),
            //         'sub' => []
            //     ],
            //     [
            //         'label' => 'Digital Marketing',
            //         'url' => Url::to(['/frontend/services/index'], true),
            //         'sub' => []
            //     ],
            // ]
        ],
        [
            'label' => 'Contact',
            'url' => Url::to(['/frontend/default/contact'], true),
            'sub' => []
        ], [
            'label' => 'Careers',
            'url' => Url::to(['/frontend/default/careers'], true),
            'sub' => []
        ],


    ];
    return $menu;
}

function seo($target, $type, $title, $description, $keywords = [])
{
    $model = Seo::find()->where(['target' => $target])->one();
    if (!$model) {
        $model = new Seo();
        $model->target = $target;
        $model->type = $type;
        $model->title = $title;
        $model->description = $description;
        $model->keywords = $keywords;
        $model->save();
        $model->afterFind();
    }

    view()->on(View::EVENT_BEGIN_PAGE, function ($event) use ($model) {
        $view = $event->sender;

        $view->registerMetaTag([
            'name' => 'title',
            'content' => $model->title,
        ]);

        $view->registerMetaTag([
            'name' => 'description',
            'content' => $model->description,
        ]);

        $view->registerMetaTag([
            'name' => 'keywords',
            'content' => $model->keywords,
        ]);
    });
}


function ensureDirExist($dir)
{
    $names = explode(\DIRECTORY_SEPARATOR, str_replace(['/', '\\'], \DIRECTORY_SEPARATOR, str_replace('@public', '', $dir)));
    $path = alias('@public');
    foreach ($names as $name) {
        $path .= \DIRECTORY_SEPARATOR . $name;
        if (!is_dir($path)) {
            mkdir($path, 0777);
        }
    }
    return $path;
}

function sizeFormat($bytes)
{
    if ($bytes < 1024) {
        return $bytes . ' B';
    } elseif ($bytes < 1048576) {
        return round($bytes / 1024, 2) . ' KB';
    } elseif ($bytes < 1073741824) {
        return round($bytes / 1048576, 2) . ' MB';
    } elseif ($bytes < 1099511627776) {
        return round($bytes / 1073741824, 2) . ' GB';
    } elseif ($bytes < 1125899906842624) {
        return round($bytes / 1099511627776, 2) . ' TB';
    } elseif ($bytes < 1152921504606846976) {
        return round($bytes / 1125899906842624, 2) . ' PB';
    } elseif ($bytes < 1180591620717411303424) {
        return round($bytes / 1152921504606846976, 2) . ' EB';
    } elseif ($bytes < 1208925819614629174706176) {
        return round($bytes / 1180591620717411303424, 2) . ' ZB';
    } else {
        return round($bytes / 1208925819614629174706176, 2) . ' YB';
    }
}

function nestedLoop($callback, $items, $key = 'items')
{
    foreach ($items as $item) {
        $callback($item);
        if (isset($item[$key]) && !empty($item[$key]) && is_array($item[$key])) {
            nestedLoop($callback, $item[$key], $key);
        }
    }
}

function renderContentTemplate($content)
{
    $filename = alias("@config/cms/content/" . $content->type . ".php");
    $data = require $filename;
    $template = $data['template'] ?? 'default';
    return view()->render("@resources/modules/frontend/default/_content/_$template.twig", ['content' => $content]);
}

function coverage()
{
    $route = str_replace('/', '-', route());
    $dir = alias("@runtime/coverage");
    if (!is_dir($dir)) {
        mkdir($dir, 0777);
    }
    $file = "$dir/$route.css";
    if (!is_file($file)) {
        fopen($file, "w");
    }
    $css = file_get_contents($file);
    view()->registerCss($css, ['id' => 'coverage']);
}
