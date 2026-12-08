<?php

use Booking\Domain\TimeSlot;
use Booking\Domain\WorkingHours;

// Dr Moradi sat-wed 9:00-13:00
// ISO number of days = Mon=1 , Tue=2, Wed=3, Thu=4, Fri=5, Sat=6, Sun=7
/*
$workingHours = [
    1 => [
        ['9:00', '13:00]
    ],
    2 => [
        ['9:00', '13:00]
    ],
    3 => [
        ['9:00', '13:00]
    ],
    6 => [
        ['9:00', '13:00]
    ],
    7 => [
        ['9:00', '13:00]
    ]
]
*/


function doctorHours():WorkingHours
{
    return WorkingHours::fromArray([
        1 => [
            ['9:00', '13:00'] // Monday
        ],
        2 => [
            ['9:00', '13:00'] // Thu
        ],
        3 => [
            ['9:00', '13:00'] // Wed
        ],
        6 => [
            ['9:00', '13:00'] // Sat
        ],
        7 => [
            ['9:00', '13:00'] // Sun
        ]
    ]);
}


test("test is open working days ", function() {
    $hours = doctorHours();
    assert_same(true, $hours->isOpen(1), "Monday is open");
    assert_same(false, $hours->isOpen(5), "Friday is close");
});

test("test is time slot in working hours", function () {
    $hours = doctorHours();
    assert_same(true, $hours->contains(6, TimeSlot::from('10:00', '10:30')), "inside working days");
    assert_same(true, $hours->contains(6, TimeSlot::from('9:00', '13:00')), "inside working days");
});

test("test is time slot outside of working hours", function () {
    $hours = doctorHours();
    assert_same(false, $hours->contains(6, TimeSlot::from('13:00', '13:30')), "after shift");
    assert_same(false, $hours->contains(6, TimeSlot::from('8:00', '8:30')), "before shift");
    assert_same(false, $hours->contains(6, TimeSlot::from('12:45', '13:15')), "get end of shift");
    assert_same(false, $hours->contains(5, TimeSlot::from('10:00', '10:30')), "Fridays");
});

test("invalid day number exception", function () {
    assert_throws(fn()=> WorkingHours::fromArray([8 => ['9:00', '13:00']]), InvalidArgumentException::class, "Invalid day number");
    assert_throws(fn()=> WorkingHours::fromArray([8 => ['13:00', '9:00']]), InvalidArgumentException::class, "Invalid start-end");
});