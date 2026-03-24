<?php

namespace App\Conversations;

use BotMan\BotMan\Messages\Incoming\Answer;
use BotMan\BotMan\Messages\Outgoing\Question;
use BotMan\BotMan\Messages\Outgoing\Actions\Button;
use BotMan\BotMan\Messages\Conversations\Conversation;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ExampleConversation extends Conversation
{
    /**
     * @var string
     */
    protected $kitab = 'muslim';

    /**
     * Ask the user to select a Hadith book.
     *
     * @return \BotMan\BotMan\BotMan
     */
    public function askHadits()
    {
        $question = Question::create("Silahkan pilih kitab yang ingin dicari.")
            ->fallback('Unable to ask question')
            ->callbackId('ask_hadith_book')
            ->addButtons([
                Button::create('HR. Abu Daud')->value('dawud'),
                Button::create('HR. Bukhari')->value('bukhari'),
                Button::create('HR. Ibnu Majah')->value('majah'),
                Button::create('HR. Muslim')->value('muslim'),
                Button::create('HR. Nasai')->value('nasai'),
                Button::create('HR. Tirmidzi')->value('tirmidzi'),
            ]);

        return $this->ask($question, function (Answer $answer) {
            if ($answer->isInteractiveMessageReply()) {
                $books = [
                    'dawud'    => 'HR. Abu Daud',
                    'bukhari'  => 'HR. Bukhari',
                    'majah'    => 'HR. Ibnu Majah',
                    'muslim'   => 'HR. Muslim',
                    'nasai'    => 'HR. Nasai',
                    'tirmidzi' => 'HR. Tirmidzi',
                ];

                $value = $answer->getValue();

                if (array_key_exists($value, $books)) {
                    $this->kitab = $value;
                    $this->jawabanNya($books[$value]);
                }
            } else {
                // If they typed something instead of clicking
                $this->say('Silahkan klik salah satu tombol di atas.');
                $this->askHadits();
            }
        });
    }

    /**
     * Ask the user for the Hadith number and fetch the data.
     *
     * @param string $tokoh The name of the Hadith book/author
     * @return \BotMan\BotMan\BotMan
     */
    public function jawabanNya($tokoh)
    {
        return $this->ask('Kamu memilih kitab dari '.$tokoh.'. Silahkan masukkan nomor hadits yang ingin dicari.', function (Answer $answer) {
            $no = $answer->getText();

            if (!is_numeric($no)) {
                $this->say('Mohon masukkan nomor hadits dalam bentuk angka.');
                return $this->jawabanNya($this->kitab); // Keep asking
            }

            $this->say('Sedang mencari hadits...');

            $hasil = $this->getData($this->kitab, $no);

            [$arab, $id, $isError, $judul] = $hasil;

            if ($isError) {
                $this->say($arab . "\n\n" . $id);
                $this->say('Silahkan laporkan permasalahan ini dengan menu /lapor.');
            } else {
                $jawaban = sprintf("Hadits menjelaskan tentang: %s.\n\n%s\n\n%s", $judul, $arab, $id);
                $this->say($jawaban);
            }
        });
    }

    /**
     * Fetch Hadith data from the API.
     *
     * @param string $kitab
     * @param string|int $no
     * @return array
     */
    public function getData($kitab, $no)
    {
        try {
            $url = "https://scrape-fastapi.herokuapp.com/hadits/?tokoh={$kitab}&no={$no}";

            // Use Laravel's HTTP client for better error handling and timeout
            $response = Http::timeout(10)->get($url);

            if ($response->successful() && $response->json('data.contents')) {
                $contents = $response->json('data.contents');
                return [
                    $contents['arab'] ?? '',
                    $contents['id'] ?? '',
                    false,
                    $contents['judul'] ?? 'Tidak ada judul'
                ];
            }

            Log::warning("Hadith API returned non-success response: {$response->status()} - {$response->body()}");
            return ["Something went wrong 😯️", "Sepertinya data tidak ditemukan atau ada masalah server.🧐️", true, ""];
        } catch (\Exception $th) {
            Log::error("Hadith API Exception: " . $th->getMessage());
            return ["Something went wrong 😯️", "Sepertinya ada masalah koneksi.🧐️", true, ""];
        }
    }

    /**
     * Start the conversation.
     *
     * @return void
     */
    public function run()
    {
        $this->askHadits();
    }
}
