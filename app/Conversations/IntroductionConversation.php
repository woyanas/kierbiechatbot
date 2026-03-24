<?php

namespace App\Conversations;

use Illuminate\Support\Facades\Validator;
use BotMan\BotMan\Messages\Incoming\Answer;
use BotMan\BotMan\Messages\Conversations\Conversation;

class IntroductionConversation extends Conversation
{
    /**
     * Ask the user for their name.
     *
     * @return void
     */
    public function askName()
    {
        $this->ask('Siapa nama kamu?', function (Answer $answer) {
            $name = $answer->getText();
            $this->bot->userStorage()->save([
                'name' => $name,
            ]);
            $this->say('Halo ' . $name);
            $this->askEmail();
        });
    }

    /**
     * Ask the user for their email.
     *
     * @return void
     */
    public function askEmail()
    {
        $this->ask('Apa alamat emailmu?', function (Answer $answer) {
            $email = $answer->getText();

            // Validate the email format
            $validator = Validator::make(['email' => $email], [
                'email' => 'required|email'
            ]);
            
            if ($validator->fails()) {
                return $this->repeat('Email yang kamu masukkan tidak valid. Silakan coba lagi.');
            }
            
            $this->bot->userStorage()->save([
                'email' => $email,
            ]);
            
            $this->askMobile();
        });
    }
    
    /**
     * Ask the user for their mobile number.
     *
     * @return void
     */
    public function askMobile()
    {
        $this->ask('Berapa nomor telepon kamu?', function (Answer $answer) {
            $mobile = $answer->getText();

            // Optional: Add simple validation for phone number
            if (!preg_match('/^[0-9\-\+\s\(\)]+$/', $mobile) || strlen($mobile) < 9) {
                return $this->repeat('Nomor telepon tidak valid. Silakan masukkan nomor yang benar.');
            }

            $this->bot->userStorage()->save([
                'mobile' => $mobile,
            ]);

            $this->say('Terima kasih. Data kamu sudah kami simpan.');

            // Move to another conversation
            $this->bot->startConversation(new SelectServiceConversation());
        });
    }

    /**
     * Start the conversation sequence.
     *
     * @return void
     */
    public function run()
    {
        $this->askName();
    }
}
