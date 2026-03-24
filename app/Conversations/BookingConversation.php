<?php

namespace App\Conversations;

use BotMan\BotMan\Messages\Conversations\Conversation;

class BookingConversation extends Conversation
{
    /**
     * Confirm the booking with the user.
     *
     * @return void
     */
    public function confirmBooking()
    {
        // Retrieve the data saved in the user's storage
        $userStorage = $this->bot->userStorage()->find();

        // Prepare the confirmation message using newline characters for better display
        $message = "----------------------------\n";
        $message .= "Nama    : " . $userStorage->get('name') . "\n";
        $message .= "Email   : " . $userStorage->get('email') . "\n";
        $message .= "No HP   : " . $userStorage->get('mobile') . "\n";
        $message .= "Layanan : " . $userStorage->get('service') . "\n";
        $message .= "----------------------------\n";

        $this->say("Terima kasih telah memilih layanan kami! Berikut detail pesanan yang kamu masukkan:\n\n" . $message);
    }

    /**
     * Start the conversation.
     *
     * @return void
     */
    public function run()
    {
        $this->confirmBooking();
    }
}
