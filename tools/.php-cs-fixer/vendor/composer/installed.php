<?php return array(
    'root' => array(
        'name' => '__root__',
        'pretty_version' => '5.0.x-dev',
        'version' => '5.0.9999999.9999999-dev',
        'reference' => 'a1fcbb3d7b5f6ca950c2d6425b0f810e2e13bd5f',
        'type' => 'library',
        'install_path' => __DIR__ . '/../../',
        'aliases' => array(),
        'dev' => true,
    ),
    'versions' => array(
        '__root__' => array(
            'pretty_version' => '5.0.x-dev',
            'version' => '5.0.9999999.9999999-dev',
            'reference' => 'a1fcbb3d7b5f6ca950c2d6425b0f810e2e13bd5f',
            'type' => 'library',
            'install_path' => __DIR__ . '/../../',
            'aliases' => array(),
            'dev_requirement' => false,
        ),
        'friendsofphp/php-cs-fixer' => array(
            'dev_requirement' => true,
            'replaced' => array(
                0 => 'v3.96.3',
            ),
        ),
        'php-cs-fixer/shim' => array(
            'pretty_version' => 'v3.96.3',
            'version' => '3.96.3.0',
            'reference' => '62ab62588dfb36531b546047bcc62179bf158d82',
            'type' => 'application',
            'install_path' => __DIR__ . '/../php-cs-fixer/shim',
            'aliases' => array(),
            'dev_requirement' => true,
        ),
    ),
);
