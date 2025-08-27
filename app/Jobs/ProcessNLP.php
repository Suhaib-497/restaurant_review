<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Redis;
 use Illuminate\Support\Facades\Log;
class ProcessNLP implements ShouldQueue
{
    use Queueable,Dispatchable,InteractsWithQueue,SerializesModels;

    /**
     * Create a new job instance.
     */

    public string $text;
    public function __construct( string $text)
    {
        
        $this->text=$text;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // dd($this->text);
       
       

        Redis::rpush('nlp_queue',json_encode(['text'=>$this->text]));

         Log::info('Processing text:', ['text' => $this->text]);
         Log::info('the data:', Redis::lrange('nlp_queue',0,-1));
    }
}
