<?php

namespace App\Conversations;

use BotMan\BotMan\Messages\Incoming\Answer;
use BotMan\BotMan\Messages\Outgoing\Question;
use BotMan\BotMan\Messages\Outgoing\Actions\Button;
use BotMan\BotMan\Messages\Conversations\Conversation;

class SelectServiceConversation extends Conversation
{
    /**
     * Ask the user which service they are looking for.
     *
     * @return \BotMan\BotMan\BotMan
     */
    public function askService()
    {
        $question = Question::create('Service apa yang kamu cari?')
            ->fallback('Unable to ask question')
            ->callbackId('select_service')
            ->addButtons([
                Button::create('HP')->value('HP'),
                Button::create('Laptop')->value('Laptop'),
                Button::create('PC')->value('PC'),
            ]);

        return $this->ask($question, function (Answer $answer) {
            $value = $answer->getValue();

            // Allow typing the exact text or clicking the button
            if ($answer->isInteractiveMessageReply() || in_array(strtoupper($value), ['HP', 'LAPTOP', 'PC'])) {
                $service = $answer->isInteractiveMessageReply() ? $value : strtoupper($value);

                $this->bot->userStorage()->save([
                    'service' => $service,
                ]);

                // Proceed to next conversation
                $this->bot->startConversation(new BookingConversation());
            } else {
                return $this->repeat('Layanan yang kamu pilih tidak ada di daftar kami. Silakan pilih HP, Laptop, atau PC.');
            }
        });
    }

    /**
     * Start the conversation.
     *
     * @return void
     */
    public function run()
    {
        $this->askService();
    }
}
