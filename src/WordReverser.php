<?php
namespace App;

class WordReverser
{
    /**
     * Переворачивает буквы в каждом слове, сохраняя:
     * - позиции небуквенных символов (пунктуация остаётся на месте),
     * - регистр — в соответствии с позицией прописных/строчных букв в исходном слове.
     *
     * Словом считается последовательность букв (Unicode: \p{L}+). Всё прочее остаётся как разделители.
     *
     * @param string $text
     * @return string
     */
    public static function reverseLettersPreserveCaseAndPunctuation(string $text): string
    {
        return preg_replace_callback('/\p{L}+/u', function (array $m): string {
            $word = $m[0];

            $chars = preg_split('//u', $word, -1, PREG_SPLIT_NO_EMPTY);
            $len = count($chars);
            if ($len <= 1) {
                return $word;
            }

            $rev = array_reverse($chars);

            $result = [];
            for ($i = 0; $i < $len; $i++) {
                $origChar = $chars[$i];
                $revChar = $rev[$i];

                if ($origChar === mb_strtoupper($origChar, 'UTF-8')) {
                    $result[] = mb_strtoupper($revChar, 'UTF-8');
                } else {
                    $result[] = mb_strtolower($revChar, 'UTF-8');
                }
            }

            return implode('', $result);
        }, $text);
    }
}
