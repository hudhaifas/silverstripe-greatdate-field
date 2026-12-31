<?php

use HudhaifaS\Util\HijriCalendar;
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/Util/HijriCalendar.php';

class HijriCalendarTest extends TestCase {

    public function testCivilYearsHaveNoYearZero(): void {
        $before = HijriCalendar::hijriToGregorian(1, 1, -1);
        $after = HijriCalendar::hijriToGregorian(1, 1, 1);
        $this->assertSame(['7', '29', '621'], $before);
        $this->assertSame(['7', '18', '622'], $after);
        $this->assertSame(354, cal_to_jd(CAL_GREGORIAN, ...$after) - cal_to_jd(CAL_GREGORIAN, ...$before));
        $this->assertEquals(['Year' => -1, 'Month' => 1, 'Day' => 1], HijriCalendar::gregorianToHijri(...$before));
        $this->assertEquals(['Year' => -1, 'Month' => 12, 'Day' => 29], HijriCalendar::gregorianToHijri(7, 17, 622));
        $this->assertEquals(['Year' => 1, 'Month' => 1, 'Day' => 1], HijriCalendar::gregorianToHijri(...$after));
    }

    public function testExistingAdDatesAndArithmeticCountAreUnchanged(): void {
        foreach ([1, 2, 100, 1445] as $year) {
            $date = HijriCalendar::hijriToGregorian(9, 1, $year);
            $this->assertSame(explode('/', jdtogregorian(HijriCalendar::hijriToJulian(9, 1, $year))), $date);
            $this->assertEquals(HijriCalendar::jdToHijri(cal_to_jd(CAL_GREGORIAN, ...$date)), HijriCalendar::gregorianToHijri(...$date));
        }
        $this->assertEquals(0, HijriCalendar::jdToHijri(cal_to_jd(CAL_GREGORIAN, 7, 29, 621))['Year']);
    }

}
