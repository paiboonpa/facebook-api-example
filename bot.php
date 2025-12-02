<?php
ini_set('display_errors',1);
require_once(dirname(__FILE__) . '/vendor/autoload.php');

use BotMan\BotMan\BotMan;
use BotMan\BotMan\BotManFactory;
use BotMan\Drivers\Facebook\FacebookDriver;
use BotMan\Drivers\Facebook\Extensions\ButtonTemplate;
use BotMan\Drivers\Facebook\Extensions\ElementButton;
use BotMan\Drivers\Facebook\Extensions\GenericTemplate;
use BotMan\Drivers\Facebook\Extensions\ListTemplate;
use BotMan\Drivers\Facebook\Extensions\Element;
use BotMan\Drivers\Facebook\Extensions\ReceiptTemplate;
use BotMan\Drivers\Facebook\Extensions\ReceiptElement;
use BotMan\Drivers\Facebook\Extensions\Address;
use BotMan\Drivers\Facebook\Extensions\Summary;
use BotMan\Drivers\Facebook\Extensions\Adjustment;
use BotMan\Drivers\Facebook\Extensions\AccountLink;
use BotMan\Drivers\Facebook\Extensions\AccountUnlink;
use BotMan\BotMan\Messages\Attachments\Image;
use BotMan\BotMan\Messages\Outgoing\OutgoingMessage;
use BotMan\BotMan\Messages\Outgoing\Actions\Button;
use BotMan\BotMan\Messages\Outgoing\Question;

// Configuration
$config = [];
if (file_exists(__DIR__ . '/config.php')) {
    $config = include __DIR__ . '/config.php';
}

$botmanConfig = [
    'facebook' => [
        'token' => isset($config['token']) ? $config['token'] : '',
        'app_secret' => isset($config['app_secret']) ? $config['app_secret'] : '',
        'verification' => isset($config['verify_token']) ? $config['verify_token'] : '',
    ]
];

// Create a BotMan instance
$botman = BotManFactory::create($botmanConfig);

// When bot receive "text"
$botman->hears('text', function (BotMan $bot) {
    $bot->reply('This is a simple text message.');
});

// When bot receive "image"
$botman->hears('image', function (BotMan $bot) {
    $attachment = new Image('http://bit.ly/2p9WZBi');
    $message = OutgoingMessage::create()->withAttachment($attachment);
    $bot->reply($message);
});

// When bot receive "button"
$botman->hears('button', function (BotMan $bot) {
    $bot->reply(ButtonTemplate::create('Choose category')
        ->addButton(ElementButton::create('First button')->type('postback')->payload('PAYLOAD 1'))
        ->addButton(ElementButton::create('Second button')->type('postback')->payload('PAYLOAD 2'))
        ->addButton(ElementButton::create('Third button')->type('postback')->payload('PAYLOAD 3'))
    );
});

// When bot receive "generic"
$botman->hears('generic', function (BotMan $bot) {
    $bot->reply(GenericTemplate::create()
        ->addElement(Element::create('First item')
            ->subtitle('Item description')
            ->addButton(ElementButton::create('First button')->type('postback')->payload('PAYLOAD 1'))
            ->addButton(ElementButton::create('Web link')->url('http://facebook.com'))
        )
        ->addElement(Element::create('Second item')
            ->subtitle('Item description')
            ->addButton(ElementButton::create('First button')->type('postback')->payload('PAYLOAD 1'))
            ->addButton(ElementButton::create('Second button')->type('postback')->payload('PAYLOAD 2'))
        )
        ->addElement(Element::create('Third item')
            ->subtitle('Item description')
            ->addButton(ElementButton::create('First button')->type('postback')->payload('PAYLOAD 1'))
            ->addButton(ElementButton::create('Second button')->type('postback')->payload('PAYLOAD 2'))
        )
    );
});

// When bot receive "list"
$botman->hears('list', function (BotMan $bot) {
    $bot->reply(ListTemplate::create()
        ->addElement(
            Element::create('Classic T-Shirt Collection')
                ->subtitle('See all our colors')
                ->image('http://bit.ly/2pYCuIB')
                ->addButton(ElementButton::create('View')->type('postback')->payload('POSTBACK'))
        )
        ->addElement(
            Element::create('Classic White T-Shirt')
                ->subtitle('100% Cotton, 200% Comfortable')
                ->image('http://bit.ly/2pb1hqh')
                ->addButton(ElementButton::create('View')->url('https://google.com'))
        )
        ->addButton(ElementButton::create('First button')->type('postback')->payload('PAYLOAD 1'))
    );
});

// When bot receive "receipt"
$botman->hears('receipt', function (BotMan $bot) {
    $bot->reply(ReceiptTemplate::create()
        ->recipientName('Fox Brown')
        ->orderNumber(rand(10000, 99999))
        ->currency('USD')
        ->paymentMethod('VISA')
        ->orderUrl('http://facebook.com')
        ->timestamp(time())
        ->addElement(ReceiptElement::create('First item')->price(300))
        ->addElement(ReceiptElement::create('Second item')->price(200))
        ->addElement(ReceiptElement::create('Third item')->price(1800))
        ->address(Address::create()
            ->street1('1 Hacker Way')
            ->city('Menlo Park')
            ->postalCode(94025)
            ->state('CA')
            ->country('US')
        )
        ->summary(Summary::create()
            ->subtotal(2300)
            ->shippingCost(150)
            ->totalTax(50)
            ->totalCost(2500)
        )
        ->addAdjustment(Adjustment::create('New Customer Discount')->amount(20))
        ->addAdjustment(Adjustment::create('$10 Off Coupon')->amount(10))
    );
});

// When bot receive "login"
$botman->hears('login', function (BotMan $bot) {
    $bot->reply(AccountLink::create()
        ->text('Welcome to Bank')
        ->url('https://www.example.com/oauth/authorize')
    );
});

// When bot receive "quick reply"
$botman->hears('quick reply', function (BotMan $bot) {
    $bot->reply(Question::create('Your ad here!')
        ->addButton(Button::create('QR button 1')->value('PAYLOAD 1'))
        ->addButton(Button::create('QR button 2')->value('PAYLOAD 2'))
        ->addButton(Button::create('QR button 3')->value('PAYLOAD 3'))
    );
});

// When bot receive "location"
$botman->hears('location', function (BotMan $bot) {
    $bot->reply(Question::create('Please share your location')
        ->addButton(Button::create('Share Location')->type('location'))
    );
});

// When bot receive "profile"
$botman->hears('profile', function (BotMan $bot) {
    $user = $bot->getUser();
    $bot->reply(GenericTemplate::create()
        ->addElement(Element::create($user->getFirstName() . ' ' . $user->getLastName())
            ->image($user->getPhoto())
        )
    );
});

// When bot receive "set menu"
$botman->hears('set menu', function (BotMan $bot) {
    $menu = [
        'persistent_menu' => [
            [
                'locale' => 'default',
                'composer_input_disabled' => false,
                'call_to_actions' => [
                    [
                        'type' => 'nested',
                        'title' => 'My Account',
                        'call_to_actions' => [
                            [
                                'type' => 'nested',
                                'title' => 'History',
                                'call_to_actions' => [
                                    [
                                        'type' => 'postback',
                                        'title' => 'History Old',
                                        'payload' => 'HISTORY_OLD_PAYLOAD',
                                    ],
                                    [
                                        'type' => 'postback',
                                        'title' => 'History New',
                                        'payload' => 'HISTORY_NEW_PAYLOAD',
                                    ],
                                ],
                            ],
                            [
                                'type' => 'postback',
                                'title' => 'Contact Info',
                                'payload' => 'CONTACT_INFO_PAYLOAD',
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ];
    sendRequestToFacebookAPI($menu, $bot->getDriver()->getConfig()->get('token'));
    $bot->reply('Persistent menu has been set.');
});

// When bot receive "delete menu"
$botman->hears('delete menu', function (BotMan $bot) {
    $menu = [
        'fields' => [
            'persistent_menu',
        ],
    ];
    sendRequestToFacebookAPI($menu, $bot->getDriver()->getConfig()->get('token'), 'DELETE');
    $bot->reply('Persistent menu has been deleted.');
});

// When bot receive "logout"
$botman->hears('logout', function (BotMan $bot) {
    $bot->reply(AccountUnlink::create());
});

/**
 * @param array $data
 * @param string $token
 * @param string $method
 */
function sendRequestToFacebookAPI(array $data, string $token, string $method = 'POST')
{
    $ch = curl_init('https://graph.facebook.com/v2.6/me/messenger_profile?access_token=' . $token);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HEADER, false);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_exec($ch);
    curl_close($ch);
}

// Other message received
$botman->fallback(function($bot) {
    $bot->reply('Sorry. I don’t understand you.');
});

// Start listening
$botman->listen();
