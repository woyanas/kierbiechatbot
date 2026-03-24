<?php

namespace App\Http\Controllers;

use BotMan\BotMan\BotMan;
use App\Conversations\ExampleConversation;
use App\Conversations\IntroductionConversation;
use BotMan\BotMan\Cache\LaravelCache;
use BotMan\BotMan\BotManFactory;
use BotMan\BotMan\Drivers\DriverManager;

class BotManController extends Controller
{
    /**
     * Start the introduction conversation.
     *
     * @param  \BotMan\BotMan\BotMan $bot
     * @return void
     */
    public function startConversation(BotMan $bot)
    {
        $bot->startConversation(new IntroductionConversation());
    }
    
    /**
     * Handle incoming BotMan requests.
     *
     * @return void
     */
    public function handle()
    {
        // Load the driver(s) you want to use
        DriverManager::loadDriver(\BotMan\Drivers\Telegram\TelegramDriver::class);
 
        $config = [
            "telegram" => [
               "token" => env('TELEGRAM_TOKEN', '')
            ]
        ];

        $botman = BotManFactory::create($config, new LaravelCache());
 
        $botman->hears('(?i).*(islam|hadist|muslim).*', function (BotMan $bot) {
            $user = $bot->getUser();
            $firstName = $user->getFirstName() ?: 'Kawan';
            $bot->reply('Assalamualaikum '.$firstName.', Selamat Datang di Kierbie Chatbot!.');
            $bot->startConversation(new ExampleConversation());
        })->stopsConversation();

        $botman->hears('(?i).*(oke|sip|okay|ok|okee|siip|siap).*', function (BotMan $bot) {
            $bot->reply('Baiklah.');
        })->stopsConversation();
 
        $botman->hears('(?i).*(kitab).*', function (BotMan $bot) {
            $bot->startConversation(new ExampleConversation());
        })->stopsConversation();

        $botman->hears('(?i).*(hai|halo|hello).*', function (BotMan $bot) {
            $bot->startConversation(new IntroductionConversation());
        })->stopsConversation();
 
        $botman->hears('(?i).*(lapor|laporkan).*', function (BotMan $bot) {
            $bot->reply('Silahkan laporkan ke email pakarbitcoin@gmail.com. Laporan kamu akan sangat berharga buat kemajuan bot ini.');
        })->stopsConversation();
 
        $botman->hears('(?i).*(tentang|about).*', function (BotMan $bot) {
            $bot->reply('Kierbie Chatbot adalah produk buatan Indonesia. Mohon maaf jika server terasa lambat, karena menggunakan free hosting dari Ngrok. Data hadits didapatkan dari https://s.id/zXj6S.');
        })->stopsConversation();
 
        $botman->listen();
    }
}
