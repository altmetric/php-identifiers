<?php
namespace Altmetric\Identifiers;

class DoiTest extends \PHPUnit\Framework\TestCase
{
    public function testExtractsDois()
    {
        $this->assertEquals(['10.1049/el.2013.3006'], Doi::extract('This is an example of DOI: 10.1049/el.2013.3006'));
    }

    public function testReturnsEmptyIfGivenNothing()
    {
        $this->assertEmpty(Doi::extract(null));
    }

    public function testExtractsDoisFromMiddlesOfStrings()
    {
        $this->assertEquals(['10.1049/el.2013.3006'], Doi::extract('This is an example of DOI: 10.1049/el.2013.3006 with trailing words'));
    }

    public function testExtractsIsbnAs()
    {
        $this->assertEquals(['10.978.8898392/315'], Doi::extract('http://dx.doi.org/10.978.8898392/315'));
    }

    public function testDoesNotExtractsInvalidIsbnAs()
    {
        $this->assertEmpty(Doi::extract('http://dx.doi.org/10.978.8898392/NotARealIsbnA'));
    }

    public function testLowercasesDois()
    {
        $this->assertEquals(['10.1097/01.asw.0000443266.17665.19'], Doi::extract('10.1097/01.ASW.0000443266.17665.19'));
    }

    public function testDiscardsTrailingPunctuation()
    {
        $this->assertEquals(['10.1130/2013.2502'], Doi::extract('This is an example of a DOI: 10.1130/2013.2502.'));
    }

    public function testDiscardsContiguousTrailingPunctuation()
    {
        $this->assertEquals(['10.1130/2013.2502'], Doi::extract('This is an example of a DOI: 10.1130/2013.2502...",'));
    }

    public function testDiscardsTrailingUnicodePunctuation()
    {
        $this->assertEquals(['10.1130/2013.2502'], Doi::extract('This is an example of a DOI: 10.1130/2013.2502…'));
    }

    public function testRetainsClosingParenthesesThatArePartOfTheDoi()
    {
        $this->assertEquals(['10.1130/2013.2502(04)'], Doi::extract('This is an example of a DOI: 10.1130/2013.2502(04)'));
    }

    public function testDiscardsClosingParenthesesThatAreNotPartOfTheDoi()
    {
        $this->assertEquals(['10.1130/2013.2502'], Doi::extract('(This is an example of a DOI: 10.1130/2013.2502)'));
    }

    public function testExtractsOldWileyDois()
    {
        $this->assertEquals(
            ['10.1002/(sici)1096-8644(199601)99:1<135::aid-ajpa8>3.0.co;2-#', '10.1002/(sici)1099-0690(199806)1998:6<1071::aid-ejoc1071>3.0.co;2-5'],
            Doi::extract('This is an example of an old Wiley DOI: 10.1002/(SICI)1096-8644(199601)99:1<135::AID-AJPA8>3.0.CO;2-# 10.1002/(sici)1099-0690(199806)1998:6<1071::aid-ejoc1071>3.0.co;2-5')
        );
    }

    public function testDiscardsTrailingPunctuationFromOldWileyDois()
    {
        $this->assertEquals(
            ['10.1002/(sici)1096-8644(199601)99:1<135::aid-ajpa8>3.0.co;2-#'],
            Doi::extract('This is an example of an old Wiley DOI: 10.1002/(SICI)1096-8644(199601)99:1<135::AID-AJPA8>3.0.CO;2-#",')
        );
    }

    public function testDiscardsTrailingPunctuationAfterBalancedParentheses()
    {
        $this->assertEquals(
            ['10.1130/2013.2502(04)'],
            Doi::extract('This is an example of a DOI: 10.1130/2013.2502(04).')
        );
    }

    public function testDiscardsContiguousTrailingPunctuationAfterBalancedParentheses()
    {
        $this->assertEquals(
            ['10.1130/2013.2502(04)'],
            Doi::extract('This is an example of a DOI: 10.1130/2013.2502(04).",')
        );
    }

    public function testDiscardsTrailingUnicodePunctuationAfterBalancedParentheses()
    {
        $this->assertEquals(
            ['10.1130/2013.2502(04)'],
            Doi::extract('This is an example of a DOI: 10.1130/2013.2502(04)…",')
        );
    }

    public function testDiscardsContiguousTrailingPunctuationAfterUnbalancedParentheses()
    {
        $this->assertEquals(
            ['10.1130/2013.2502'],
            Doi::extract('(This is an example of a DOI: 10.1130/2013.2502).",')
        );
    }

    public function testDoesNotExtractDoisWithPurelyPunctuationSuffixes()
    {
        $this->assertEmpty(Doi::extract('10.1130/!).",'));
    }

    public function testExtractsDoisSeparatedByUnicodeWhitespace()
    {
        $this->assertEquals(
            ['10.1234/foo', '10.1234/bar'],
            Doi::extract('10.1234/foo 10.1234/bar')
        );
    }

    public function testReturnsEmptyArrayWhenGivenNull()
    {
        $this->assertEmpty(Doi::extract(null));
    }

    public function testDoesNotOverflowWhenGivenLotsOfTrailingPunctuation()
    {
        $this->assertEquals(
            ['10.1130/2013.2502'],
            Doi::extract('10.1130/2013.2502' . str_repeat('.', 10000))
        );
    }

    public function testDoesNotExtractDoisWithExtraDigitsPrefixed()
    {
        $this->assertEmpty(Doi::extract('110.1234/foo'));
    }

    public function testExtractsDoisWithTrailingClosingParentheses()
    {
        $this->assertEquals(
            ['10.1130/2013.2502(04)'],
            Doi::extract('10.1130/2013.2502(04))')
        );
    }

    public function testExtractsDoisWithMultipleTrailingClosingParentheses()
    {
        $this->assertEquals(
            ['10.1130/2013.2502(04)'],
            Doi::extract('10.1130/2013.2502(04))))')
        );
    }

    public function testExtractsDoisWithParenthesesWithinTheSuffix()
    {
        $this->assertEquals(
            ['10.1016/0005-2744(70)90072-0'],
            Doi::extract('10.1016/0005-2744(70)90072-0')
        );
    }

    public function testExtractsDoisWhoseSuffixContinuesAfterBalancedParentheses()
    {
        $dois = [
            '10.6133/apjcn.201811_27(6).0004',
            '10.6133/apjcn.202212_31(4).0001',
            '10.14455/isec.2022.9(2).str-31',
            '10.6180/jase.202009_23(3).0001',
        ];

        foreach ($dois as $doi) {
            $this->assertEquals([$doi], Doi::extract($doi));
        }
    }

    public function testExtractsDoisContinuingAfterBalancedParenthesesFromWithinParentheses()
    {
        $this->assertEquals(
            ['10.6133/apjcn.201811_27(6).0004'],
            Doi::extract('(10.6133/apjcn.201811_27(6).0004)')
        );
    }

    public function testDiscardsTrailingPunctuationFromDoisContinuingAfterBalancedParentheses()
    {
        $this->assertEquals(
            ['10.6133/apjcn.201811_27(6).0004'],
            Doi::extract('This is an example of a DOI: 10.6133/apjcn.201811_27(6).0004.')
        );
    }

    public function testExtractsDoisFromCrossrefSample()
    {
        foreach (file(__DIR__ . '/fixtures/dois.txt') as $line) {
            $doi = chop($line);

            $this->assertEquals(
                [$doi],
                Doi::extract($doi)
            );
        }
    }
}
