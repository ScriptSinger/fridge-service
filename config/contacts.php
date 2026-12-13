<?php

return [

    'business_name' => env('CONTACT_BUSINESS_NAME', 'РемБытТехника'),

    // One schema.org type for the business everywhere: JSON-LD and review
    // microdata (itemReviewed). Google rejects ApplianceRepair in itemReviewed,
    // so it must be a type from its supported list.
    'schema_business_type' => 'LocalBusiness',

    'phone_display' => env('CONTACT_PHONE_DISPLAY', '+7 (919) 609-34-85'),
    'phone_tel' => env('CONTACT_PHONE_TEL', '+79196093485'),
    'email' => env('CONTACT_EMAIL', 'ufamasters102@gmail.com'),
    'telegram_url' => env('CONTACT_TELEGRAM_URL', 'https://t.me/heturion'),
    'whatsapp_tel' => env('CONTACT_WHATSAPP_TEL'),
    'vk_url' => env('CONTACT_VK_URL', 'https://vk.ru/rbtufa2016'),

    'widget' => [
        'mode' => env('CONTACT_WIDGET_MODE', 'chat'),
        'script' => env('CHAT_WIDGET_URL', 'https://chat.start-stop.su/widget.js'),
        'site_key' => env('CHAT_WIDGET_KEY'),
    ],

    'address_full' => env(
        'CONTACT_ADDRESS_FULL',
        'ул. Рихарда Зорге, 63'
    ),

    'address_city' => env('CONTACT_ADDRESS_CITY', 'Уфа'),
    'address_country' => env('CONTACT_ADDRESS_COUNTRY', 'RU'),
    'area_served' => env('CONTACT_AREA_SERVED', 'Уфа и пригород'),

    'opening_hours_display' => env('CONTACT_OPENING_HOURS_DISPLAY', 'Пн–Вс 10:00–20:00'),
];
