<?php

return [
    'components' => [
        'db' => [
            'class' => \yii\db\Connection::class,
            'dsn' => 'mysql:host=localhost;dbname=yii2advanced',
            'username' => 'root',
            'password' => '',
            'charset' => 'utf8',
        ],
        'session' => [
            'class' => 'yii\web\DbSession',
            'writeCallback' => function ($session) {
                $user_browser = null;
                $user_id = null;    
                // getIdentity(false) legge l'identità corrente SENZA auto-renew:
                // evita di ri-innescare loginByCookie()/regenerateID() durante la
                // scrittura di sessione (altrimenti si ha una rientranza che
                // genera l'errore "Undefined property: yii\web\User").
                $identity = (Yii::$app instanceof \yii\web\Application && Yii::$app->has('user'))
                    ? Yii::$app->user->getIdentity(false)
                    : null;
                if ($identity !== null) {
                    $user_id = $identity->getId();
                    $browser = new \Wolfcast\BrowserDetection();
                    $user_browser = "{$browser->getName()}-{$browser->getPlatform()}" . ($browser->is64bitPlatform() ? "(x64)" : "(x86)") . ($browser->isMobile() ? "-Mobile" : "-Desktop");
                }
                return [
                    'user_id' => Yii::$app->user->id,
                    'last_write' => new \yii\db\Expression('NOW()'),
                    'browser_platform' => $user_browser,
                    'ipaddress' => Yii::$app->request->userIP
                ];
            }
            // 'db' => 'mydb',  // the application component ID of the DB connection. Defaults to 'db'.
            // 'sessionTable' => 'my_session', // session table name. Defaults to 'session'.
        ],    
        'mailer' => [
            'class' => \yii\symfonymailer\Mailer::class,
            'viewPath' => '@common/mail',
        ],
    ],
];
