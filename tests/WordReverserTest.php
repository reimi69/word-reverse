<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use App\WordReverser;

final class WordReverserTest extends TestCase
{
    public function testSimpleEnglish()
    {
        $this->assertSame('Tac', WordReverser::reverseLettersPreserveCaseAndPunctuation('Cat'));
        $this->assertSame('esuOh', WordReverser::reverseLettersPreserveCaseAndPunctuation('houSe'));
        $this->assertSame('tnAhPele', WordReverser::reverseLettersPreserveCaseAndPunctuation('elEpHant'));
    }

    public function testRussianAndPunctuation()
    {
        $this->assertSame('Ьшым', WordReverser::reverseLettersPreserveCaseAndPunctuation('Мышь'));
        $this->assertSame('кимОД', WordReverser::reverseLettersPreserveCaseAndPunctuation('домИК'));
        $this->assertSame('tac,', WordReverser::reverseLettersPreserveCaseAndPunctuation('cat,'));
        $this->assertSame('Амиз:', WordReverser::reverseLettersPreserveCaseAndPunctuation('Зима:'));
    }

    public function testQuotesAndSpacing()
    {
        $this->assertSame('si "dloc" won', WordReverser::reverseLettersPreserveCaseAndPunctuation('is "cold" now'));
        $this->assertSame('отэ «Кат» "отсорп"', WordReverser::reverseLettersPreserveCaseAndPunctuation('это «Так» "просто"'));
    }

    public function testHyphenAndApostropheSeparation()
    {
        $this->assertSame('driht-trap', WordReverser::reverseLettersPreserveCaseAndPunctuation('third-part'));
        $this->assertSame('tnac', WordReverser::reverseLettersPreserveCaseAndPunctuation('cant'));
        $this->assertSame("n'pad", WordReverser::reverseLettersPreserveCaseAndPunctuation("n'dap")); 
        $this->assertSame("can't", WordReverser::reverseLettersPreserveCaseAndPunctuation("nac't")); 
    }

    public function testEdgeCases()
    {
        $this->assertSame('', WordReverser::reverseLettersPreserveCaseAndPunctuation(''));
        $this->assertSame('123 ,.!', WordReverser::reverseLettersPreserveCaseAndPunctuation('123 ,.!'));
        $this->assertSame('A', WordReverser::reverseLettersPreserveCaseAndPunctuation('A'));
    }
}
