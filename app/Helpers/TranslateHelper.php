<?php

namespace App\Helpers;

use Stichoza\GoogleTranslate\GoogleTranslate;
use Stichoza\GoogleTranslate\Exceptions\RateLimitException;

class TranslateHelper
{
    public static function translate($text = '', $targetLang = 'id')
    {
        if (is_null($text) || $text === '') {
            return '';
        }

        try {
            $tr = new GoogleTranslate();
            $tr->setTarget($targetLang);

            return $tr->translate($text);

        } catch (RateLimitException $e) {
            // Jika Google membatasi request, gunakan teks asli
            return $text;

        } catch (\Exception $e) {
            // Jika terjadi error lainnya, gunakan teks asli
            return $text;
        }
    }
}